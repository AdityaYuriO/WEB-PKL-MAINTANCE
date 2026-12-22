<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isManager($user);
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $this->isManager($user);
    }

    public function create(User $user): bool
    {
        return $this->isManager($user);
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $this->isManager($user);
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $this->isManager($user);
    }

    public function toggleStatus(User $user, Announcement $announcement): bool
    {
        return $this->isManager($user);
    }

    public function viewMedia(User $user, Announcement $announcement): bool
    {
        if ($this->isManager($user)) {
            return true;
        }

        return $announcement->isCurrentlyLive()
            && $announcement->targetsRole((string) $user->role);
    }

    public function dismiss(User $user, Announcement $announcement): bool
    {
        return $announcement->isCurrentlyLive()
            && $announcement->targetsRole((string) $user->role);
    }

    private function isManager(User $user): bool
    {
        return in_array((string) $user->role, Announcement::MANAGER_ROLES, true);
    }
}
