<?php

namespace App\Policies;

use App\Models\LegalDocument;
use App\Models\User;

class LegalDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return LegalDocument::isManager($user);
    }

    public function update(User $user, LegalDocument $document): bool
    {
        return LegalDocument::isManager($user);
    }

    public function preview(User $user, LegalDocument $document): bool
    {
        return LegalDocument::isManager($user);
    }
}
