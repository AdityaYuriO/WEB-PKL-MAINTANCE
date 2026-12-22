<?php

namespace App\Policies;

use App\Models\StudentRegistrationLink;
use App\Models\User;

class StudentRegistrationLinkPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isHubin($user);
    }

    public function view(User $user, StudentRegistrationLink $link): bool
    {
        return $this->isHubin($user);
    }

    public function create(User $user): bool
    {
        return $this->isHubin($user);
    }

    public function update(User $user, StudentRegistrationLink $link): bool
    {
        return $this->isHubin($user);
    }

    public function delete(User $user, StudentRegistrationLink $link): bool
    {
        return $this->isHubin($user);
    }

    private function isHubin(User $user): bool
    {
        return strtolower(trim((string) $user->role)) === 'hubin';
    }
}
