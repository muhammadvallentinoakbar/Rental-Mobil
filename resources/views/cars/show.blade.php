@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->name . ' — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   CARS SHOW — Premium Emerald Design
═══════════════════════════════════════════════════════════ */
.cs { font-family: var(--font-body); color: var(--navy); }

/* ── Breadcrumb ── */
.cs-crumb {
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 32px; flex-wrap: wrap;
}
.cs-crumb a {
    display: inline-flex; align-items: center; gap: 6px;
    color: var(--muted); font-size: 13.5px; font-weight: 600;
    text-decoration: none; transition: color .18s ease;
}
.cs-crumb a:hover { color: var(--em); }
.cs-crumb-sep { color: var(--border-2); font-size: 13px; }
.cs-crumb-current { font-size: 13.5px; color: var(--navy); font-weight: 600; }

/* ── Image ── */
.cs-img-wrap {
    border-radius: var(--r-xl); overflow: hidden;
    aspect-ratio: 4 / 3; position: relative;
    background: linear-gradient(135deg, var(--bg), var(--border));
    box-shadow: var(--sh-md);
}

.cs-img-wrap img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .5s var(--ease);
}

.cs-img-wrap:hover img { transform: scale(1.04); }

.cs-img-no {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    color: var(--border-2); font-size: 60px;
}

.cs-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(5,15,32,.65), transparent 55%);
    pointer-events: none;
}

.cs-price-floating {
    position: absolute; top: 16px; right: 16px;
    background: rgba(5,15,32,.88);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 14px; padding: 12px 18px;
    color: #fff;
}
.cs-price-floating .amount {
    font-family: var(--font-display); font-weight: 800;
    font-size: 20px; color: var(--em-2); display: block; line-height: 1;
}
.cs-price-floating small { font-size: 11px; color: rgba(255,255,255,.6); }

.cs-plate-bar {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px;
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-md); margin-top: 14px;
    box-shadow: var(--sh-xs);
}

.cs-plate-text {
    display: flex; align-items: center; gap: 8px;
    font-family: var(--font-display); font-weight: 700;
    font-size: 15px; color: var(--navy);
    letter-spacing: .04em;
}
.cs-plate-text i { color: var(--muted); }

/* Status badge */
.cs-status {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11.5px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .05em; padding: 6px 12px; border-radius: 999px;
}
.cs-status.available {
    background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.3); color: #22C55E;
}
.cs-status.available::before {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: #22C55E; box-shadow: 0 0 0 3px rgba(34,197,94,.2);
}
.cs-status.rented {
    background: rgba(100,116,139,.12); border: 1px solid rgba(100,116,139,.25); color: #94A3B8;
}
.cs-status.maintenance {
    background: rgba(245,158,11,.12); border: 1px solid rgba(245,158,11,.3); color: #F59E0B;
}

/* ── Detail panel ── */
.cs-panel {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-xl); padding: 36px;
    box-shadow: var(--sh-sm);
    height: fit-content; position: sticky; top: 90px;
}

.cs-brand-tag {
    font-size: 11px; font-weight: 800; text-transform: uppercase;
    letter-spacing: .08em; color: var(--em); margin-bottom: 6px;
}

.cs-car-name {
    font-family: var(--font-display); font-weight: 800;
    font-size: clamp(22px, 2.5vw, 30px);
    color: var(--navy); letter-spacing: -.02em;
    margin-bottom: 24px; line-height: 1.2;
    padding-bottom: 22px;
    border-bottom: 2px solid var(--em);
    display: inline-block; width: 100%;
}

/* Quick specs pills */
.cs-quick-specs {
    display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 28px;
}
.cs-spec-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--bg); border: 1.5px solid var(--border);
    border-radius: 999px; padding: 8px 14px;
    font-size: 13px; color: var(--navy); font-weight: 600;
}
.cs-spec-pill i { color: var(--em); font-size: 13px; }

/* Full spec table */
.cs-spec-table { margin-bottom: 28px; }

.cs-spec-row {
    display: grid; grid-template-columns: 28px 1fr auto;
    align-items: center; gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid var(--border);
}
.cs-spec-row:first-child { border-top: 1px solid var(--border); }

.cs-spec-idx {
    font-family: var(--font-display); font-size: 11.5px; font-weight: 800;
    color: var(--em); font-variant-numeric: tabular-nums;
}
.cs-spec-label { font-size: 13.5px; color: var(--muted); }
.cs-spec-label i { margin-right: 6px; }
.cs-spec-val { font-weight: 700; font-size: 13.5px; color: var(--navy); text-align: right; }

/* Description */
.cs-desc {
    font-size: 14.5px; color: var(--muted); line-height: 1.75;
    margin-bottom: 28px; padding: 20px;
    background: var(--bg); border-radius: var(--r-md);
    border: 1px solid var(--border);
}

