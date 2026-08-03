@extends('layouts.admin')

@section('title', 'Pengembalian Mobil')

@push('styles')
    <style>
        /* ─── Local Palette — Emerald/Teal Automotive Brief ─── */
        .pg {
            --pg-primary: #0F766E;
            --pg-primary-deep: #0B5C56;
            --pg-secondary: #14B8A6;
            --pg-accent: #F59E0B;
            --pg-accent-deep: #D97706;
            --pg-bg: #F8FAFC;
            --pg-surface: #FFFFFF;
            --pg-text: #0F172A;
            --pg-text-muted: #64748B;
            --pg-border: #E2E8F0;
            --pg-success: #22C55E;
            --pg-success-light: rgba(34, 197, 94, .10);
            --pg-danger: #EF4444;
            --pg-danger-light: rgba(239, 68, 68, .10);
            --pg-info: #3B82F6;
            --pg-info-light: rgba(59, 130, 246, .10);
            --pg-primary-light: rgba(15, 118, 110, .08);
            --pg-secondary-light: rgba(20, 184, 166, .10);
            --pg-accent-light: rgba(245, 158, 11, .12);

            /* teks di atas tint terang (hover/active). Default = "-deep",
               di-override jadi warna terang saat dark mode aktif. */
            --pg-ink-teal: var(--pg-primary-deep);
            --pg-ink-red: #991B1B;

            font-family: var(--font-body);
            color: var(--pg-text);
        }

        /* ─── Dark Mode Overrides ─── */
        [data-theme="dark"] .pg {
            --pg-bg: #0B1120;
            --pg-surface: #111827;
            --pg-text: #E2E8F0;
            --pg-text-muted: #94A3B8;
            --pg-border: #2D3748;

            --pg-ink-teal: #5EEAD4;
            --pg-ink-red: #FCA5A5;

            --pg-primary-light: rgba(20, 184, 166, .16);
            --pg-secondary-light: rgba(20, 184, 166, .20);
            --pg-success-light: rgba(34, 197, 94, .16);
            --pg-danger-light: rgba(239, 68, 68, .20);
            --pg-accent-light: rgba(245, 158, 11, .20);
        }

        [data-theme="dark"] .pg-header {
            background: linear-gradient(135deg, rgba(15, 118, 110, .14), rgba(20, 184, 166, .10));
        }

        [data-theme="dark"] .pg-table thead th {
            background: linear-gradient(180deg, #111827, #1F2937);
        }

        [data-theme="dark"] .pg-flash.success { color: #6EE7B7; }
        [data-theme="dark"] .pg-flash.error { color: #FCA5A5; }

        /* ─── Page Header ─── */
        .pg-header {
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            padding: 20px 22px;
            border-radius: var(--radius-xl, 18px);
            background: linear-gradient(135deg, rgba(15, 118, 110, .06), rgba(20, 184, 166, .05));
            border: 1px solid var(--pg-border);
            animation: fadeUp var(--t-slow) var(--ease) both;
            overflow: hidden;
        }

        .pg-header::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(15, 118, 110, .14), transparent 70%);
            pointer-events: none;
        }

        .pg-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1;
        }

        .pg-header-icon {
            width: 46px;
            height: 46px;
            border-radius: var(--radius-md, 14px);
            background: linear-gradient(135deg, var(--pg-primary), var(--pg-secondary));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
            box-shadow: 0 8px 20px rgba(15, 118, 110, .28);
        }

        .pg-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 700;
            color: var(--pg-text);
            margin: 0;
            letter-spacing: -.02em;
        }

        .pg-sub {
            font-size: 13px;
            color: var(--pg-text-muted);
            margin: 2px 0 0;
        }

        .pg-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 44px;
            padding: 11px 20px;
            border-radius: var(--radius-md, 12px);
            background: var(--pg-surface);
            border: 1.5px solid var(--pg-border);
            color: var(--pg-text-muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
            white-space: nowrap;
            font-family: var(--font-display);
            z-index: 1;
        }

        .pg-btn-secondary:hover {
            border-color: var(--pg-primary);
            color: var(--pg-ink-teal);
            background: var(--pg-primary-light);
            transform: translateY(-1px);
        }

        .pg-btn-secondary:focus-visible {
            outline: 2px solid var(--pg-primary);
            outline-offset: 2px;
        }

        /* ─── Alert Flash ─── */
        .pg-flash {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: var(--radius-lg, 14px);
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 500;
            animation: fadeUp var(--t-mid) var(--ease) both;
        }

        .pg-flash.success {
            background: var(--pg-success-light);
            border: 1px solid rgba(34, 197, 94, .25);
            color: #065F46;
        }

        .pg-flash.error {
            background: var(--pg-danger-light);
            border: 1px solid rgba(239, 68, 68, .25);
            color: #991B1B;
        }

        /* ─── Quick Filter ─── */
        .pg-filter-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            animation: fadeUp var(--t-slow) 20ms var(--ease) both;
        }

        .pg-filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1.5px solid var(--pg-border);
            background: var(--pg-surface);
            color: var(--pg-text-muted);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            user-select: none;
        }

        .pg-filter-chip:hover {
            border-color: var(--pg-primary);
            color: var(--pg-ink-teal);
        }

        .pg-filter-chip.active {
            background: linear-gradient(135deg, var(--pg-primary), var(--pg-secondary));
            border-color: transparent;
            color: #fff;
        }

        .pg-search-box {
            position: relative;
            margin-left: auto;
        }

        .pg-search-box input {
            width: 220px;
            max-width: 100%;
            padding: 9px 14px 9px 36px;
            border-radius: 999px;
            border: 1.5px solid var(--pg-border);
            background: var(--pg-surface);
            font-size: 13px;
            color: var(--pg-text);
            transition: all var(--t-fast) var(--ease);
        }

        .pg-search-box input:focus {
            outline: none;
            border-color: var(--pg-primary);
            box-shadow: 0 0 0 4px var(--pg-primary-light);
        }

        .pg-search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: var(--pg-text-muted);
        }

        /* ─── Stat Grid ─── */
        .pg-stats {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
            animation: fadeUp var(--t-slow) 40ms var(--ease) both;
        }

        .pg-stat-card {
            position: relative;
            background: var(--pg-surface);
            border: 1px solid var(--pg-border);
            border-radius: var(--radius-lg, 16px);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow-xs);
            transition: all var(--t-fast) var(--ease);
            overflow: hidden;
        }

        .pg-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, .08);
            border-color: rgba(15, 118, 110, .25);
        }

        .pg-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm, 10px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
            transition: transform var(--t-fast) var(--ease);
        }

        .pg-stat-card:hover .pg-stat-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        .pg-stat-icon.primary {
            background: var(--pg-primary-light);
            color: var(--pg-primary);
        }

        .pg-stat-icon.danger {
            background: var(--pg-danger-light);
            color: var(--pg-danger);
        }

        .pg-stat-icon.secondary {
            background: var(--pg-secondary-light);
            color: var(--pg-secondary);
        }

        .pg-stat-icon.green {
            background: var(--pg-success-light);
            color: var(--pg-success);
        }

        .pg-stat-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--pg-text-muted);
            margin-bottom: 3px;
        }

        .pg-stat-value {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 800;
            color: var(--pg-text);
            line-height: 1;
        }

        .pg-stat-value.skeleton {
            width: 34px;
            height: 20px;
            border-radius: 6px;
            background: linear-gradient(90deg, #F1F5F9 25%, #E2E8F0 37%, #F1F5F9 63%);
            background-size: 400% 100%;
            animation: pgShimmer 1.3s ease-in-out infinite;
        }

        [data-theme="dark"] .pg-stat-value.skeleton {
            background: linear-gradient(90deg, #1F2937 25%, #2D3748 37%, #1F2937 63%);
            background-size: 400% 100%;
        }

        @keyframes pgShimmer {
            0% { background-position: 100% 50%; }
            100% { background-position: 0 50%; }
        }

        /* ─── Table Card ─── */
        .pg-card {
            background: var(--pg-surface);
            border: 1px solid var(--pg-border);
            border-radius: var(--radius-xl, 18px);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            animation: fadeUp var(--t-slow) 80ms var(--ease) both;
        }

        .pg-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pg-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--pg-text-muted);
            background: linear-gradient(180deg, #F8FAFC, #F1F5F9);
            padding: 13px 18px;
            border-bottom: 1px solid var(--pg-border);
            white-space: nowrap;
            text-align: left;
        }

        .pg-table tbody td {
            padding: 13px 18px;
            font-size: 13.5px;
            color: var(--pg-text);
            border-bottom: 1px solid var(--pg-border);
            vertical-align: middle;
            transition: background var(--t-fast) var(--ease);
        }

        .pg-table tbody tr {
            position: relative;
            transition: box-shadow var(--t-fast) var(--ease);
        }

        .pg-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pg-table tbody tr:hover td {
            background: rgba(15, 118, 110, .04);
        }

        [data-theme="dark"] .pg-table tbody tr:hover td {
            background: rgba(20, 184, 166, .08);
        }

        .pg-table tbody tr:hover {
            box-shadow: inset 3px 0 0 var(--pg-primary);
        }

        /* ─── Avatar ─── */
        .pg-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pg-primary), var(--pg-secondary));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(15, 118, 110, .22);
            border: 2px solid var(--pg-surface);
            outline: 1px solid var(--pg-border);
        }

        /* ─── Late Badge ─── */
        .pg-badge-late {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--pg-danger-light);
            color: var(--pg-ink-red);
            margin-left: 6px;
        }

        .pg-badge-late .pg-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--pg-danger);
            animation: pgPulse 1.6s ease-in-out infinite;
        }

        @keyframes pgPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .4; transform: scale(1.4); }
        }

        /* ─── Action Buttons ─── */
        .pg-action-wrap {
            display: inline-flex;
            gap: 5px;
        }

        .pg-action-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 13px;
            min-height: 32px;
            border-radius: var(--radius-sm, 9px);
            border: 1.5px solid var(--pg-border);
            background: var(--pg-surface);
            color: var(--pg-text-muted);
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
            cursor: pointer;
            overflow: hidden;
        }

        .pg-action-btn.primary {
            background: linear-gradient(135deg, var(--pg-primary), var(--pg-primary-deep));
            border: none;
            color: #fff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, .30);
        }

        .pg-action-btn:hover:not(.primary) {
            border-color: var(--pg-primary);
            color: var(--pg-ink-teal);
            background: var(--pg-primary-light);
        }

        .pg-action-btn.primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(15, 118, 110, .40);
        }

        .pg-action-btn.is-loading {
            pointer-events: none;
            opacity: .75;
        }

        .pg-action-btn .pg-spinner {
            width: 12px;
            height: 12px;
            border: 2px solid rgba(255, 255, 255, .5);
            border-top-color: #fff;
            border-radius: 50%;
            animation: pgSpin .6s linear infinite;
        }

        .pg-action-btn:not(.primary) .pg-spinner {
            border: 2px solid rgba(15, 118, 110, .25);
            border-top-color: var(--pg-primary);
        }

        @keyframes pgSpin {
            to { transform: rotate(360deg); }
        }

        .pg-action-btn .pg-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .55);
            transform: scale(0);
            animation: pgRipple 550ms ease-out forwards;
            pointer-events: none;
        }

        @keyframes pgRipple {
            to { transform: scale(3); opacity: 0; }
        }

        /* ─── Empty State ─── */
        .pg-empty {
            text-align: center;
            padding: 54px 20px;
        }

        .pg-empty i {
            font-size: 38px;
            display: block;
            margin-bottom: 14px;
            color: var(--pg-primary);
            opacity: .35;
        }

        .pg-empty-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--pg-text);
            margin-bottom: 6px;
        }

        .pg-empty-sub {
            font-size: 13px;
            color: var(--pg-text-muted);
            margin-bottom: 18px;
        }

        .pg-empty-cta {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: var(--radius-md, 12px);
            background: linear-gradient(135deg, var(--pg-primary), var(--pg-secondary));
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 16px rgba(15, 118, 110, .28);
            transition: all var(--t-fast) var(--ease);
        }

        .pg-empty-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(15, 118, 110, .36);
            color: #fff;
        }

        /* ─── Pagination ─── */
        .pg .pagination .page-link {
            border: 1.5px solid var(--pg-border);
            color: var(--pg-text-muted);
            border-radius: var(--radius-sm, 9px) !important;
            font-size: 13px;
            padding: 5px 11px;
            transition: all var(--t-fast) var(--ease);
        }

        .pg .pagination .page-link:hover {
            border-color: var(--pg-primary);
            color: var(--pg-ink-teal);
        }

        .pg .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--pg-primary), var(--pg-secondary));
            border-color: var(--pg-primary-deep);
            color: #fff;
        }

        @media (max-width: 768px) {
            .pg-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .pg-header {
                padding: 16px 18px;
            }

            .pg-search-box {
                margin-left: 0;
                width: 100%;
            }

            .pg-search-box input {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="pg">

        {{-- Header --}}
        <div class="pg-header">
            <div class="pg-header-left">
                <div class="pg-header-icon"><i class="bi bi-arrow-return-left"></i></div>
                <div>
                    <h2 class="pg-title">Pengembalian Mobil</h2>
                    <p class="pg-sub">Proses pengembalian kendaraan & hitung denda otomatis</p>
                </div>
            </div>
            <a href="{{ route('admin.pengembalian.riwayat') }}" class="pg-btn-secondary">
                <i class="bi bi-clock-history"></i> Riwayat Pengembalian
            </a>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="pg-flash success">
                <i class="bi bi-check-circle-fill" style="font-size:16px;flex-shrink:0;"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="pg-flash error">
                <i class="bi bi-exclamation-circle-fill" style="font-size:16px;flex-shrink:0;"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Quick Stats --}}
        <div class="pg-stats">
            <div class="pg-stat-card">
                <div class="pg-stat-icon primary"><i class="bi bi-car-front-fill"></i></div>
                <div>
                    <div class="pg-stat-label">Total Disewa</div>
                    <div class="pg-stat-value pg-count" data-count="{{ $rentals->total() }}">
                        <span class="skeleton"></span>
                    </div>
                </div>
            </div>
            <div class="pg-stat-card">
                <div class="pg-stat-icon danger"><i class="bi bi-alarm-fill"></i></div>
                <div>
                    <div class="pg-stat-label">Terlambat</div>
                    <div class="pg-stat-value pg-count" data-count="{{ $rentals->where('is_terlambat', true)->count() }}">
                        <span class="skeleton"></span>
                    </div>
                </div>
            </div>
            <div class="pg-stat-card">
                <div class="pg-stat-icon secondary"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="pg-stat-label">Tepat Waktu</div>
                    <div class="pg-stat-value pg-count" data-count="{{ $rentals->where('is_terlambat', false)->count() }}">
                        <span class="skeleton"></span>
                    </div>
                </div>
            </div>
            <div class="pg-stat-card">
                <div class="pg-stat-icon green"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="pg-stat-label">Penyewa Aktif</div>
                    <div class="pg-stat-value pg-count" data-count="{{ $rentals->pluck('renter.id')->unique()->count() }}">
                        <span class="skeleton"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Filter + Search (client-side, tidak mengubah query/route) --}}
        <div class="pg-filter-bar">
            <div class="pg-filter-chip active" data-filter="all">Semua</div>
            <div class="pg-filter-chip" data-filter="late">
                <i class="bi bi-alarm"></i> Terlambat
            </div>
            <div class="pg-filter-chip" data-filter="ontime">
                <i class="bi bi-check2"></i> Tepat Waktu
            </div>
            <div class="pg-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="pgSearchInput" placeholder="Cari nama penyewa...">
            </div>
        </div>

        {{-- Table Card --}}
        <div class="pg-card">
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                <table class="pg-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Penyewa</th>
                            <th>Mobil</th>
                            <th>Tgl Rental</th>
                            <th>Harus Kembali</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pgTableBody">
                        @forelse ($rentals as $i => $rental)
                            <tr class="pg-row" data-late="{{ $rental->is_terlambat ? '1' : '0' }}"
                                data-name="{{ strtolower($rental->renter?->name ?? '') }}">
                                <td style="color:var(--pg-text-muted);font-size:12px;">{{ $rentals->firstItem() + $i }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div class="pg-avatar">{{ strtoupper(substr($rental->renter?->name ?? '-', 0, 1)) }}
                                        </div>
                                        <span style="font-weight:600;">{{ $rental->renter?->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:6px;">
                                        <i class="bi bi-car-front" style="color:var(--pg-primary);"></i>
                                        {{ $rental->car?->brand }} {{ $rental->car?->name }}
                                    </div>
                                </td>
                                <td style="font-size:12.5px;white-space:nowrap;">
                                    {{ optional($rental->start_date)->format('d M Y') }}
                                </td>
                                <td style="white-space:nowrap;">
                                    {{ optional($rental->end_date)->format('d M Y') }}
                                    @if ($rental->is_terlambat)
                                        <span class="pg-badge-late"><span class="pg-dot"></span>Telat</span>
                                    @endif
                                </td>
                                <td>{!! $rental->badge_status !!}</td>
                                <td style="text-align:center;">
                                    <div class="pg-action-wrap">
                                        <a href="{{ route('admin.pengembalian.detail', $rental->id) }}" class="pg-action-btn" data-nav>
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('admin.pengembalian.detail', $rental->id) }}"
                                            class="pg-action-btn primary" data-nav>
                                            <i class="bi bi-box-arrow-in-left"></i> Kembalikan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="pg-empty">
                                        <i class="bi bi-car-front"></i>
                                        <div class="pg-empty-title">Tidak ada mobil yang sedang disewa</div>
                                        <div class="pg-empty-sub">Semua kendaraan sudah dikembalikan atau belum ada penyewaan
                                            aktif.</div>
                                        <a href="{{ route('admin.pengembalian.riwayat') }}" class="pg-empty-cta">
                                            <i class="bi bi-clock-history"></i> Lihat Riwayat Pengembalian
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="pgNoMatch" style="display:none;">
                            <td colspan="7">
                                <div class="pg-empty">
                                    <i class="bi bi-search"></i>
                                    <div class="pg-empty-title">Tidak ada hasil yang cocok</div>
                                    <div class="pg-empty-sub">Coba ubah filter atau kata kunci pencarian.</div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($rentals->hasPages())
                <div style="padding:16px 18px;">
                    {{ $rentals->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // animated counters on stat cards
            document.querySelectorAll('.pg-count').forEach(function (el) {
                var target = parseInt(el.dataset.count, 10) || 0;
                var duration = 700;
                var start = null;
                setTimeout(function () {
                    el.innerHTML = '0';
                    function step(ts) {
                        if (!start) start = ts;
                        var progress = Math.min((ts - start) / duration, 1);
                        el.textContent = Math.floor(progress * target);
                        if (progress < 1) requestAnimationFrame(step);
                        else el.textContent = target;
                    }
                    requestAnimationFrame(step);
                }, 250);
            });

            // ripple + loading state on action buttons
            document.querySelectorAll('.pg-action-btn[data-nav]').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    var rect = btn.getBoundingClientRect();
                    var ripple = document.createElement('span');
                    var size = Math.max(rect.width, rect.height);
                    ripple.className = 'pg-ripple';
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                    ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                    btn.appendChild(ripple);

                    if (!btn.classList.contains('is-loading')) {
                        var label = btn.innerHTML;
                        btn.dataset.label = label;
                        btn.classList.add('is-loading');
                        btn.innerHTML = '<span class="pg-spinner"></span> ' + btn.textContent.trim();
                    }
                });
            });

            // client-side quick filter + search (tidak menyentuh query/pagination server)
            var chips = document.querySelectorAll('.pg-filter-chip');
            var searchInput = document.getElementById('pgSearchInput');
            var rows = document.querySelectorAll('.pg-row');
            var noMatch = document.getElementById('pgNoMatch');
            var activeFilter = 'all';

            function applyFilter() {
                var keyword = (searchInput.value || '').toLowerCase().trim();
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var matchesFilter = activeFilter === 'all' ||
                        (activeFilter === 'late' && row.dataset.late === '1') ||
                        (activeFilter === 'ontime' && row.dataset.late === '0');
                    var matchesSearch = !keyword || row.dataset.name.indexOf(keyword) !== -1;
                    var show = matchesFilter && matchesSearch;
                    row.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                if (noMatch) {
                    noMatch.style.display = (visibleCount === 0 && rows.length > 0) ? '' : 'none';
                }
            }

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    chips.forEach(function (c) { c.classList.remove('active'); });
                    chip.classList.add('active');
                    activeFilter = chip.dataset.filter;
                    applyFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }
        });
    </script>
@endpush