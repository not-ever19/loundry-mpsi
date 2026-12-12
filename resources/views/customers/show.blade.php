@extends('layouts.app')

@section('title', $customer->name.' â€” cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $customer->name }}</h1>
        <p class="text-muted mb-0">{{ $customer->phone }} Â· {{ $customer->email ?? 'Tanpa email' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ \App\Support\RoleRoute::url('customers.edit', $customer) }}" class="btn btn-outline-secondary">Ubah</a>
        <a href="{{ \App\Support\RoleRoute::url('customers.index') }}" class="btn btn-outline-primary">Kembali</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Transaksi Terbaru</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Tanggal Masuk</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customer->transactions as $transaction)
                        <tr>
                            <td>
                                <a href="{{ \App\Support\RoleRoute::url('transactions.show', $transaction) }}" class="text-decoration-none">{{ $transaction->invoice_number }}</a>
                            </td>
                            <td>{{ $transaction->entered_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->service->name }}</td>
                            <td>Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $transaction->status->badgeClass() }}">{{ $transaction->status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Pelanggan ini belum memiliki transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
