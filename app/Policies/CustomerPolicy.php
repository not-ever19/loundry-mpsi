<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function view(User $user, Customer $customer): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        return $user->isPelanggan() && $user->id === $customer->user_id;
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }
}
