@extends('layouts.app')

@section('title', 'Transaksi Baru â€” cuci.in')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Transaksi Baru</h1>
        <p class="text-muted mb-0">Total biaya cucian dihitung secara otomatis berdasarkan tarif per kg.</p>
    </div>
    <a href="{{ \App\Support\RoleRoute::url('transactions.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
    </a>
</div>

@if ($services->isEmpty())
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
        <div>
            Belum ada layanan aktif. <a href="{{ route('services.create') }}" class="alert-link fw-bold">Tambah layanan terlebih dahulu.</a>
        </div>
    </div>
@endif

<form method="POST" action="{{ \App\Support\RoleRoute::url('transactions.store') }}" id="transaction-form">
    @csrf
    <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

    <div class="row g-4">
        <div class="col-lg-7">
            <!-- Data Pelanggan Card -->
            <div class="card border shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                            <i class="bi bi-person fs-5"></i>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-0">Data Pelanggan</h2>
                    </div>

                    <div class="mb-3">
                        <label for="customer_id" class="form-label fw-semibold text-dark">Pilih pelanggan terdaftar</label>
                        <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                            <option value="">â€” Input pelanggan baru â€”</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                    {{ $customer->name }} Â· {{ $customer->phone }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="new-customer-fields" class="p-3 rounded-3 bg-light border">
                        <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-semibold small">
                            <i class="bi bi-person-plus"></i> Form Pelanggan Baru
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="new_customer_name" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input id="new_customer_name" name="new_customer_name" type="text" class="form-control form-control-sm @error('new_customer_name') is-invalid @enderror" value="{{ old('new_customer_name') }}" maxlength="255" placeholder="Contoh: Budi Santoso" @disabled(old('customer_id'))>
                                @error('new_customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="new_customer_phone" class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                                <input id="new_customer_phone" name="new_customer_phone" type="tel" class="form-control form-control-sm @error('new_customer_phone') is-invalid @enderror" value="{{ old('new_customer_phone') }}" maxlength="20" placeholder="08xxxxxxxxxx" @disabled(old('customer_id'))>
                                @error('new_customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="new_customer_email" class="form-label small fw-semibold">Email <span class="text-muted fw-normal">(opsional)</span></label>
                                <input id="new_customer_email" name="new_customer_email" type="email" class="form-control form-control-sm @error('new_customer_email') is-invalid @enderror" value="{{ old('new_customer_email') }}" maxlength="255" placeholder="budi@example.com" @disabled(old('customer_id'))>
                                @error('new_customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="new_customer_address" class="form-label small fw-semibold">Alamat <span class="text-muted fw-normal">(opsional)</span></label>
                                <input id="new_customer_address" name="new_customer_address" type="text" class="form-control form-control-sm @error('new_customer_address') is-invalid @enderror" value="{{ old('new_customer_address') }}" maxlength="500" placeholder="Jl. Melati No. 12" @disabled(old('customer_id'))>
                                @error('new_customer_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Cucian Card -->
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                            <i class="bi bi-basket fs-5"></i>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-0">Detail Cucian & Layanan</h2>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="laundry_service_id" class="form-label fw-semibold text-dark">Pilihan Layanan</label>
                            <select id="laundry_service_id" name="laundry_service_id" class="form-select @error('laundry_service_id') is-invalid @enderror" required>
                                <option value="">Pilih layanan</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" data-price="{{ $service->price_per_kg }}" @selected(old('laundry_service_id') == $service->id)>
                                        {{ $service->name }} â€” Rp {{ number_format((float) $service->price_per_kg, 0, ',', '.') }}/kg
                                    </option>
                                @endforeach
                            </select>
                            @error('laundry_service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="weight_kg" class="form-label fw-semibold text-dark">Berat Cucian (kg)</label>
                            <div class="input-group">
                                <input id="weight_kg" name="weight_kg" type="number" class="form-control @error('weight_kg') is-invalid @enderror" value="{{ old('weight_kg') }}" min="0.01" max="1000" step="0.01" placeholder="Contoh: 3.5" required>
                                <span class="input-group-text bg-light fw-semibold text-muted">kg</span>
                            </div>
                            <div class="mt-2 d-flex flex-wrap gap-1 align-items-center">
                                <span class="small text-muted me-1" style="font-size: 0.775rem;">Tombol Cepat:</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.775rem;" onclick="addWeight(0.5)">+0.5</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.775rem;" onclick="addWeight(1)">+1 kg</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.775rem;" onclick="addWeight(2)">+2 kg</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.775rem;" onclick="addWeight(3)">+3 kg</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.775rem;" onclick="addWeight(5)">+5 kg</button>
                                <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 0.775rem;" onclick="resetWeight()">C</button>
                            </div>
                            @error('weight_kg')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="entered_at" class="form-label fw-semibold text-dark">Waktu Masuk</label>
                            <input id="entered_at" name="entered_at" type="datetime-local" class="form-control @error('entered_at') is-invalid @enderror" value="{{ old('entered_at', now()->format('Y-m-d\TH:i')) }}" required>
                            @error('entered_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="notes" class="form-label fw-semibold text-dark">Catatan Cucian <span class="text-muted fw-normal">(opsional)</span></label>
                            <input id="notes" name="notes" type="text" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes') }}" maxlength="500" placeholder="Misal: Kemeja putih pisahkan, luntur">
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Right Calculator / Receipt Card -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm sticky-lg-top overflow-hidden" style="top: 5rem;">
                <div class="p-4" style="background: linear-gradient(135deg, #0062FF 0%, #0047BA 100%); color: white;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold small"><i class="bi bi-receipt-cutoff me-1"></i> Kasir POS cuci.in</span>
                        <span class="small text-white-50 font-monospace">Sistem Otomatis</span>
                    </div>
                    <div class="small text-white-50 mt-2">TOTAL TAGIHAN KASIR</div>
                    <div class="display-5 fw-bold text-white mt-1" id="total-display" style="letter-spacing: -0.5px; font-family: monospace;">Rp 0</div>
                    
                    <div class="p-2 rounded-2 mt-2 bg-white bg-opacity-10 border border-white border-opacity-25 small text-white d-flex align-items-center gap-2">
                        <i class="bi bi-magic fs-6"></i>
                        <span>No. Nota Terbit Otomatis: <strong class="font-monospace">INV-{{ date('Ymd') }}-XXXXXX</strong></span>
                    </div>
                </div>

                <div class="card-body p-4 bg-white border">
                    <h3 class="h6 fw-bold text-muted text-uppercase mb-3">Rincian Perhitungan</h3>

                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Tarif Layanan</span>
                        <span class="fw-semibold text-dark" id="price-display">Rp 0 / kg</span>
                    </div>

                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Berat Terhitung</span>
                        <span class="fw-semibold text-dark fs-6" id="weight-display">0 kg</span>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mt-3">
                        <div class="d-flex align-items-center gap-2 text-primary small fw-semibold mb-1">
                            <i class="bi bi-check-circle"></i> Alur Kasir:
                        </div>
                        <div class="text-muted small">
                            Status awal cucian langsung masuk sebagai <strong>Diterima</strong>. Nota digital langsung siap dicetak setelah disimpan.
                        </div>
                    </div>

                    @error('submission_token')
                        <div class="alert alert-danger mt-3 mb-0">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn btn-primary w-100 py-3 fs-6 fw-bold shadow-sm mt-4" id="submit-button" @disabled($services->isEmpty())>
                        <i class="bi bi-printer me-1"></i> Simpan & Terbitkan Nota
                    </button>
                    <p class="text-muted small text-center mt-2 mb-0">Nomor nota unik otomatis dibuat oleh sistem.</p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const currencyFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    const customerSelect = document.getElementById('customer_id');
    const newCustomerFields = document.getElementById('new-customer-fields');
    const serviceSelect = document.getElementById('laundry_service_id');
    const weightInput = document.getElementById('weight_kg');
    const priceDisplay = document.getElementById('price-display');
    const weightDisplay = document.getElementById('weight-display');
    const totalDisplay = document.getElementById('total-display');
    const transactionForm = document.getElementById('transaction-form');
    const submitButton = document.getElementById('submit-button');

    function toggleCustomerFields() {
        const useNewCustomer = customerSelect.value === '';
        newCustomerFields.querySelectorAll('input, textarea').forEach((field) => {
            field.disabled = !useNewCustomer;
        });
    }

    function updateCostPreview() {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const price = Number(selectedOption ? selectedOption.dataset.price : 0);
        const weight = Number(weightInput.value || 0);

        priceDisplay.textContent = currencyFormatter.format(price) + ' / kg';
        weightDisplay.textContent = weight + ' kg';
        totalDisplay.textContent = currencyFormatter.format(price * weight);
    }

    function addWeight(val) {
        let current = parseFloat(weightInput.value) || 0;
        weightInput.value = (current + val).toFixed(2).replace(/\.00$/, '');
        updateCostPreview();
    }

    function resetWeight() {
        weightInput.value = '';
        updateCostPreview();
    }

    customerSelect.addEventListener('change', toggleCustomerFields);
    serviceSelect.addEventListener('change', updateCostPreview);
    weightInput.addEventListener('input', updateCostPreview);
    transactionForm.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menerbitkan Nota...';
    });

    toggleCustomerFields();
    updateCostPreview();
</script>
@endpush
