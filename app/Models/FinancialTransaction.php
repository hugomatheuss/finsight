<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FinancialTransaction extends Model
{
    public const POSTED = 'posted';

    public const SCHEDULED = 'scheduled';

    protected $fillable = ['financial_account_id', 'status', 'reference', 'date', 'amount_cents', 'description'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['date' => 'immutable_date', 'amount_cents' => 'integer'];
    }

    /** @return HasMany<FinancialTransactionSource, $this> */
    public function sources(): HasMany
    {
        return $this->hasMany(FinancialTransactionSource::class);
    }

    /** @return HasOne<FinancialReconciliation, $this> */
    public function reconciliation(): HasOne
    {
        return $this->hasOne(FinancialReconciliation::class);
    }
}
