<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransactionSource extends Model
{
    public $timestamps = false;

    protected $fillable = ['financial_document_id', 'page', 'line'];

    /** @return BelongsTo<FinancialDocument, $this> */
    public function document(): BelongsTo
    {
        return $this->belongsTo(FinancialDocument::class, 'financial_document_id');
    }
}
