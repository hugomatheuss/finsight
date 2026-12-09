<?php

namespace App\Financial;

use App\Documents\SyntheticDocumentParser;
use App\Models\FinancialAccount;
use App\Models\FinancialDocument;
use App\Models\FinancialTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** @phpstan-import-type Extraction from SyntheticDocumentParser */
class ImportReviewedStatement
{
    public function handle(int $ownerId, FinancialDocument $document, int $accountId): void
    {
        DB::transaction(function () use ($ownerId, $document, $accountId) {
            $account = FinancialAccount::query()->where('user_id', $ownerId)->lockForUpdate()->find($accountId);
            if ($account === null) {
                throw ValidationException::withMessages(['account_id' => 'Selecione uma conta corrente sua.']);
            }

            $statement = FinancialDocument::query()->where('user_id', $ownerId)->lockForUpdate()->findOrFail($document->id);
            abort_unless($statement->kind === FinancialDocument::STATEMENT && $statement->status === FinancialDocument::REVIEWED, 409);

            $existing = $statement->statementImport()->first();
            if ($existing !== null) {
                if ((int) $existing->financial_account_id !== $accountId) {
                    throw ValidationException::withMessages(['account_id' => 'Este extrato já foi registrado em outra conta.']);
                }

                return;
            }

            /** @var Extraction $extraction */
            $extraction = $statement->extraction;
            $unresolved = [];

            foreach ($extraction['movements'] as $movement) {
                $reference = trim($movement['reference']);
                $source = $movement['source'];
                if ($reference === '' || Str::length($reference) > 120) {
                    $unresolved[] = $source + ['reference' => $reference, 'reason' => 'Referência ausente ou longa demais.'];

                    continue;
                }

                $transaction = FinancialTransaction::query()->firstOrCreate([
                    'financial_account_id' => $account->id,
                    'status' => $movement['status'],
                    'reference' => $reference,
                ], [
                    'date' => $movement['date'],
                    'amount_cents' => $movement['amount_cents'],
                    'description' => $movement['description'],
                ]);

                if ($transaction->date->toDateString() !== $movement['date'] || $transaction->amount_cents !== $movement['amount_cents']) {
                    $unresolved[] = $source + ['reference' => $reference, 'reason' => 'A referência já consta com outra data ou valor.'];

                    continue;
                }

                $transaction->sources()->create(['financial_document_id' => $statement->id] + $source);
            }

            $statement->statementImport()->create([
                'financial_account_id' => $account->id,
                'coverage_start' => $extraction['fields']['coverage_start']['value'] ?? null,
                'coverage_end' => $extraction['fields']['coverage_end']['value'] ?? null,
                'unresolved_rows' => $unresolved,
            ]);
        });
    }
}
