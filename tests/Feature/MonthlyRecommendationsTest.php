<?php

namespace Tests\Feature;

use App\Financial\ExpenseImportance;
use App\Models\FinancialObligation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MonthlyRecommendationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_recommendations_use_the_owners_month_and_declared_priorities(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $optional = $this->createExpense($owner, 'Despesa opcional', '2026-05', '25,90');
        $this->setImportance($optional, ExpenseImportance::Optional);
        $essential = $this->createExpense($owner, 'Despesa essencial', '2026-05', '900,00');
        $this->setImportance($essential, ExpenseImportance::Essential);
        $zero = $this->createExpense($owner, 'Gratuita', '2026-05', '0');
        $this->setImportance($zero, ExpenseImportance::Flexible);
        $otherMonth = $this->createExpense($owner, 'Mês diferente', '2026-04', '95,00');
        $this->setImportance($otherMonth, ExpenseImportance::Optional);
        $this->createExpense($owner, 'Valor a confirmar', '2026-05', null, '2026-05-18');
        $foreign = $this->createExpense($other, 'Outro titular', '2026-05', '50,00');
        $this->setImportance($foreign, ExpenseImportance::Optional);

        $this->actingAs($owner)->get(route('monthly.index', ['month' => '2026-05']))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Finance/MonthlyReport')
                ->has('recommendations', 4)
                ->where('recommendations.0.id', 'review_due_obligations')
                ->where('recommendations.0.unknown_values', 1)
                ->missing('recommendations.0.amount_cents')
                ->where('recommendations.1.id', 'review_cash_coverage')
                ->has('recommendations.1.periods', 0)
                ->where('recommendations.2.id', 'review_optional_expenses')
                ->where('recommendations.2.amount_cents', '2590')
                ->where('recommendations.2.count', 1)
                ->where('recommendations.3.id', 'classify_expense_importance')
                ->where('recommendations.3.count', 1));

        $this->get('/dashboard?month=2026-05&importance=optional')
            ->assertInertia(fn (Assert $page) => $page
                ->has('obligations.data', 1)
                ->where('obligations.data.0.id', $optional->id)
                ->where('obligations.data.0.importance', 'optional'));
    }

    public function test_expense_importance_defaults_to_unclassified_and_is_protected_by_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $expense = $this->createExpense($owner, 'Despesa sem classificação', '2026-05', '38,00');
        $importanceRoute = route('commitments.importance', $expense->commitment);

        $this->assertSame(ExpenseImportance::Unclassified, $expense->commitment->importance);
        $this->actingAs($other)->patch($importanceRoute, ['importance' => 'optional'])->assertForbidden();
        $this->actingAs($owner)->patch($importanceRoute, ['importance' => 'unknown'])->assertSessionHasErrors('importance');
        $this->setImportance($expense, ExpenseImportance::Flexible);

        $this->assertSame(ExpenseImportance::Flexible, $expense->commitment()->firstOrFail()->importance);
        $this->assertSame(3800, $expense->refresh()->amount_cents);
    }

    private function createExpense(User $owner, string $name, string $month, ?string $amount, ?string $dueDate = null): FinancialObligation
    {
        $this->actingAs($owner)->post(route('financial-obligations.store'), [
            'name' => $name, 'competence' => $month, 'amount' => $amount, 'due_date' => $dueDate,
        ])->assertRedirectToRoute('dashboard');

        return FinancialObligation::query()->ownedBy($owner->id)->latest('id')->firstOrFail();
    }

    private function setImportance(FinancialObligation $expense, ExpenseImportance $importance): void
    {
        $this->from(route('dashboard'))->patch(route('commitments.importance', $expense->commitment), [
            'importance' => $importance->value,
        ])->assertRedirectToRoute('dashboard');
    }
}
