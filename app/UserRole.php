<?php

namespace App;

enum UserRole: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Pelanggan = 'pelanggan';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role): array => [$role->value => $role->label()])
            ->all();
    }

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin/Pemilik',
            self::Petugas => 'Petugas',
            self::Pelanggan => 'Pelanggan',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function isPetugas(): bool
    {
        return $this === self::Petugas;
    }

    public function isPelanggan(): bool
    {
        return $this === self::Pelanggan;
    }
}
