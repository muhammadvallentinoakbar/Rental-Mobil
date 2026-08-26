@extends('layouts.admin')

@section('title', 'Detail Mobil — ' . $car->brand . ' ' . $car->name)

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   DETAIL MOBIL — Apple.com cinematic style
═══════════════════════════════════════════════ */
.cd-page { font-family: var(--font-body); }

/* ─── Hero / Header ─── */
.cd-hero {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    background: linear-gradient(160deg, #000 0%, #0a0a0c 60%, #000 100%);
    padding: 44px 48px 40px;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.cd-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(700px 360px at 80% -20%, rgba(0,113,227,.26), transparent 65%),
        radial-gradient(400px 300px at -10% 110%, rgba(10,132,255,.12), transparent 60%);
    pointer-events: none;
}

.cd-hero::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0,113,227,.35), transparent);
}

.cd-hero-inner {
    position: relative; z-index: 1;
}

.cd-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: #2997ff;
    margin-bottom: 14px;
}

.cd-hero-title {
    font-family: var(--font-display);
    font-size: clamp(22px, 3vw, 34px);
    font-weight: 700;
    color: #f5f5f7;
    margin: 0 0 8px;
    letter-spacing: -.03em;
    line-height: 1.1;
}

.cd-hero-sub {
    font-size: 14px;
    color: rgba(255,255,255,.52);
    margin: 0;
    max-width: 480px;
    line-height: 1.55;
}

.cd-btn-back {
    position: relative; z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 999px;
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(255,255,255,.1);
    color: #f5f5f7;
    font-family: var(--font-display);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all var(--t-fast) var(--ease);
    white-space: nowrap;
    backdrop-filter: blur(10px);
}

.cd-btn-back:hover {
    background: rgba(255,255,255,.12);
    border-color: rgba(255,255,255,.2);
    color: #fff;
    transform: translateY(-1px);
}

/* ─── Stat Strip ─── */
.cd-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) 40ms var(--ease) both;
}

@media (max-width: 900px) { .cd-stats { grid-template-columns: 1fr 1fr; } }
@media (max-width: 480px) { .cd-stats { grid-template-columns: 1fr 1fr; gap: 10px; } }

.cd-stat {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 20px 22px;
    display: flex; align-items: center; gap: 14px;
    position: relative; overflow: hidden;
    cursor: default;
    transition: transform var(--t-mid) var(--ease), box-shadow var(--t-mid) var(--ease);
}

.cd-stat::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px; opacity: 0;
    border-radius: 20px 20px 0 0;
    transition: opacity var(--t-fast) var(--ease);
}

.cd-stat:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(0,0,0,.06); }
.cd-stat:hover::after { opacity: 1; }

.cd-stat.brand::after { background: var(--orange); }
.cd-stat.green::after  { background: var(--success); }
.cd-stat.info::after   { background: var(--info); }
.cd-stat.warning::after{ background: var(--warning); }

.cd-stat-icon {
    width: 40px; height: 40px; border-radius: 12px;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
}

.cd-stat.brand .cd-stat-icon { background: rgba(0,113,227,.1); color: var(--orange); }
.cd-stat.green .cd-stat-icon { background: rgba(52,199,89,.1); color: var(--success); }
.cd-stat.info .cd-stat-icon  { background: rgba(10,132,255,.1); color: var(--info); }
.cd-stat.warning .cd-stat-icon{ background: rgba(255,159,10,.12); color: var(--warning); }

.cd-stat-value {
    font-family: var(--font-display);
    font-weight: 700; font-size: 22px;
    color: var(--navy); line-height: 1.1;
    letter-spacing: -.02em;
    overflow-wrap: anywhere;
}
[data-theme="dark"] .cd-stat-value { color: #F5F5F7; }

.cd-stat-label {
    font-size: 11.5px;
    color: var(--navy-muted);
    margin-top: 4px;
}

/* ─── Top Grid ─── */
.cd-top {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
    align-items: start;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

@media (max-width: 900px) { .cd-top { grid-template-columns: 1fr; } }

/* ─── Photo ─── */
.cd-photo-wrap {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--border);
    box-shadow: 0 8px 30px rgba(0,0,0,.08);
    background: linear-gradient(135deg, var(--surface-2), var(--border));
}

.cd-photo-wrap img {
    width: 100%;
    aspect-ratio: 16/11;
    object-fit: cover;
    display: block;
    transition: transform var(--t-slow) var(--ease);
}

.cd-photo-wrap:hover img { transform: scale(1.035); }

.cd-photo-placeholder {
    width: 100%;
    aspect-ratio: 16/11;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy-muted);
    font-size: 56px;
}

