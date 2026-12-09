<?php

namespace App\Http\Controllers;

use App\Models\FinancialAccount;
use App\Models\FinancialObligation;
use App\Models\FinancialTransaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinancialReconciliationController
{
    public function store(Request $request, FinancialObligation $obligation): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        abort_unless($obligation->commitment()->where('user_id', $user->id)->exists(), 403);
        $input = $request->validate(['transaction_id' => ['required', 'integer', 'min:1']]);

        [$updated, $accountId] = DB::transaction(function () use ($user, $obligation, $input) {
            $current = FinancialObligation::query()->ownedBy($user->id)->lockForUpdate()->findOrFail($obligation->id);
            $transaction = FinancialTransaction::query()
                ->whereIn('financial_account_id', FinancialAccount::query()->where('user_id', $user->id)->select('id'))
                ->lockForUpdate()->findOrFail($input['transaction_id']);

            $existing = $current->reconciliation()->first();
            if ($existing !== null && (int) $existing->financial_transaction_id === $transaction->id) {
                return [$current, $transaction->financial_account_id];
            }

            if ($existing !== null || $transaction->reconciliation()->exists()) {
                throw ValidationException::withMessages(['transaction_id' => 'A obrigação ou o débito já foi conciliado.']);
            }

            if ($current->amount_cents === null
                || $current->due_date === null
                || $transaction->status !== FinancialTransaction::POSTED
                || $current->amount_cents !== $transaction->amount_cents
                || $current->due_date->format('Y-m') !== $transaction->date->format('Y-m')) {
                throw ValidationException::withMessages(['transaction_id' => 'Use um débito efetivado com o mesmo valor e no mês do vencimento.']);
            }

            $current->reconciliation()->create(['financial_transaction_id' => $transaction->id]);

            return [$current, $transaction->financial_account_id];
        });

        return to_route('monthly.index', ['month' => $updated->due_date?->format('Y-m'), 'account_id' => $accountId]);
    }
}
