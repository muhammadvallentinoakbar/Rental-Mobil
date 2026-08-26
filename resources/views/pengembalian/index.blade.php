@extends('layouts.admin')

@section('title', 'Pengembalian Mobil')

@push('styles')
    <style>
        /* ─── Apple.com-inspired palette ─── */
        .pg {
            --pg-primary: #0071e3;
            --pg-primary-deep: #0059b3;
            --pg-secondary: #2997ff;
            --pg-accent: #f59e0b;
            --pg-accent-deep: #d97706;
            --pg-bg: #f5f5f7;
            --pg-surface: #ffffff;
            --pg-text: #1d1d1f;
            --pg-text-muted: #6e6e73;
            --pg-border: #d2d2d7;
            --pg-success: #2fa84f;
            --pg-success-light: rgba(47, 168, 79, .10);
            --pg-danger: #ff3b30;
            --pg-danger-light: rgba(255, 59, 48, .08);
            --pg-info: #0071e3;
            --pg-info-light: rgba(0, 113, 227, .08);
            --pg-primary-light: rgba(0, 113, 227, .08);
            --pg-secondary-light: rgba(41, 151, 255, .08);
            --pg-accent-light: rgba(245, 158, 11, .10);

            --pg-ink-teal: var(--pg-primary-deep);
            --pg-ink-red: #b3261e;

            font-family: var(--font-body), -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Inter', sans-serif;
            color: var(--pg-text);
        }

        /* ─── Dark Mode Overrides ─── */
        [data-theme="dark"] .pg {
            --pg-bg: #000000;
            --pg-surface: #1d1d1f;
            --pg-text: #f5f5f7;
            --pg-text-muted: #a1a1a6;
            --pg-border: #2c2c2e;

            --pg-ink-teal: #2997ff;
            --pg-ink-red: #ff6961;

            --pg-primary-light: rgba(41, 151, 255, .14);
            --pg-secondary-light: rgba(41, 151, 255, .18);
            --pg-success-light: rgba(47, 168, 79, .16);
            --pg-danger-light: rgba(255, 59, 48, .16);
            --pg-accent-light: rgba(245, 158, 11, .16);
        }

        [data-theme="dark"] .pg-header {
            background: #1d1d1f;
        }

        [data-theme="dark"] .pg-table thead th {
            background: #1d1d1f;
        }

        [data-theme="dark"] .pg-flash.success { color: #6EE7B7; }
        [data-theme="dark"] .pg-flash.error { color: #FCA5A5; }

        /* ─── Page Header — flat, hairline, no gradient blob ─── */
        .pg-header {
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            padding: 22px 24px;
            border-radius: 18px;
            background: var(--pg-surface);
            border: 1px solid var(--pg-border);
            animation: fadeUp var(--t-slow) var(--ease) both;
        }

        .pg-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pg-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--pg-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .pg-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 600;
            color: var(--pg-text);
            margin: 0;
            letter-spacing: -.015em;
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
            min-height: 40px;
            padding: 9px 18px;
            border-radius: 980px;
            background: transparent;
            border: 1px solid var(--pg-border);
            color: var(--pg-text);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
            white-space: nowrap;
            font-family: var(--font-display);
        }

        .pg-btn-secondary:hover {
            border-color: var(--pg-text);
            color: var(--pg-text);
            background: var(--pg-bg);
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
            border-radius: 14px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 500;
            animation: fadeUp var(--t-mid) var(--ease) both;
        }

        .pg-flash.success {
            background: var(--pg-success-light);
            border: 1px solid rgba(47, 168, 79, .22);
            color: #1d7a37;
        }

        .pg-flash.error {
            background: var(--pg-danger-light);
            border: 1px solid rgba(255, 59, 48, .22);
            color: #b3261e;
        }

        /* ─── Quick Filter — pill chips, monochrome active state ─── */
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
            border: 1px solid var(--pg-border);
            background: var(--pg-surface);
            color: var(--pg-text-muted);
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            user-select: none;
        }

        .pg-filter-chip:hover {
            border-color: var(--pg-text);
            color: var(--pg-text);
        }

        .pg-filter-chip.active {
            background: var(--pg-primary);
            border-color: var(--pg-primary);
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
            border: 1px solid var(--pg-border);
            background: var(--pg-bg);
            font-size: 13px;
            color: var(--pg-text);
            transition: all var(--t-fast) var(--ease);
        }

        .pg-search-box input:focus {
            outline: none;
            border-color: var(--pg-primary);
            background: var(--pg-surface);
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

        /* ─── Stat Grid — flat cards, hairline border, no shadow drama ─── */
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
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all var(--t-fast) var(--ease);
            overflow: hidden;
        }

        .pg-stat-card:hover {
            border-color: var(--pg-text-muted);
        }

        .pg-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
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
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--pg-text-muted);
            margin-bottom: 3px;
        }

        .pg-stat-value {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 600;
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

        /* ─── Table Card — flat, hairline, no shadow ─── */
        .pg-card {
            background: var(--pg-surface);
            border: 1px solid var(--pg-border);
            border-radius: 18px;
            overflow: hidden;
            animation: fadeUp var(--t-slow) 80ms var(--ease) both;
        }

        .pg-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pg-table thead th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--pg-text-muted);
            background: var(--pg-bg);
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
            transition: background var(--t-fast) var(--ease);
        }

        .pg-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pg-table tbody tr:hover td {
            background: var(--pg-bg);
        }

        /* ─── Avatar — flat monochrome ─── */
        .pg-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--pg-text);
            color: var(--pg-surface);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            flex-shrink: 0;
        }

        /* ─── Late Badge ─── */
        .pg-badge-late {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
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

        /* ─── Action Buttons — Apple pill style ─── */
        .pg-action-wrap {
            display: inline-flex;
            gap: 6px;
        }

        .pg-action-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 500;
            padding: 7px 14px;
            min-height: 32px;
            border-radius: 999px;
            border: 1px solid var(--pg-border);
            background: transparent;
            color: var(--pg-text);
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
            cursor: pointer;
            overflow: hidden;
        }

        .pg-action-btn.primary {
            background: var(--pg-primary);
            border: none;
            color: #fff;
        }

        .pg-action-btn:hover:not(.primary) {
            border-color: var(--pg-text);
            background: var(--pg-bg);
        }

        .pg-action-btn.primary:hover {
            background: var(--pg-primary-deep);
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
            border: 2px solid rgba(0, 113, 227, .25);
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
            font-size: 36px;
            display: block;
            margin-bottom: 14px;
            color: var(--pg-text-muted);
            opacity: .5;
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
            padding: 10px 22px;
            border-radius: 980px;
            background: var(--pg-primary);
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
        }

        .pg-empty-cta:hover {
            background: var(--pg-primary-deep);
            color: #fff;
        }

        /* ─── Pagination ─── */
        .pg .pagination .page-link {
            border: 1px solid var(--pg-border);
            color: var(--pg-text-muted);
            border-radius: 999px !important;
            font-size: 13px;
            padding: 5px 12px;
            transition: all var(--t-fast) var(--ease);
        }

        .pg .pagination .page-link:hover {
            border-color: var(--pg-text);
            color: var(--pg-text);
        }

        .pg .pagination .page-item.active .page-link {
            background: var(--pg-primary);
            border-color: var(--pg-primary);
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