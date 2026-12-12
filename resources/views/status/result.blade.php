@extends('layouts.app')

@section('title', 'Status Cucian #'.$invoiceNumber.' â€” cuci.in')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ \App\Support\RoleRoute::url('status.check') }}" class="text-decoration-none text-muted">Lacak</a></li>
                        <li class="breadcrumb-item active text-primary" aria-current="page">Hasil Lacak</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold text-dark mb-0">Status Nota <span class="text-primary" style="font-family: monospace;">{{ $invoiceNumber }}</span></h1>
            </div>
            <a href="{{ \App\Support\RoleRoute::url('status.check') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Cek Nota Lain
            </a>
        </div>

        @if ($transaction === null)
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5 text-center">
                    <div class="text-warning mb-3">
                        <i class="bi bi-exclamation-circle fs-1"></i>
                    </div>
                    <h2 class="h5 fw-bold text-dark">Data tidak ditemukan.</h2>
                    <p class="text-muted mb-4">
                        Pastikan nomor nota dan nomor telepon yang dimasukkan sesuai dengan yang tercatat saat transaksi.
                    </p>
                    <a href="{{ \App\Support\RoleRoute::url('status.check') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-repeat me-1"></i> Coba Input Ulang
                    </a>
                </div>
            </div>
        @else
            @php
                $sequence = \App\TransactionStatus::sequence();
                $currentIdx = array_search($transaction->status, $sequence);
                $stepDetails = [
                    'diterima' => ['title' => 'Diterima Kasir', 'desc' => 'Pakaian diterima dan ditimbang'],
                    'proses_cuci' => ['title' => 'Proses Cuci', 'desc' => 'Pencucian air dan deterjen khusus'],
                    'proses_kering' => ['title' => 'Proses Kering & Setrika', 'desc' => 'Pengeringan dan setrika uap'],
                    'siap_diambil' => ['title' => 'Siap Diambil', 'desc' => 'Pakaian bersih siap diambil di outlet'],
                    'selesai' => ['title' => 'Selesai', 'desc' => 'Pesanan telah diambil oleh pelanggan'],
                ];
            @endphp

            <!-- Status Banner Card -->
            <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0062FF 0%, #0047BA 100%); color: white;">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <span class="badge bg-white text-primary fw-bold px-3 py-1 rounded-pill mb-2">
                                Status Terkini
                            </span>
                            <h2 class="display-6 fw-bold mb-1 text-white">{{ $transaction->status->label() }}</h2>
                            <p class="mb-0 text-white-50 small">
                                Terakhir diperbarui: {{ $transaction->updated_at->format('d M Y, H:i') }} WIB
                            </p>
                        </div>
                        <div class="text-md-end bg-white text-dark p-3 rounded-4 shadow-sm" style="min-width: 180px;">
                            <div class="text-muted small fw-semibold">TOTAL BIAYA</div>
                            <div class="fs-4 fw-bold text-primary">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</div>
                            <div class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0 small mt-1">
                                {{ $transaction->service->name }} ({{ $transaction->weight_kg }} kg)
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stepper Timeline Card -->
            <div class="card border shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h2 class="h5 fw-bold text-dark mb-4">
                        <i class="bi bi-clock-history text-primary me-2"></i> Perkembangan Pengerjaan
                    </h2>

                    <div class="stepper-container ps-2">
                        @foreach ($sequence as $idx => $step)
                            @php
                                $isCompleted = $idx < $currentIdx;
                                $isActive = $idx === $currentIdx;
                                $stepMeta = $stepDetails[$step->value] ?? ['title' => $step->label(), 'desc' => ''];
                            @endphp
                            <div class="step-item {{ $isCompleted ? 'is-completed' : '' }} {{ $isActive ? 'is-active' : '' }}">
                                @if (!$loop->last)
                                    <div class="step-line"></div>
                                @endif
                                <div class="step-icon-bubble">
                                    @if ($isCompleted)
                                        <i class="bi bi-check-lg"></i>
                                    @elseif ($isActive)
                                        <i class="bi bi-arrow-repeat"></i>
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </div>
                                <div class="step-content">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold {{ $isActive ? 'text-primary fs-5' : ($isCompleted ? 'text-dark' : 'text-muted') }}">
                                            {{ $stepMeta['title'] }}
                                        </span>
                                        @if ($isActive)
                                            <span class="badge bg-primary text-white rounded-pill px-2 py-0 small">Sedang Berjalan</span>
                                        @endif
                                    </div>
                                    <p class="text-muted small mb-0 mt-1">{{ $stepMeta['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Rincian Pesanan Card -->
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-dark mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i> Rincian Pesanan
                    </h2>
                    <dl class="row mb-0 g-2">
                        <dt class="col-sm-4 text-muted fw-normal">Layanan</dt>
                        <dd class="col-sm-8 text-dark fw-medium">{{ $transaction->service->name }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Berat cucian</dt>
                        <dd class="col-sm-8 text-dark">{{ $transaction->weight_kg }} kg</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Total biaya</dt>
                        <dd class="col-sm-8 text-dark">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Tanggal masuk</dt>
                        <dd class="col-sm-8 text-dark">{{ $transaction->entered_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Selesai</dt>
                        <dd class="col-sm-8 text-dark">{{ $transaction->completed_at?->format('d/m/Y H:i') ?? 'â€”' }}</dd>
                    </dl>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
