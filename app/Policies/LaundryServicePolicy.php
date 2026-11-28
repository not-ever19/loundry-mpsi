<?php

namespace App\Policies;

use App\Models\LaundryService;
use App\Models\User;

class LaundryServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, LaundryService $service): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, LaundryService $service): bool
    {
        return $user->isAdmin();
    }
}
