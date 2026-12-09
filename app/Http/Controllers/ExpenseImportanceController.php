<?php

namespace App\Http\Controllers;

use App\Financial\ExpenseImportance;
use App\Models\FinancialCommitment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseImportanceController
{
    public function update(Request $request, FinancialCommitment $commitment): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && (int) $commitment->user_id === $user->id, 403);

        /** @var array{importance: string} $validated */
        $validated = $request->validate(['importance' => ['required', Rule::enum(ExpenseImportance::class)]], [
            'importance.required' => 'Selecione a importância da despesa.',
            'importance.enum' => 'Selecione uma importância válida.',
        ]);
        $commitment->importance = ExpenseImportance::from($validated['importance']);
        $commitment->save();

        return back();
    }
}
