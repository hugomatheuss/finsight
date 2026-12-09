<?php

namespace Tests\Feature;

use App\Models\FinancialObligation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FinancialObligationTest extends TestCase
{
    use RefreshDatabase;

    public function test_partial_obligation_can_be_created_and_completed(): void
    {
        $owner = User::factory()->create(['email' => 'titular@example.test']);
        $this->actingAs($owner);

        $this->post(route('financial-obligations.store'), [
            'name' => 'Condomínio Exemplo',
            'competence' => '2026-04',
        ])->assertRedirectToRoute('dashboard');

        $obligation = FinancialObligation::query()->sole();
        $this->assertSame('expense', $obligation->commitment->direction);
        $this->assertSame($owner->id, $obligation->commitment->user_id);

        $this->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->has('obligations.data', 1)
                ->where('obligations.data.0.competence', '2026-04')
                ->where('obligations.data.0.amount_cents', null)
                ->where('obligations.data.0.due_date', null));

        $this->put(route('financial-obligations.update', $obligation), [
            'name' => 'Condomínio revisto',
            'competence' => '2026-04',
            'amount' => '380,10',
            'due_date' => '2026-05-10',
        ])->assertRedirectToRoute('dashboard');

        $this->assertDatabaseCount('financial_commitments', 1);
        $this->assertDatabaseCount('financial_obligations', 1);
        $this->assertDatabaseHas('financial_obligations', [
            'id' => $obligation->id,
            'amount_cents' => 38010,
            'due_date' => '2026-05-10',
        ]);
        $this->assertSame('Condomínio revisto', $obligation->commitment()->firstOrFail()->name);
    }

    public function test_obligations_are_isolated_by_user(): void
    {
        $owner = User::factory()->create(['email' => 'titular@example.test']);
        $other = User::factory()->create(['email' => 'outra-pessoa@example.test']);

        $this->actingAs($owner)->post(route('financial-obligations.store'), [
            'name' => 'Compromisso do titular',
            'competence' => '2026-04',
            'user_id' => $other->id,
        ])->assertRedirectToRoute('dashboard');

        $obligation = FinancialObligation::query()->sole();
        $this->assertSame($owner->id, $obligation->commitment->user_id);

        $this->actingAs($other)->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->has('obligations.data', 0));

        $this->put(route('financial-obligations.update', $obligation), [
            'name' => 'Alteração de outro usuário',
            'competence' => '2026-05',
        ])->assertForbidden();

        $this->assertSame('Compromisso do titular', $obligation->commitment()->firstOrFail()->name);
    }

    public function test_guest_cannot_access_the_manual_flow(): void
    {
        $this->get(route('dashboard'))->assertRedirectToRoute('login');
        $this->post(route('financial-obligations.store'))->assertRedirectToRoute('login');
    }

    public function test_unverified_user_cannot_access_the_manual_flow(): void
    {
        $this->actingAs(User::factory()->unverified()->create(['email' => 'titular@example.test']));

        $this->get(route('dashboard'))->assertRedirectToRoute('verification.notice');
        $this->post(route('financial-obligations.store'))->assertRedirectToRoute('verification.notice');
    }

    public function test_invalid_manual_entry_does_not_create_either_record(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'titular@example.test']))
            ->post(route('financial-obligations.store'), [
                'name' => 'Compromisso Exemplo',
                'competence' => '2026-13',
                'amount' => '12,345',
                'due_date' => '2026-02-30',
            ])->assertSessionHasErrors(['competence', 'amount', 'due_date']);

        $this->assertDatabaseCount('financial_commitments', 0);
        $this->assertDatabaseCount('financial_obligations', 0);
    }
}
