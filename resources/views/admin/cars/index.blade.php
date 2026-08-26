@extends('layouts.admin')

@section('title', 'Data Mobil')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   DATA MOBIL — Apple.com cinematic style
═══════════════════════════════════════════════ */

/* ─── Hero — cinematic dark gradient ─── */
.ci-hero {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    background: linear-gradient(160deg, #000 0%, #0a0a0c 60%, #000 100%);
    padding: 44px 48px 40px;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.ci-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(700px 360px at 80% -20%, rgba(0,113,227,.26), transparent 65%),
        radial-gradient(400px 300px at -10% 110%, rgba(10,132,255,.12), transparent 60%);
    pointer-events: none;
}

.ci-hero::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0,113,227,.35), transparent);
}

.ci-hero-inner {
    position: relative; z-index: 1;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
}

.ci-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: #2997ff;
    margin-bottom: 14px;
}

.ci-hero-title {
    font-family: var(--font-display);
    font-size: clamp(22px, 3vw, 34px);
    font-weight: 700;
    color: #f5f5f7;
    margin: 0 0 8px;
    letter-spacing: -.03em;
    line-height: 1.1;
}

.ci-hero-sub {
    font-size: 14px;
    color: rgba(255,255,255,.52);
    margin: 0;
    max-width: 480px;
    line-height: 1.55;
}

.ci-btn-add {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-display);
    font-weight: 600; font-size: 13.5px;
    color: #fff;
    background: var(--orange);
    border: none; border-radius: 999px;
    padding: 13px 26px;
    box-shadow: 0 2px 14px rgba(0,113,227,.35);
    transition: opacity var(--t-fast) var(--ease), transform var(--t-fast) var(--ease);
    text-decoration: none;
    white-space: nowrap;
}
.ci-btn-add:hover { color: #fff; opacity: .88; transform: translateY(-1px); }
.ci-btn-add:active { opacity: 1; transform: translateY(0); }

/* ─── Stat Cards ─── */
.ci-stat-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

@media (max-width: 900px) { .ci-stat-bar { grid-template-columns: 1fr 1fr; } }
@media (max-width: 480px) { .ci-stat-bar { grid-template-columns: 1fr 1fr; gap: 10px; } }

.ci-stat-item {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 20px 22px;
    display: flex; align-items: center; gap: 14px;
    position: relative; overflow: hidden;
    cursor: default;
    transition: transform var(--t-mid) var(--ease), box-shadow var(--t-mid) var(--ease);
}

.ci-stat-item::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px; opacity: 0;
    border-radius: 20px 20px 0 0;
    transition: opacity var(--t-fast) var(--ease);
}

.ci-stat-item:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(0,0,0,.06); }
.ci-stat-item:hover::after { opacity: 1; }

.ci-stat-item.brand::after { background: var(--orange); }
.ci-stat-item.green::after  { background: var(--success); }
.ci-stat-item.warning::after{ background: var(--warning); }
.ci-stat-item.danger::after { background: var(--danger); }

.ci-stat-icon {
    width: 40px; height: 40px; border-radius: 12px;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
}

.ci-stat-item.brand .ci-stat-icon  { background: rgba(0,113,227,.1); color: var(--orange); }
.ci-stat-item.green .ci-stat-icon  { background: rgba(52,199,89,.1); color: var(--success); }
.ci-stat-item.warning .ci-stat-icon{ background: rgba(255,159,10,.12); color: var(--warning); }
.ci-stat-item.danger .ci-stat-icon { background: rgba(255,59,48,.1); color: var(--danger); }

.ci-stat-num {
    font-family: var(--font-display);
    font-weight: 700; font-size: 24px;
    color: var(--navy); line-height: 1;
    letter-spacing: -.03em;
}
[data-theme="dark"] .ci-stat-num { color: #F5F5F7; }

.ci-stat-lbl { font-size: 11.5px; color: var(--navy-muted); margin-top: 4px; }

/* ─── Main Card ─── */
.ci-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    animation: fadeUp var(--t-slow) 140ms var(--ease) both;
}

.ci-head {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 22px 26px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
}

.ci-head-left { display: flex; align-items: center; gap: 12px; }

