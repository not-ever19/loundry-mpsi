<form method="POST" action="{{ isset($service) && $service->exists ? route('services.update', $service) : route('services.store') }}">
    @csrf
    @if (isset($service) && $service->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nama layanan</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service?->name) }}" required maxlength="255">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="price_per_kg" class="form-label">Tarif per kg (Rp)</label>
            <input id="price_per_kg" name="price_per_kg" type="number" class="form-control @error('price_per_kg') is-invalid @enderror" value="{{ old('price_per_kg', $service?->price_per_kg) }}" min="0" step="0.01" required>
            @error('price_per_kg')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Keterangan <span class="text-muted small">(opsional)</span></label>
            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="500">{{ old('description', $service?->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $service?->is_active ?? true))>
                <label class="form-check-label" for="is_active">Layanan aktif</label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">{{ isset($service) && $service->exists ? 'Simpan Perubahan' : 'Tambah Layanan' }}</button>
        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
