@extends('layouts.app')

@section('title', 'Data Pelanggan â€” cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Data Pelanggan</h1>
        <p class="text-muted mb-0">Cari pelanggan untuk membuat transaksi berikutnya lebih cepat.</p>
    </div>
    <a href="{{ \App\Support\RoleRoute::url('customers.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ \App\Support\RoleRoute::url('customers.index') }}" class="row g-2 mb-3">
            <div class="col-md-6 col-lg-4">
                <input type="search" name="search" class="form-control" placeholder="Cari nama atau telepon" value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
            </div>
            @if ($search !== '')
                <div class="col-auto">
                    <a href="{{ \App\Support\RoleRoute::url('customers.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ \App\Support\RoleRoute::url('customers.show', $customer) }}" class="text-decoration-none">{{ $customer->name }}</a>
                            </td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->email ?? 'â€”' }}</td>
                            <td class="text-center">{{ $customer->transactions_count }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ \App\Support\RoleRoute::url('customers.edit', $customer) }}" class="btn btn-outline-secondary">Ubah</a>
                                    <form method="POST" action="{{ \App\Support\RoleRoute::url('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada pelanggan yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
