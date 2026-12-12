<form method="POST" action="{{ isset($customer) && $customer->exists ? \App\Support\RoleRoute::url('customers.update', $customer) : \App\Support\RoleRoute::url('customers.store') }}">
    @csrf
    @if (isset($customer) && $customer->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nama pelanggan</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer?->name) }}" required maxlength="255">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label">Nomor telepon</label>
            <input id="phone" name="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer?->phone) }}" required maxlength="20">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Email <span class="text-muted small">(opsional)</span></label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer?->email) }}" maxlength="255">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="address" class="form-label">Alamat <span class="text-muted small">(opsional)</span></label>
            <input id="address" name="address" type="text" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $customer?->address) }}" maxlength="500">
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">{{ isset($customer) && $customer->exists ? 'Simpan Perubahan' : 'Tambah Pelanggan' }}</button>
        <a href="{{ \App\Support\RoleRoute::url('customers.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
