<form method="POST" action="{{ isset($user) && $user->exists ? route('users.update', $user) : route('users.store') }}">
    @csrf
    @if (isset($user) && $user->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user?->name) }}" required maxlength="255">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user?->email) }}" required maxlength="255">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="role" class="form-label">Peranan</label>
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user?->role?->value) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="password" class="form-label">
                Kata sandi
                @if (isset($user) && $user->exists)
                    <span class="text-muted small">(kosongkan jika tidak diubah)</span>
                @endif
            </label>
            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" {{ (isset($user) && $user->exists) ? '' : 'required' }} minlength="8" autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" {{ (isset($user) && $user->exists) ? '' : 'required' }} minlength="8" autocomplete="new-password">
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">{{ isset($user) && $user->exists ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
