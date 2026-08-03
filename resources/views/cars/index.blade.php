@extends('layouts.app')

@section('title', 'Armada — DriveX Premium Car Rental')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   CARS INDEX — Emerald Premium Design
═══════════════════════════════════════════════════════════ */
.ci-page { color: var(--navy); }

/* ── Page header ── */
.ci-hero {
    background: linear-gradient(135deg, var(--navy, #0F172A) 0%, #1E293B 100%);
    position: relative; overflow: hidden;
    padding: 52px 0 56px;
    margin-bottom: 48px;
}

[data-theme="dark"] .ci-hero { background: linear-gradient(135deg, #050C1A 0%, #0A1628 100%); }

.ci-hero::before {
    content: '';
    position: absolute; top: -100px; right: -100px;
    width: 400px; height: 400px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.2), transparent 70%);
    pointer-events: none;
}

.ci-hero::after {
    content: '';
    position: absolute; bottom: -60px; left: -60px;
    width: 250px; height: 250px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,158,11,.08), transparent 70%);
    pointer-events: none;
}

.ci-hero-inner {
    position: relative; z-index: 1;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 24px;
}

.ci-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 11.5px; font-weight: 700;
    letter-spacing: .08em; text-transform: uppercase;
    color: var(--em-2); background: rgba(20,184,166,.12);
    border: 1px solid rgba(20,184,166,.25);
    padding: 5px 12px; border-radius: 999px;
    margin-bottom: 12px;
}

.ci-hero h1 {
    font-family: var(--font-display);
    font-weight: 800; font-size: clamp(24px, 3vw, 34px);
    color: #fff; margin: 0; letter-spacing: -.02em;
}

.ci-hero-sub { color: rgba(255,255,255,.6); font-size: 14.5px; margin-top: 6px; }

.ci-hero-count {
    display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
}

.ci-count-badge {
    display: flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.12);
    backdrop-filter: blur(8px);
    padding: 12px 20px; border-radius: var(--r-md);
}

.ci-count-badge strong {
    font-family: var(--font-display); font-size: 28px; font-weight: 800; color: #fff;
}

.ci-count-badge span { font-size: 12px; color: rgba(255,255,255,.6); display: block; }

/* Mobile filter toggle */
.ci-filter-toggle {
    display: none;
    align-items: center; gap: 8px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.15);
    color: #fff; font-weight: 600; font-size: 13.5px;
    padding: 10px 18px; border-radius: var(--r-sm);
    cursor: pointer; transition: background .18s ease;
}
.ci-filter-toggle:hover { background: rgba(255,255,255,.18); color: #fff; }

@media (max-width: 991px) { .ci-filter-toggle { display: inline-flex; } }

/* ── Sidebar Filter ── */
.ci-filter {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 22px;
    position: sticky; top: 80px;
    box-shadow: var(--sh-sm);
}

.ci-filter-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 20px; padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
}

.ci-filter-head h6 {
    font-family: var(--font-display); font-weight: 700;
    font-size: 14.5px; color: var(--navy); margin: 0;
    display: flex; align-items: center; gap: 7px;
}

.ci-filter-head h6 i { color: var(--em); }

.ci-filter-reset {
    font-size: 11.5px; font-weight: 600; color: var(--muted);
    text-decoration: none;
    transition: color .18s ease;
}
.ci-filter-reset:hover { color: var(--em); }

.ci-filter-section { margin-bottom: 18px; }

.ci-filter-label {
    font-size: 10.5px; font-weight: 800; text-transform: uppercase;
    letter-spacing: .08em; color: var(--muted);
    display: block; margin-bottom: 9px;
}

.ci-filter .form-control,
.ci-filter .form-select {
    border-radius: var(--r-sm);
    border: 1.5px solid var(--border);
    padding: 11px 14px; font-size: 13.5px;
    color: var(--navy); background: var(--bg);
    transition: border-color .18s ease, box-shadow .18s ease;
    outline: none;
}

.ci-filter .form-control:focus,
.ci-filter .form-select:focus {
    border-color: var(--em);
    box-shadow: 0 0 0 3px var(--em-glow);
}

.ci-filter .form-select option { background: var(--surface); }
[data-theme="dark"] .ci-filter .form-select option { background: var(--surface); }

/* Type chips */
.ci-chip-group { display: flex; flex-wrap: wrap; gap: 7px; }

.ci-chip {
    border: 1.5px solid var(--border);
    border-radius: 999px; padding: 7px 14px;
    font-size: 12.5px; font-weight: 600;
    color: var(--navy); background: var(--surface);
    cursor: pointer; transition: all .18s ease;
    text-decoration: none; display: inline-flex; align-items: center;
}

