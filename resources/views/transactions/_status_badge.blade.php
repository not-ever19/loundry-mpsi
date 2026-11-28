@php
    $statusValue = $status->value ?? (string) $status;
    $badgeClass = match ($statusValue) {
        'diterima' => 'badge-status-diterima',
        'proses_cuci' => 'badge-status-cuci',
        'proses_kering' => 'badge-status-kering',
        'siap_diambil' => 'badge-status-siap',
        'selesai' => 'badge-status-selesai',
        default => 'badge-status-diterima',
    };
    $icon = match ($statusValue) {
        'diterima' => 'bi-inbox',
        'proses_cuci' => 'bi-water',
        'proses_kering' => 'bi-fire',
        'siap_diambil' => 'bi-bag-check',
        'selesai' => 'bi-check2-circle',
        default => 'bi-clock',
    };
    $isProcessing = in_array($statusValue, ['proses_cuci', 'proses_kering', 'siap_diambil']);
@endphp

<span class="badge badge-cuci {{ $badgeClass }}">
    @if ($isProcessing)
        <span class="pulse-indicator"></span>
    @endif
    <i class="bi {{ $icon }}"></i>
    {{ $status->label() }}
</span>
