<?php

namespace App\Policies;

use App\Models\FinancialDocument;
use App\Models\User;

class FinancialDocumentPolicy
{
    public function view(User $user, FinancialDocument $document): bool
    {
        return $document->user_id === $user->id;
    }
}
