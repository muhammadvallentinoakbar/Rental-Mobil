@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   DASHBOARD — PREMIUM SAAS DESIGN
═══════════════════════════════════════════════ */

/* ─── Token alignment with pengembalian.blade.php / welcome.blade.php palette ─── */
.db {
    --orange: #0F766E;              /* was amber-orange, now primary emerald = --pg-primary */
    --orange-deep: #0B5A54;         /* = --pg-primary-deep */
    --orange-light: rgba(15,118,110,.10);
    --success: #10B981;             /* = --pg-success */
    --success-light: rgba(16,185,129,.10);
    --info: #14B8A6;                /* secondary teal, was blue = --pg-secondary */
    --info-light: rgba(20,184,166,.10);
    --warning: #F59E0B;             /* accent amber = --pg-accent */
    --warning-light: rgba(245,158,11,.12);
    --danger: #EF4444;              /* = --pg-danger */
    --danger-light: rgba(239,68,68,.10);
}

/* Stat Cards */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 22px 24px;
    position: relative;
    overflow: hidden;
    transition: all var(--t-mid) var(--ease);
    animation: fadeUp var(--t-slow) var(--ease) both;
    cursor: default;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 120px; height: 120px;
    border-radius: 50%;
    opacity: .06;
    transform: translate(30%, -30%);
    transition: transform var(--t-mid) var(--ease);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    border-color: transparent;
}

.stat-card:hover::before { transform: translate(20%, -20%) scale(1.15); }

/* Card color variants */
.stat-card.orange { border-top: 3px solid var(--orange); }
.stat-card.orange::before { background: var(--orange); }
.stat-card.orange .stat-icon { background: var(--orange-light); color: var(--orange); }

.stat-card.navy { border-top: 3px solid var(--navy); }
.stat-card.navy::before { background: var(--navy); }
.stat-card.navy .stat-icon { background: rgba(15,27,54,.1); color: var(--navy); }

.stat-card.green { border-top: 3px solid var(--success); }
.stat-card.green::before { background: var(--success); }
.stat-card.green .stat-icon { background: var(--success-light); color: var(--success); }

.stat-card.blue { border-top: 3px solid var(--info); }
.stat-card.blue::before { background: var(--info); }
.stat-card.blue .stat-icon { background: var(--info-light); color: var(--info); }

.stat-card.warning { border-top: 3px solid var(--warning); }
.stat-card.warning::before { background: var(--warning); }
.stat-card.warning .stat-icon { background: var(--warning-light); color: var(--warning); }

.stat-card.danger { border-top: 3px solid var(--danger); }
.stat-card.danger::before { background: var(--danger); }
.stat-card.danger .stat-icon { background: var(--danger-light); color: var(--danger); }

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 16px;
}

.stat-label {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--navy-muted);
    margin-bottom: 4px;
}

.stat-value {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 800;
    color: var(--navy);
    line-height: 1.1;
    margin-bottom: 10px;
    letter-spacing: -.03em;
}

[data-theme="dark"] .stat-value { color: #E2E8F5; }

.stat-trend {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 999px;
}

.stat-trend.up   { background: var(--success-light); color: var(--success); }
.stat-trend.down { background: var(--danger-light); color: var(--danger); }
.stat-trend.neutral { background: var(--orange-light); color: var(--orange-deep); }

/* ─── Section Card ─── */
.section-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 20px;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    gap: 12px;
    flex-wrap: wrap;
}

