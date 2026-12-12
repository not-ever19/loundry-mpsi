<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\UseRoleGuard;
use App\UserRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'guard' => UseRoleGuard::class,
        ]);

        $middleware->redirectUsersTo(function (Request $request): string {
            return match ($request->user()?->role) {
                UserRole::Admin => route('dashboard'),
                UserRole::Petugas => route('petugas.transactions.index'),
                UserRole::Pelanggan => route('portal.index'),
                default => route('home'),
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (TokenMismatchException $exception, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            if (! $request->user()) {
                return redirect()->route('login')
                    ->with('status', 'Sesi halaman telah diperbarui. Silakan masuk kembali.');
            }

            return back()->with('status', 'Sesi halaman telah diperbarui. Silakan ulangi aksi Anda.');
        });
    })->create();