.cd-photo-gradient {
    position: absolute;
    inset: auto 0 0 0;
    height: 90px;
    background: linear-gradient(to top, rgba(0,0,0,.5), transparent);
    pointer-events: none;
}

.cd-photo-plate {
    position: absolute;
    left: 20px;
    bottom: 20px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.95);
    color: #1d1d1f;
    font-family: 'Courier New', monospace;
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 1.5px;
    padding: 8px 16px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,.2);
    backdrop-filter: blur(8px);
}

.cd-photo-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,.95);
    color: var(--success);
    font-size: 11.5px;
    font-weight: 700;
    padding: 8px 16px;
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(0,0,0,.14);
    backdrop-filter: blur(8px);
}

.cd-photo-price {
    position: absolute;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, var(--orange, #0071E3), var(--orange-deep, #0058B0));
    color: #fff;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 15px;
    padding: 10px 20px;
    border-radius: 999px;
    box-shadow: 0 8px 24px rgba(0,113,227,.5);
}

.cd-photo-price span { font-weight: 500; font-size: 11px; opacity: .85; }

/* ─── Feature Grid ─── */
.cd-features {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-top: 20px;
}

@media (max-width: 560px) { .cd-features { grid-template-columns: repeat(2, 1fr); } }

.cd-feature {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 16px 12px;
    text-align: center;
    transition: all var(--t-fast) var(--ease);
}

.cd-feature:hover { border-color: rgba(0,113,227,.3); transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,.04); }

.cd-feature-icon {
    width: 38px; height: 38px;
    margin: 0 auto 10px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(0,113,227,.08);
    color: var(--orange, #0071E3);
    font-size: 17px;
}

.cd-feature-label {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--navy-muted);
    font-weight: 700;
    margin: 0;
}

.cd-feature-value {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 14px;
    color: var(--navy);
    margin: 4px 0 0;
    overflow-wrap: anywhere;
}
[data-theme="dark"] .cd-feature-value { color: #f5f5f7; }

/* ─── Info Card ─── */
.cd-info-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 4px 20px rgba(0,0,0,.03);
    position: sticky;
    top: 20px;
}

.cd-car-title {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 700;
    color: var(--navy);
    margin: 0 0 4px;
    letter-spacing: -.02em;
}
[data-theme="dark"] .cd-car-title { color: #f5f5f7; }

.cd-car-year { font-weight: 500; color: var(--navy-muted); font-size: 18px; }

.cd-car-sub {
    font-size: 13.5px;
    color: var(--navy-muted);
    margin: 0 0 24px;
    display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
}

/* ─── Status Badge ─── */
.cd-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    white-space: nowrap;
    flex-shrink: 0;
}

.cd-status .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