.ci-chip:hover { border-color: var(--em); color: var(--em); background: var(--em-3); }
.ci-chip.active {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    border-color: transparent; color: #fff;
    box-shadow: 0 4px 14px -6px var(--em-glow);
}

.ci-filter-divider { border-color: var(--border); margin: 18px 0; }

/* Buttons */
.ci-btn-apply {
    width: 100%; padding: 13px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; border: none; border-radius: var(--r-sm);
    font-family: var(--font-display); font-size: 14px; font-weight: 700;
    cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 7px;
    box-shadow: 0 6px 18px -8px var(--em-glow);
    transition: transform .2s var(--ease), box-shadow .2s var(--ease);
    margin-bottom: 8px;
}
.ci-btn-apply:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px var(--em-glow); }

.ci-btn-reset {
    width: 100%; padding: 11px;
    background: var(--bg); color: var(--muted);
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    font-size: 13.5px; font-weight: 600;
    cursor: pointer; transition: all .18s ease;
    display: flex; align-items: center; justify-content: center; gap: 7px;
    text-decoration: none;
}
.ci-btn-reset:hover { border-color: var(--border-2); color: var(--navy); }

@media (max-width: 991px) {
    .ci-filter {
        position: static;
        display: none;
        margin-bottom: 24px;
    }
    .ci-filter.is-open { display: block; }
}

/* ── Grid sort bar ── */
.ci-sort-bar {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px; margin-bottom: 24px;
}

.ci-results-count { font-size: 14px; color: var(--muted); }
.ci-results-count strong { color: var(--navy); font-weight: 700; }

.ci-sort-select {
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    padding: 9px 14px; font-size: 13.5px; color: var(--navy);
    background: var(--surface); outline: none;
    transition: border-color .18s ease;
}
.ci-sort-select:focus { border-color: var(--em); }

/* ── Car card ── */
.ci-car-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden; height: 100%;
    display: flex; flex-direction: column;
    transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .28s var(--ease);
}

.ci-car-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 24px 56px -16px rgba(15,118,110,.2);
    border-color: rgba(15,118,110,.3);
}

.ci-car-img {
    position: relative; overflow: hidden;
    aspect-ratio: 16 / 10;
    background: linear-gradient(135deg, var(--bg), var(--border));
}

.ci-car-img img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .5s var(--ease);
    display: block;
}

.ci-car-card:hover .ci-car-img img { transform: scale(1.07); }

.ci-car-no-img {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    color: var(--border-2); font-size: 40px;
}

.ci-price-tag {
    position: absolute; top: 12px; right: 12px;
    background: rgba(5,15,32,.88);
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 13px;
    padding: 7px 13px; border-radius: 10px;
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,.1);
}
.ci-price-tag small { color: rgba(255,255,255,.6); font-size: 10px; font-weight: 500; }

.ci-status-badge {
    position: absolute; top: 12px; left: 12px;
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 700;
    padding: 5px 10px; border-radius: 999px;
    backdrop-filter: blur(6px);
}

.ci-status-badge.available {
    background: rgba(34,197,94,.15);
    border: 1px solid rgba(34,197,94,.3);
    color: #22C55E;
}
.ci-status-badge.available::before {
    content: ''; width: 6px; height: 6px;
    border-radius: 50%; background: #22C55E;
}
.ci-status-badge.rented {
    background: rgba(100,116,139,.15);
    border: 1px solid rgba(100,116,139,.3);
    color: #94A3B8;
}
.ci-status-badge.maintenance {
    background: rgba(245,158,11,.15);
    border: 1px solid rgba(245,158,11,.3);
    color: #F59E0B;
}

.ci-car-body {
    padding: 18px 20px 20px;
    flex: 1; display: flex; flex-direction: column;
}

.ci-car-brand {
    font-size: 10.5px; font-weight: 800; text-transform: uppercase;
    letter-spacing: .07em; color: var(--em); margin-bottom: 4px;
}

.ci-car-name {
    font-family: var(--font-display); font-weight: 700;
    font-size: 16.5px; color: var(--navy); margin-bottom: 12px;
    line-height: 1.3;
}

.ci-car-specs {
    display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 16px;
}

.ci-car-spec {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11.5px; color: var(--muted);
    background: var(--bg); border: 1px solid var(--border);
    border-radius: 8px; padding: 4px 9px;
}
.ci-car-spec i { color: var(--em); font-size: 11px; }

.ci-car-footer {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px; margin-top: auto;
    padding-top: 16px; border-top: 1px solid var(--border);
}

