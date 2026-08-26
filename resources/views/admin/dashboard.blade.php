@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   DASHBOARD — Apple.com cinematic editorial style
═══════════════════════════════════════════════ */

/* ─── Welcome Hero — cinematic dark gradient ─── */
.welcome-hero {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    background: linear-gradient(160deg, #000 0%, #0a0a0c 60%, #000 100%);
    padding: 44px 48px 40px;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.welcome-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(700px 360px at 80% -20%, rgba(0,113,227,.28), transparent 65%),
        radial-gradient(400px 300px at -10% 110%, rgba(10,132,255,.14), transparent 60%);
    pointer-events: none;
}

.welcome-hero::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0,113,227,.35), transparent);
}

.welcome-hero-inner {
    position: relative; z-index: 1;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 28px;
}

.welcome-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: #2997ff;
    margin-bottom: 14px;
}
.welcome-live {
    width: 7px; height: 7px; border-radius: 50%;
    background: #34C759;
    box-shadow: 0 0 0 3px rgba(52,199,89,.2);
    animation: livePulse 2s ease-in-out infinite;
    flex-shrink: 0;
}
@keyframes livePulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(52,199,89,.2); }
    50%       { box-shadow: 0 0 0 7px rgba(52,199,89,.04); }
}

.welcome-title {
    font-family: var(--font-display);
    font-size: clamp(24px, 3vw, 36px);
    font-weight: 700;
    color: #f5f5f7;
    margin: 0 0 8px;
    letter-spacing: -.03em;
    line-height: 1.1;
}

.welcome-sub {
    font-size: 14.5px;
    color: rgba(255,255,255,.55);
    margin: 0;
    line-height: 1.5;
}

.welcome-date {
    font-size: 12px;
    color: rgba(255,255,255,.35);
    margin-top: 18px;
    display: flex; align-items: center; gap: 6px;
}

/* Mini stats in hero */
.welcome-mini-stats {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.wms-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 14px 20px;
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px;
    min-width: 110px;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}
.wms-item:hover {
    background: rgba(255,255,255,.09);
    border-color: rgba(255,255,255,.16);
}

.wms-value {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    color: #f5f5f7;
    letter-spacing: -.02em;
}
.wms-label {
    font-size: 10.5px;
    color: rgba(255,255,255,.45);
    text-transform: uppercase;
    letter-spacing: .06em;
    font-weight: 600;
}

/* ─── Quick Actions ─── */
.qa-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 24px;
}

.qa-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 9px 18px;
    border-radius: 999px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    font-size: 13px; font-weight: 600;
    color: var(--navy);
    text-decoration: none;
    transition: all var(--t-fast) var(--ease);
}
.qa-btn i { font-size: 14px; color: var(--orange); }
.qa-btn:hover {
    background: var(--orange-light);
    border-color: transparent;
    color: var(--orange-deep);
    transform: translateY(-1px);
}
.qa-btn.qa-primary {
    background: var(--orange); color: #fff;
    border-color: transparent;
    box-shadow: 0 2px 12px rgba(0,113,227,.28);
}
.qa-btn.qa-primary i { color: #fff; }
.qa-btn.qa-primary:hover { background: var(--orange-deep); color: #fff; opacity: 1; }

/* ─── Stat Cards ─── */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 24px;
}

.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 22px 24px;
    position: relative;
    overflow: hidden;
    transition: transform var(--t-mid) var(--ease), box-shadow var(--t-mid) var(--ease), border-color var(--t-mid) var(--ease);
    animation: fadeUp var(--t-slow) var(--ease) both;
    cursor: default;
}
.stat-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    opacity: 0;
    transition: opacity var(--t-fast) var(--ease);
    border-radius: 20px 20px 0 0;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,.07); }
.stat-card:hover::after { opacity: 1; }

