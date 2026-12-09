<?php

namespace App\Http\Controllers;

use App\Financial\ImportReviewedStatement;
use App\Models\FinancialAccount;
use App\Models\FinancialDocument;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class FinancialStatementImportController
{
    public function store(Request $request, FinancialDocument $document, ImportReviewedStatement $importer): RedirectResponse
    {
        Gate::authorize('view', $document);
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $input = $request->validate(
            ['account_id' => ['required', 'integer', 'min:1']],
            ['account_id.required' => 'Selecione uma conta corrente.'],
        );

        $importer->handle($user->id, $document, (int) $input['account_id']);

        return to_route('documents.show', $document);
    }

    public function storeAccount(Request $request, FinancialDocument $document, ImportReviewedStatement $importer): RedirectResponse
    {
        Gate::authorize('view', $document);
        abort_unless($document->kind === FinancialDocument::STATEMENT && $document->status === FinancialDocument::REVIEWED, 409);
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $input = $request->validate(
            ['name' => ['required', 'string', 'max:120']],
            ['name.required' => 'Informe o nome da conta corrente.'],
        );

        DB::transaction(function () use ($user, $input, $document, $importer) {
            $account = FinancialAccount::query()->firstOrCreate(['user_id' => $user->id, 'name' => $input['name']]);
            $importer->handle($user->id, $document, $account->id);
        });

        return to_route('documents.show', $document);
    }
}
