@extends('layouts.app')

@section('title', 'Transaksi â€” cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">
            @if (auth()->user()->isPetugas())
                Antrean Cucian & Operasional Kasir
            @else
                Riwayat Transaksi Cucian
            @endif
        </h1>
        <p class="text-muted mb-0">
            @if (auth()->user()->isPetugas())
                Perbarui tahapan cucian (Cuci, Kering, Siap Diambil) dan kelola pesanan kasir.
            @else
                Audit dan telusuri data seluruh transaksi cucian pelanggan.
            @endif
        </p>
    </div>
    @if (auth()->user()->isPetugas())
        <a href="{{ \App\Support\RoleRoute::url('transactions.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm px-3 py-2">
            <i class="bi bi-calculator"></i>
            <span>Buka Kasir Baru</span>
        </a>
    @else
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-bar-chart"></i>
            <span>Laporan Keuangan</span>
        </a>
    @endif
</div>

<div class="card border shadow-sm">
    <div class="card-body p-4">
        <!-- Tab Filter Cepat Status untuk Petugas -->
        <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
            <span class="small fw-bold text-muted me-1"><i class="bi bi-funnel me-1"></i> Status:</span>
            <a href="{{ \App\Support\RoleRoute::url('transactions.index', array_merge(request()->except('status'), ['status' => ''])) }}" class="btn btn-sm {{ empty($filters['status']) ? 'btn-primary' : 'btn-outline-secondary bg-white' }} rounded-pill px-3 py-1 fw-semibold">
                Semua Antrean
            </a>
            @foreach ($statuses as $val => $lbl)
                <a href="{{ \App\Support\RoleRoute::url('transactions.index', array_merge(request()->except('status'), ['status' => $val])) }}" class="btn btn-sm {{ ($filters['status'] ?? '') === $val ? 'btn-primary' : 'btn-outline-secondary bg-white' }} rounded-pill px-3 py-1 fw-semibold">
                    {{ $lbl }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ \App\Support\RoleRoute::url('transactions.index') }}" class="row g-2 mb-4 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control border-start-0 ps-0" placeholder="No. nota atau nama pelanggan..." value="{{ $filters['search'] ?? '' }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status tahapan</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}" aria-label="Tanggal mulai">
            </div>
            <div class="col-md-2">
                <input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}" aria-label="Tanggal akhir">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i> Cari
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-muted small text-uppercase">No. Nota</th>
                        <th class="text-muted small text-uppercase">Pelanggan</th>
                        <th class="text-muted small text-uppercase">Waktu Masuk</th>
                        <th class="text-muted small text-uppercase">Layanan</th>
                        <th class="text-end text-muted small text-uppercase">Total Biaya</th>
                        <th class="text-muted small text-uppercase">Status & Alur</th>
                        <th class="text-end text-muted small text-uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @php
                            $next = $transaction->status->next();
                            $nextBtnClass = match($next?->value) {
                                'proses_cuci' => 'btn-outline-primary',
                                'proses_kering' => 'btn-outline-warning text-dark',
                                'siap_diambil' => 'btn-outline-info text-dark',
                                'selesai' => 'btn-outline-success',
                                default => 'btn-outline-primary',
                            };
                            $nextIcon = match($next?->value) {
                                'proses_cuci' => 'bi-water',
                                'proses_kering' => 'bi-fire',
                                'siap_diambil' => 'bi-bag-check',
                                'selesai' => 'bi-check2-circle',
                                default => 'bi-arrow-right',
                            };
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ \App\Support\RoleRoute::url('transactions.show', $transaction) }}" class="text-decoration-none fw-bold text-primary font-monospace">
                                    {{ $transaction->invoice_number }}
                                </a>
                            </td>
                            <td class="fw-medium text-dark">{{ $transaction->customer->name }}</td>
                            <td class="text-muted small">{{ $transaction->entered_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $transaction->service->name }} ({{ $transaction->weight_kg }} kg)</span>
                            </td>
                            <td class="text-end fw-bold text-dark">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <div>@include('transactions._status_badge', ['status' => $transaction->status])</div>
                                    @if ($next)
                                        <form method="POST" action="{{ \App\Support\RoleRoute::url('transactions.status.update', $transaction) }}" onsubmit="return confirm('Perbarui status menjadi {{ $next->label() }}?')">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $next->value }}">
                                            <button type="submit" class="btn {{ $nextBtnClass }} btn-sm py-0 px-2 fw-semibold text-nowrap" style="font-size: 0.725rem;" title="Maju ke tahap selanjutnya">
                                                <i class="bi {{ $nextIcon }} me-1"></i> Maju: {{ $next->label() }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ \App\Support\RoleRoute::url('transactions.show', $transaction) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ \App\Support\RoleRoute::url('transactions.note', $transaction) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-receipt"></i> Nota
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-search fs-2 d-block text-secondary mb-2"></i>
                                Tidak ada transaksi yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
</div>
@endsection