.cd-status.st-tersedia    { background: rgba(52,199,89,.12); color: #1e8e46; }
.cd-status.st-disewa      { background: rgba(0,113,227,.10); color: var(--orange-deep); }
.cd-status.st-maintenance { background: rgba(255,59,48,.10); color: var(--danger); }

[data-theme="dark"] .cd-status.st-tersedia   { background: rgba(52,199,89,.18); color: #6FE79A; }
[data-theme="dark"] .cd-status.st-disewa     { background: rgba(0,113,227,.22); color: #409CFF; }
[data-theme="dark"] .cd-status.st-maintenance{ background: rgba(255,59,48,.18); color: #FF8079; }


/* ─── Price Block ─── */
.cd-price-block {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px 22px;
    margin-bottom: 24px;
}

.cd-price-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}

.cd-price-main {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 28px;
    color: var(--navy);
    letter-spacing: -.02em;
}
[data-theme="dark"] .cd-price-main { color: #f5f5f7; }

.cd-price-main span { font-family: var(--font-body); font-size: 13px; font-weight: 600; color: var(--navy-muted); letter-spacing: normal; }

/* ─── Description ─── */
.cd-desc {
    font-size: 14px;
    line-height: 1.7;
    color: var(--navy-soft);
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 18px 20px;
    margin-bottom: 24px;
    overflow-wrap: anywhere;
}
[data-theme="dark"] .cd-desc { color: #E5E5E7; }

.cd-desc-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--navy-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
    margin: 0 0 8px;
    display: flex; align-items: center; gap: 6px;
}

/* ─── Actions ─── */
.cd-actions { display: flex; gap: 12px; flex-wrap: wrap; }

.cd-btn-primary {
    font-family: var(--font-display);
    font-weight: 600;
    font-size: 14.5px;
    color: #fff;
    background: var(--orange, #0071E3);
    border: none;
    border-radius: 999px;
    padding: 14px 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex: 1;
    box-shadow: 0 4px 14px rgba(0,113,227,.35);
    transition: all var(--t-fast) var(--ease);
    text-decoration: none;
}

.cd-btn-primary:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,113,227,.45); background: var(--orange-deep); }

.cd-btn-secondary {
    font-family: var(--font-display);
    font-weight: 600;
    font-size: 14.5px;
    color: var(--navy);
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: 999px;
    padding: 14px 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all var(--t-fast) var(--ease);
    text-decoration: none;
}
[data-theme="dark"] .cd-btn-secondary { color: #f5f5f7; }

.cd-btn-secondary:hover { color: var(--navy); background: var(--surface-2); border-color: var(--navy-soft); transform: translateY(-1px); }

/* ─── History Table ─── */
.cd-history {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,.03);
    animation: fadeUp var(--t-slow) 140ms var(--ease) both;
}

.cd-history-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 24px 28px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
}

.cd-history-head-left { display: flex; align-items: center; gap: 14px; }

.cd-history-icon {
    width: 40px; height: 40px;
    border-radius: 12px;
    flex-shrink: 0;
    background: rgba(0,113,227,.1);
    display: flex; align-items: center; justify-content: center;
    color: var(--orange, #0071E3);
    font-size: 18px;
}

.cd-history-title {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 16px;
    margin: 0;
    color: var(--navy);
}
[data-theme="dark"] .cd-history-title { color: #f5f5f7; }

.cd-history-sub {
    font-size: 12.5px;
    color: var(--navy-muted);
    margin: 2px 0 0;
}

.cd-history-search {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 10px 18px;
    font-size: 13px;
    color: var(--navy-muted);
    min-width: 240px;
    transition: all var(--t-fast) var(--ease);
}

.cd-history-search:focus-within {
    border-color: rgba(0,113,227,.4);
    box-shadow: 0 0 0 4px rgba(0,113,227,.1);
}

.cd-history-search i { color: var(--navy-muted); font-size: 14px; }
.cd-history-search input { 
    border: none; background: transparent; outline: none; width: 100%; color: var(--navy); font-size: 13px;
}
[data-theme="dark"] .cd-history-search input { color: #f5f5f7; }

.cd-table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

.cd-table { width: 100%; min-width: 600px; border-collapse: collapse; }

.cd-table thead th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--navy-muted);
    background: transparent;
    padding: 16px 28px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.cd-table tbody td {
    padding: 18px 28px;
    font-size: 14px;
    color: var(--navy);
    border-bottom: 1px solid var(--border-soft);
    vertical-align: middle;
}
[data-theme="dark"] .cd-table tbody td { color: #e5e5e7; }

.cd-table tbody tr:last-child td { border-bottom: none; }
.cd-table tbody tr { transition: background var(--t-fast) var(--ease); }
.cd-table tbody tr:hover td { background: var(--surface-2); }

/* ─── Rental Status Badge ─── */
.rs-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 999px;
    white-space: nowrap;
}

.rs-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.rs-badge.rs-menunggu      { background: var(--surface-2); color: var(--navy-muted); }
.rs-badge.rs-diproses      { background: rgba(10,132,255,.1); color: var(--info); }
.rs-badge.rs-sedang_disewa { background: rgba(0,113,227,.10); color: var(--orange-deep); }
.rs-badge.rs-selesai       { background: rgba(52,199,89,.12); color: #1e8e46; }
.rs-badge.rs-dibatalkan    { background: rgba(255,59,48,.1); color: var(--danger); }

[data-theme="dark"] .rs-badge.rs-menunggu      { background: #2C2C2E; color: #8E8E93; }
[data-theme="dark"] .rs-badge.rs-selesai       { background: rgba(52,199,89,.18); color: #6FE79A; }

.cd-empty {
    text-align: center;
    color: var(--navy-muted);
    padding: 50px 24px;
    font-size: 14px;
}
</style>
@endpush

@section('content')
@php
    $statusClass = $car->status == 'tersedia' ? 'st-tersedia' : ($car->status == 'disewa' ? 'st-disewa' : 'st-maintenance');
    $totalRentals = $car->rentals->count();
    $totalRevenue = $car->rentals->sum('total_price');
    $avgDuration  = $totalRentals > 0 ? round($car->rentals->avg('duration_days')) : 0;
    $completedCount = $car->rentals->where('status', 'selesai')->count();
@endphp

<div class="cd-page">
    
    {{-- ─── HERO HEADER ─── --}}
    <div class="cd-hero">
        <div class="cd-hero-inner">
            <div class="cd-hero-eyebrow">
                <i class="bi bi-car-front-fill"></i> Detail Unit
            </div>
            <h2 class="cd-hero-title">{{ $car->brand }} {{ $car->name }}</h2>
            <p class="cd-hero-sub">Informasi lengkap spesifikasi, performa, dan riwayat penyewaan untuk unit kendaraan ini.</p>
        </div>
        <a href="{{ route('admin.mobil.index') }}" class="cd-btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- ─── QUICK STATS ─── --}}
    <div class="cd-stats">
        <div class="cd-stat brand">
            <div class="cd-stat-icon"><i class="bi bi-receipt"></i></div>
            <div>
                <p class="cd-stat-value">{{ $totalRentals }}</p>
                <p class="cd-stat-label">Total Transaksi</p>
            </div>
        </div>
        <div class="cd-stat green">
            <div class="cd-stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div>
                <p class="cd-stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="cd-stat-label">Total Pendapatan</p>
            </div>
        </div>
        <div class="cd-stat info">
            <div class="cd-stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div>
                <p class="cd-stat-value">{{ $avgDuration }} hari</p>
                <p class="cd-stat-label">Rata-rata Durasi</p>
            </div>
        </div>
        <div class="cd-stat warning">
            <div class="cd-stat-icon"><i class="bi bi-check2-circle"></i></div>
            <div>
                <p class="cd-stat-value">{{ $completedCount }}</p>
                <p class="cd-stat-label">Sewa Selesai</p>
            </div>
        </div>
    </div>

    {{-- ─── TOP GRID ─── --}}
    <div class="cd-top">
        {{-- Kiri: Foto & Fitur --}}
        <div>
            <div class="cd-photo-wrap">
                @if ($car->photo)
                    <img src="{{ asset('storage/'.$car->photo) }}" alt="{{ $car->brand }} {{ $car->name }}" loading="lazy">
                @else
                    <div class="cd-photo-placeholder">
                        <i class="bi bi-car-front"></i>
                    </div>
                @endif
                <div class="cd-photo-gradient"></div>
                
                <span class="cd-photo-plate">
                    <i class="bi bi-123"></i> {{ $car->license_plate }}
                </span>
            </div>

            <div class="cd-features">
                <div class="cd-feature">
                    <div class="cd-feature-icon"><i class="bi bi-gear-wide-connected"></i></div>
                    <p class="cd-feature-label">Transmisi</p>
                    <p class="cd-feature-value">{{ ucfirst($car->transmission) }}</p>
                </div>
                <div class="cd-feature">
                    <div class="cd-feature-icon"><i class="bi bi-fuel-pump-fill"></i></div>
                    <p class="cd-feature-label">Bahan Bakar</p>
                    <p class="cd-feature-value">{{ ucfirst($car->fuel_type) }}</p>
                </div>
                <div class="cd-feature">
                    <div class="cd-feature-icon"><i class="bi bi-people-fill"></i></div>
                    <p class="cd-feature-label">Kapasitas</p>
                    <p class="cd-feature-value">{{ $car->capacity }} Orang</p>
                </div>
                <div class="cd-feature">
                    <div class="cd-feature-icon"><i class="bi bi-calendar-event"></i></div>
                    <p class="cd-feature-label">Tahun</p>
                    <p class="cd-feature-value">{{ $car->year }}</p>
                </div>
            </div>

            @if ($car->description)
            <div class="cd-desc">
                <p class="cd-desc-label"><i class="bi bi-info-circle" style="color:var(--orange, #0071E3);"></i> Deskripsi Unit</p>
                {{ $car->description }}
            </div>
            @endif
        </div>

        {{-- Kanan: Info Card --}}
        <div class="cd-info-card">
            <h4 class="cd-car-title">
                {{ $car->brand }} {{ $car->name }} <span class="cd-car-year">({{ $car->year }})</span>
            </h4>
            <div class="cd-car-sub">
                <span><i class="bi bi-gear"></i> {{ ucfirst($car->transmission) }}</span> &middot; 
                <span><i class="bi bi-fuel-pump"></i> {{ ucfirst($car->fuel_type) }}</span>
            </div>

            <div class="cd-price-block">
                <div class="cd-price-row">
                    <div class="cd-price-main">Rp {{ number_format($car->price_per_day, 0, ',', '.') }} <span>/ hari</span></div>
                    <span class="cd-status {{ $statusClass }}"><span class="dot"></span>{{ ucfirst($car->status) }}</span>
                </div>
            </div>

            <div class="cd-actions">
                <a href="{{ route('admin.mobil.edit', $car) }}" class="cd-btn-primary">
                    <i class="bi bi-pencil-square"></i> Edit Mobil
                </a>
                <form action="{{ route('admin.mobil.destroy', $car) }}" method="POST" class="form-delete" style="flex:1; display:flex;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="cd-btn-secondary" style="width:100%; color:var(--danger); border-color:var(--danger-light);">
                        <i class="bi bi-trash3"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ─── RIWAYAT PENYEWAAN ─── --}}
    <div class="cd-history">
        <div class="cd-history-head">
            <div class="cd-history-head-left">
                <div class="cd-history-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <p class="cd-history-title">Riwayat Penyewaan</p>
                    <p class="cd-history-sub">{{ $totalRentals }} transaksi untuk unit ini</p>
                </div>
            </div>
            @if ($totalRentals > 0)
            <div class="cd-history-search">
                <i class="bi bi-search"></i>
                <input type="text" id="search-history" placeholder="Cari penyewa...">
            </div>
            @endif
        </div>

        <div class="cd-table-scroll">
            <table class="cd-table" id="history-table">
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Periode Sewa</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($car->rentals as $rental)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:34px;height:34px;border-radius:10px;background:rgba(0,113,227,.1);color:var(--orange);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($rental->renter->name, 0, 1)) }}
                                </div>
                                <span style="font-weight:600;font-size:14px;">{{ $rental->renter->name }}</span>
                            </div>
                        </td>
                        <td style="font-size:13.5px;white-space:nowrap;">
                            {{ $rental->start_date->format('d M Y') }} &mdash; {{ $rental->end_date->format('d M Y') }}
                        </td>
                        <td style="font-size:13.5px;">{{ $rental->duration_days }} hari</td>
                        <td style="font-family:var(--font-display);font-weight:700;font-size:14px;color:var(--navy);white-space:nowrap;">
                            Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="rs-badge rs-{{ $rental->status }}">
                                <span class="dot"></span>
                                {{ str_replace('_', ' ', ucfirst($rental->status)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="cd-empty">
                            <i class="bi bi-inboxes" style="font-size:42px;display:block;margin-bottom:12px;opacity:.25;"></i>
                            Belum ada riwayat penyewaan untuk unit ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Simple table search filter
    const searchInput = document.getElementById('search-history');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#history-table tbody tr');
            
            rows.forEach(row => {
                if(row.querySelector('.cd-empty')) return; // skip empty state
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }
</script>
@endpush