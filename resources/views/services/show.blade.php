@extends('layouts.app')

@section('title', $service->name.' — cuci.in')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
                <h1 class="h4 mb-1">{{ $service->name }}</h1>
                <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <a href="{{ route('services.edit', $service) }}" class="btn btn-outline-secondary">Ubah</a>
        </div>

        <dl class="row mt-4 mb-0">
            <dt class="col-sm-3">Tarif per kg</dt>
            <dd class="col-sm-9">Rp {{ number_format((float) $service->price_per_kg, 0, ',', '.') }}</dd>

            <dt class="col-sm-3">Keterangan</dt>
            <dd class="col-sm-9">{{ $service->description ?? '—' }}</dd>
        </dl>
    </div>
</div>
@endsection
