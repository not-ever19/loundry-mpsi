@extends('layouts.app')

@section('title', $transaction->invoice_number.' â€” cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1 font-monospace">{{ $transaction->invoice_number }}</h1>
        <p class="text-muted mb-0">Waktu masuk: {{ $transaction->entered_at->format('d/m/Y H:i') }} WIB</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ \App\Support\RoleRoute::url('transactions.note', $transaction) }}" class="btn btn-outline-primary shadow-sm">
            <i class="bi bi-receipt me-1"></i> Cetak Nota
        </a>
        <a href="{{ \App\Support\RoleRoute::url('transactions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold text-dark mb-0">Ringkasan Transaksi</h2>
                    @include('transactions._status_badge', ['status' => $transaction->status])
                </div>

                <dl class="row mb-0 g-2">
                    <dt class="col-sm-4 text-muted fw-normal">Pelanggan</dt>
                    <dd class="col-sm-8 fw-semibold text-dark">{{ $transaction->customer->name }} Â· <span class="text-muted fw-normal">{{ $transaction->customer->phone }}</span></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Layanan</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->service->name }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Berat Cucian</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->weight_kg }} kg</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Tarif per kg</dt>
                    <dd class="col-sm-8 text-dark">Rp {{ number_format((float) $transaction->price_per_kg, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Total Biaya</dt>
                    <dd class="col-sm-8 fw-bold text-primary fs-5">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Selesai</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->completed_at?->format('d/m/Y H:i') ? $transaction->completed_at->format('d/m/Y H:i').' WIB' : 'Dalam pengerjaan' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Dibuat oleh</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->createdBy?->name ?? 'â€”' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Catatan</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->notes ?? 'â€”' }}</dd>
                </dl>
            </div>
        </div>

        @if ($nextStatus !== null)
            <div class="card border shadow-sm mt-4" style="border-left: 4px solid var(--primary-blue) !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small">Aksi Kasir</span>
                        <h2 class="h5 fw-bold text-dark mb-0">Majukan ke Tahap Berikutnya</h2>
                    </div>
                    <p class="text-muted small mb-3">Klik tombol di bawah ini untuk memperbarui status cucian secara instan.</p>

                    <form method="POST" action="{{ \App\Support\RoleRoute::url('transactions.status.update', $transaction) }}" onsubmit="return confirm('Lanjutkan status menjadi {{ $nextStatus->label() }}?')">
                        @csrf
                        <input type="hidden" name="status" value="{{ $nextStatus->value }}">

                        <div class="mb-3">
                            <label for="status_notes" class="form-label small fw-semibold">Catatan perubahan <span class="text-muted fw-normal">(opsional)</span></label>
                            <input id="status_notes" name="notes" type="text" class="form-control form-control-sm @error('notes') is-invalid @enderror" value="{{ old('notes') }}" maxlength="500" placeholder="Misal: Sudah dimasukkan ke rak 2">
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @error('status')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="bi bi-arrow-right-circle me-1"></i> Lanjut ke {{ $nextStatus->label() }}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Riwayat Status</h2>
                <ol class="list-group list-group-numbered">
                    @foreach ($transaction->statusHistories as $history)
                        <li class="list-group-item d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-semibold">{{ $history->to_status->label() }}</div>
                                <div class="text-muted small">
                                    {{ $history->created_at->format('d/m/Y H:i') }}
                                    @if ($history->changedBy)
                                        Â· {{ $history->changedBy->name }}
                                    @endif
                                </div>
                                @if ($history->notes)
                                    <div class="small mt-1">{{ $history->notes }}</div>
                                @endif
                            </div>
                            @if ($history->from_status)
                                <span class="text-muted small text-nowrap">dari {{ $history->from_status->label() }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
