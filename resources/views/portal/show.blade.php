@extends('layouts.app')

@section('title', 'Pesanan '.$transaction->invoice_number.' — cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('portal.index') }}" class="text-decoration-none text-muted">Pesanan Saya</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page">{{ $transaction->invoice_number }}</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold text-dark mb-0">Pesanan <span class="text-primary font-monospace">{{ $transaction->invoice_number }}</span></h1>
    </div>
    <a href="{{ route('portal.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan Saya
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold text-dark mb-0">Rincian Cucian</h2>
                    @include('transactions._status_badge', ['status' => $transaction->status])
                </div>

                <dl class="row mb-0 g-2">
                    <dt class="col-sm-4 text-muted fw-normal">Layanan</dt>
                    <dd class="col-sm-8 text-dark fw-medium">{{ $transaction->service->name }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Berat Cucian</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->weight_kg }} kg</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Total Biaya</dt>
                    <dd class="col-sm-8 fw-bold text-primary fs-5">Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Waktu Masuk</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->entered_at->format('d/m/Y H:i') }} WIB</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Waktu Selesai</dt>
                    <dd class="col-sm-8 text-dark">{{ $transaction->completed_at?->format('d/m/Y H:i') ? $transaction->completed_at->format('d/m/Y H:i').' WIB' : 'Dalam pengerjaan' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        @php
            $sequence = \App\TransactionStatus::sequence();
            $currentIdx = array_search($transaction->status, $sequence);
        @endphp
        <div class="card border shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold text-dark mb-3">
                    <i class="bi bi-clock-history text-primary me-2"></i> Alur Progres
                </h2>
                
                <div class="stepper-container ps-2">
                    @foreach ($sequence as $idx => $step)
                        @php
                            $isCompleted = $idx < $currentIdx;
                            $isActive = $idx === $currentIdx;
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
                                <div class="fw-semibold {{ $isActive ? 'text-primary' : ($isCompleted ? 'text-dark' : 'text-muted') }}">
                                    {{ $step->label() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