/* Price box */
.cs-price-box {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    border-radius: var(--r-md); padding: 20px 22px;
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 18px; position: relative; overflow: hidden;
}
.cs-price-box::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.12), transparent 60%);
    pointer-events: none;
}
.cs-price-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: rgba(255,255,255,.75); }
.cs-price-amount {
    font-family: var(--font-display); font-weight: 800;
    font-size: 26px; color: #fff; line-height: 1;
}
.cs-price-amount small { font-size: 13px; font-weight: 500; opacity: .8; }

/* Trust pills */
.cs-trust-pills {
    display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px;
}
.cs-trust-pill {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11.5px; font-weight: 600; color: var(--muted);
    background: var(--bg); border: 1px solid var(--border);
    padding: 6px 12px; border-radius: 999px;
}
.cs-trust-pill i { color: var(--em); font-size: 12px; }

/* CTA buttons */
.cs-btn-book {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; padding: 16px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; font-family: var(--font-display);
    font-weight: 800; font-size: 15.5px; border-radius: var(--r-md);
    text-decoration: none; border: none;
    box-shadow: 0 12px 32px -10px var(--em-glow);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease);
    position: relative; overflow: hidden;
    margin-bottom: 10px;
}
.cs-btn-book::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.14), transparent 55%);
    pointer-events: none;
}
.cs-btn-book:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 18px 40px -12px var(--em-glow); }

