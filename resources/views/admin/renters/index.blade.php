@extends('layouts.admin')

@section('title', 'Data Penyewa')

@push('styles')
<style>
.rn-page { font-family: var(--font-body); }

/* ── Stat Bar ── */
.rn-stat-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 22px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}
@media (max-width: 900px) { .rn-stat-bar { grid-template-columns: 1fr 1fr; } }
@media (max-width: 480px) { .rn-stat-bar { grid-template-columns: 1fr; } }

.rn-stat-item {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 16px 18px;
    display: flex; align-items: center; gap: 13px;
    box-shadow: var(--shadow-xs);
    transition: all var(--t-fast) var(--ease); cursor: default;
}
.rn-stat-item:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
.rn-stat-icon {
    width: 42px; height: 42px; border-radius: var(--radius-md); flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.rn-stat-item.blue   .rn-stat-icon { background: var(--info-light); color: var(--info); }
.rn-stat-item.orange .rn-stat-icon { background: var(--orange-light); color: var(--orange-deep); }
.rn-stat-item.green  .rn-stat-icon { background: var(--success-light); color: var(--success); }
.rn-stat-item.navy   .rn-stat-icon { background: rgba(15,27,54,.08); color: var(--navy); }
.rn-stat-num { font-family: var(--font-display); font-weight: 800; font-size: 22px; color: var(--navy); line-height: 1; }
.rn-stat-lbl { font-size: 11.5px; color: var(--navy-muted); margin-top: 3px; }

/* ─── Card ─── */
.rn-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--radius-xl); overflow: hidden;
    box-shadow: var(--shadow-sm); animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.rn-head {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 20px 24px; border-bottom: 1px solid var(--border); flex-wrap: wrap;
}
.rn-head-left { display: flex; align-items: center; gap: 12px; }
.rn-head-icon {
    width: 38px; height: 38px; border-radius: var(--radius-md); flex-shrink: 0;
    background: var(--info-light); display: flex; align-items: center; justify-content: center;
    color: var(--info); font-size: 16px;
}
.rn-head-title { font-family: var(--font-display); font-weight: 700; font-size: 15px; margin: 0; color: var(--navy); }
.rn-head-sub { font-size: 12px; color: var(--navy-muted); margin: 2px 0 0; }

.rn-btn-add {
    font-family: var(--font-display); font-weight: 700; font-size: 13.5px; color: #fff;
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    border: none; border-radius: var(--radius-md); padding: 10px 18px;
    display: inline-flex; align-items: center; gap: 7px;
    box-shadow: 0 8px 20px -6px rgba(255,138,0,.5);
    transition: all var(--t-fast) var(--ease); text-decoration: none; white-space: nowrap;
}
.rn-btn-add:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(255,138,0,.65); }
.rn-body { padding: 20px 24px 28px; }

/* Table */
#table-renters { border-collapse: collapse !important; }
#table-renters thead th {
    font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em;
    color: var(--navy-soft); background: var(--surface-2);
    padding: 12px 16px !important; border-bottom: 1px solid var(--border) !important;
    border-top: none !important; white-space: nowrap;
}
#table-renters tbody td {
    padding: 12px 16px !important; font-size: 13px; color: var(--navy);
    border-bottom: 1px solid var(--border) !important;
    vertical-align: middle; transition: background var(--t-fast) var(--ease);
}
#table-renters tbody tr:hover td { background: rgba(255,138,0,.04); }

/* Avatar */
.renter-name-cell { display: flex; align-items: center; gap: 10px; }
.renter-avatar {
    width: 36px; height: 36px; border-radius: var(--radius-sm);
    background: linear-gradient(135deg, var(--orange), var(--orange-deep)); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(255,138,0,.3);
}
.renter-name  { font-weight: 600; font-size: 13.5px; }
.renter-email { font-size: 11.5px; color: var(--navy-muted); margin-top: 1px; }

/* Actions */
.rn-actions { display: flex; gap: 6px; align-items: center; }
.rn-icon-btn {
    width: 32px; height: 32px; border-radius: var(--radius-sm);
    display: inline-flex; align-items: center; justify-content: center;
    border: 1.5px solid var(--border); background: var(--surface);
    cursor: pointer; font-size: 14px; transition: all var(--t-fast) var(--ease); text-decoration: none;
}
.rn-icon-btn:hover { transform: translateY(-1px); }
.rn-icon-btn.edit  { color: var(--orange-deep); }
.rn-icon-btn.edit:hover  { background: var(--orange-light); border-color: var(--orange); }
.rn-icon-btn.delete{ color: var(--danger); }
.rn-icon-btn.delete:hover{ background: var(--danger-light); border-color: var(--danger); }

