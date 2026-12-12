@extends('layouts.app')

@section('title', 'Cek Status Cucian â€” cuci.in')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-6 col-md-8">
        <div class="text-center mb-4">
            <div class="brand-logo-box mx-auto mb-3" style="width: 48px; height: 48px; border-radius: 14px;">
                <svg width="26" height="26" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 4C16 4 7 14 7 19.5C7 24.47 11.03 28.5 16 28.5C20.97 28.5 25 24.47 25 19.5C25 14 16 4 16 4Z" fill="white" fill-opacity="0.3"/>
                    <path d="M16 8C16 8 10 15 10 19C10 22.31 12.69 25 16 25C19.31 25 22 22.31 22 19C22 15 16 8 16 8Z" fill="white"/>
                    <circle cx="16" cy="19" r="3" fill="#0062FF"/>
                </svg>
            </div>
            <h1 class="h3 fw-bold text-dark mb-2">Lacak Cucian Anda</h1>
            <p class="text-muted">Pantau progres cucian Anda secara transparan dari penerimaan hingga siap diambil.</p>
        </div>

        <div class="card card-lift border shadow-sm">
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ \App\Support\RoleRoute::url('status.check.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="invoice_number" class="form-label fw-semibold text-dark">
                            <i class="bi bi-receipt text-primary me-1"></i> Nomor Nota
                        </label>
                        <div class="input-group">
                            <input id="invoice_number" name="invoice_number" type="text" class="form-control @error('invoice_number') is-invalid @enderror" value="{{ old('invoice_number') }}" placeholder="Contoh: INV-20261128-ABC123" required maxlength="50" style="font-family: monospace; font-size: 1rem;">
                        </div>
                        <div class="form-text text-muted">Dapat dilihat di bagian atas kertas nota fisik Anda.</div>
                        @error('invoice_number')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label fw-semibold text-dark">
                            <i class="bi bi-telephone text-primary me-1"></i> Nomor Telepon Terdaftar
                        </label>
                        <input id="phone" name="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required maxlength="20">
                        <div class="form-text text-muted">Nomor telepon yang dicatat oleh kasir saat menyerahkan cucian.</div>
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fs-6 shadow-sm">
                        <i class="bi bi-search me-2"></i> Lacak Status Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted small mb-0">
                        Sudah punya akun pelanggan? <a href="{{ route('portal.index') }}" class="text-primary text-decoration-none fw-semibold">Buka Pesanan Saya</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
