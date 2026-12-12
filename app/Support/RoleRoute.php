<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

class RoleRoute
{
    public static function prefix(): string
    {
        if (request()->routeIs('admin.*') || request()->is('admin/*') || request()->routeIs('dashboard', 'users.*', 'services.*', 'reports.*')) {
            return 'admin.';
        }

        if (request()->routeIs('petugas.*') || request()->is('petugas/*')) {
            return 'petugas.';
        }

        return '';
    }

    public static function url(string $name, mixed $parameters = []): string
    {
        $prefix = self::prefix();

        if ($prefix !== '' && Route::has($prefix.$name)) {
            return route($prefix.$name, $parameters);
        }

        return route($name, $parameters);
    }
}