.phone-chip { display: inline-flex; align-items: center; gap: 5px; font-size: 12.5px; color: var(--navy-soft); }
.reg-date   { font-size: 12px; color: var(--navy-muted); display: flex; align-items: center; gap: 4px; }

.breadcrumb-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--info-light); color: var(--info);
    font-size: 11.5px; font-weight: 700; padding: 5px 14px;
    border-radius: 999px; letter-spacing: .05em; text-transform: uppercase; margin-bottom: 12px;
}
</style>
@endpush

@section('content')
<div class="rn-page">

    {{-- Page Header --}}
    <div style="margin-bottom:20px;animation:fadeUp var(--t-slow) var(--ease) both;">
        <div class="breadcrumb-pill"><i class="bi bi-people-fill"></i> Manajemen Penyewa</div>
        <h2 style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--navy);margin:0;letter-spacing:-.02em;">Data Penyewa</h2>
        <p style="font-size:13.5px;color:var(--navy-muted);margin:4px 0 0;">Kelola daftar penyewa yang terdaftar dalam sistem</p>
    </div>

    {{-- Stat Summary --}}
    @php
        $rentersCol = collect($renters);
        $totalRen   = $rentersCol->count();
        $renBulanIni = $rentersCol->filter(function($r) {
            return $r->registered_at && $r->registered_at->month == now()->month;
        })->count();
        $renHpCount = $rentersCol->filter(fn($r) => !empty($r->phone))->count();
    @endphp
    <div class="rn-stat-bar">
        <div class="rn-stat-item blue">
            <div class="rn-stat-icon"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="rn-stat-num">{{ $totalRen }}</div>
                <div class="rn-stat-lbl">Total Penyewa</div>
            </div>
        </div>
        <div class="rn-stat-item orange">
            <div class="rn-stat-icon"><i class="bi bi-person-plus-fill"></i></div>
            <div>
                <div class="rn-stat-num">{{ $renBulanIni }}</div>
                <div class="rn-stat-lbl">Daftar Bulan Ini</div>
            </div>
        </div>
        <div class="rn-stat-item green">
            <div class="rn-stat-icon"><i class="bi bi-telephone-fill"></i></div>
            <div>
                <div class="rn-stat-num">{{ $renHpCount }}</div>
                <div class="rn-stat-lbl">Dengan Nomor HP</div>
            </div>
        </div>
        <div class="rn-stat-item navy">
            <div class="rn-stat-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
                <div class="rn-stat-num">{{ $totalRen }}</div>
                <div class="rn-stat-lbl">Akun Terdaftar</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="rn-card">
        <div class="rn-head">
            <div class="rn-head-left">
                <div class="rn-head-icon"><i class="bi bi-people-fill"></i></div>
                <div>
                    <p class="rn-head-title">Daftar Penyewa</p>
                    <p class="rn-head-sub">{{ count($renters) }} penyewa terdaftar</p>
                </div>
            </div>
            <a href="{{ route('admin.penyewa.create') }}" class="rn-btn-add">
                <i class="bi bi-person-plus-fill"></i> Tambah Penyewa
            </a>
        </div>

        <div class="rn-body">
            <table id="table-renters" class="table table-striped w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Penyewa</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($renters as $index => $renter)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="renter-name-cell">
                                <div class="renter-avatar">{{ strtoupper(substr($renter->name, 0, 1)) }}</div>
                                <div>
                                    <div class="renter-name">{{ $renter->name }}</div>
                                    <div class="renter-email">{{ $renter->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="phone-chip">
                                <i class="bi bi-telephone" style="color:var(--orange);"></i>
                                {{ $renter->phone }}
                            </div>
                        </td>
                        <td style="font-size:12.5px;max-width:200px;">{{ Str::limit($renter->address, 40) }}</td>
                        <td>
                            <div class="reg-date">
                                <i class="bi bi-calendar3"></i>
                                {{ $renter->registered_at?->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="rn-actions">
                                <a href="{{ route('admin.penyewa.edit', $renter) }}" class="rn-icon-btn edit" title="Edit {{ $renter->name }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.penyewa.destroy', $renter) }}" method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rn-icon-btn delete" title="Hapus {{ $renter->name }}">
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
    $('#table-renters').DataTable({
        columnDefs: [{ orderable: false, targets: -1 }],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: { previous: "&#8249;", next: "&#8250;" },
            zeroRecords: "Data tidak ditemukan",
        },
    });
});
</script>
@endpush