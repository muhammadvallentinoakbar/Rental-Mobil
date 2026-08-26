@extends('layouts.admin')

@section('title', 'Riwayat Pengembalian')

@push('styles')
    <style>
        .rw {
            --rw-primary: #0071e3;
            --rw-primary-deep: #0059b3;
            --rw-bg: #f5f5f7;
            --rw-surface: #ffffff;
            --rw-text: #1d1d1f;
            --rw-text-muted: #6e6e73;
            --rw-border: #d2d2d7;
            --rw-success: #2fa84f;
            --rw-success-light: rgba(47, 168, 79, .10);
            --rw-danger: #ff3b30;
            --rw-danger-light: rgba(255, 59, 48, .08);
            --rw-primary-light: rgba(0, 113, 227, .08);

            font-family: var(--font-body), -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Inter', sans-serif;
            color: var(--rw-text);
        }

        [data-theme="dark"] .rw {
            --rw-bg: #000000;
            --rw-surface: #1d1d1f;
            --rw-text: #f5f5f7;
            --rw-text-muted: #a1a1a6;
            --rw-border: #2c2c2e;
            --rw-primary-light: rgba(41, 151, 255, .16);
            --rw-success-light: rgba(47, 168, 79, .16);
            --rw-danger-light: rgba(255, 59, 48, .16);
        }

        /* ─── Header — flat, no gradient icon ─── */
        .rw-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            animation: fadeUp var(--t-slow) var(--ease) both;
        }

        .rw-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rw-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--rw-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .rw-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 600;
            color: var(--rw-text);
            margin: 0;
            letter-spacing: -.015em;
        }

        .rw-sub {
            font-size: 13px;
            color: var(--rw-text-muted);
            margin: 2px 0 0;
        }

        .rw-btn-export {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: 980px;
            background: var(--rw-success);
            border: none;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
            white-space: nowrap;
            font-family: var(--font-display);
        }

        .rw-btn-export:hover {
            background: #248a41;
            color: #fff;
        }

        /* ─── Stat Cards — flat, hairline ─── */
        .rw-stats {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
            animation: fadeUp var(--t-slow) 40ms var(--ease) both;
        }

        .rw-stat {
            background: var(--rw-surface);
            border: 1px solid var(--rw-border);
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all var(--t-fast) var(--ease);
        }

        .rw-stat:hover {
            border-color: var(--rw-text-muted);
        }

        .rw-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .rw-stat-icon.orange {
            background: var(--rw-primary-light);
            color: var(--rw-primary);
        }

        .rw-stat-icon.danger {
            background: var(--rw-danger-light);
            color: var(--rw-danger);
        }

        .rw-stat-icon.green {
            background: var(--rw-success-light);
            color: var(--rw-success);
        }

        .rw-stat-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--rw-text-muted);
            margin-bottom: 2px;
        }

        .rw-stat-value {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 600;
            color: var(--rw-text);
            line-height: 1.1;
        }

        /* ─── Main Card ─── */
        .rw-card {
            background: var(--rw-surface);
            border: 1px solid var(--rw-border);
            border-radius: 18px;
            overflow: hidden;
            animation: fadeUp var(--t-slow) 80ms var(--ease) both;
        }

        /* ─── Filter Bar ─── */
        .rw-filter {
            padding: 18px 22px;
            border-bottom: 1px solid var(--rw-border);
            background: var(--rw-bg);
        }

        .rw-filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
        }

        .rw-input {
            background: var(--rw-surface);
            border: 1px solid var(--rw-border);
            border-radius: 999px;
            padding: 9px 12px 9px 34px;
            font-size: 13.5px;
            color: var(--rw-text);
            font-family: var(--font-body);
            transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
            min-width: 0;
        }

        .rw-input:focus {
            outline: none;
            border-color: var(--rw-primary);
            box-shadow: 0 0 0 3px var(--rw-primary-light);
        }

        .rw-input-plain {
            background: var(--rw-surface);
            border: 1px solid var(--rw-border);
            border-radius: 999px;
            padding: 9px 14px;
            font-size: 13.5px;
            color: var(--rw-text);
            font-family: var(--font-body);
            transition: border-color var(--t-fast) var(--ease);
        }

        .rw-input-plain:focus {
            outline: none;
            border-color: var(--rw-primary);
            box-shadow: 0 0 0 3px var(--rw-primary-light);
        }

        .rw-filter-group {
            position: relative;
        }

        .rw-filter-group i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--rw-text-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .rw-btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            border-radius: 980px;
            background: var(--rw-primary);
            border: none;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            font-family: var(--font-display);
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            white-space: nowrap;
        }

        .rw-btn-filter:hover {
            background: var(--rw-primary-deep);
        }

        /* ─── Table ─── */
        .rw-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 880px;
        }

        .rw-table thead th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--rw-text-muted);
            background: var(--rw-bg);
            padding: 12px 16px;
            border-bottom: 1px solid var(--rw-border);
            white-space: nowrap;
            text-align: left;
        }

        .rw-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
            color: var(--rw-text);
            border-bottom: 1px solid var(--rw-border);
            vertical-align: middle;
            white-space: nowrap;
            transition: background var(--t-fast) var(--ease);
        }

        .rw-table tbody tr:last-child td {
            border-bottom: none;
        }

        .rw-table tbody tr:hover td {
            background: var(--rw-bg);
        }

        /* ─── Chips ─── */
        .rw-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .rw-chip.late {
            background: var(--rw-danger-light);
            color: var(--rw-danger);
        }

        .rw-chip.ok {
            background: var(--rw-success-light);
            color: var(--rw-success);
        }

        /* ─── Avatar — flat monochrome ─── */
        .rw-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--rw-text);
            color: var(--rw-surface);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }

        /* ─── Actions ─── */
        .rw-actions {
            display: inline-flex;
            gap: 6px;
        }

        .rw-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid var(--rw-border);
            background: transparent;
            color: var(--rw-text);
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
        }

        .rw-action-btn:hover {
            border-color: var(--rw-primary);
            color: var(--rw-primary);
        }

        .rw-action-btn.solid {
            background: var(--rw-primary);
            border-color: var(--rw-primary);
            color: #fff;
        }

        .rw-action-btn.solid:hover {
            background: var(--rw-primary-deep);
            border-color: var(--rw-primary-deep);
            color: #fff;
        }

        /* ─── Empty ─── */
        .rw-empty {
            text-align: center;
            padding: 50px 20px;
            color: var(--rw-text-muted);
        }

        .rw-empty i {
            font-size: 36px;
            display: block;
            margin-bottom: 12px;
            opacity: .4;
        }

        /* ─── Pagination ─── */
        .rw .pagination .page-link {
            border: 1px solid var(--rw-border);
            color: var(--rw-text-muted);
            border-radius: 999px !important;
            font-size: 13px;
            padding: 5px 12px;
            transition: all var(--t-fast) var(--ease);
        }

        .rw .pagination .page-link:hover {
            border-color: var(--rw-text);
            color: var(--rw-text);
        }

        .rw .pagination .page-item.active .page-link {
            background: var(--rw-primary);
            border-color: var(--rw-primary);
            color: #fff;
        }

        @media (max-width: 768px) {
            .rw-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .rw-filter-form {
                flex-direction: column;
            }

            .rw-btn-filter {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="rw">

        {{-- Header --}}
        <div class="rw-header">
            <div class="rw-header-left">
                <div class="rw-header-icon"><i class="bi bi-clock-history"></i></div>
                <div>
                    <h2 class="rw-title">Riwayat Pengembalian</h2>
                    <p class="rw-sub">Rekap seluruh transaksi pengembalian mobil</p>
                </div>
            </div>
            <a href="{{ route('admin.pengembalian.export.excel', request()->query()) }}" class="rw-btn-export">
    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
        </a>    
        </div>

        {{-- Stats --}}
        <div class="rw-stats">
            <div class="rw-stat">
                <div class="rw-stat-icon orange"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="rw-stat-label">Total Transaksi</div>
                    <div class="rw-stat-value">{{ $rentals->total() }}</div>
                </div>
            </div>
            <div class="rw-stat">
                <div class="rw-stat-icon danger"><i class="bi bi-alarm-fill"></i></div>
                <div>
                    <div class="rw-stat-label">Total Telat</div>
                    <div class="rw-stat-value">{{ $rentals->where('late_days', '>', 0)->count() }}</div>
                </div>
            </div>
            <div class="rw-stat">
                <div class="rw-stat-icon danger"><i class="bi bi-cash-coin"></i></div>
                <div>
                    <div class="rw-stat-label">Total Denda</div>
                    <div class="rw-stat-value" style="font-size:14px;">Rp
                        {{ number_format($rentals->sum('total_fine'), 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="rw-stat">
                <div class="rw-stat-icon green"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="rw-stat-label">Total Pendapatan</div>
                    <div class="rw-stat-value" style="font-size:14px;">Rp
                        {{ number_format($rentals->sum('grand_total'), 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="rw-card">

            {{-- Filter --}}
            <div class="rw-filter">
                <form method="GET" class="rw-filter-form">
                    <div class="rw-filter-group">
                        <i class="bi bi-person"></i>
                        <input type="text" name="nama" value="{{ request('nama') }}" class="rw-input"
                            placeholder="Cari nama penyewa">
                    </div>
                    <div class="rw-filter-group">
                        <i class="bi bi-car-front"></i>
                        <input type="text" name="mobil" value="{{ request('mobil') }}" class="rw-input"
                            placeholder="Cari mobil">
                    </div>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rw-input-plain">
                    <select name="status" class="rw-input-plain">
                        <option value="">Semua Status</option>
                        <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
                    </select>
                    <button type="submit" class="rw-btn-filter">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </form>
            </div>

            {{-- Table --}}
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                <table class="rw-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Penyewa</th>
                            <th>Mobil</th>
                            <th>Tgl Rental</th>
                            <th>Tgl Kembali</th>
                            <th>Telat</th>
                            <th>Denda</th>
                            <th>Grand Total</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals as $i => $rental)
                            <tr>
                                <td style="color:var(--rw-text-muted);font-size:11.5px;">
                                    {{ str_pad($rentals->firstItem() + $i, 3, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div class="rw-avatar">{{ strtoupper(substr($rental->renter?->name ?? '-', 0, 1)) }}
                                        </div>
                                        <span style="font-weight:600;">{{ $rental->renter?->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:6px;">
                                        <i class="bi bi-car-front" style="color:var(--rw-primary);"></i>
                                        {{ $rental->car?->brand }} {{ $rental->car?->name }}
                                    </div>
                                </td>
                                <td>{{ optional($rental->start_date)->format('d M Y') }}</td>
                                <td>{{ optional($rental->actual_return_date)->format('d M Y') }}</td>
                                <td>
                                    @if ($rental->late_days > 0)
                                        <span class="rw-chip late"><i class="bi bi-alarm"></i>{{ $rental->late_days }} Hari</span>
                                    @else
                                        <span class="rw-chip ok"><i class="bi bi-check"></i>Tepat</span>
                                    @endif
                                </td>
                                <td
                                    style="font-weight:600;color:{{ $rental->total_fine > 0 ? 'var(--rw-danger)' : 'var(--rw-text-muted)' }};">
                                    Rp {{ number_format($rental->total_fine, 0, ',', '.') }}
                                </td>
                                <td style="font-weight:600;font-family:var(--font-display);">Rp
                                    {{ number_format($rental->grand_total, 0, ',', '.') }}</td>
                                <td>{!! $rental->badge_status !!}</td>
                                <td style="text-align:center;">
                                    <div class="rw-actions">
                                        <a href="{{ route('admin.pengembalian.detail', $rental->id) }}" class="rw-action-btn">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('admin.pengembalian.cetak', $rental->id) }}" class="rw-action-btn solid">
                                            <i class="bi bi-printer"></i> PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="rw-empty">
                                        <i class="bi bi-inbox"></i>
                                        Belum ada riwayat pengembalian.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($rentals->hasPages())
                <div style="padding:16px 18px;">
                    {{ $rentals->appends(request()->query())->links() }}
                </div>
            @endif

        </div>

    </div>
@endsection