.stat-card.orange::after { background: var(--orange); }
.stat-card.green::after  { background: var(--success); }
.stat-card.blue::after   { background: var(--info); }
.stat-card.warning::after{ background: var(--warning); }
.stat-card.danger::after { background: var(--danger); }
.stat-card.navy::after   { background: #1D1D1F; }

.stat-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    margin-bottom: 18px;
}
.stat-card.orange .stat-icon { background: rgba(0,113,227,.1); color: var(--orange); }
.stat-card.green  .stat-icon { background: rgba(52,199,89,.1); color: var(--success); }
.stat-card.blue   .stat-icon { background: rgba(10,132,255,.1); color: var(--info); }
.stat-card.warning .stat-icon{ background: rgba(255,159,10,.12); color: var(--warning); }
.stat-card.danger .stat-icon { background: rgba(255,59,48,.1); color: var(--danger); }
.stat-card.navy   .stat-icon { background: var(--surface-2); color: var(--navy); }

[data-theme="dark"] .stat-card.navy .stat-icon { color: #F5F5F7; }

.stat-label {
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .06em;
    color: var(--navy-muted); margin-bottom: 4px;
}
.stat-value {
    font-family: var(--font-display);
    font-size: 30px; font-weight: 700;
    color: var(--navy); line-height: 1.05;
    margin-bottom: 12px; letter-spacing: -.04em;
}
[data-theme="dark"] .stat-value { color: #F5F5F7; }

.stat-trend {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 11.5px; font-weight: 700;
    padding: 3px 10px; border-radius: 999px;
}
.stat-trend.up      { background: rgba(52,199,89,.12); color: #1e8e46; }
.stat-trend.down    { background: rgba(255,59,48,.10); color: var(--danger); }
.stat-trend.neutral { background: rgba(0,113,227,.10); color: var(--orange-deep); }

[data-theme="dark"] .stat-trend.up   { color: #6FE79A; }
[data-theme="dark"] .stat-trend.down { color: #FF8079; }

/* ─── Section Cards ─── */
.section-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 20px;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.section-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    gap: 12px; flex-wrap: wrap;
}
.section-head-left { display: flex; align-items: center; gap: 12px; }
.section-head-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; flex-shrink: 0;
}
.section-head-icon.orange { background: rgba(0,113,227,.1); color: var(--orange); }
.section-head-icon.green  { background: rgba(52,199,89,.1); color: var(--success); }
.section-head-icon.blue   { background: rgba(10,132,255,.1); color: var(--info); }
.section-head-icon.navy   { background: var(--surface-2); color: var(--navy); }

.section-title {
    font-family: var(--font-display);
    font-size: 14.5px; font-weight: 700; color: var(--navy); margin: 0;
    letter-spacing: -.01em;
}
[data-theme="dark"] .section-title { color: #F5F5F7; }

.section-sub { font-size: 11.5px; color: var(--navy-muted); margin: 2px 0 0; }
.section-body { padding: 22px 24px 26px; }
.section-link {
    font-size: 12.5px; font-weight: 600; color: var(--orange);
    display: inline-flex; align-items: center; gap: 4px;
    text-decoration: none; transition: gap var(--t-fast) var(--ease);
    white-space: nowrap;
}
.section-link:hover { gap: 8px; color: var(--orange-deep); }

/* ─── Chart Wrappers ─── */
.chart-wrap { position: relative; height: 260px; }
.donut-wrap { position: relative; height: 220px; display: flex; align-items: center; justify-content: center; }
.chart-skeleton {
    position: absolute; inset: 0;
    background: linear-gradient(90deg, var(--surface-2) 25%, var(--border) 50%, var(--surface-2) 75%);
    background-size: 200% 100%;
    animation: shimmer 1.4s ease-in-out infinite;
    border-radius: var(--radius-md);
    transition: opacity .3s var(--ease);
}
.chart-skeleton.hide { opacity: 0; pointer-events: none; }
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

.chart-legend { display: flex; flex-wrap: wrap; gap: 10px 16px; margin-top: 14px; }
.legend-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--navy-muted); font-weight: 500; }
.legend-dot { width: 9px; height: 9px; border-radius: 3px; flex-shrink: 0; }

/* ─── Popular Cars ─── */
.popular-item { margin-bottom: 16px; }
.popular-item:last-child { margin-bottom: 0; }
.popular-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 7px; }
.popular-name { font-size: 13px; font-weight: 600; color: var(--navy); }
[data-theme="dark"] .popular-name { color: #E5E5E7; }
.popular-rank { color: var(--orange); font-weight: 800; margin-right: 5px; }
.popular-count {
    font-size: 11.5px; font-weight: 700; color: var(--navy-muted);
    background: var(--surface-2); padding: 2px 10px; border-radius: 999px;
}
.popular-bar { height: 6px; background: var(--surface-2); border-radius: 999px; overflow: hidden; }
.popular-fill {
    height: 100%; border-radius: 999px;
    background: linear-gradient(90deg, var(--orange), #2997ff);
    transition: width 1.2s cubic-bezier(.4,0,.2,1); width: 0;
}

/* ─── Activity Timeline ─── */
.timeline { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0; }
.timeline-item { display: flex; gap: 14px; position: relative; padding-bottom: 20px; }
.timeline-item:last-child { padding-bottom: 0; }
.timeline-item:not(:last-child)::after {
    content: ''; position: absolute; left: 17px; top: 36px; bottom: 0;
    width: 1px; background: var(--border);
}
.timeline-dot {
    width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; flex-shrink: 0; position: relative; z-index: 1;
    border: 2px solid var(--surface);
}
.timeline-dot.orange   { background: rgba(0,113,227,.10); color: var(--orange); }
.timeline-dot.green    { background: rgba(52,199,89,.10); color: var(--success); }
.timeline-dot.blue     { background: rgba(10,132,255,.10); color: var(--info); }
.timeline-dot.navy     { background: var(--surface-2); color: var(--navy); }
.timeline-dot.warning  { background: rgba(255,159,10,.12); color: var(--warning); }
.timeline-content { flex: 1; min-width: 0; padding-top: 4px; }
.timeline-text { font-size: 13px; font-weight: 500; color: var(--navy); margin-bottom: 3px; line-height: 1.45; }
[data-theme="dark"] .timeline-text { color: #E5E5E7; }
.timeline-time { font-size: 11px; color: var(--navy-muted); display: flex; align-items: center; gap: 4px; }

/* ─── Recent Rental Table ─── */
.rental-table { width: 100%; border-collapse: collapse; }
.rental-table th {
    font-size: 10.5px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .05em; color: var(--navy-muted); padding: 10px 16px;
    background: transparent; border-bottom: 1px solid var(--border); white-space: nowrap;
}
.rental-table td {
    padding: 13px 16px; font-size: 13px; color: var(--navy);
    border-bottom: 1px solid var(--border-soft); vertical-align: middle;
}
.rental-table tbody tr:last-child td { border-bottom: none; }
.rental-table tbody tr { transition: background var(--t-fast) var(--ease); }
.rental-table tbody tr:hover td { background: var(--surface-2); }
[data-theme="dark"] .rental-table td { color: #E5E5E7; }
.renter-cell { display: flex; align-items: center; gap: 10px; }
.renter-avatar {
    width: 32px; height: 32px; border-radius: 999px;
    background: linear-gradient(135deg, var(--orange), #2997ff);
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 12.5px; font-weight: 700; flex-shrink: 0;
}
.renter-name { font-weight: 600; font-size: 13px; }
.renter-email { font-size: 11px; color: var(--navy-muted); }

/* ─── Empty state ─── */
.empty-state { text-align: center; padding: 32px 16px; color: var(--navy-muted); }
.empty-state i { font-size: 28px; display: block; margin-bottom: 8px; opacity: .3; }
.empty-state p { margin: 0 0 12px; font-size: 13px; }
.empty-state a { font-size: 12.5px; font-weight: 600; color: var(--orange); text-decoration: none; }
.empty-state a:hover { color: var(--orange-deep); }

/* ─── Responsive ─── */
@media (max-width: 768px) {
    .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stat-value { font-size: 24px; }
    .welcome-hero { padding: 28px 24px 24px; border-radius: 18px; }
    .welcome-title { font-size: 22px; }
    .section-body { padding: 16px; }
    .welcome-mini-stats { width: 100%; }
    .wms-item { flex: 1; min-width: 90px; }
}
@media (max-width: 480px) {
    .stat-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .rental-table thead { display: none; }
    .rental-table, .rental-table tbody, .rental-table tr, .rental-table td { display: block; width: 100%; }
    .rental-table tr { border: 1px solid var(--border); border-radius: var(--radius-md); margin-bottom: 12px; padding: 10px 14px; }
    .rental-table td { border: none; padding: 6px 0; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
    .rental-table td::before { content: attr(data-label); font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--navy-muted); flex-shrink: 0; }
    .rental-table td:first-child::before { display: none; }
}
</style>
@endpush

@section('content')
<div class="db">

{{-- Welcome Hero --}}
<div class="welcome-hero">
    <div class="welcome-hero-inner">
        <div>
            <div class="welcome-eyebrow">
                <span class="welcome-live"></span>
                DriveX Admin — Live Dashboard
            </div>
            <h2 class="welcome-title">Selamat Datang, Admin 👋</h2>
            <p class="welcome-sub">Ringkasan performa bisnis rental mobil Anda hari ini.</p>
            <p class="welcome-date">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                {{ now()->translatedFormat('l, d F Y — H:i') }} WIB
            </p>
        </div>
        <div class="welcome-mini-stats">
            <div class="wms-item">
                <span class="wms-value">{{ $stats['available_cars'] }}</span>
                <span class="wms-label">Mobil Tersedia</span>
            </div>
            <div class="wms-item">
                <span class="wms-value">{{ $stats['active_rentals'] }}</span>
                <span class="wms-label">Sedang Disewa</span>
            </div>
            <div class="wms-item">
                <span class="wms-value">{{ $stats['pending_rentals'] }}</span>
                <span class="wms-label">Perlu Diproses</span>
            </div>
            <div class="wms-item">
                <span class="wms-value">{{ $stats['total_renters'] }}</span>
                <span class="wms-label">Total Penyewa</span>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="qa-row">
    @if (Route::has('admin.transaksi.create'))
        <a href="{{ route('admin.transaksi.create') }}" class="qa-btn qa-primary">
            <i class="bi bi-plus-circle-fill" aria-hidden="true"></i> Buat Transaksi
        </a>
    @endif
    @if (Route::has('admin.mobil.create'))
        <a href="{{ route('admin.mobil.create') }}" class="qa-btn">
            <i class="bi bi-car-front" aria-hidden="true"></i> Tambah Mobil
        </a>
    @endif
    @if (Route::has('admin.penyewa.index'))
        <a href="{{ route('admin.penyewa.index') }}" class="qa-btn">
            <i class="bi bi-people" aria-hidden="true"></i> Data Penyewa
        </a>
    @endif
    <a href="{{ route('admin.transaksi.index') }}" class="qa-btn">
        <i class="bi bi-list-check" aria-hidden="true"></i> Semua Transaksi
    </a>
    <a href="{{ route('admin.pengembalian.index') }}" class="qa-btn">
        <i class="bi bi-arrow-return-left" aria-hidden="true"></i> Pengembalian
    </a>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card orange">
        <div class="stat-icon"><i class="bi bi-car-front-fill" aria-hidden="true"></i></div>
        <div class="stat-label">Total Armada</div>
        <div class="stat-value" data-counter data-target="{{ $stats['total_cars'] }}">0</div>
        <span class="stat-trend neutral">
            <i class="bi bi-car-front" aria-hidden="true"></i>
            {{ $stats['available_cars'] }} Tersedia
        </span>
    </div>

    <div class="stat-card green" style="animation-delay:60ms">
        <div class="stat-icon"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></div>
        <div class="stat-label">Mobil Tersedia</div>
        <div class="stat-value" data-counter data-target="{{ $stats['available_cars'] }}">0</div>
        <span class="stat-trend up">
            <i class="bi bi-arrow-up" aria-hidden="true"></i>
            Siap Disewa
        </span>
    </div>

    <div class="stat-card warning" style="animation-delay:120ms">
        <div class="stat-icon"><i class="bi bi-key-fill" aria-hidden="true"></i></div>
        <div class="stat-label">Sedang Disewa</div>
        <div class="stat-value" data-counter data-target="{{ $stats['active_rentals'] }}">0</div>
        <span class="stat-trend neutral">
            <i class="bi bi-clock" aria-hidden="true"></i>
            Aktif
        </span>
    </div>

    <div class="stat-card blue" style="animation-delay:180ms">
        <div class="stat-icon"><i class="bi bi-people-fill" aria-hidden="true"></i></div>
        <div class="stat-label">Total Penyewa</div>
        <div class="stat-value" data-counter data-target="{{ $stats['total_renters'] }}">0</div>
        <span class="stat-trend up">
            <i class="bi bi-person-plus" aria-hidden="true"></i>
            Terdaftar
        </span>
    </div>

    <div class="stat-card danger" style="animation-delay:240ms">
        <div class="stat-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></div>
        <div class="stat-label">Menunggu Proses</div>
        <div class="stat-value" data-counter data-target="{{ $stats['pending_rentals'] }}">0</div>
        <span class="stat-trend {{ $stats['pending_rentals'] > 0 ? 'down' : 'up' }}">
            <i class="bi bi-{{ $stats['pending_rentals'] > 0 ? 'exclamation-circle' : 'check' }}" aria-hidden="true"></i>
            {{ $stats['pending_rentals'] > 0 ? 'Perlu Tindakan' : 'Aman' }}
        </span>
    </div>

    <div class="stat-card navy" style="animation-delay:300ms">
        <div class="stat-icon"><i class="bi bi-wallet2" aria-hidden="true"></i></div>
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value" style="font-size:20px;" data-counter data-target="{{ $stats['total_revenue'] }}" data-currency="true">Rp 0</div>
        <span class="stat-trend neutral" id="revenueTrendBadge">
            <i class="bi bi-graph-up-arrow" aria-hidden="true"></i>
            Selesai
        </span>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-3">

    <div class="col-xl-8 col-lg-7">
        <div class="section-card h-100">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon orange">
                        <i class="bi bi-graph-up-arrow" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="section-title">Pendapatan 6 Bulan Terakhir</p>
                        <p class="section-sub">Trend revenue berdasarkan transaksi selesai</p>
                    </div>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="section-link">
                    Lihat Semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="section-body">
                <div class="chart-wrap">
                    <div class="chart-skeleton" id="revenueSkeleton"></div>
                    <canvas id="revenueChart" role="img" aria-label="Grafik pendapatan 6 bulan terakhir"></canvas>
                </div>
                <div class="chart-legend">
                    <div class="legend-item">
                        <div class="legend-dot" style="background: #0071E3;"></div>
                        Pendapatan
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="section-card h-100">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon blue">
                        <i class="bi bi-pie-chart-fill" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="section-title">Distribusi Status</p>
                        <p class="section-sub">Transaksi berdasarkan status</p>
                    </div>
                </div>
            </div>
            <div class="section-body">
                <div class="donut-wrap">
                    <div class="chart-skeleton" id="statusSkeleton" style="border-radius:50%;"></div>
                    <canvas id="statusChart" role="img" aria-label="Distribusi status transaksi"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Bottom Row --}}
<div class="row g-3">

    <div class="col-xl-4 col-lg-5">
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon orange">
                        <i class="bi bi-trophy-fill" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="section-title">Mobil Terpopuler</p>
                        <p class="section-sub">Top 5 berdasarkan jumlah sewa</p>
                    </div>
                </div>
            </div>
            <div class="section-body">
                @php $maxRental = $popularCars->max('total') ?: 1; @endphp
                @forelse ($popularCars as $i => $car)
                <div class="popular-item">
                    <div class="popular-meta">
                        <span class="popular-name">
                            <span class="popular-rank">{{ $i+1 }}.</span>
                            {{ $car['name'] }}
                        </span>
                        <span class="popular-count">{{ $car['total'] }}x</span>
                    </div>
                    <div class="popular-bar">
                        <div class="popular-fill" data-width="{{ round(($car['total'] / $maxRental) * 100) }}"></div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-car-front" aria-hidden="true"></i>
                    <p>Belum ada data transaksi</p>
                    <a href="{{ route('admin.transaksi.index') }}">Lihat Transaksi <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-7">
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon green">
                        <i class="bi bi-activity" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="section-title">Aktivitas Terbaru</p>
                        <p class="section-sub">Log aktivitas sistem</p>
                    </div>
                </div>
            </div>
            <div class="section-body">
                @if ($recentActivities->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-bell-slash" aria-hidden="true"></i>
                    <p>Belum ada aktivitas</p>
                </div>
                @else
                <ul class="timeline">
                    @foreach ($recentActivities as $act)
                    <li class="timeline-item">
                        <div class="timeline-dot {{ $act['color'] }}">
                            <i class="bi {{ $act['icon'] }}" aria-hidden="true"></i>
                        </div>
                        <div class="timeline-content">
                            <p class="timeline-text">{{ $act['text'] }}</p>
                            <span class="timeline-time">
                                <i class="bi bi-clock" style="font-size:10px;" aria-hidden="true"></i>
                                {{ $act['time']->diffForHumans() }}
                            </span>
                        </div>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon navy">
                        <i class="bi bi-receipt" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="section-title">Transaksi Terkini</p>
                        <p class="section-sub">5 transaksi terbaru</p>
                    </div>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="section-link">
                    Semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="section-body" style="padding:0;">
                @if ($latestRentals->isEmpty())
                <div class="empty-state" style="padding:40px 16px;">
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <p>Belum ada transaksi</p>
                    <a href="{{ route('admin.transaksi.index') }}">Buat Transaksi <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                @else
                <div style="overflow-x:auto;">
                    <table class="rental-table">
                        <thead>
                            <tr>
                                <th>Penyewa</th>
                                <th>Mobil</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestRentals as $rental)
                            <tr>
                                <td data-label="Penyewa">
                                    <div class="renter-cell">
                                        <div class="renter-avatar">{{ strtoupper(substr($rental->renter->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="renter-name">{{ Str::limit($rental->renter->name, 14) }}</div>
                                            <div class="renter-email">{{ $rental->start_date->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Mobil" style="font-size:12.5px;">{{ Str::limit($rental->car->brand . ' ' . $rental->car->name, 16) }}</td>
                                <td data-label="Status">
                                    <span class="status-pill status-{{ $rental->status }}">
                                        {{ str_replace('_', ' ', ucfirst($rental->status)) }}
                                    </span>
                                </td>
                                <td data-label="Total" style="font-weight:700;font-size:12.5px;white-space:nowrap;">
                                    Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

</div>{{-- .db --}}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    var revenueLabels = @json($revenueChart->keys());
    var revenueData   = @json($revenueChart->values());
    var statusLabels  = @json($statusChart->keys());
    var statusData    = @json($statusChart->values());

    var blue    = '#0071E3';
    var navy    = '#1D1D1F';
    var info    = '#0A84FF';
    var warning = '#FF9F0A';
    var danger  = '#FF3B30';

    // Revenue trend badge
    (function computeRevenueTrend() {
        var badge = document.getElementById('revenueTrendBadge');
        if (!badge || revenueData.length < 2) return;
        var last = revenueData[revenueData.length - 1];
        var prev = revenueData[revenueData.length - 2];
        if (prev === 0) return;
        var pct = ((last - prev) / prev) * 100;
        var up = pct >= 0;
        badge.className = 'stat-trend ' + (up ? 'up' : 'down');
        badge.innerHTML = '<i class="bi bi-arrow-' + (up ? 'up' : 'down') + '" aria-hidden="true"></i> ' +
            (up ? '+' : '') + pct.toFixed(1) + '% vs bulan lalu';
    })();

    // Counter animation
    document.querySelectorAll('[data-counter]').forEach(function (el) {
        var target = parseInt(el.dataset.target, 10) || 0;
        var isCurrency = el.dataset.currency === 'true';
        var start = 0;
        var duration = 900;
        var startTime = null;
        function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
        function step(ts) {
            if (!startTime) startTime = ts;
            var progress = Math.min((ts - startTime) / duration, 1);
            var val = Math.round(easeOut(progress) * target);
            el.textContent = isCurrency ? 'Rp ' + val.toLocaleString('id-ID') : val;
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });

    // Revenue Line Chart
    var revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        var gradient = revCtx.getContext('2d').createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(0,113,227,.22)');
        gradient.addColorStop(1, 'rgba(0,113,227,.02)');

        window._revenueChart = new Chart(revCtx, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Pendapatan',
                    data: revenueData,
                    borderColor: blue,
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    pointBackgroundColor: blue,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2.5,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: .4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1D1D1F',
                        titleFont: { family: "-apple-system, 'SF Pro Display', sans-serif", weight: '700', size: 13 },
                        bodyFont:  { family: "-apple-system, 'SF Pro Text', sans-serif", size: 12 },
                        padding: 12, cornerRadius: 12,
                        callbacks: {
                            label: function (ctx) {
                                return '  Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#86868B', font: { size: 12 } },
                        border: { display: false }
                    },
                    y: {
                        grid: { color: 'rgba(232,232,237,.8)' },
                        ticks: {
                            color: '#86868B', font: { size: 11 },
                            callback: function (val) {
                                if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                                if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                                return 'Rp ' + val;
                            }
                        },
                        border: { display: false }
                    }
                },
                animation: {
                    onComplete: function () {
                        var sk = document.getElementById('revenueSkeleton');
                        if (sk) sk.classList.add('hide');
                    }
                }
            }
        });
    }

    // Status Donut Chart
    var statCtx = document.getElementById('statusChart');
    if (statCtx) {
        window._statusChart = new Chart(statCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: [blue, info, warning, danger, '#86868B'],
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 11 }, color: '#6E6E73', padding: 16, usePointStyle: true, pointStyleWidth: 8 }
                    },
                    tooltip: {
                        backgroundColor: '#1D1D1F', padding: 12, cornerRadius: 12,
                        callbacks: {
                            label: function (ctx) {
                                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total > 0 ? Math.round(ctx.parsed / total * 100) : 0;
                                return '  ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                },
                animation: {
                    onComplete: function () {
                        var sk = document.getElementById('statusSkeleton');
                        if (sk) sk.classList.add('hide');
                    }
                }
            }
        });
    }

    // Popular bars animation
    function animateBars() {
        document.querySelectorAll('.popular-fill').forEach(function (el) {
            setTimeout(function () { el.style.width = (el.dataset.width || 0) + '%'; }, 200);
        });
    }
    var barIO = window.IntersectionObserver
        ? new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { animateBars(); barIO.disconnect(); } });
        }, { threshold: .2 })
        : null;
    var firstBar = document.querySelector('.popular-fill');
    if (firstBar) {
        if (barIO) barIO.observe(firstBar.closest('.section-card'));
        else animateBars();
    }

    // Dark mode chart update
    var toggle = document.getElementById('darkModeToggle');
    if (toggle) toggle.addEventListener('click', function () {
        setTimeout(function () {
            var dark = document.documentElement.getAttribute('data-theme') === 'dark';
            var gridColor = dark ? 'rgba(58,58,60,.8)' : 'rgba(232,232,237,.8)';
            var tickColor = dark ? '#8E8E93' : '#86868B';
            if (window._revenueChart) {
                window._revenueChart.options.scales.x.ticks.color = tickColor;
                window._revenueChart.options.scales.y.ticks.color = tickColor;
                window._revenueChart.options.scales.y.grid.color  = gridColor;
                window._revenueChart.update();
            }
        }, 50);
    });

})();
</script>
@endpush