.ci-car-price {
    font-family: var(--font-display); font-weight: 800;
    font-size: 18px; color: var(--em);
}
.ci-car-price small { font-size: 11px; color: var(--muted); font-weight: 500; }

.ci-car-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 12.5px;
    padding: 9px 16px; border-radius: var(--r-sm);
    text-decoration: none;
    box-shadow: 0 5px 16px -8px var(--em-glow);
    transition: all .2s var(--ease);
}
.ci-car-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 10px 24px -8px var(--em-glow); }

/* ── Empty state ── */
.ci-empty {
    border: 2px dashed var(--border);
    background: var(--surface); border-radius: var(--r-xl);
    padding: 64px 32px; text-align: center;
}
.ci-empty i { font-size: 48px; color: var(--em); opacity: .35; display: block; margin-bottom: 16px; }
.ci-empty h5 { font-family: var(--font-display); font-weight: 700; color: var(--navy); margin-bottom: 8px; }
.ci-empty p { color: var(--muted); font-size: 14.5px; }

/* ── Pagination ── */
.pagination .page-link {
    border-radius: var(--r-sm) !important; margin: 0 3px;
    color: var(--navy); border: 1.5px solid var(--border);
    background: var(--surface); font-weight: 500; font-size: 13.5px;
    transition: all .18s ease;
}
.pagination .page-link:hover { border-color: var(--em); color: var(--em); background: var(--em-3); }
.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    border-color: transparent; color: #fff;
    box-shadow: 0 4px 14px -6px var(--em-glow);
}
.pagination .page-item.disabled .page-link { opacity: .5; }

/* ── Reveal animation ── */
.ci-reveal {
    opacity: 0; transform: translateY(18px);
    transition: opacity .6s var(--ease), transform .6s var(--ease);
}
.ci-reveal.ci-in { opacity: 1; transform: translateY(0); }
.ci-reveal.ci-d1 { transition-delay: 60ms; }
.ci-reveal.ci-d2 { transition-delay: 120ms; }
.ci-reveal.ci-d3 { transition-delay: 180ms; }
</style>
@endpush