.cs-btn-wa {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; padding: 13px;
    background: transparent; border: 1.5px solid var(--border);
    border-radius: var(--r-md); color: var(--navy);
    font-family: var(--font-display); font-weight: 700; font-size: 14px;
    text-decoration: none; transition: all .2s ease;
}
.cs-btn-wa:hover { background: var(--bg); border-color: #25D366; color: #25D366; }
.cs-btn-wa i { color: #25D366; }

.cs-btn-unavail {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; padding: 16px;
    background: var(--bg); border: 1.5px solid var(--border);
    border-radius: var(--r-md); color: var(--muted);
    font-family: var(--font-display); font-weight: 700; font-size: 15px;
}

/* Related cars section */
.cs-related-section { padding: 72px 0 48px; border-top: 1px solid var(--border); margin-top: 64px; }
.cs-related-section h3 {
    font-family: var(--font-display); font-weight: 800;
    font-size: 22px; color: var(--navy); margin-bottom: 32px;
    display: flex; align-items: center; gap: 10px;
}
.cs-related-section h3 i { color: var(--em); }
</style>
@endpush

@section('content')
@php
    $statusClass = match($car->status) {
        'tersedia'    => 'available',
        'disewa'      => 'rented',
        default       => 'maintenance',
    };
    $statusLabel = match($car->status) {
        'tersedia'    => 'Tersedia',
        'disewa'      => 'Disewa',
        default       => 'Maintenance',
    };
@endphp

<div class="cs container py-4">

    {{-- Breadcrumb --}}
    <nav class="cs-crumb" aria-label="Breadcrumb">
        <a href="{{ route('public.home') }}"><i class="bi bi-house-door"></i> Beranda</a>
        <span class="cs-crumb-sep"><i class="bi bi-chevron-right"></i></span>
        <a href="{{ route('public.cars.index') }}">Armada</a>
        <span class="cs-crumb-sep"><i class="bi bi-chevron-right"></i></span>
        <span class="cs-crumb-current">{{ $car->brand }} {{ $car->name }}</span>
    </nav>

    <div class="row g-5 align-items-start">

        {{-- ── LEFT: Image ── --}}
        <div class="col-lg-6">
            <div class="cs-img-wrap">
                @if ($car->photo)
                    <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->brand }} {{ $car->name }}">
                @else
                    <div class="cs-img-no"><i class="bi bi-car-front"></i></div>
                @endif
                <div class="cs-img-overlay"></div>
                <div class="cs-price-floating">
                    <span class="amount">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                    <small>per hari</small>
                </div>
            </div>

            <div class="cs-plate-bar">
                <div class="cs-plate-text">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                    {{ $car->license_plate ?? 'B 0000 DRX' }}
                </div>
                <span class="cs-status {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>

            {{-- Quick specs pills --}}
            <div class="cs-quick-specs mt-3">
                <span class="cs-spec-pill"><i class="bi bi-gear-fill"></i> {{ ucfirst($car->transmission) }}</span>
                <span class="cs-spec-pill"><i class="bi bi-people-fill"></i> {{ $car->capacity }} Kursi</span>
                <span class="cs-spec-pill"><i class="bi bi-calendar3"></i> {{ $car->year }}</span>
                @if ($car->type)
                <span class="cs-spec-pill"><i class="bi bi-tag-fill"></i> {{ $car->type }}</span>
                @endif
                @if ($car->fuel_type)
                <span class="cs-spec-pill"><i class="bi bi-fuel-pump-fill"></i> {{ ucfirst($car->fuel_type) }}</span>
                @endif
            </div>
        </div>

        {{-- ── RIGHT: Detail panel ── --}}
        <div class="col-lg-6">
            <div class="cs-panel">
                <div class="cs-brand-tag">{{ $car->brand }}</div>
                <div class="cs-car-name">{{ $car->name }}</div>

                {{-- Spec table --}}
                <div class="cs-spec-table">
                    <div class="cs-spec-row">
                        <span class="cs-spec-idx">01</span>
                        <span class="cs-spec-label"><i class="bi bi-gear-fill"></i>Transmisi</span>
                        <span class="cs-spec-val">{{ ucfirst($car->transmission) }}</span>
                    </div>
                    @if ($car->fuel_type)
                    <div class="cs-spec-row">
                        <span class="cs-spec-idx">02</span>
                        <span class="cs-spec-label"><i class="bi bi-fuel-pump-fill"></i>Bahan Bakar</span>
                        <span class="cs-spec-val">{{ ucfirst($car->fuel_type) }}</span>
                    </div>
                    @endif
                    <div class="cs-spec-row">
                        <span class="cs-spec-idx">{{ $car->fuel_type ? '03' : '02' }}</span>
                        <span class="cs-spec-label"><i class="bi bi-people-fill"></i>Kapasitas</span>
                        <span class="cs-spec-val">{{ $car->capacity }} orang</span>
                    </div>
                    <div class="cs-spec-row">
                        <span class="cs-spec-idx">{{ $car->fuel_type ? '04' : '03' }}</span>
                        <span class="cs-spec-label"><i class="bi bi-calendar3"></i>Tahun</span>
                        <span class="cs-spec-val">{{ $car->year }}</span>
                    </div>
                    @if ($car->type)
                    <div class="cs-spec-row">
                        <span class="cs-spec-idx">{{ $car->fuel_type ? '05' : '04' }}</span>
                        <span class="cs-spec-label"><i class="bi bi-tag-fill"></i>Jenis</span>
                        <span class="cs-spec-val">{{ $car->type }}</span>
                    </div>
                    @endif
                </div>

                {{-- Description --}}
                @if ($car->description)
                <div class="cs-desc">
                    {{ $car->description }}
                </div>
                @endif

                {{-- Price --}}
                <div class="cs-price-box">
                    <div>
                        <div class="cs-price-label">Harga Sewa</div>
                        <div class="cs-price-amount">
                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                            <small>/ hari</small>
                        </div>
                    </div>
                    <i class="bi bi-tag-fill" style="font-size:28px;color:rgba(255,255,255,.25);position:relative;z-index:1;"></i>
                </div>

                {{-- Trust pills --}}
                <div class="cs-trust-pills">
                    <span class="cs-trust-pill"><i class="bi bi-shield-fill-check"></i> Full Asuransi</span>
                    <span class="cs-trust-pill"><i class="bi bi-geo-alt-fill"></i> Antar Jemput</span>
                    <span class="cs-trust-pill"><i class="bi bi-headset"></i> CS 24 Jam</span>
                    <span class="cs-trust-pill"><i class="bi bi-cash-coin"></i> Harga Transparan</span>
                </div>

                {{-- CTA --}}
                @if ($car->status === 'tersedia')
                    <a href="{{ route('public.rentals.create', $car) }}" class="cs-btn-book">
                        <i class="bi bi-calendar-check-fill"></i>
                        Sewa Mobil Ini Sekarang
                    </a>
                    <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik menyewa ' . $car->brand . ' ' . $car->name) }}"
                       class="cs-btn-wa" target="_blank">
                        <i class="bi bi-whatsapp"></i>
                        Tanya via WhatsApp
                    </a>
                @else
                    <div class="cs-btn-unavail mb-3">
                        <i class="bi bi-x-circle"></i>
                        Mobil Tidak Tersedia
                    </div>
                    <a href="{{ route('public.cars.index') }}" class="cs-btn-wa">
                        <i class="bi bi-arrow-left"></i>
                        Lihat Mobil Lain
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Related cars --}}
    <div class="cs-related-section">
        <h3><i class="bi bi-grid-3x3-gap-fill"></i> Mobil Lainnya</h3>
        <div class="text-center">
            <a href="{{ route('public.cars.index') }}" class="rm-btn-em d-inline-flex" style="font-size:14px;padding:13px 28px;">
                <i class="bi bi-search"></i> Lihat Semua Armada
            </a>
        </div>
    </div>

</div>
@endsection