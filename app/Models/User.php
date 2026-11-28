<?php

namespace App\Models;

use App\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role->isAdmin();
    }

    public function isPetugas(): bool
    {
        return $this->role->isPetugas();
    }

    public function isPelanggan(): bool
    {
        return $this->role->isPelanggan();
    }

    /**
     * Get the customer profile owned by this user, if any.
     */
    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    /**
     * Get the transactions created by this user.
     */
    public function createdTransactions(): HasMany
    {
        return $this->hasMany(LaundryTransaction::class, 'created_by');
    }

    /**
     * Get the status changes made by this user.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class, 'changed_by');
    }

    /**
     * @param  list<UserRole>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function canAccessTransaction(LaundryTransaction $transaction): bool
    {
        if ($this->isAdmin() || $this->isPetugas()) {
            return true;
        }

        return $this->isPelanggan()
            && $this->customer()->whereKey($transaction->customer_id)->exists();
    }
}
