<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FinancialObligation extends Model
{
    protected $fillable = ['competence', 'amount_cents', 'due_date'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'competence' => 'immutable_date',
            'amount_cents' => 'integer',
            'due_date' => 'immutable_date',
        ];
    }

    /** @return BelongsTo<FinancialCommitment, $this> */
    public function commitment(): BelongsTo
    {
        return $this->belongsTo(FinancialCommitment::class, 'financial_commitment_id');
    }

    /** @return HasMany<FinancialDocument, $this> */
    public function documents(): HasMany
    {
        return $this->hasMany(FinancialDocument::class);
    }

    /** @return HasOne<FinancialReconciliation, $this> */
    public function reconciliation(): HasOne
    {
        return $this->hasOne(FinancialReconciliation::class);
    }

    /** @param Builder<FinancialObligation> $query
     * @return Builder<FinancialObligation>
     */
    public function scopeOwnedBy(Builder $query, int $ownerId): Builder
    {
        return $query->whereHas('commitment', fn (Builder $commitment) => $commitment->where('user_id', $ownerId));
    }
}
