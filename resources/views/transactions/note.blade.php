@extends('layouts.app')

@section('title', 'Nota '.$transaction->invoice_number.' â€” cuci.in')

@section('content')
<div class="d-flex justify-content-end gap-2 mb-3 print-hide">
    <button type="button" class="btn btn-primary shadow-sm" onclick="window.print()">
        <i class="bi bi-printer me-1"></i> Cetak Nota
    </button>
    <a href="{{ \App\Support\RoleRoute::url('transactions.show', $transaction) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border shadow-sm mx-auto" style="max-width: 720px;">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-logo-box" style="width: 42px; height: 42px;">
                    <svg width="24" height="24" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 4C16 4 7 14 7 19.5C7 24.47 11.03 28.5 16 28.5C20.97 28.5 25 24.47 25 19.5C25 14 16 4 16 4Z" fill="white" fill-opacity="0.3"/>
                        <path d="M16 8C16 8 10 15 10 19C10 22.31 12.69 25 16 25C19.31 25 22 22.31 22 19C22 15 16 8 16 8Z" fill="white"/>
                        <circle cx="16" cy="19" r="3" fill="#0062FF"/>
                    </svg>
                </div>
                <div>
                    <h1 class="h3 fw-bold mb-0 text-dark">cuci<span class="text-primary">.in</span></h1>
                    <p class="text-muted small mb-0">Layanan Cuci Rapi, Bersih & Terpercaya</p>
                </div>
            </div>
            <div class="text-end">
                <div class="fw-bold font-monospace text-primary fs-5">{{ $transaction->invoice_number }}</div>
                <div class="text-muted small">{{ $transaction->entered_at->format('d/m/Y H:i') }} WIB</div>
            </div>
        </div>

        <dl class="row mb-4">
            <dt class="col-sm-4">Pelanggan</dt>
            <dd class="col-sm-8">{{ $transaction->customer->name }}</dd>

            <dt class="col-sm-4">Telepon</dt>
            <dd class="col-sm-8">{{ $transaction->customer->phone }}</dd>

            <dt class="col-sm-4">Layanan</dt>
            <dd class="col-sm-8">{{ $transaction->service->name }}</dd>

            <dt class="col-sm-4">Status</dt>
            <dd class="col-sm-8">@include('transactions._status_badge', ['status' => $transaction->status])</dd>
        </dl>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th class="text-end">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Berat cucian</td>
                        <td class="text-end">{{ $transaction->weight_kg }} kg</td>
                    </tr>
                    <tr>
                        <td>Tarif per kg</td>
                        <td class="text-end">Rp {{ number_format((float) $transaction->price_per_kg, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td class="text-end">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($transaction->notes)
            <p class="text-muted small mt-4 mb-0">Catatan: {{ $transaction->notes }}</p>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .navbar, .print-hide, footer {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        .card {
            border: 0 !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush
