<?php

namespace App\Models;

use App\Financial\ExpenseImportance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialCommitment extends Model
{
    protected $fillable = ['name', 'direction'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['importance' => ExpenseImportance::class];
    }

    /** @return HasMany<FinancialObligation, $this> */
    public function obligations(): HasMany
    {
        return $this->hasMany(FinancialObligation::class);
    }
}
