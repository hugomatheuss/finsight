<?php

namespace Tests\Feature;

use App\Documents\SyntheticDocumentParser;
use App\Models\FinancialAccount;
use App\Models\FinancialDocument;
use App\Models\FinancialObligation;
use App\Models\FinancialTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FinancialReconciliationTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmed_payment_changes_the_obligation_only_and_preserves_cash_and_competence(): void
    {
        $owner = User::factory()->create();
        $obligation = $this->obligation($owner);
        $statement = $this->statement($owner, [
            'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 380,00 | MOV-A | Condominio Exemplo',
        ]);
        $account = $this->register($owner, $statement);
        $transaction = FinancialTransaction::query()->sole();

        $this->get($this->report($account))->assertInertia(fn (Assert $page) => $page
            ->component('Finance/MonthlyReport')
            ->where('cash.outflow_cents', '38000')
            ->where('cash.coverage.status', 'partial')
            ->where('cash.coverage.periods.0', ['start' => '2026-05-01', 'end' => '2026-05-15'])
            ->where('due.pending_cents', '38000')
            ->where('due.obligations.data.0.candidates.0.reference', 'MOV-A')
            ->where('due.obligations.data.0.candidates.0.description_matches', true)
            ->where('due.obligations.data.0.payment', null));

        for ($index = 0; $index < 2; $index++) {
            $this->post(route('obligations.reconcile', $obligation), ['transaction_id' => $transaction->id])
                ->assertRedirect($this->report($account));
        }

        $this->assertDatabaseCount('financial_reconciliations', 1);
        $this->get($this->report($account))->assertInertia(fn (Assert $page) => $page
            ->where('cash.outflow_cents', '38000')
            ->where('due.amount_cents', '38000')
            ->where('due.pending_cents', '0')
            ->where('due.obligations.data.0.payment.reference', 'MOV-A')
            ->has('due.obligations.data.0.candidates', 0));
        $this->get($this->report($account, '2026-04'))->assertInertia(fn (Assert $page) => $page
            ->where('competence.amount_cents', '38000')
            ->where('cash.coverage.status', 'unknown')
            ->where('cash.outflow_cents', '0'));

        $this->put(route('financial-obligations.update', $obligation), [
            'name' => 'Condomínio Exemplo', 'competence' => '2026-04', 'amount' => '390', 'due_date' => '2026-05-10',
        ])->assertSessionHasErrors('amount');
        $this->assertSame(38000, $obligation->refresh()->amount_cents);
    }

    public function test_two_equal_debits_are_kept_distinct_and_remain_for_manual_review(): void
    {
        $owner = User::factory()->create();
        $this->obligation($owner);
        $account = $this->register($owner, $this->statement($owner, [
            'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 380,00 | MOV-A | Debito generico',
            'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 380,00 | MOV-B | Debito generico',
        ]));

        $this->get($this->report($account))->assertInertia(fn (Assert $page) => $page
            ->where('cash.outflow_cents', '76000')
            ->where('due.pending_cents', '38000')
            ->where('due.obligations.data.0.payment', null)
            ->has('due.obligations.data.0.candidates', 2)
            ->where('due.obligations.data.0.candidates.0.description_matches', false));
        $this->assertDatabaseCount('financial_reconciliations', 0);
    }

    public function test_overlapping_statements_share_the_same_debit_and_keep_conflicts_in_review(): void
    {
        $owner = User::factory()->create();
        $sameMovement = 'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 380,00 | MOV-A | Condominio Exemplo';
        $account = $this->register($owner, $this->statement($owner, [$sameMovement]));
        $overlap = $this->statement($owner, [
            $sameMovement,
            'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 390,00 | MOV-A | Condominio Exemplo',
        ], '2026-05-05 | 2026-05-31');

        for ($index = 0; $index < 2; $index++) {
            $this->post(route('documents.statement.store', $overlap), ['account_id' => $account->id])
                ->assertRedirectToRoute('documents.show', $overlap);
        }

        $this->assertDatabaseCount('financial_statement_imports', 2);
        $this->assertDatabaseCount('financial_transactions', 1);
        $this->assertDatabaseCount('financial_transaction_sources', 2);
        $this->get(route('documents.show', $overlap))->assertInertia(fn (Assert $page) => $page
            ->has('statement_import.unresolved_rows', 1)
            ->where('statement_import.unresolved_rows.0.reference', 'MOV-A'));
        $this->get($this->report($account))->assertInertia(fn (Assert $page) => $page
            ->where('cash.outflow_cents', '38000')
            ->where('cash.coverage.status', 'full')
            ->has('cash.transactions.data.0.sources', 2));
    }

    public function test_scheduled_debit_does_not_change_cash_or_offer_a_payment(): void
    {
        $owner = User::factory()->create();
        $obligation = $this->obligation($owner);
        $account = $this->register($owner, $this->statement($owner, [
            'LANCAMENTO: 2026-05-08 | DEBITO | AGENDADO | 380,00 | MOV-A | Condominio Exemplo',
        ]));
        $transaction = FinancialTransaction::query()->sole();

        $this->post(route('obligations.reconcile', $obligation), ['transaction_id' => $transaction->id])
            ->assertSessionHasErrors('transaction_id');
        $this->get($this->report($account))->assertInertia(fn (Assert $page) => $page
            ->where('cash.outflow_cents', '0')
            ->where('cash.transactions.data.0.status', 'scheduled')
            ->where('due.pending_cents', '38000')
            ->has('due.obligations.data.0.candidates', 0));
    }

    public function test_accounts_and_reconciliation_are_isolated_between_users(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $obligation = $this->obligation($owner);
        $statement = $this->statement($owner, [
            'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 380,00 | MOV-A | Condominio Exemplo',
        ]);
        $account = $this->register($owner, $statement);
        $transaction = FinancialTransaction::query()->sole();
        $foreignAccount = FinancialAccount::query()->create(['user_id' => $other->id, 'name' => 'Conta de outro titular']);

        $this->post(route('documents.statement.store', $statement), ['account_id' => $foreignAccount->id])
            ->assertSessionHasErrors('account_id');
        $this->actingAs($other)->get($this->report($account))->assertNotFound();
        $this->post(route('obligations.reconcile', $obligation), ['transaction_id' => $transaction->id])
            ->assertForbidden();
        $this->assertDatabaseCount('financial_reconciliations', 0);
    }

    private function obligation(User $owner): FinancialObligation
    {
        $this->actingAs($owner)->post(route('financial-obligations.store'), [
            'name' => 'Condomínio Exemplo', 'competence' => '2026-04', 'amount' => '380,00', 'due_date' => '2026-05-10',
        ])->assertRedirectToRoute('dashboard');

        return FinancialObligation::query()->ownedBy($owner->id)->sole();
    }

    /** @param list<string> $lines */
    private function statement(User $owner, array $lines, string $coverage = '2026-05-01 | 2026-05-15'): FinancialDocument
    {
        $text = implode("\n", array_merge(['EXTRATO CONTA FINSIGHT', 'COBERTURA: '.$coverage], $lines));
        $document = FinancialDocument::query()->create([
            'user_id' => $owner->id,
            'original_name' => 'extrato-sintetico.pdf',
            'storage_path' => 'extratos-sinteticos/'.hash('sha256', $text).'.pdf',
            'sha256' => hash('sha256', $text),
            'status' => FinancialDocument::REVIEWED,
        ]);
        $document->forceFill([
            'kind' => FinancialDocument::STATEMENT,
            'extraction' => new SyntheticDocumentParser()->parse([$text]),
            'reviewed_at' => now(),
        ])->save();

        return $document;
    }

    private function register(User $owner, FinancialDocument $statement): FinancialAccount
    {
        $this->actingAs($owner)->post(route('documents.statement.account', $statement), ['name' => 'Conta de exemplo'])
            ->assertRedirectToRoute('documents.show', $statement);

        return FinancialAccount::query()->where('user_id', $owner->id)->sole();
    }

    private function report(FinancialAccount $account, string $month = '2026-05'): string
    {
        return route('monthly.index', ['month' => $month, 'account_id' => $account->id]);
    }
}
