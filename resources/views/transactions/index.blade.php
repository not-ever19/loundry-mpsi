@extends('layouts.app')

@section('title', 'Transaksi — cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Riwayat Transaksi</h1>
        <p class="text-muted mb-0">Kelola dan telusuri pesanan cucian berdasarkan nomor nota atau nama pelanggan.</p>
    </div>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>Transaksi Baru</span>
    </a>
</div>

<div class="card border shadow-sm">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('transactions.index') }}" class="row g-2 mb-4 align-items-center">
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
                    <i class="bi bi-funnel me-1"></i> Filter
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
                        <th class="text-muted small text-uppercase">Status</th>
                        <th class="text-end text-muted small text-uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('transactions.show', $transaction) }}" class="text-decoration-none fw-bold text-primary font-monospace">
                                    {{ $transaction->invoice_number }}
                                </a>
                            </td>
                            <td class="fw-medium text-dark">{{ $transaction->customer->name }}</td>
                            <td class="text-muted small">{{ $transaction->entered_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $transaction->service->name }} ({{ $transaction->weight_kg }} kg)</span>
                            </td>
                            <td class="text-end fw-bold text-dark">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                            <td>@include('transactions._status_badge', ['status' => $transaction->status])</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('transactions.note', $transaction) }}" class="btn btn-outline-primary">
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