.section-head-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-head-icon {
    width: 38px;
    height: 38px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.section-head-icon.orange { background: var(--orange-light); color: var(--orange); }
.section-head-icon.green  { background: var(--success-light); color: var(--success); }
.section-head-icon.blue   { background: var(--info-light); color: var(--info); }
.section-head-icon.navy   { background: rgba(15,27,54,.08); color: var(--navy); }

.section-title {
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 700;
    color: var(--navy);
    margin: 0;
}

[data-theme="dark"] .section-title { color: #E2E8F5; }

.section-sub {
    font-size: 12px;
    color: var(--navy-muted);
    margin: 2px 0 0;
}

.section-body { padding: 20px 24px 24px; }

.section-link {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--orange);
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: gap var(--t-fast) var(--ease);
    text-decoration: none;
}

.section-link:hover { gap: 8px; color: var(--orange-deep); }

/* ─── Revenue Chart ─── */
.chart-wrap {
    position: relative;
    height: 260px;
}

/* ─── Donut Chart ─── */
.donut-wrap {
    position: relative;
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ─── Popular Cars Progress ─── */
.popular-item {
    margin-bottom: 18px;
}

.popular-item:last-child { margin-bottom: 0; }

.popular-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
}

.popular-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--navy);
}

[data-theme="dark"] .popular-name { color: #D1D9EF; }

.popular-count {
    font-size: 12px;
    font-weight: 700;
    color: var(--navy-muted);
    background: var(--surface-2);
    padding: 2px 8px;
    border-radius: 999px;
    border: 1px solid var(--border);
}

.popular-bar {
    height: 8px;
    background: var(--border);
    border-radius: 999px;
    overflow: hidden;
}

.popular-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--orange), var(--orange-deep));
    transition: width 1.2s cubic-bezier(.4, 0, .2, 1);
    width: 0;
}

/* ─── Activity Timeline ─── */
.timeline {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0;
}

.timeline-item {
    display: flex;
    gap: 14px;
    position: relative;
    padding-bottom: 20px;
}

.timeline-item:last-child { padding-bottom: 0; }

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 18px;
    top: 36px;
    bottom: 0;
    width: 1.5px;
    background: var(--border);
}

.timeline-dot {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
    border: 2px solid var(--surface);
    box-shadow: var(--shadow-xs);
}

.timeline-dot.orange   { background: var(--orange-light); color: var(--orange); }
.timeline-dot.green    { background: var(--success-light); color: var(--success); }
.timeline-dot.blue     { background: var(--info-light); color: var(--info); }
.timeline-dot.navy     { background: rgba(15,27,54,.08); color: var(--navy); }
.timeline-dot.warning  { background: var(--warning-light); color: var(--warning); }

.timeline-content { flex: 1; min-width: 0; padding-top: 4px; }

.timeline-text {
    font-size: 13.5px;
    font-weight: 500;
    color: var(--navy);
    margin-bottom: 3px;
    line-height: 1.45;
}

[data-theme="dark"] .timeline-text { color: #D1D9EF; }

.timeline-time {
    font-size: 11.5px;
    color: var(--navy-muted);
    display: flex;
    align-items: center;
    gap: 4px;
}

/* ─── Recent Rental Table ─── */
.rental-table {
    width: 100%;
    border-collapse: collapse;
}

.rental-table th {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--navy-muted);
    padding: 10px 16px;
    background: var(--surface-2);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.rental-table td {
    padding: 13px 16px;
    font-size: 13.5px;
    color: var(--navy);
    border-bottom: 1px solid var(--border-soft);
    vertical-align: middle;
}

.rental-table tbody tr:last-child td { border-bottom: none; }

.rental-table tbody tr {
    transition: background var(--t-fast) var(--ease);
}

.rental-table tbody tr:hover td {
    background: rgba(15,118,110,.03);
}

[data-theme="dark"] .rental-table td { color: #D1D9EF; }

/* Renter avatar */
.renter-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.renter-avatar {
    width: 34px;
    height: 34px;
    border-radius: var(--radius-sm);
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
}

.renter-name {
    font-weight: 600;
    font-size: 13px;
}

.renter-email {
    font-size: 11.5px;
    color: var(--navy-muted);
}

/* Revenue summary */
.revenue-summary {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--navy-muted);
    margin-top: 8px;
}

.revenue-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* Skeleton loaders for stat cards */
.stat-skeleton .stat-icon  { background: var(--border); }
.stat-skeleton .stat-value { background: var(--border); height: 30px; width: 80px; border-radius: 8px; }
.stat-skeleton .stat-label { background: var(--border); height: 12px; width: 100px; border-radius: 4px; }

/* ─── Dashboard Welcome Bar ─── */
.welcome-bar {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-2) 60%, #1E3A6E 100%);
    border-radius: var(--radius-xl);
    padding: 28px 32px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.welcome-bar::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: rgba(15,118,110,.18);
}

