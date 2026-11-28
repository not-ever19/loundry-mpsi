@extends('layouts.app')

@section('title', 'Masuk — cuci.in')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-lift border shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-logo-box mx-auto mb-3" style="width: 44px; height: 44px;">
                        <svg width="24" height="24" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 4C16 4 7 14 7 19.5C7 24.47 11.03 28.5 16 28.5C20.97 28.5 25 24.47 25 19.5C25 14 16 4 16 4Z" fill="white" fill-opacity="0.3"/>
                            <path d="M16 8C16 8 10 15 10 19C10 22.31 12.69 25 16 25C19.31 25 22 22.31 22 19C22 15 16 8 16 8Z" fill="white"/>
                            <circle cx="16" cy="19" r="3" fill="#0062FF"/>
                        </svg>
                    </div>
                    <h1 class="h4 fw-bold text-dark mb-1">Masuk ke <span class="text-primary">cuci.in</span></h1>
                    <p class="text-muted small">Pintu masuk sistem operasional laundry Anda.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-dark">Alamat Email</label>
                        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="username" autofocus required placeholder="nama@email.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-dark">Kata Sandi</label>
                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                        <label class="form-check-label text-muted small" for="remember">Ingat sesi saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fs-6 shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="p-3 rounded-3 bg-light border mt-4">
                    <div class="small fw-semibold text-muted mb-1">Akun Percobaan (Demo):</div>
                    <div class="small text-muted" style="font-size: 0.8rem;">
                        Admin: <code>admin@laundry.test</code><br>
                        Petugas: <code>petugas@laundry.test</code><br>
                        Kata sandi: <code>password</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