.ci-head-icon {
    width: 36px; height: 36px; border-radius: 10px;
    flex-shrink: 0;
    background: rgba(0,113,227,.1);
    display: flex; align-items: center; justify-content: center;
    color: var(--orange); font-size: 15px;
}

.ci-head-title {
    font-family: var(--font-display);
    font-weight: 700; font-size: 14.5px;
    margin: 0; color: var(--navy);
    letter-spacing: -.01em;
}
[data-theme="dark"] .ci-head-title { color: #F5F5F7; }

.ci-head-sub { font-size: 11.5px; color: var(--navy-muted); margin: 2px 0 0; }

/* ─── Filter Pills ─── */
.ci-filter-bar {
    display: flex; flex-wrap: wrap; gap: 8px;
    padding: 16px 26px 0;
}

.ci-filter-pill {
    display: inline-flex; align-items: center; gap: 6px;
    font-family: var(--font-body); font-weight: 600; font-size: 12.5px;
    color: var(--navy-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 6px 14px; border-radius: 999px;
    cursor: pointer; user-select: none;
    transition: all var(--t-fast) var(--ease);
}

.ci-filter-pill .cnt {
    font-weight: 700; font-size: 11px;
    background: rgba(0,0,0,.06); color: inherit;
    padding: 1px 7px; border-radius: 999px;
}

.ci-filter-pill:hover {
    background: rgba(0,113,227,.08);
    border-color: rgba(0,113,227,.25);
    color: var(--orange-deep);
}

.ci-filter-pill.active {
    background: var(--navy);
    border-color: transparent;
    color: #fff;
}

[data-theme="dark"] .ci-filter-pill.active {
    background: #F5F5F7; color: #1D1D1F;
}

.ci-filter-pill.active .cnt { background: rgba(255,255,255,.18); color: #fff; }

.ci-filter-pill[data-status="tersedia"].active  { background: var(--success); }
.ci-filter-pill[data-status="disewa"].active    { background: var(--orange); }
.ci-filter-pill[data-status="maintenance"].active { background: var(--danger); }

/* ─── Body ─── */
.ci-body { padding: 20px 26px 30px; }

/* ─── Table ─── */
.ci table.dataTable { border-collapse: collapse !important; width: 100% !important; }

.ci table.dataTable thead th {
    text-align: left;
    font-size: 10.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em;
    color: var(--navy-muted);
    background: transparent;
    padding: 13px 16px !important;
    border-bottom: 1px solid var(--border) !important;
    border-top: none !important;
    white-space: nowrap;
}

.ci table.dataTable tbody td {
    padding: 14px 16px !important;
    font-size: 13.5px;
    color: var(--navy);
    border-bottom: 1px solid var(--border-soft) !important;
    vertical-align: middle;
    transition: background var(--t-fast) var(--ease);
}

.ci table.dataTable tbody tr:last-child td { border-bottom: none !important; }
.ci table.dataTable tbody tr:hover td { background: var(--surface-2); }
.ci table.dataTable.table-striped tbody tr:nth-of-type(odd) { background: transparent; }
[data-theme="dark"] .ci table.dataTable tbody td { color: #E5E5E7; }

.ci td.ci-col-num { text-align: right; font-variant-numeric: tabular-nums; }

/* ─── Vehicle Cell ─── */
.ci-vehicle-cell { display: flex; align-items: center; gap: 12px; }

.ci-vehicle-avatar {
    width: 38px; height: 38px; flex-shrink: 0;
    border-radius: 12px;
    background: rgba(0,113,227,.1);
    color: var(--orange);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
}

.ci-vehicle-name { font-weight: 600; color: var(--navy); line-height: 1.2; }
[data-theme="dark"] .ci-vehicle-name { color: #F5F5F7; }
.ci-vehicle-sub { font-size: 11.5px; color: var(--navy-muted); margin-top: 1px; }

/* ─── Badges ─── */
.ci-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 700;
    padding: 4px 11px; border-radius: 999px; white-space: nowrap;
}

.ci-badge.st-tersedia  { background: rgba(52,199,89,.12);  color: #1e8e46; }
.ci-badge.st-disewa    { background: rgba(0,113,227,.10);  color: var(--orange-deep); }
.ci-badge.st-maintenance{ background: rgba(255,59,48,.10); color: var(--danger); }

[data-theme="dark"] .ci-badge.st-tersedia   { background: rgba(52,199,89,.18); color: #6FE79A; }
[data-theme="dark"] .ci-badge.st-disewa     { background: rgba(0,113,227,.22); color: #409CFF; }
[data-theme="dark"] .ci-badge.st-maintenance{ background: rgba(255,59,48,.18); color: #FF8079; }

/* ─── Price ─── */
.ci-price {
    font-family: var(--font-display);
    font-weight: 700; font-size: 13px;
    color: var(--navy); white-space: nowrap;
}
[data-theme="dark"] .ci-price { color: #F5F5F7; }
.ci-price-sub { font-size: 10.5px; color: var(--navy-muted); font-weight: 500; }

/* ─── License Plate ─── */
.ci-plate {
    display: inline-block;
    font-family: 'Courier New', monospace;
    font-weight: 700; font-size: 12px;
    letter-spacing: 1.5px; color: #1C1C1E;
    background: #FDFDFD;
    border: 1.5px solid rgba(0,0,0,.18);
    padding: 3px 10px; border-radius: 6px;
    white-space: nowrap;
}
[data-theme="dark"] .ci-plate { background: #2C2C2E; color: #E5E5E7; border-color: rgba(255,255,255,.18); }

/* ─── Action Buttons ─── */
.ci-actions { display: flex; gap: 6px; justify-content: flex-end; }

.ci-action-btn {
    width: 32px; height: 32px; border-radius: 999px;
    display: inline-flex; align-items: center; justify-content: center;
    border: none; background: var(--surface-2);
    cursor: pointer; font-size: 13.5px; text-decoration: none;
    transition: background var(--t-fast) var(--ease), color var(--t-fast) var(--ease);
}

.ci-action-btn.view  { color: var(--info); }
.ci-action-btn.view:hover  { background: rgba(10,132,255,.1); }
.ci-action-btn.edit  { color: var(--orange-deep); }
.ci-action-btn.edit:hover  { background: rgba(0,113,227,.1); }
.ci-action-btn.delete{ color: var(--danger); }
.ci-action-btn.delete:hover{ background: rgba(255,59,48,.1); }
.ci-action-btn.is-loading { opacity: .5; pointer-events: none; }

/* ─── Empty ─── */
.ci-empty {
    padding: 52px 16px; text-align: center; color: var(--navy-muted);
}
.ci-empty i { font-size: 32px; display: block; margin-bottom: 12px; opacity: .3; }

/* ─── DataTables Controls ─── */
.ci .dataTables_wrapper { font-family: var(--font-body); color: var(--navy); }
.ci .dataTables_filter, .ci .dataTables_length { margin-bottom: 18px; }

.ci .dataTables_filter input,
.ci .dataTables_length select {
    border: 1px solid var(--border);
    border-radius: 999px; padding: 8px 16px;
    font-size: 13px; color: var(--navy);
    outline: none; background: var(--surface-2);
    transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
}
.ci .dataTables_filter input:focus {
    border-color: var(--orange); background: var(--surface);
    box-shadow: 0 0 0 3px rgba(0,113,227,.12);
}
.ci .dataTables_filter, .ci .dataTables_length, .ci .dataTables_info {
    font-size: 13px; color: var(--navy-muted);
}

.ci .dataTables_paginate .paginate_button {
    border-radius: 999px !important; border: none !important;
    margin-left: 4px; padding: 6px 12px !important;
    font-size: 13px; color: var(--navy) !important;
    background: var(--surface-2) !important;
    transition: all var(--t-fast) var(--ease) !important;
}
.ci .dataTables_paginate .paginate_button.current { background: var(--orange) !important; color: #fff !important; }
.ci .dataTables_paginate .paginate_button.disabled { color: var(--navy-muted) !important; background: transparent !important; }
.ci .dataTables_paginate .paginate_button:hover:not(.disabled) {
    background: rgba(0,113,227,.1) !important; color: var(--orange-deep) !important;
}

/* ─── Responsive ─── */
@media (max-width: 720px) {
    .ci-hero { padding: 28px 24px 24px; border-radius: 18px; }
    .ci-hero-title { font-size: 22px; }
    .ci-btn-add { padding: 11px 20px; font-size: 13px; }

    .ci table.dataTable thead { display: none; }
    .ci table.dataTable,
    .ci table.dataTable tbody,
    .ci table.dataTable tr,
    .ci table.dataTable td { display: block; width: 100% !important; }
    .ci table.dataTable tr {
        border: 1px solid var(--border); border-radius: 14px;
        margin-bottom: 12px; padding: 6px 4px;
        background: var(--surface);
    }
    .ci table.dataTable tbody tr:hover td { background: transparent; }
    .ci table.dataTable td {
        display: flex; align-items: center;
        justify-content: space-between; gap: 12px;
        padding: 10px 14px !important;
        border-bottom: 1px dashed var(--border) !important;
        text-align: right;
    }
    .ci table.dataTable tr td:last-child { border-bottom: none !important; }
    .ci table.dataTable td::before {
        content: attr(data-label);
        font-size: 10.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .04em;
        color: var(--navy-muted); text-align: left; flex-shrink: 0;
    }
    .ci td.ci-col-actions { justify-content: flex-end; }
    .ci td.ci-col-actions::before { display: none; }
    .ci-actions { justify-content: flex-end; width: 100%; }
    .ci td.ci-col-vehicle { justify-content: flex-end; }
}
</style>
@endpush

@section('content')
<div class="ci">

    {{-- ─── HERO ─── --}}
    <div class="ci-hero">
        <div class="ci-hero-inner">
            <div>
                <div class="ci-hero-eyebrow">
                    <i class="bi bi-signpost-split-fill"></i>
                    Manajemen Armada
                </div>
                <h2 class="ci-hero-title">Data Mobil</h2>
                <p class="ci-hero-sub">Kelola seluruh armada kendaraan rental — pantau ketersediaan, status sewa, dan jadwal maintenance dalam satu tempat.</p>
            </div>
            <a href="{{ route('admin.mobil.create') }}" class="ci-btn-add">
                <i class="bi bi-plus-lg"></i> Tambah Mobil
            </a>
        </div>
    </div>

    {{-- ─── STAT CARDS ─── --}}
    @php
        $carsCol  = collect($cars);
        $totalCars = $carsCol->count();
        $tersedia  = $carsCol->where('status', 'tersedia')->count();
        $disewa    = $carsCol->where('status', 'disewa')->count();
        $maint     = $carsCol->where('status', 'maintenance')->count();
    @endphp

    <div class="ci-stat-bar">
        <div class="ci-stat-item brand">
            <div class="ci-stat-icon"><i class="bi bi-car-front-fill"></i></div>
            <div>
                <div class="ci-stat-num">{{ $totalCars }}</div>
                <div class="ci-stat-lbl">Total Armada</div>
            </div>
        </div>
        <div class="ci-stat-item green">
            <div class="ci-stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="ci-stat-num">{{ $tersedia }}</div>
                <div class="ci-stat-lbl">Tersedia</div>
            </div>
        </div>
        <div class="ci-stat-item warning">
            <div class="ci-stat-icon"><i class="bi bi-key-fill"></i></div>
            <div>
                <div class="ci-stat-num">{{ $disewa }}</div>
                <div class="ci-stat-lbl">Sedang Disewa</div>
            </div>
        </div>
        <div class="ci-stat-item danger">
            <div class="ci-stat-icon"><i class="bi bi-tools"></i></div>
            <div>
                <div class="ci-stat-num">{{ $maint }}</div>
                <div class="ci-stat-lbl">Maintenance</div>
            </div>
        </div>
    </div>

    {{-- ─── TABLE CARD ─── --}}
    <div class="ci-card">
        <div class="ci-head">
            <div class="ci-head-left">
                <div class="ci-head-icon"><i class="bi bi-car-front-fill"></i></div>
                <div>
                    <p class="ci-head-title">Daftar Armada Mobil</p>
                    <p class="ci-head-sub">{{ $cars->count() }} unit terdaftar dalam sistem</p>
                </div>
            </div>
        </div>

        {{-- Filter Pills --}}
        <div class="ci-filter-bar">
            <span class="ci-filter-pill active" data-status="">
                <i class="bi bi-grid-fill"></i> Semua <span class="cnt">{{ $totalCars }}</span>
            </span>
            <span class="ci-filter-pill" data-status="tersedia">
                <i class="bi bi-check-circle-fill"></i> Tersedia <span class="cnt">{{ $tersedia }}</span>
            </span>
            <span class="ci-filter-pill" data-status="disewa">
                <i class="bi bi-key-fill"></i> Disewa <span class="cnt">{{ $disewa }}</span>
            </span>
            <span class="ci-filter-pill" data-status="maintenance">
                <i class="bi bi-tools"></i> Maintenance <span class="cnt">{{ $maint }}</span>
            </span>
        </div>

        <div class="ci-body">
            <table id="table-cars" class="table table-striped w-100">
                <thead>
                    <tr>
                        <th class="ci-col-num">#</th>
                        <th>Kendaraan</th>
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
                            $statusIcon  = $car->status == 'tersedia' ? 'bi-check-circle-fill' : ($car->status == 'disewa' ? 'bi-key-fill' : 'bi-tools');
                        @endphp
                        <tr data-status="{{ $car->status }}">
                            <td class="ci-col-num" data-label="#">{{ $index + 1 }}</td>
                            <td class="ci-col-vehicle" data-label="Kendaraan">
                                <div class="ci-vehicle-cell">
                                    <div class="ci-vehicle-avatar"><i class="bi bi-car-front-fill"></i></div>
                                    <div>
                                        <div class="ci-vehicle-name">{{ $car->name }}</div>
                                        <div class="ci-vehicle-sub">{{ $car->brand }} &middot; {{ $car->year }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Merek">{{ $car->brand }}</td>
                            <td class="ci-col-num" data-label="Tahun">{{ $car->year }}</td>
                            <td data-label="Plat"><span class="ci-plate">{{ $car->license_plate }}</span></td>
                            <td class="ci-col-num" data-label="Harga/Hari">
                                <span class="ci-price">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                                <div class="ci-price-sub">per hari</div>
                            </td>
                            <td data-label="Status">
                                <span class="ci-badge {{ $statusClass }}">
                                    <i class="bi {{ $statusIcon }}"></i>{{ ucfirst($car->status) }}
                                </span>
                            </td>
                            <td class="ci-col-actions" data-label="Aksi">
                                <div class="ci-actions">
                                    <a href="{{ route('admin.mobil.show', $car) }}" class="ci-action-btn view"
                                        title="Detail" aria-label="Lihat {{ $car->name }}">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.mobil.edit', $car) }}" class="ci-action-btn edit"
                                        title="Edit" aria-label="Edit {{ $car->name }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.mobil.destroy', $car) }}" method="POST"
                                        class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ci-action-btn delete" title="Hapus"
                                            aria-label="Hapus {{ $car->name }}" data-car-name="{{ $car->name }}">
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
    var table = $('#table-cars').DataTable({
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
            info: "Menampilkan _START_ – _END_ dari _TOTAL_ data",
            paginate: { previous: "&#8249;", next: "&#8250;" },
            zeroRecords: '<div class="ci-empty"><i class="bi bi-search"></i>Data tidak ditemukan.</div>',
            emptyTable: '<div class="ci-empty"><i class="bi bi-car-front"></i>Belum ada data mobil. Klik "Tambah Mobil" untuk memulai.</div>',
        },
    });

    // Fleet status filter pills
    var activeStatus = '';
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'table-cars') return true;
        if (!activeStatus) return true;
        var row = table.row(dataIndex).node();
        return $(row).attr('data-status') === activeStatus;
    });

    $('.ci-filter-pill').on('click', function () {
        $('.ci-filter-pill').removeClass('active');
        $(this).addClass('active');
        activeStatus = $(this).data('status') || '';
        table.draw();
    });
});
</script>
@endpush