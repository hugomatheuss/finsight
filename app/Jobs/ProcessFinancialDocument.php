<?php

namespace App\Jobs;

use App\Documents\DigitalPdfText;
use App\Documents\SyntheticDocumentParser;
use App\Models\FinancialDocument;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProcessFinancialDocument implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(public int $documentId, public int $ownerId)
    {
        $this->onConnection('database')->onQueue('documents')->beforeCommit();
    }

    public function handle(DigitalPdfText $text, SyntheticDocumentParser $parser): void
    {
        $document = FinancialDocument::query()->whereKey($this->documentId)
            ->where('user_id', $this->ownerId)->where('status', FinancialDocument::QUEUED)->first();

        if ($document === null) {
            return;
        }

        $pages = $text->pages(Storage::disk('local')->path($document->storage_path));
        $extraction = $pages === null ? null : $parser->parse($pages);

        DB::transaction(function () use ($extraction) {
            $current = FinancialDocument::query()->whereKey($this->documentId)
                ->where('user_id', $this->ownerId)->where('status', FinancialDocument::QUEUED)->lockForUpdate()->first();

            $current?->forceFill([
                'status' => $extraction === null ? FinancialDocument::UNSUPPORTED : FinancialDocument::READY,
                'kind' => $extraction['kind'] ?? null,
                'extraction' => $extraction,
            ])->save();
        });
    }

    public function failed(): void
    {
        FinancialDocument::query()->whereKey($this->documentId)->where('user_id', $this->ownerId)
            ->where('status', FinancialDocument::QUEUED)->update(['status' => FinancialDocument::FAILED]);
    }
}
