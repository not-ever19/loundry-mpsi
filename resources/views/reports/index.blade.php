@extends('layouts.app')

@section('title', 'Laporan — cuci.in')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Laporan Transaksi & Pendapatan</h1>
    <p class="text-muted mb-0">Ringkasan transaksi berdasarkan tanggal masuk.</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="from" class="form-label">Dari tanggal</label>
                <input id="from" name="from" type="date" class="form-control" value="{{ $filters['from'] }}">
            </div>
            <div class="col-md-3">
                <label for="to" class="form-label">Sampai tanggal</label>
                <input id="to" name="to" type="date" class="form-control" value="{{ $filters['to'] }}">
            </div>
            <div class="col-md-3">
                <label for="group" class="form-label">Ringkasan per</label>
                <select id="group" name="group" class="form-select">
                    <option value="harian" @selected($filters['group'] === 'harian')>Hari</option>
                    <option value="mingguan" @selected($filters['group'] === 'mingguan')>Minggu</option>
                    <option value="bulanan" @selected($filters['group'] === 'bulanan')>Bulan</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-lift border shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-medium">Jumlah Transaksi</span>
                    <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                        <i class="bi bi-receipt fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ $totalCount }}</div>
                <div class="small text-muted mt-1">Pada periode yang dipilih</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-lift border shadow-sm h-100" style="border-left: 4px solid var(--primary-blue) !important;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-medium">Total Pendapatan Bersih</span>
                    <div class="rounded-3 p-2 bg-success-subtle text-success">
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">Akumulasi pendapatan terhitung</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h5 mb-3">Ringkasan</h2>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th class="text-center">Jumlah transaksi</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grouped as $summary)
                        <tr>
                            <td>{{ $summary['label'] }}</td>
                            <td class="text-center">{{ $summary['count'] }}</td>
                            <td class="text-end">Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Transaksi pada Periode Ini</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Masuk</th>
                        <th>Layanan</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('transactions.show', $transaction) }}" class="text-decoration-none">{{ $transaction->invoice_number }}</a>
                            </td>
                            <td>{{ $transaction->customer->name }}</td>
                            <td>{{ $transaction->entered_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->service->name }}</td>
                            <td class="text-end">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                            <td>@include('transactions._status_badge', ['status' => $transaction->status])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
