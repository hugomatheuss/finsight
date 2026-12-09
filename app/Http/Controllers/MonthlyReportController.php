<?php

namespace App\Http\Controllers;

use App\Financial\MonthlyRecommendations;
use App\Financial\StatementCoverage;
use App\Models\FinancialAccount;
use App\Models\FinancialObligation;
use App\Models\FinancialStatementImport;
use App\Models\FinancialTransaction;
use App\Models\FinancialTransactionSource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MonthlyReportController
{
    public function index(Request $request, MonthlyRecommendations $recommendations): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $input = $request->validate([
            'month' => ['nullable', 'date_format:Y-m', 'after_or_equal:0001-01'],
            'account_id' => ['nullable', 'integer', 'min:1'],
        ]);
        /** @var string $month */
        $month = $input['month'] ?? now()->format('Y-m');
        $start = $month.'-01';
        $end = Carbon::parse($start)->endOfMonth()->toDateString();

        $accounts = FinancialAccount::query()->where('user_id', $user->id)->orderBy('name')->get(['id', 'name']);
        $account = isset($input['account_id']) ? $accounts->firstWhere('id', (int) $input['account_id']) : $accounts->first();
        abort_if(isset($input['account_id']) && $account === null, 404);

        $ownedObligations = FinancialObligation::query()->ownedBy($user->id);
        $byCompetence = (clone $ownedObligations)->whereBetween('competence', [$start, $end]);
        $byDueDate = (clone $ownedObligations)->whereBetween('due_date', [$start, $end]);
        $pending = (clone $byDueDate)->whereDoesntHave('reconciliation');
        $obligations = (clone $byDueDate)->with(['commitment', 'reconciliation.transaction.sources.document'])
            ->orderBy('due_date')->orderBy('id')->simplePaginate(15, ['*'], 'due_page')->withQueryString();

        $transactions = FinancialTransaction::query()->where('financial_account_id', $account?->id)
            ->whereBetween('date', [$start, $end]);
        $posted = (clone $transactions)->where('status', FinancialTransaction::POSTED);
        $openAmounts = $obligations->getCollection()->filter(
            fn (FinancialObligation $obligation) => $obligation->reconciliation === null && $obligation->amount_cents !== null
        )->pluck('amount_cents')->unique()->values();
        $candidates = (clone $posted)->whereIn('amount_cents', $openAmounts)
            ->whereDoesntHave('reconciliation')->with('sources.document')->orderBy('date')->orderBy('id')
            ->get()->groupBy('amount_cents');

        $coveredStatements = FinancialStatementImport::query()->where('financial_account_id', $account?->id)
            ->where('coverage_start', '<=', $end)->where('coverage_end', '>=', $start)
            ->get(['coverage_start', 'coverage_end']);
        $coveragePeriods = [];
        foreach ($coveredStatements as $statement) {
            if ($statement->coverage_start !== null && $statement->coverage_end !== null) {
                $coveragePeriods[] = [
                    'start' => $statement->coverage_start->toDateString(),
                    'end' => $statement->coverage_end->toDateString(),
                ];
            }
        }

        $coverage = StatementCoverage::forMonth($start, $end, $coveragePeriods);
        $pendingTotals = $pending->toBase()
            ->selectRaw('COUNT(*) AS obligation_count, COUNT(*) FILTER (WHERE amount_cents IS NULL) AS unknown_values')
            ->selectRaw('COALESCE(SUM(amount_cents), 0) AS amount_cents')->sole();
        $pendingSummary = [
            'count' => (int) $pendingTotals->obligation_count,
            'unknown_values' => (int) $pendingTotals->unknown_values,
            'amount_cents' => (string) $pendingTotals->amount_cents,
        ];

        return Inertia::render('Finance/MonthlyReport', [
            'month' => $month,
            'accounts' => $accounts,
            'account_id' => $account?->id,
            'competence' => [
                'amount_cents' => (string) (clone $byCompetence)->sum('amount_cents'),
                'count' => (clone $byCompetence)->count(),
                'unknown_values' => (clone $byCompetence)->whereNull('amount_cents')->count(),
            ],
            'due' => [
                'amount_cents' => (string) (clone $byDueDate)->sum('amount_cents'),
                'pending_cents' => $pendingSummary['amount_cents'],
                'unknown_values' => $pendingSummary['unknown_values'],
                'obligations' => $obligations->through(function (FinancialObligation $obligation) use ($candidates) {
                    $payment = $obligation->reconciliation?->transaction;
                    $name = Str::of($obligation->commitment->name)->ascii()->lower()->squish()->toString();

                    return [
                        'id' => $obligation->id,
                        'name' => $obligation->commitment->name,
                        'amount_cents' => $obligation->amount_cents,
                        'due_date' => $obligation->due_date?->toDateString(),
                        'payment' => $payment === null ? null : $this->transactionData($payment),
                        'candidates' => $payment !== null || $obligation->amount_cents === null
                            ? []
                            : ($candidates->get($obligation->amount_cents) ?? collect())->map(
                                fn (FinancialTransaction $transaction) => $this->transactionData($transaction) + [
                                    'description_matches' => $name !== '' && Str::of($transaction->description)->ascii()->lower()->squish()->contains($name),
                                ]
                            ),
                    ];
                }),
            ],
            'cash' => [
                'outflow_cents' => (string) (clone $posted)->sum('amount_cents'),
                'posted_count' => $posted->count(),
                'coverage' => $coverage,
                'transactions' => $transactions->with('sources.document')->orderBy('date')->orderBy('id')
                    ->simplePaginate(15, ['*'], 'cash_page')->withQueryString()
                    ->through(fn (FinancialTransaction $transaction) => $this->transactionData($transaction)),
            ],
            'recommendations' => $recommendations->forMonth([
                'month' => $month,
                'has_account' => $account !== null,
                'coverage' => $coverage,
                'pending' => $pendingSummary,
                'priorities' => $this->expensePriorities($byCompetence),
            ]),
        ]);
    }

    /**
     * @param  Builder<FinancialObligation>  $obligations
     * @return array<string, array{count: int, positive_values: int, amount_cents: string}>
     */
    private function expensePriorities(Builder $obligations): array
    {
        $rows = (clone $obligations)
            ->join('financial_commitments', 'financial_commitments.id', '=', 'financial_obligations.financial_commitment_id')
            ->where('financial_commitments.direction', 'expense')
            ->selectRaw('financial_commitments.importance, COUNT(*) AS obligation_count')
            ->selectRaw('COUNT(*) FILTER (WHERE financial_obligations.amount_cents > 0) AS positive_values')
            ->selectRaw('COALESCE(SUM(financial_obligations.amount_cents) FILTER (WHERE financial_obligations.amount_cents > 0), 0) AS amount_cents')
            ->groupBy('financial_commitments.importance')->toBase()->get();

        $priorities = [];
        foreach ($rows as $row) {
            $priorities[(string) $row->importance] = [
                'count' => (int) $row->obligation_count,
                'positive_values' => (int) $row->positive_values,
                'amount_cents' => (string) $row->amount_cents,
            ];
        }

        return $priorities;
    }

    /** @return array<string, mixed> */
    private function transactionData(FinancialTransaction $transaction): array
    {
        return [
            'id' => $transaction->id,
            'date' => $transaction->date->toDateString(),
            'status' => $transaction->status,
            'reference' => $transaction->reference,
            'description' => $transaction->description,
            'amount_cents' => $transaction->amount_cents,
            'sources' => $transaction->sources->map(fn (FinancialTransactionSource $source) => [
                'document_id' => $source->financial_document_id,
                'name' => $source->document?->original_name,
                'page' => $source->page,
                'line' => $source->line,
            ]),
        ];
    }
}