.welcome-bar::after {
    content: '';
    position: absolute;
    bottom: -80px; right: 120px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,.04);
}

.welcome-title {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 6px;
    letter-spacing: -.02em;
    position: relative;
    z-index: 1;
}

.welcome-sub {
    font-size: 14px;
    color: rgba(255,255,255,.65);
    margin: 0;
    position: relative;
    z-index: 1;
}

.welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(245,158,11,.22);
    border: 1px solid rgba(245,158,11,.4);
    color: #FCD34D;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    margin-bottom: 12px;
    letter-spacing: .04em;
    position: relative;
    z-index: 1;
}

.welcome-date {
    font-size: 12px;
    color: rgba(255,255,255,.5);
    margin-top: 12px;
    position: relative;
    z-index: 1;
}

/* Chart legend custom */
.chart-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 16px;
    margin-top: 14px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--navy-soft);
    font-weight: 500;
}

.legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 3px;
    flex-shrink: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stat-value { font-size: 22px; }
    .welcome-bar { padding: 22px 20px; }
    .welcome-title { font-size: 18px; }
    .section-body { padding: 16px; }
}

@media (max-width: 480px) {
    .stat-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

{{-- Welcome Bar --}}
<div class="welcome-bar">
    <div class="welcome-badge">
        <i class="bi bi-patch-check-fill"></i>
        Admin Dashboard
    </div>
    <h2 class="welcome-title">Selamat Datang, Admin! 👋</h2>
    <p class="welcome-sub">Berikut ringkasan performa bisnis rental mobil Anda hari ini.</p>
    <p class="welcome-date">
        <i class="bi bi-calendar3"></i>
        {{ now()->translatedFormat('l, d F Y — H:i') }} WIB
    </p>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
    {{-- Total Mobil --}}
    <div class="stat-card orange">
        <div class="stat-icon"><i class="bi bi-car-front-fill"></i></div>
        <div class="stat-label">Total Armada</div>
        <div class="stat-value" data-counter data-target="{{ $stats['total_cars'] }}">0</div>
        <span class="stat-trend neutral">
            <i class="bi bi-car-front"></i>
            {{ $stats['available_cars'] }} Tersedia
        </span>
    </div>

    {{-- Mobil Tersedia --}}
    <div class="stat-card green" style="animation-delay:60ms">
        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div class="stat-label">Mobil Tersedia</div>
        <div class="stat-value" data-counter data-target="{{ $stats['available_cars'] }}">0</div>
        <span class="stat-trend up">
            <i class="bi bi-arrow-up"></i>
            Siap Disewa
        </span>
    </div>

    {{-- Sedang Disewa --}}
    <div class="stat-card warning" style="animation-delay:120ms">
        <div class="stat-icon"><i class="bi bi-key-fill"></i></div>
        <div class="stat-label">Sedang Disewa</div>
        <div class="stat-value" data-counter data-target="{{ $stats['active_rentals'] }}">0</div>
        <span class="stat-trend neutral">
            <i class="bi bi-clock"></i>
            Aktif
        </span>
    </div>

    {{-- Total Penyewa --}}
    <div class="stat-card blue" style="animation-delay:180ms">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-label">Total Penyewa</div>
        <div class="stat-value" data-counter data-target="{{ $stats['total_renters'] }}">0</div>
        <span class="stat-trend up">
            <i class="bi bi-person-plus"></i>
            Terdaftar
        </span>
    </div>

    {{-- Menunggu --}}
    <div class="stat-card danger" style="animation-delay:240ms">
        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-label">Menunggu Proses</div>
        <div class="stat-value" data-counter data-target="{{ $stats['pending_rentals'] }}">0</div>
        <span class="stat-trend {{ $stats['pending_rentals'] > 0 ? 'down' : 'up' }}">
            <i class="bi bi-{{ $stats['pending_rentals'] > 0 ? 'exclamation-circle' : 'check' }}"></i>
            {{ $stats['pending_rentals'] > 0 ? 'Perlu Tindakan' : 'Aman' }}
        </span>
    </div>

    {{-- Total Revenue --}}
    <div class="stat-card navy" style="animation-delay:300ms">
        <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value" style="font-size:18px;" data-counter data-target="{{ $stats['total_revenue'] }}" data-currency="true">Rp 0</div>
        <span class="stat-trend up">
            <i class="bi bi-graph-up-arrow"></i>
            Selesai
        </span>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-3">

    {{-- Revenue Line Chart --}}
    <div class="col-xl-8 col-lg-7">
        <div class="section-card h-100">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon orange">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <p class="section-title">Pendapatan 6 Bulan Terakhir</p>
                        <p class="section-sub">Trend revenue berdasarkan transaksi selesai</p>
                    </div>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="section-link">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="section-body">
                <div class="chart-wrap">
                    <canvas id="revenueChart"></canvas>
                </div>
                <div class="chart-legend">
                    <div class="legend-item">
                        <div class="legend-dot" style="background: #0F766E;"></div>
                        Pendapatan
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background: #E2E8F5;"></div>
                        Area
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Donut Chart --}}
    <div class="col-xl-4 col-lg-5">
        <div class="section-card h-100">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon blue">
                        <i class="bi bi-pie-chart-fill"></i>
                    </div>
                    <div>
                        <p class="section-title">Distribusi Status</p>
                        <p class="section-sub">Transaksi berdasarkan status</p>
                    </div>
                </div>
            </div>
            <div class="section-body">
                <div class="donut-wrap">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Bottom Row: Popular Cars + Activity + Recent Rentals --}}
