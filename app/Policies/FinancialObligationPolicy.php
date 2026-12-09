<?php

namespace App\Policies;

use App\Models\FinancialObligation;
use App\Models\User;

class FinancialObligationPolicy
{
    public function update(User $user, FinancialObligation $obligation): bool
    {
        return $obligation->commitment()->where('user_id', $user->getKey())->exists();
    }
}
