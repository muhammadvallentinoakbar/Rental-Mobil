@extends('layouts.admin')

@section('title', 'Riwayat Pengembalian')

@push('styles')
    <style>
        .rw {
            font-family: var(--font-body);
            color: var(--navy);
        }

        /* ─── Header ─── */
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
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(255, 138, 0, .35);
        }

        .rw-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            letter-spacing: -.02em;
        }

        .rw-sub {
            font-size: 13px;
            color: var(--navy-muted);
            margin: 2px 0 0;
        }

        .rw-btn-export {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: var(--radius-md);
            background: var(--success-light);
            border: 1.5px solid rgba(16, 185, 129, .3);
            color: var(--success);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
            white-space: nowrap;
            font-family: var(--font-display);
        }

        .rw-btn-export:hover {
            background: var(--success);
            color: #fff;
            border-color: var(--success);
            transform: translateY(-1px);
        }

        /* ─── Stat Cards ─── */
        .rw-stats {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
            animation: fadeUp var(--t-slow) 40ms var(--ease) both;
        }

        .rw-stat {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow-xs);
            transition: all var(--t-fast) var(--ease);
        }

        .rw-stat:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .rw-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .rw-stat-icon.orange {
            background: var(--orange-light);
            color: var(--orange-deep);
        }

        /* FIX kontras dark mode: --orange-deep gelap (#115E59) jadi tenggelam di
           atas background tint gelap. Pakai teal terang, konsisten dengan aksen
           dark mode lain di layout (breadcrumb-pill, badge status, dst). */
        [data-theme="dark"] .rw-stat-icon.orange {
            color: #5EEAD4;
        }

        .rw-stat-icon.danger {
            background: var(--danger-light);
            color: var(--danger);
        }

        .rw-stat-icon.green {
            background: var(--success-light);
            color: var(--success);
        }

        .rw-stat-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--navy-muted);
            margin-bottom: 2px;
        }

        .rw-stat-value {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.1;
        }

        /* ─── Main Card ─── */
        .rw-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            animation: fadeUp var(--t-slow) 80ms var(--ease) both;
        }

        /* ─── Filter Bar ─── */
        .rw-filter {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            background: var(--surface-2);
        }

        .rw-filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
        }

        .rw-input {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            padding: 9px 12px 9px 34px;
            font-size: 13.5px;
            color: var(--navy);
            font-family: var(--font-body);
            transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
            min-width: 0;
        }

        .rw-input:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px var(--orange-light);
        }

        .rw-input-plain {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            padding: 9px 12px;
            font-size: 13.5px;
            color: var(--navy);
            font-family: var(--font-body);
            transition: border-color var(--t-fast) var(--ease);
        }

        .rw-input-plain:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px var(--orange-light);
        }

        /* FIX kontras dark mode: border input terlalu redup (--border #2D3748
           di atas card #111827). Samakan dengan pola input DataTables di layout. */
        [data-theme="dark"] .rw-input,
        [data-theme="dark"] .rw-input-plain {
            border-color: #3E4C63;
        }
        [data-theme="dark"] .rw-input::placeholder,
        [data-theme="dark"] .rw-input-plain::placeholder {
            color: var(--navy-muted);
        }

        .rw-filter-group {
            position: relative;
        }

        .rw-filter-group i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--navy-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .rw-btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            border: none;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            font-family: var(--font-display);
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            box-shadow: 0 4px 12px rgba(255, 138, 0, .35);
            white-space: nowrap;
        }

        .rw-btn-filter:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(255, 138, 0, .5);
        }

        /* ─── Table ─── */
        .rw-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 880px;
        }

        .rw-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--navy-soft);
            background: var(--surface-2);
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            text-align: left;
        }

        .rw-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
            color: var(--navy);
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
            white-space: nowrap;
            transition: background var(--t-fast) var(--ease);
        }

        .rw-table tbody tr:last-child td {
            border-bottom: none;
        }

        .rw-table tbody tr:hover td {
            background: rgba(15, 118, 110, .06);
        }

        [data-theme="dark"] .rw-table tbody tr:hover td {
            background: rgba(94, 234, 212, .06);
        }

        /* ─── Chips ─── */
        .rw-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
        }

        .rw-chip.late {
            background: var(--danger-light);
            color: var(--danger);
        }

        .rw-chip.ok {
            background: var(--success-light);
            color: var(--success);
        }

        /* ─── Avatar ─── */
        .rw-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        /* ─── Actions ─── */
        .rw-actions {
            display: inline-flex;
            gap: 5px;
        }

        .rw-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--border);
            background: var(--surface);
            color: var(--navy-soft);
            text-decoration: none;
            transition: all var(--t-fast) var(--ease);
        }

        .rw-action-btn:hover {
            border-color: var(--orange);
            color: var(--orange-deep);
        }

        [data-theme="dark"] .rw-action-btn:hover {
            color: #5EEAD4;
        }

        .rw-action-btn.solid {
            /* FIX kontras dark mode: --navy dipakai ganda (teks vs brand-dark),
               dan di dark mode --navy dibalik jadi terang untuk keperluan teks.
               Tombol ini butuh background gelap terlepas dari theme, jadi
               di-pin lokal sama seperti pola .sidebar di layout. */
            --navy: #0F172A;
            background: var(--navy);
            border-color: var(--navy);
            color: #fff;
        }

        .rw-action-btn.solid:hover {
            background: var(--orange-deep);
            border-color: var(--orange-deep);
            color: #fff;
        }

        /* ─── Empty ─── */
        .rw-empty {
            text-align: center;
            padding: 50px 20px;
            color: var(--navy-muted);
        }

        .rw-empty i {
            font-size: 36px;
            display: block;
            margin-bottom: 12px;
            opacity: .4;
        }

        /* ─── Pagination ─── */
        .rw .pagination .page-link {
            border: 1.5px solid var(--border);
            color: var(--navy-soft);
            border-radius: var(--radius-sm) !important;
            font-size: 13px;
            padding: 5px 11px;
            transition: all var(--t-fast) var(--ease);
        }

        .rw .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            border-color: var(--orange-deep);
            color: #fff;
        }

        [data-theme="dark"] .rw .pagination .page-link {
            border-color: #3E4C63;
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
                                <td style="color:var(--navy-muted);font-size:11.5px;">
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
                                        <i class="bi bi-car-front" style="color:var(--orange);"></i>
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
                                    style="font-weight:600;color:{{ $rental->total_fine > 0 ? 'var(--danger)' : 'var(--navy-muted)' }};">
                                    Rp {{ number_format($rental->total_fine, 0, ',', '.') }}
                                </td>
                                <td style="font-weight:700;font-family:var(--font-display);">Rp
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