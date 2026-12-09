<?php

namespace Tests\Feature;

use App\Models\FinancialDocument;
use App\Models\FinancialObligation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\SyntheticPdf;
use Tests\TestCase;

class FinancialDocumentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_same_file_is_queued_once_per_user_and_other_users_cannot_access_it(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $document = $this->upload($owner, SyntheticPdf::bill());

        $this->post(route('documents.store'), [
            'document' => UploadedFile::fake()->createWithContent('segundo-nome.pdf', SyntheticPdf::bill()),
        ])->assertRedirectToRoute('documents.show', $document);

        $this->assertDatabaseCount('financial_documents', 1);
        $this->assertDatabaseCount('jobs', 1);
        $this->assertDatabaseHas('jobs', ['queue' => 'documents']);
        $this->assertCount(1, Storage::disk('local')->allFiles());

        $this->get(route('documents.download', $document))->assertDownload('documento-'.$document->id.'.pdf');
        $this->actingAs($other)->get(route('documents.index'))
            ->assertInertia(fn (Assert $page) => $page->has('documents.data', 0));
        $this->get(route('documents.show', $document))->assertForbidden();
        $this->get(route('documents.download', $document))->assertForbidden();
        $this->post(route('documents.review', $document))->assertForbidden();
        $this->post(route('documents.retry', $document))->assertForbidden();
    }

    public function test_a_reviewed_bill_updates_the_selected_obligation_and_preserves_preceding_evidence(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post(route('financial-obligations.store'), [
            'name' => 'Condomínio Exemplo',
            'competence' => '2026-04',
        ])->assertRedirectToRoute('dashboard');

        $obligation = FinancialObligation::query()->sole();
        $bill = $this->process($this->upload($owner, SyntheticPdf::bill()));
        $this->get(route('documents.show', $bill))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Documents/Show')
                ->where('document.extraction.fields.amount_cents.value', 38000)
                ->where('document.extraction.fields.amount_cents.source.page', 1)
                ->where('document.extraction.fields.amount_cents.source.line', 5)
                ->has('document.extraction.components', 2)
                ->where('obligations.0.amount_cents', null));

        $this->reviewBill($bill, $obligation, '380,00');
        $this->assertDatabaseHas('financial_obligations', [
            'id' => $obligation->id, 'amount_cents' => 38000, 'due_date' => '2026-05-10',
        ]);

        $corrected = $this->process($this->upload($owner, SyntheticPdf::bill(corrected: true)));
        $this->get(route('documents.show', $corrected))
            ->assertInertia(fn (Assert $page) => $page
                ->where('obligations.0.amount_cents', 38000)
                ->where('obligations.0.sources.0.id', $bill->id));
        $this->reviewBill($corrected, $obligation, '390,00');
        $this->post(route('documents.review', $corrected))->assertRedirectToRoute('documents.show', $corrected);

        $this->assertSame(39000, $obligation->refresh()->amount_cents);
        $this->assertSame(38000, $corrected->refresh()->review['before']['amount_cents']);
        $this->assertSame(38000, $bill->refresh()->review['after']['amount_cents']);
        $this->assertDatabaseCount('financial_obligations', 1);
    }

    public function test_bill_cannot_be_linked_to_another_users_obligation(): void
    {
        $owner = User::factory()->create();
        $this->actingAs(User::factory()->create())->post(route('financial-obligations.store'), [
            'name' => 'Condomínio Exemplo',
            'competence' => '2026-04',
        ])->assertRedirectToRoute('dashboard');
        $obligation = FinancialObligation::query()->sole();

        $bill = $this->process($this->upload($owner, SyntheticPdf::bill()));
        $this->post(route('documents.review', $bill), [
            'obligation_id' => $obligation->id, 'competence' => '2026-04',
            'due_date' => '2026-05-10', 'amount' => '380,00',
        ])->assertSessionHasErrors('obligation_id');

        $this->assertNull($obligation->refresh()->amount_cents);
        $this->assertSame(FinancialDocument::READY, $bill->refresh()->status);
    }

    public function test_statement_preserves_cover_and_scheduled_status_and_unknown_layout_offers_manual_flow(): void
    {
        $owner = User::factory()->create();
        $statement = $this->process($this->upload($owner, SyntheticPdf::statement()));
        $this->get(route('documents.show', $statement))
            ->assertInertia(fn (Assert $page) => $page
                ->where('document.extraction.fields.coverage_end.value', '2026-05-15')
                ->where('document.extraction.movements.0.status', 'posted')
                ->where('document.extraction.movements.1.status', 'scheduled')
                ->where('document.extraction.unreadable_rows', 1));

        $this->post(route('documents.review', $statement))->assertRedirectToRoute('documents.show', $statement);
        $this->assertSame(FinancialDocument::REVIEWED, $statement->refresh()->status);

        $unsupported = $this->process($this->upload($owner, SyntheticPdf::fromLines(['DOCUMENTO SEM LAYOUT'])));
        $this->assertSame(FinancialDocument::UNSUPPORTED, $unsupported->status);
        $this->assertNull($unsupported->extraction);
        $this->assertDatabaseCount('financial_obligations', 0);
    }

    private function upload(User $user, string $pdf): FinancialDocument
    {
        $response = $this->actingAs($user)->post(route('documents.store'), [
            'document' => UploadedFile::fake()->createWithContent('amostra.pdf', $pdf),
        ]);
        $document = FinancialDocument::query()->where('user_id', $user->id)->where('sha256', hash('sha256', $pdf))->firstOrFail();
        $response->assertRedirectToRoute('documents.show', $document);

        return $document;
    }

    private function process(FinancialDocument $document): FinancialDocument
    {
        $this->artisan('queue:work', [
            'connection' => 'database',
            '--queue' => 'documents',
            '--once' => true,
            '--sleep' => 0,
        ])->assertSuccessful();

        return $document->refresh();
    }

    private function reviewBill(FinancialDocument $bill, FinancialObligation $obligation, string $amount): void
    {
        $this->post(route('documents.review', $bill), [
            'obligation_id' => $obligation->id,
            'competence' => '2026-04',
            'due_date' => '2026-05-10',
            'amount' => $amount,
        ])->assertRedirectToRoute('documents.show', $bill);
    }
}
