<?php

namespace App\Policies;

use App\Models\LaundryTransaction;
use App\Models\User;

class LaundryTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function viewReports(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }

    public function view(User $user, LaundryTransaction $transaction): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        return $user->isPelanggan()
            && $user->customer()->whereKey($transaction->customer_id)->exists();
    }

    public function updateStatus(User $user, LaundryTransaction $transaction): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }
}
