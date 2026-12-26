<?php

namespace App\Policies;

use App\Models\AlumniPrivacyCleanupBatch;
use App\Models\User;

class AlumniPrivacyCleanupPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isManager($user);
    }

    public function view(User $user, AlumniPrivacyCleanupBatch $batch): bool
    {
        return $this->isManager($user);
    }

    public function execute(User $user): bool
    {
        return $this->isManager($user);
    }

    public function processBatch(User $user, AlumniPrivacyCleanupBatch $batch): bool
    {
        return $this->isManager($user);
    }

    private function isManager(User $user): bool
    {
        return in_array((string) $user->role, AlumniPrivacyCleanupBatch::MANAGER_ROLES, true);
    }
}
