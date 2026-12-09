<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewFinancialDocument;
use App\Jobs\ProcessFinancialDocument;
use App\Models\FinancialAccount;
use App\Models\FinancialDocument;
use App\Models\FinancialObligation;
use App\Models\User;
use App\Support\BrlAmount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FinancialDocumentController
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return Inertia::render('Documents/Index', [
            'documents' => FinancialDocument::query()->where('user_id', $user->id)->latest('id')
                ->simplePaginate(15, ['id', 'original_name', 'status', 'kind', 'created_at']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $request->validate(['document' => ['required', 'file', 'mimes:pdf', 'max:2048']], [
            'document.required' => 'Selecione um PDF para importar.',
            'document.mimes' => 'Selecione um arquivo PDF.',
            'document.max' => 'O PDF deve ter até 2 MB.',
        ]);

        $file = $request->file('document');
        abort_unless($file instanceof UploadedFile, 422);
        $path = $file->getRealPath();
        $hash = $path === false ? false : hash_file('sha256', $path);
        abort_if($hash === false, 422, 'Não foi possível ler o PDF.');

        $disk = Storage::disk('local');
        $stored = $disk->putFileAs('financial-documents/'.$user->id, $file, Str::uuid().'.pdf');
        abort_if($stored === false, 503, 'Não foi possível armazenar o PDF.');

        try {
            $document = DB::transaction(function () use ($user, $file, $hash, $stored) {
                $document = FinancialDocument::query()->firstOrCreate([
                    'user_id' => $user->id,
                    'sha256' => $hash,
                ], [
                    'original_name' => Str::limit($file->getClientOriginalName(), 240, ''),
                    'storage_path' => $stored,
                    'status' => FinancialDocument::QUEUED,
                ]);

                if ($document->wasRecentlyCreated) {
                    Bus::dispatch(new ProcessFinancialDocument($document->id, $user->id));
                }

                return $document;
            });
        } catch (Throwable $exception) {
            $disk->delete($stored);
            throw $exception;
        }

        if (! $document->wasRecentlyCreated) {
            $disk->delete($stored);
        }

        return to_route('documents.show', $document);
    }

    public function show(FinancialDocument $document): Response
    {
        Gate::authorize('view', $document);

        $obligations = $document->kind === FinancialDocument::BILL && $document->status === FinancialDocument::READY
            ? FinancialObligation::query()->ownedBy($document->user_id)->whereDoesntHave('reconciliation')
                ->with(['commitment', 'documents' => fn ($query) => $query->where('user_id', $document->user_id)])
                ->latest('id')->get()->map(
                    fn (FinancialObligation $obligation) => [
                        'id' => $obligation->id,
                        'name' => $obligation->commitment->name,
                        'competence' => $obligation->competence->format('Y-m'),
                        'amount_cents' => $obligation->amount_cents,
                        'due_date' => $obligation->due_date?->toDateString(),
                        'sources' => $obligation->documents->map->only(['id', 'original_name'])->values(),
                    ]
                )
            : [];

        $reviewedStatement = $document->kind === FinancialDocument::STATEMENT && $document->status === FinancialDocument::REVIEWED;
        $registeredStatement = $reviewedStatement ? $document->statementImport()->with('account')->first() : null;

        return Inertia::render('Documents/Show', [
            'document' => $document->only(['id', 'original_name', 'status', 'kind', 'extraction', 'review', 'reviewed_at', 'financial_obligation_id']),
            'obligations' => $obligations,
            'statement_accounts' => $reviewedStatement && $registeredStatement === null
                ? FinancialAccount::query()->where('user_id', $document->user_id)->orderBy('name')->get(['id', 'name'])
                : [],
            'statement_import' => $registeredStatement === null ? null : [
                'account_id' => $registeredStatement->financial_account_id,
                'account_name' => $registeredStatement->account->name,
                'unresolved_rows' => $registeredStatement->unresolved_rows,
            ],
        ]);
    }

    public function download(FinancialDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->storage_path), 404);

        return $disk->download($document->storage_path, 'documento-'.$document->id.'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function review(ReviewFinancialDocument $request, FinancialDocument $document): RedirectResponse
    {
        DB::transaction(function () use ($request, $document) {
            $current = FinancialDocument::query()->lockForUpdate()->findOrFail($document->id);
            if ($current->status === FinancialDocument::REVIEWED) {
                return;
            }
            abort_unless($current->status === FinancialDocument::READY, 409);

            if ($current->kind === FinancialDocument::BILL) {
                /** @var array{obligation_id: int|numeric-string, competence: string, due_date: string, amount: string} $input */
                $input = $request->validated();
                $obligation = FinancialObligation::query()->ownedBy($current->user_id)->lockForUpdate()->find($input['obligation_id']);
                if ($obligation === null) {
                    throw ValidationException::withMessages(['obligation_id' => 'Selecione uma obrigação da sua conta.']);
                }
                if ($obligation->reconciliation()->exists()) {
                    throw ValidationException::withMessages(['obligation_id' => 'Esta obrigação já foi conciliada.']);
                }
                $before = [
                    'competence' => $obligation->competence->toDateString(),
                    'due_date' => $obligation->due_date?->toDateString(),
                    'amount_cents' => $obligation->amount_cents,
                ];
                $after = [
                    'competence' => $input['competence'].'-01',
                    'due_date' => $input['due_date'],
                    'amount_cents' => BrlAmount::cents($input['amount']),
                ];
                $obligation->update($after);
                $current->financial_obligation_id = $obligation->id;
                $current->review = ['before' => $before, 'after' => $after];
            } else {
                $current->review = ['accepted_extraction' => true];
            }

            $current->status = FinancialDocument::REVIEWED;
            $current->reviewed_at = now();
            $current->save();
        });

        return to_route('documents.show', $document);
    }

    public function retry(FinancialDocument $document): RedirectResponse
    {
        Gate::authorize('view', $document);

        DB::transaction(function () use ($document) {
            $current = FinancialDocument::query()->lockForUpdate()->findOrFail($document->id);
            if ($current->status === FinancialDocument::FAILED) {
                $current->update(['status' => FinancialDocument::QUEUED]);
                Bus::dispatch(new ProcessFinancialDocument($current->id, $current->user_id));
            }
        });

        return to_route('documents.show', $document);
    }
}