@section('content')
<div class="ci-page">

    {{-- ── Hero header ── --}}
    <div class="ci-hero">
        <div class="container">
            <div class="ci-hero-inner">
                <div>
                    <div class="ci-hero-eyebrow"><i class="bi bi-car-front-fill"></i> Armada DriveX</div>
                    <h1>Temukan Mobil <span style="color:var(--em-2);">Impian</span> Anda</h1>
                    <p class="ci-hero-sub">Pilih dari koleksi kendaraan premium kami yang terawat dan siap diantar ke lokasi Anda.</p>
                </div>
                <div class="ci-hero-count">
                    @if(method_exists($cars, 'total'))
                    <div class="ci-count-badge">
                        <i class="bi bi-car-front-fill" style="font-size:24px;color:var(--em-2);"></i>
                        <div>
                            <strong>{{ $cars->total() }}</strong>
                            <span>Mobil Tersedia</span>
                        </div>
                    </div>
                    @endif
                    <button type="button" class="ci-filter-toggle"
                        onclick="document.querySelector('.ci-filter').classList.toggle('is-open')">
                        <i class="bi bi-sliders"></i> Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">

            {{-- ── Sidebar Filter ── --}}
            <div class="col-lg-3">
                <form method="GET" action="{{ route('public.cars.index') }}" class="ci-filter">
                    <div class="ci-filter-head">
                        <h6><i class="bi bi-funnel-fill"></i> Filter Pencarian</h6>
                        <a href="{{ route('public.cars.index') }}" class="ci-filter-reset">Reset</a>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Cari Mobil</label>
                        <input type="text" name="search" class="form-control" placeholder="Nama atau merek..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Merek</label>
                        <select name="brand" class="form-select">
                            <option value="">Semua Merek</option>
                            @foreach ($brands ?? [] as $brand)
                                <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Transmisi</label>
                        <select name="transmission" class="form-select">
                            <option value="">Semua Transmisi</option>
                            <option value="manual" {{ request('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatic" {{ request('transmission') == 'automatic' ? 'selected' : '' }}>Otomatis</option>
                        </select>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Harga / Hari (Rp)</label>
                        <div class="d-flex gap-2">
                            <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}" min="0">
                            <input type="number" name="max_price" class="form-control" placeholder="Maks" value="{{ request('max_price') }}" min="0">
                        </div>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Kapasitas</label>
                        <select name="capacity" class="form-select">
                            <option value="">Semua Kapasitas</option>
                            @foreach ($capacities as $cap)
                                <option value="{{ $cap }}" {{ (string)request('capacity') === (string)$cap ? 'selected' : '' }}>{{ $cap }} Kursi</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Tahun</label>
                        <select name="year" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach ($years ?? [] as $year)
                                <option value="{{ $year }}" {{ (string)request('year') === (string)$year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="disewa"   {{ request('status') == 'disewa'   ? 'selected' : '' }}>Disewa</option>
                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>

                    <div class="ci-filter-section">
                        <label class="ci-filter-label">Jenis Kendaraan</label>
                        <div class="ci-chip-group">
                            <a href="{{ request()->fullUrlWithQuery(['type' => null]) }}"
                               class="ci-chip {{ !request('type') ? 'active' : '' }}">Semua</a>
                            @foreach (['SUV', 'MPV', 'Sedan', 'Pickup', 'Minibus'] as $type)
                                <a href="{{ request()->fullUrlWithQuery(['type' => $type]) }}"
                                   class="ci-chip {{ request('type') == $type ? 'active' : '' }}">{{ $type }}</a>
                            @endforeach
                        </div>
                    </div>

                    <hr class="ci-filter-divider">

                    <button type="submit" class="ci-btn-apply">
                        <i class="bi bi-search"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('public.cars.index') }}" class="ci-btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                    </a>
                </form>
            </div>

            {{-- ── Car grid ── --}}
            <div class="col-lg-9">

                @if ($cars->isEmpty())
                <div class="ci-empty">
                    <i class="bi bi-search"></i>
                    <h5>Tidak ada mobil ditemukan</h5>
                    <p>Coba ubah filter pencarian Anda atau reset filter untuk melihat semua pilihan.</p>
                    <a href="{{ route('public.cars.index') }}" class="rm-btn-em d-inline-flex mt-2" style="font-size:13.5px;padding:11px 22px;">
                        <i class="bi bi-arrow-counterclockwise"></i> Lihat Semua
                    </a>
                </div>
                @else

                {{-- Sort bar --}}
                <div class="ci-sort-bar">
                    @if(method_exists($cars, 'total'))
                    <p class="ci-results-count mb-0">
                        Menampilkan <strong>{{ $cars->count() }}</strong> dari <strong>{{ $cars->total() }}</strong> mobil
                    </p>
                    @endif
                </div>

                <div class="row g-4">
                    @foreach ($cars as $car)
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
                    <div class="col-md-6 col-xl-4 ci-reveal ci-d{{ ($loop->index % 3) + 1 }}">
                        <div class="ci-car-card">
                            <div class="ci-car-img">
                                @if ($car->photo)
                                    <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->brand }} {{ $car->name }}" loading="lazy">
                                @else
                                    <div class="ci-car-no-img"><i class="bi bi-car-front"></i></div>
                                @endif
                                <div class="ci-status-badge {{ $statusClass }}">{{ $statusLabel }}</div>
                                <div class="ci-price-tag">
                                    Rp {{ number_format($car->price_per_day, 0, ',', '.') }}<small>/hari</small>
                                </div>
                            </div>
                            <div class="ci-car-body">
                                <div class="ci-car-brand">{{ $car->brand }}</div>
                                <div class="ci-car-name">{{ $car->name }}</div>
                                <div class="ci-car-specs">
                                    <span class="ci-car-spec"><i class="bi bi-gear-fill"></i> {{ ucfirst($car->transmission) }}</span>
                                    <span class="ci-car-spec"><i class="bi bi-people-fill"></i> {{ $car->capacity }} Kursi</span>
                                    <span class="ci-car-spec"><i class="bi bi-calendar3"></i> {{ $car->year }}</span>
                                    @if ($car->type)
                                    <span class="ci-car-spec"><i class="bi bi-tag-fill"></i> {{ $car->type }}</span>
                                    @endif
                                </div>
                                <div class="ci-car-footer">
                                    <div class="ci-car-price">
                                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                        <small>/hari</small>
                                    </div>
                                    <a href="{{ route('public.cars.show', $car) }}" class="ci-car-btn">
                                        Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-5 d-flex justify-content-center">
                    {{ $cars->links() }}
                </div>

                @endif
            </div>
        </div>
    </div>

</div>

<script>
(function () {
    var items = document.querySelectorAll('.ci-reveal');
    if (!('IntersectionObserver' in window) || !items.length) {
        items.forEach(function (el) { el.classList.add('ci-in'); });
        return;
    }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { e.target.classList.add('ci-in'); io.unobserve(e.target); }
        });
    }, { threshold: 0.08 });
    items.forEach(function (el) { io.observe(el); });
})();
</script>
@endsection