<div class="row g-3">

    {{-- Popular Cars --}}
    <div class="col-xl-4 col-lg-5">
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon orange">
                        <i class="bi bi-trophy-fill"></i>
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
                            <span style="color:var(--orange);font-weight:800;margin-right:6px;">{{ $i+1 }}.</span>
                            {{ $car['name'] }}
                        </span>
                        <span class="popular-count">{{ $car['total'] }}x</span>
                    </div>
                    <div class="popular-bar">
                        <div class="popular-fill" data-width="{{ round(($car['total'] / $maxRental) * 100) }}"></div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4" style="color:var(--navy-muted);">
                    <i class="bi bi-car-front" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada data transaksi
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Activity Timeline --}}
    <div class="col-xl-4 col-lg-7">
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon green">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div>
                        <p class="section-title">Aktivitas Terbaru</p>
                        <p class="section-sub">Log aktivitas sistem</p>
                    </div>
                </div>
            </div>
            <div class="section-body">
                @if ($recentActivities->isEmpty())
                <div class="text-center py-4" style="color:var(--navy-muted);">
                    <i class="bi bi-bell-slash" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada aktivitas
                </div>
                @else
                <ul class="timeline">
                    @foreach ($recentActivities as $act)
                    <li class="timeline-item">
                        <div class="timeline-dot {{ $act['color'] }}">
                            <i class="bi {{ $act['icon'] }}"></i>
                        </div>
                        <div class="timeline-content">
                            <p class="timeline-text">{{ $act['text'] }}</p>
                            <span class="timeline-time">
                                <i class="bi bi-clock" style="font-size:10px;"></i>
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

    {{-- Recent Rentals --}}
    <div class="col-xl-4">
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <div class="section-head-icon navy">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <p class="section-title">Transaksi Terkini</p>
                        <p class="section-sub">5 transaksi terbaru</p>
                    </div>
                </div>
                <a href="{{ route('admin.transaksi.index') }}" class="section-link">
                    Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="section-body" style="padding:0;">
                @if ($latestRentals->isEmpty())
                <div class="text-center py-5" style="color:var(--navy-muted);">
                    <i class="bi bi-receipt" style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                    Belum ada transaksi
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
                                <td>
                                    <div class="renter-cell">
                                        <div class="renter-avatar">{{ strtoupper(substr($rental->renter->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="renter-name">{{ Str::limit($rental->renter->name, 14) }}</div>
                                            <div class="renter-email">{{ $rental->start_date->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:12.5px;">{{ Str::limit($rental->car->brand . ' ' . $rental->car->name, 16) }}</td>
                                <td>
                                    <span class="status-pill status-{{ $rental->status }}">
                                        {{ str_replace('_', ' ', ucfirst($rental->status)) }}
                                    </span>
                                </td>
                                <td style="font-weight:700;font-size:12.5px;white-space:nowrap;">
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
<script>
(function () {
    'use strict';

    // ─── Data dari PHP ───
    var revenueLabels = @json($revenueChart->keys());
    var revenueData   = @json($revenueChart->values());
    var statusLabels  = @json($statusChart->keys());
    var statusData    = @json($statusChart->values());

    // ─── Color palette (aligned with pengembalian/welcome pages) ───
    var orange     = '#0F766E'; // primary emerald
    var orangeDeep = '#0B5A54'; // primary emerald deep
    var navy       = '#0F172A';
    var green      = '#10B981';
    var blue       = '#14B8A6'; // secondary teal
    var warning    = '#F59E0B';
    var danger     = '#EF4444';
    var purple     = '#8B5CF6';

    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';

    // ─── Revenue Line Chart ───
    var revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        var gradient = revCtx.getContext('2d').createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(15,118,110,.25)');
        gradient.addColorStop(1, 'rgba(15,118,110,.02)');

        window._revenueChart = new Chart(revCtx, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Pendapatan',
                    data: revenueData,
                    borderColor: orange,
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    pointBackgroundColor: orange,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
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
                        backgroundColor: navy,
                        titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 13 },
                        bodyFont:  { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                        padding: 12,
                        cornerRadius: 10,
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
                        ticks: {
                            color: '#7B8DB0',
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 }
                        },
                        border: { display: false }
                    },
                    y: {
                        grid: { color: 'rgba(226,232,245,.6)', drawBorder: false },
                        ticks: {
                            color: '#7B8DB0',
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            callback: function (val) {
                                if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                                if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                                return 'Rp ' + val;
                            }
                        },
                        border: { display: false }
                    }
                }
            }
        });
    }

    // ─── Status Donut Chart ───
    var statCtx = document.getElementById('statusChart');
    if (statCtx) {
        var statusColors = [orange, blue, warning, danger, '#64748B', '#6366F1'];

        window._statusChart = new Chart(statCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors,
                    borderColor: '#fff',
                    borderWidth: 3,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            color: '#64748B',
                            padding: 16,
                            usePointStyle: true,
                            pointStyleWidth: 8,
                        }
                    },
                    tooltip: {
                        backgroundColor: navy,
                        padding: 12,
                        cornerRadius: 10,
                        titleFont: { family: "'Plus Jakarta Sans', sans-serif", weight: '700', size: 12 },
                        bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                        callbacks: {
                            label: function (ctx) {
                                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total > 0 ? Math.round(ctx.parsed / total * 100) : 0;
                                return '  ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // ─── Animate popular bars ───
    function animateBars() {
        document.querySelectorAll('.popular-fill').forEach(function (el) {
            var w = el.dataset.width || 0;
            setTimeout(function () { el.style.width = w + '%'; }, 200);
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

    // ─── Re-render charts on dark mode toggle ───
    document.getElementById('darkModeToggle') && document.getElementById('darkModeToggle').addEventListener('click', function () {
        setTimeout(function () {
            var dark = document.documentElement.getAttribute('data-theme') === 'dark';
            var gridColor = dark ? 'rgba(45,55,72,.8)' : 'rgba(226,232,245,.6)';
            var tickColor = dark ? '#9BA8C4' : '#7B8DB0';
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