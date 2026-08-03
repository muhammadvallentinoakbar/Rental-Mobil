@extends('layouts.admin')

@section('title', 'Data Mobil')

@push('styles')
<style>
.ci {
    --ci-navy: var(--navy, #0F172A);
    --ci-navy-soft: var(--navy-soft, #475569);
    --ci-amber: var(--orange, #0F766E);
    --ci-amber-dark: var(--orange-deep, #115E59);
    --ci-amber-tint: var(--orange-light, rgba(15,118,110,.12));
    --ci-bg: var(--surface-2, #F1F5F9);
    --ci-line: var(--border, #E2E8F0);
    --ci-emerald: var(--success, #10B981);
    --ci-emerald-tint: var(--success-light, rgba(16,185,129,.12));
    --ci-red: var(--danger, #EF4444);
    --ci-red-tint: var(--danger-light, rgba(239,68,68,.12));
    --ci-info: var(--info, #3B82F6);
    --ci-info-tint: var(--info-light, rgba(59,130,246,.12));
    --ci-text-faint: var(--navy-muted, #64748B);
    font-family: var(--font-body);
    color: var(--ci-navy);
}

/* ─── Page Header ─── */
.ci-page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

/* ─── Card ─── */
.ci-card {
    background: var(--surface);
    border: 1px solid var(--ci-line);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.ci-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--ci-line);
    flex-wrap: wrap;
}

.ci-head-left { display: flex; align-items: center; gap: 12px; }

.ci-head-icon {
    width: 38px; height: 38px;
    border-radius: var(--radius-md);
    flex-shrink: 0;
    background: var(--ci-amber-tint);
    display: flex; align-items: center; justify-content: center;
    color: var(--ci-amber-dark);
    font-size: 16px;
}

.ci-head-title {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 15px;
    margin: 0;
    color: var(--ci-navy);
}

.ci-head-sub {
    font-size: 12px;
    color: var(--ci-text-faint);
    margin: 2px 0 0;
}

/* ─── Add Button ─── */
.ci-btn-add {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 13.5px;
    color: #fff;
    background: linear-gradient(135deg, var(--ci-amber), var(--ci-amber-dark));
    border: none;
    border-radius: var(--radius-md);
    padding: 10px 18px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 8px 20px -6px rgba(15,118,110,.5);
    transition: transform var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
    white-space: nowrap;
    text-decoration: none;
}

.ci-btn-add:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(15,118,110,.6); }

/* ─── Body ─── */
.ci-body { padding: 20px 24px 28px; }

/* ─── Table ─── */
.ci table.dataTable { border-collapse: collapse !important; width: 100% !important; }

.ci table.dataTable thead th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--ci-navy-soft);
    background: var(--ci-bg);
    padding: 12px 16px !important;
    border-bottom: 1px solid var(--ci-line) !important;
    border-top: none !important;
    white-space: nowrap;
}

.ci table.dataTable tbody td {
    padding: 13px 16px !important;
    font-size: 13.5px;
    color: var(--ci-navy);
    border-bottom: 1px solid var(--ci-line) !important;
    vertical-align: middle;
    transition: background var(--t-fast) var(--ease);
}

.ci table.dataTable tbody tr:hover td { background: rgba(15,118,110,.04); }
.ci table.dataTable.table-striped tbody tr:nth-of-type(odd) { background: transparent; }

.ci td.ci-col-num { text-align: right; font-variant-numeric: tabular-nums; }

/* ─── Badge ─── */
.ci-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    white-space: nowrap;
}

.ci-badge .dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}

.ci-badge.st-tersedia   { background: var(--ci-emerald-tint); color: var(--ci-emerald); }
.ci-badge.st-disewa     { background: var(--ci-amber-tint); color: var(--ci-amber-dark); }
.ci-badge.st-maintenance{ background: var(--ci-red-tint); color: var(--ci-red); }

[data-theme="dark"] .ci-badge.st-tersedia    { background: rgba(16,185,129,.18); color: #6EE7B7; }
[data-theme="dark"] .ci-badge.st-disewa      { background: rgba(15,118,110,.22); color: #5EEAD4; }
[data-theme="dark"] .ci-badge.st-maintenance { background: rgba(239,68,68,.18); color: #FCA5A5; }

/* ─── Price & Plate ─── */
.ci-price {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 13px;
    color: var(--ci-navy);
    white-space: nowrap;
}

.ci-plate {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 12px;
    letter-spacing: .5px;
    color: var(--ci-navy-soft);
    background: var(--ci-bg);
    border: 1px solid var(--ci-line);
    padding: 3px 9px;
    border-radius: 6px;
    white-space: nowrap;
}

/* ─── Actions ─── */
.ci-actions { display: flex; gap: 6px; justify-content: flex-end; }

.ci-action-btn {
    width: 32px; height: 32px;
    border-radius: var(--radius-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid var(--ci-line);
    background: var(--surface);
    cursor: pointer;
    transition: all var(--t-fast) var(--ease);
    font-size: 14px;
    text-decoration: none;
}

.ci-action-btn:hover { transform: translateY(-1px); }
.ci-action-btn.view  { color: var(--ci-info); }
.ci-action-btn.view:hover  { background: var(--ci-info-tint); border-color: var(--ci-info); }
.ci-action-btn.edit  { color: var(--ci-amber-dark); }
.ci-action-btn.edit:hover  { background: var(--ci-amber-tint); border-color: var(--ci-amber); }
.ci-action-btn.delete{ color: var(--ci-red); }
.ci-action-btn.delete:hover{ background: var(--ci-red-tint); border-color: var(--ci-red); }
.ci-action-btn.is-loading { opacity:.6; pointer-events:none; }

/* ─── Empty State ─── */
.ci-empty {
    padding: 40px 16px;
    text-align: center;
    color: var(--ci-text-faint);
}
.ci-empty i {
    font-size: 32px;
    display: block;
    margin-bottom: 10px;
    opacity: .5;
}

/* ─── DataTables Controls ─── */
.ci .dataTables_wrapper { font-family: var(--font-body); color: var(--ci-navy); }
.ci .dataTables_filter, .ci .dataTables_length { margin-bottom: 16px; }

.ci .dataTables_filter input,
.ci .dataTables_length select {
    border: 1.5px solid var(--ci-line);
    border-radius: var(--radius-sm);
    padding: 7px 12px;
    font-size: 13px;
    color: var(--ci-navy);
    outline: none;
    background: var(--surface);
    transition: border-color var(--t-fast) var(--ease);
}

.ci .dataTables_filter input:focus {
    border-color: var(--ci-amber);
    box-shadow: 0 0 0 3px var(--ci-amber-tint);
}

.ci .dataTables_filter, .ci .dataTables_length, .ci .dataTables_info {
    font-size: 13px;
    color: var(--ci-text-faint);
}

.ci .dataTables_paginate .paginate_button {
    border-radius: var(--radius-sm) !important;
    border: 1.5px solid var(--ci-line) !important;
    margin-left: 4px;
    padding: 5px 11px !important;
    font-size: 13px;
    color: var(--ci-navy) !important;
    background: var(--surface) !important;
    transition: all var(--t-fast) var(--ease) !important;
}

.ci .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, var(--ci-amber), var(--ci-amber-dark)) !important;
    border-color: var(--ci-amber-dark) !important;
    color: #fff !important;
}

.ci .dataTables_paginate .paginate_button.disabled {
    color: var(--ci-text-faint) !important;
    background: var(--ci-bg) !important;
}

.ci .dataTables_paginate .paginate_button:hover:not(.disabled) {
    background: var(--ci-amber-tint) !important;
    border-color: var(--ci-amber) !important;
    color: var(--ci-amber-dark) !important;
    transform: translateY(-1px);
}

/* ─── Mobile Card View ─── */
@media (max-width: 720px) {
    .ci table.dataTable thead { display: none; }
    .ci table.dataTable, .ci table.dataTable tbody,
    .ci table.dataTable tr, .ci table.dataTable td { display: block; width: 100% !important; }
    .ci table.dataTable tr {
        border: 1px solid var(--ci-line);
        border-radius: var(--radius-lg);
        margin-bottom: 12px;
        padding: 6px 4px;
        background: var(--surface);
        box-shadow: var(--shadow-xs);
    }
    .ci table.dataTable tbody tr:hover td { background: transparent; }
    .ci table.dataTable td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 12px !important;
        border-bottom: 1px dashed var(--ci-line) !important;
        text-align: right;
    }
    .ci table.dataTable tr td:last-child { border-bottom: none !important; }
    .ci table.dataTable td::before {
        content: attr(data-label);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--ci-navy-soft);
        text-align: left;
        flex-shrink: 0;
    }
    .ci td.ci-col-actions { justify-content: flex-end; }
    .ci td.ci-col-actions::before { display: none; }
    .ci-actions { justify-content: flex-end; width: 100%; }
}

/* ── Stat Bar ── */
.ci-stat-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 22px;
}
@media (max-width: 900px) { .ci-stat-bar { grid-template-columns: 1fr 1fr; } }

.ci-stat-item {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 16px 18px;
    display: flex; align-items: center; gap: 13px;
    box-shadow: var(--shadow-xs); transition: all var(--t-fast) var(--ease); cursor: default;
}
.ci-stat-item:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
.ci-stat-icon {
    width: 42px; height: 42px; border-radius: var(--radius-md); flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.ci-stat-item.orange .ci-stat-icon { background: var(--orange-light); color: var(--orange-deep); }
.ci-stat-item.green  .ci-stat-icon { background: var(--success-light); color: var(--success); }
.ci-stat-item.warning .ci-stat-icon { background: var(--warning-light); color: var(--warning); }
.ci-stat-item.danger .ci-stat-icon { background: var(--danger-light); color: var(--danger); }
.ci-stat-num { font-family: var(--font-display); font-weight: 800; font-size: 22px; color: var(--navy); line-height: 1; }
.ci-stat-lbl { font-size: 11.5px; color: var(--navy-muted); margin-top: 3px; }

/* ─── Breadcrumb Pill ─── */
.breadcrumb-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--orange-light); color: var(--orange-deep);
    font-size: 11.5px; font-weight: 700; padding: 5px 14px;
    border-radius: 999px; letter-spacing: .05em; text-transform: uppercase; margin-bottom: 12px;
}
</style>
@endpush

@section('content')
<div class="ci">
    {{-- Header --}}
    <div class="ci-page-header">
        <div>
            <div class="breadcrumb-pill">
                <i class="bi bi-car-front-fill"></i> Manajemen Armada
            </div>
            <h2 style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--navy);margin:0;letter-spacing:-.02em;">Data Mobil</h2>
            <p style="font-size:13.5px;color:var(--navy-muted);margin:4px 0 0;">Kelola seluruh armada kendaraan rental</p>
        </div>
    </div>

    {{-- Stat Bar --}}
    @php
        $carsCol   = collect($cars);
        $totalCars = $carsCol->count();
        $tersedia  = $carsCol->where('status','tersedia')->count();
        $disewa    = $carsCol->where('status','disewa')->count();
        $maint     = $carsCol->where('status','maintenance')->count();
    @endphp
    <div class="ci-stat-bar">
        <div class="ci-stat-item orange">
            <div class="ci-stat-icon"><i class="bi bi-car-front-fill"></i></div>
            <div><div class="ci-stat-num">{{ $totalCars }}</div><div class="ci-stat-lbl">Total Armada</div></div>
        </div>
        <div class="ci-stat-item green">
            <div class="ci-stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div><div class="ci-stat-num">{{ $tersedia }}</div><div class="ci-stat-lbl">Tersedia</div></div>
        </div>
        <div class="ci-stat-item warning">
            <div class="ci-stat-icon"><i class="bi bi-key-fill"></i></div>
            <div><div class="ci-stat-num">{{ $disewa }}</div><div class="ci-stat-lbl">Sedang Disewa</div></div>
        </div>
        <div class="ci-stat-item danger">
            <div class="ci-stat-icon"><i class="bi bi-tools"></i></div>
            <div><div class="ci-stat-num">{{ $maint }}</div><div class="ci-stat-lbl">Maintenance</div></div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="ci-card">
        <div class="ci-head">
            <div class="ci-head-left">
                <div class="ci-head-icon"><i class="bi bi-car-front-fill"></i></div>
                <div>
                    <p class="ci-head-title">Daftar Armada Mobil</p>
                    <p class="ci-head-sub">{{ $cars->count() }} unit terdaftar dalam sistem</p>
                </div>
            </div>
            <a href="{{ route('admin.mobil.create') }}" class="ci-btn-add">
                <i class="bi bi-plus-lg"></i> Tambah Mobil
            </a>
        </div>

        <div class="ci-body">
            <table id="table-cars" class="table table-striped w-100">
                <thead>
                    <tr>
                        <th class="ci-col-num">#</th>
                        <th>Nama</th>
                        <th>Merek</th>
                        <th class="ci-col-num">Tahun</th>
                        <th>Plat</th>
                        <th class="ci-col-num">Harga/Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cars as $index => $car)
                    @php
                        $statusClass = $car->status == 'tersedia' ? 'st-tersedia' : ($car->status == 'disewa' ? 'st-disewa' : 'st-maintenance');
                    @endphp
                    <tr>
                        <td class="ci-col-num" data-label="#">{{ $index + 1 }}</td>
                        <td data-label="Nama">{{ $car->name }}</td>
                        <td data-label="Merek">{{ $car->brand }}</td>
                        <td class="ci-col-num" data-label="Tahun">{{ $car->year }}</td>
                        <td data-label="Plat"><span class="ci-plate">{{ $car->license_plate }}</span></td>
                        <td class="ci-col-num" data-label="Harga/Hari">
                            <span class="ci-price">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                        </td>
                        <td data-label="Status">
                            <span class="ci-badge {{ $statusClass }}">
                                <span class="dot"></span>{{ ucfirst($car->status) }}
                            </span>
                        </td>
                        <td class="ci-col-actions" data-label="Aksi">
                            <div class="ci-actions">
                                <a href="{{ route('admin.mobil.show', $car) }}" class="ci-action-btn view" title="Detail" aria-label="Lihat {{ $car->name }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.mobil.edit', $car) }}" class="ci-action-btn edit" title="Edit" aria-label="Edit {{ $car->name }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.mobil.destroy', $car) }}" method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ci-action-btn delete" title="Hapus" aria-label="Hapus {{ $car->name }}" data-car-name="{{ $car->name }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#table-cars').DataTable({
        columnDefs: [
            { orderable: false, targets: -1 },
            {
                targets: 0,
                orderable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }
        ],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: { previous: "&#8249;", next: "&#8250;" },
            zeroRecords: '<div class="ci-empty"><i class="bi bi-search"></i>Data tidak ditemukan.</div>',
            emptyTable: '<div class="ci-empty"><i class="bi bi-car-front"></i>Belum ada data mobil. Klik "Tambah Mobil" untuk memulai.</div>',
        },
    });
});
</script>
@endpush    