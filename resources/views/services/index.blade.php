@extends('layouts.app')

@section('title', 'Layanan & Tarif — cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Layanan & Tarif</h1>
        <p class="text-muted mb-0">Tarif per kilogram. Hanya admin yang dapat mengubah data ini.</p>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">Tambah Layanan</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('services.index') }}" class="row g-2 mb-3">
            <div class="col-md-6 col-lg-4">
                <input type="search" name="search" class="form-control" placeholder="Cari nama layanan" value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th class="text-end">Tarif / kg</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Digunakan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $service->name }}</div>
                                @if ($service->description)
                                    <div class="text-muted small">{{ $service->description }}</div>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format((float) $service->price_per_kg, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-center">{{ $service->transactions_count }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-outline-secondary">Ubah</a>
                                    @if ($service->is_active)
                                        <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Nonaktifkan layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada layanan yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $services->links() }}</div>
    </div>
</div>
@endsection
