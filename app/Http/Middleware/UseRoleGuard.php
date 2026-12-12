<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UseRoleGuard
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $guard): Response
    {
        if (Auth::guard($guard)->check() || ! Auth::guard('web')->check()) {
            Auth::shouldUse($guard);
        }

        return $next($request);
    }
}
