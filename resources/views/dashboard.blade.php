@extends('layouts.app')

@section('title', 'Dashboard â€” cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Ringkasan Operasional Pemilik</h1>
        <p class="text-muted mb-0">Pantau performa pendapatan, statistik keuangan, dan antrean cucian laundry.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-bar-chart"></i>
            <span>Laporan Keuangan</span>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-lift border shadow-sm h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-medium">Total Pesanan</span>
                    <div class="rounded-3 p-2 bg-light text-primary">
                        <i class="bi bi-receipt fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $totalOrders }}</div>
                <div class="small text-muted mt-1">Keseluruhan nota</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-lift border shadow-sm h-100" style="border-left: 4px solid var(--primary-blue) !important;">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-medium">Pesanan Aktif</span>
                    <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                        <i class="bi bi-arrow-repeat fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-primary">{{ $activeOrders }}</div>
                <div class="small text-muted mt-1">Sedang dikerjakan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-lift border shadow-sm h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-medium">Total Pendapatan</span>
                    <div class="rounded-3 p-2 bg-success-subtle text-success">
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>
                </div>
                <div class="fs-4 fw-bold text-dark">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">Akumulasi transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-lift border shadow-sm h-100">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-medium">Pendapatan Hari Ini</span>
                    <div class="rounded-3 p-2 bg-info-subtle text-info">
                        <i class="bi bi-calendar2-check fs-5"></i>
                    </div>
                </div>
                <div class="fs-4 fw-bold text-dark">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">Transaksi hari ini</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold text-dark mb-0">Pesanan Terbaru</h2>
                    <a href="{{ \App\Support\RoleRoute::url('transactions.index') }}" class="small text-primary fw-semibold text-decoration-none">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-muted small text-uppercase">No. Nota</th>
                                <th class="text-muted small text-uppercase">Pelanggan</th>
                                <th class="text-muted small text-uppercase">Layanan</th>
                                <th class="text-end text-muted small text-uppercase">Total</th>
                                <th class="text-muted small text-uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td>
                                        <a href="{{ \App\Support\RoleRoute::url('transactions.show', $transaction) }}" class="text-decoration-none fw-semibold text-primary font-monospace">
                                            {{ $transaction->invoice_number }}
                                        </a>
                                    </td>
                                    <td class="fw-medium text-dark">{{ $transaction->customer->name }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $transaction->service->name }}</span>
                                    </td>
                                    <td class="text-end fw-bold text-dark">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                                    <td>@include('transactions._status_badge', ['status' => $transaction->status])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block text-secondary mb-2"></i>
                                        Belum ada transaksi saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold text-dark mb-3">Antrean per Status</h2>
                <div class="d-flex flex-column gap-2">
                    @foreach (\App\TransactionStatus::sequence() as $status)
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light">
                            <span class="small fw-medium text-dark">
                                @include('transactions._status_badge', ['status' => $status])
                            </span>
                            <span class="badge bg-white text-dark border fw-bold px-2 py-1">
                                {{ $statusCounts[$status->value] ?? 0 }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <hr class="my-4 text-muted">

                <h3 class="h6 fw-bold text-dark mb-2">Pintasan Cepat</h3>
                <div class="d-grid gap-2">
                    <a href="{{ \App\Support\RoleRoute::url('transactions.index') }}" class="btn btn-outline-primary btn-sm text-start">
                        <i class="bi bi-search me-1"></i> Riwayat & Pencarian Nota
                    </a>
                    <a href="{{ \App\Support\RoleRoute::url('customers.index') }}" class="btn btn-outline-secondary btn-sm text-start">
                        <i class="bi bi-people me-1"></i> Data Pelanggan
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary btn-sm text-start">
                            <i class="bi bi-tag me-1"></i> Layanan & Tarif
                        </a>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm text-start">
                            <i class="bi bi-bar-chart me-1"></i> Laporan Pendapatan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
