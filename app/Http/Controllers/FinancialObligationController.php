<?php

namespace App\Http\Controllers;

use App\Financial\ExpenseImportance;
use App\Http\Requests\SaveFinancialObligation;
use App\Models\FinancialCommitment;
use App\Models\FinancialObligation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class FinancialObligationController
{
    public function index(Request $request): Response
    {
        $userId = $request->user()?->getAuthIdentifier();
        abort_if($userId === null, 403);

        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m', 'after_or_equal:0001-01'],
            'importance' => ['nullable', Rule::enum(ExpenseImportance::class)],
        ]);
        /** @var string|null $month */
        $month = $filters['month'] ?? null;
        /** @var string|null $importance */
        $importance = $filters['importance'] ?? null;

        $query = FinancialObligation::query()
            ->ownedBy((int) $userId)
            ->with('commitment')
            ->withExists('reconciliation');

        if ($month !== null) {
            $start = $month.'-01';
            $query->whereBetween('competence', [$start, Carbon::parse($start)->endOfMonth()->toDateString()]);
        }
        if ($importance !== null) {
            $query->whereHas('commitment', fn ($commitment) => $commitment->where('importance', $importance));
        }

        $obligations = $query
            ->latest('id')
            ->simplePaginate(15)
            ->withQueryString()
            ->through(fn (FinancialObligation $obligation) => [
                'id' => $obligation->getKey(),
                'name' => $obligation->commitment->name,
                'commitment_id' => $obligation->commitment->id,
                'importance' => $obligation->commitment->importance->value,
                'competence' => $obligation->competence->format('Y-m'),
                'amount_cents' => $obligation->amount_cents,
                'due_date' => $obligation->due_date?->toDateString(),
                'reconciled' => (bool) $obligation->reconciliation_exists,
            ]);

        return Inertia::render('Dashboard', [
            'obligations' => $obligations,
            'filters' => ['month' => $month, 'importance' => $importance],
        ]);
    }

    public function store(SaveFinancialObligation $request): RedirectResponse
    {
        $userId = $request->user()?->getAuthIdentifier();
        abort_if($userId === null, 403);

        DB::transaction(function () use ($request, $userId) {
            $commitment = new FinancialCommitment([
                'name' => $request->validated('name'),
                'direction' => 'expense',
            ]);
            $commitment->user_id = $userId;
            $commitment->save();
            $commitment->obligations()->create($request->obligationAttributes());
        });

        return to_route('dashboard');
    }

    public function update(SaveFinancialObligation $request, FinancialObligation $obligation): RedirectResponse
    {
        DB::transaction(function () use ($request, $obligation) {
            $current = FinancialObligation::query()->lockForUpdate()->findOrFail($obligation->id);
            if ($current->reconciliation()->exists()) {
                throw ValidationException::withMessages(['amount' => 'Esta obrigação já foi conciliada.']);
            }
            $current->commitment()->update(['name' => $request->validated('name')]);
            $current->update($request->obligationAttributes());
        });

        return to_route('dashboard');
    }
}
