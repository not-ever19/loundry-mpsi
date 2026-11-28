@extends('layouts.app')

@section('title', 'Pesanan Saya — cuci.in')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Pesanan Saya</h1>
    <p class="text-muted mb-0">Pantau status cucian milik Anda sendiri.</p>
</div>

@if ($customer === null)
    <div class="alert alert-info">
        Akun Anda belum terhubung dengan data pelanggan. Silakan hubungi petugas laundry.
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Riwayat Pesanan</h2>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal Masuk</th>
                            <th>Layanan</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->invoice_number }}</td>
                                <td>{{ $transaction->entered_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $transaction->service->name }}</td>
                                <td class="text-end">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                                <td>@include('transactions._status_badge', ['status' => $transaction->status])</td>
                                <td class="text-end">
                                    <a href="{{ route('portal.show', $transaction) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $transactions->links() }}</div>
        </div>
    </div>
@endif
@endsection
