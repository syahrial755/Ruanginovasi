@props(['label', 'nilai', 'ikon'])

<div class="card h-100">
    <div class="card-body d-flex align-items-center gap-3">
        <span class="ikon-statistik"><i class="bi {{ $ikon }}"></i></span>
        <div>
            <div class="fs-4 fw-bold">{{ number_format($nilai, 0, ',', '.') }}</div>
            <div class="small text-secondary">{{ $label }}</div>
        </div>
    </div>
</div>
