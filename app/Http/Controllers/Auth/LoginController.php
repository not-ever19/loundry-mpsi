<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        Auth::guard('web')->logout();
        Auth::guard($user->role->value)->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect($this->redirectPathFor($user->role));
    }

    public function logout(Request $request): RedirectResponse
    {
        $guard = $request->input('guard');
        $guards = ['admin', 'petugas', 'pelanggan', 'web'];

        if (is_string($guard) && in_array($guard, $guards, true)) {
            Auth::guard($guard)->logout();
        } else {
            foreach ($guards as $activeGuard) {
                Auth::guard($activeGuard)->logout();
            }
        }

        $stillAuthenticated = collect($guards)->contains(
            fn (string $activeGuard): bool => Auth::guard($activeGuard)->check(),
        );

        if (! $stillAuthenticated) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }

    private function redirectPathFor(UserRole $role): string
    {
        return match ($role) {
            UserRole::Admin => route('dashboard'),
            UserRole::Petugas => route('petugas.transactions.index'),
            UserRole::Pelanggan => route('portal.index'),
        };
    }
}
