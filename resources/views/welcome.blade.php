@extends('layouts.app')

@section('title', 'cuci.in — Solusi Cerdas Manajemen Laundry')

@section('content')
<div class="row align-items-center g-5 py-4 py-lg-5">
    <div class="col-lg-7">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white border shadow-sm mb-3 text-primary small fw-semibold">
            <span class="d-inline-block rounded-circle bg-primary" style="width: 8px; height: 8px;"></span>
            Aplikasi Manajemen Laundry Modern
        </div>
        <h1 class="display-4 fw-bold text-dark mb-3" style="letter-spacing: -1px;">
            Cucian bersih, operasional rapi bersama <span class="text-primary">cuci.in</span>.
        </h1>
        <p class="lead text-muted mb-4" style="font-size: 1.15rem; line-height: 1.6;">
            Kelola transaksi kasir, kalkulasi otomatis tarif kiloan, perbarui 5 tahapan cucian, dan berikan kemudahan lacak status secara langsung untuk pelanggan Anda.
        </p>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('status.check') }}" class="btn btn-primary btn-lg px-4 shadow-sm">
                <i class="bi bi-search me-2"></i> Lacak Status Cucian
            </a>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Petugas
                </a>
            @else
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="bi bi-speedometer2 me-2"></i> Buka Dashboard
                    </a>
                @elseif (auth()->user()->isPetugas())
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="bi bi-receipt me-2"></i> Buka Kasir & Antrean
                    </a>
                @else
                    <a href="{{ route('portal.index') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="bi bi-bag-check me-2"></i> Pesanan Saya
                    </a>
                @endif
            @endguest
        </div>

        <div class="row g-3 mt-4 pt-2">
            <div class="col-sm-4">
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="bi bi-check2-circle text-primary fs-5"></i>
                    <span class="small fw-medium">Hitung Biaya Otomatis</span>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="bi bi-check2-circle text-primary fs-5"></i>
                    <span class="small fw-medium">Lacak 5 Alur Status</span>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="bi bi-check2-circle text-primary fs-5"></i>
                    <span class="small fw-medium">Rekap Pendapatan</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-lift border-0 shadow-sm p-2">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 class="h5 fw-bold mb-0 text-dark">Alur Layanan Cepat</h2>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 small">
                        5 Tahapan
                    </span>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light">
                        <div class="badge-status-diterima rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">1</div>
                        <div>
                            <div class="fw-semibold small text-dark">Diterima & Ditimbang</div>
                            <div class="text-muted" style="font-size: 0.775rem;">Kasir mencatat data dan berat cucian</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light">
                        <div class="badge-status-cuci rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">2</div>
                        <div>
                            <div class="fw-semibold small text-dark">Proses Cuci</div>
                            <div class="text-muted" style="font-size: 0.775rem;">Pencucian higienis dengan deterjen ramah serat</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light">
                        <div class="badge-status-kering rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">3</div>
                        <div>
                            <div class="fw-semibold small text-dark">Proses Kering & Setrika</div>
                            <div class="text-muted" style="font-size: 0.775rem;">Pengeringan mesin dan perapian pakaian</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light">
                        <div class="badge-status-siap rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">4</div>
                        <div>
                            <div class="fw-semibold small text-dark">Siap Diambil</div>
                            <div class="text-muted" style="font-size: 0.775rem;">Pakaian wangi tersusun rapi di rak siap ambil</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light">
                        <div class="badge-status-selesai rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">5</div>
                        <div>
                            <div class="fw-semibold small text-dark">Selesai</div>
                            <div class="text-muted" style="font-size: 0.775rem;">Diserahkan kepada pelanggan dan transaksi selesai</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
