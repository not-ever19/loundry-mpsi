@extends('layouts.app')

@section('title', 'Akses Dibatasi — cuci.in')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6">
        <div class="card border shadow-sm text-center">
            <div class="card-body p-4 p-md-5">
                <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-shield-lock fs-2"></i>
                </div>
                <h1 class="h4 fw-bold text-dark mb-2">Akses Halaman Dibatasi (403)</h1>
                <p class="text-muted mb-3">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
                </p>

                @auth
                    <div class="p-3 rounded-3 bg-light border text-start small mb-4">
                        <div class="fw-semibold text-dark mb-1">
                            <i class="bi bi-info-circle text-primary me-1"></i> Sesi Aktif Saat Ini:
                        </div>
                        <div class="text-muted">
                            Anda sedang masuk sebagai <strong>{{ auth()->user()->name }}</strong>
                            (<span class="text-primary fw-semibold">{{ auth()->user()->role->label() }}</span>).
                            Jika Anda baru saja login dengan akun lain di tab sebelah, semua tab di browser ini otomatis mengikuti akun terakhir yang masuk.
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                <i class="bi bi-grid-1x2 me-1"></i> Ke Dashboard Admin
                            </a>
                        @elseif (auth()->user()->isPetugas())
                            <a href="{{ route('petugas.transactions.index') }}" class="btn btn-primary">
                                <i class="bi bi-clock-history me-1"></i> Ke Antrean Petugas
                            </a>
                        @else
                            <a href="{{ route('portal.index') }}" class="btn btn-primary">
                                <i class="bi bi-bag-check me-1"></i> Ke Pesanan Saya
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar & Ganti Akun
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Akun
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
