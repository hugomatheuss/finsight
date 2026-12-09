<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialStatementImport extends Model
{
    protected $fillable = [
        'financial_document_id', 'financial_account_id', 'coverage_start', 'coverage_end', 'unresolved_rows',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'coverage_start' => 'immutable_date',
            'coverage_end' => 'immutable_date',
            'unresolved_rows' => 'array',
        ];
    }

    /** @return BelongsTo<FinancialAccount, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_id');
    }
}
