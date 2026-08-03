@extends('layouts.admin')

@section('title', 'Data Transaksi')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   TRANSAKSI PAGE STYLES
═══════════════════════════════════════════════ */
.tr-page { font-family: var(--font-body); }

/* ── Stat Bar ── */
.tr-stat-bar {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
    margin-bottom: 22px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}
@media (max-width: 1100px) { .tr-stat-bar { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 640px)  { .tr-stat-bar { grid-template-columns: 1fr 1fr; } }

.tr-stat-item {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 16px 18px;
    display: flex; align-items: center; gap: 13px;
    box-shadow: var(--shadow-xs);
    transition: all var(--t-fast) var(--ease);
    cursor: default;
}
.tr-stat-item:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

.tr-stat-icon {
    width: 42px; height: 42px; border-radius: var(--radius-md); flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.tr-stat-item.orange .tr-stat-icon { background: var(--orange-light); color: var(--orange-deep); }
.tr-stat-item.warning .tr-stat-icon { background: var(--warning-light); color: var(--warning); }
.tr-stat-item.blue    .tr-stat-icon { background: var(--info-light); color: var(--info); }
.tr-stat-item.green   .tr-stat-icon { background: var(--success-light); color: var(--success); }
.tr-stat-item.navy    .tr-stat-icon { background: rgba(15,27,54,.08); color: var(--navy); }

.tr-stat-num {
    font-family: var(--font-display); font-weight: 800;
    font-size: 20px; color: var(--navy); line-height: 1;
}
.tr-stat-lbl { font-size: 11.5px; color: var(--navy-muted); margin-top: 3px; }

/* ─── Card ─── */
.tr-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.tr-head {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 20px 24px;
    border-bottom: 1px solid var(--border); flex-wrap: wrap;
}
.tr-head-left { display: flex; align-items: center; gap: 12px; }
.tr-head-icon {
    width: 38px; height: 38px; border-radius: var(--radius-md); flex-shrink: 0;
    background: var(--orange-light); display: flex; align-items: center; justify-content: center;
    color: var(--orange); font-size: 16px;
}
.tr-head-title { font-family: var(--font-display); font-weight: 700; font-size: 15px; margin: 0; color: var(--navy); }
.tr-head-sub { font-size: 12px; color: var(--navy-muted); margin: 2px 0 0; }

.tr-btn-add {
    font-family: var(--font-display); font-weight: 700; font-size: 13.5px; color: #fff;
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    border: none; border-radius: var(--radius-md); padding: 10px 18px;
    display: inline-flex; align-items: center; gap: 7px;
    box-shadow: 0 8px 20px -6px rgba(255,138,0,.5);
    transition: all var(--t-fast) var(--ease); text-decoration: none; white-space: nowrap;
}
.tr-btn-add:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(255,138,0,.65); }

.tr-body { padding: 20px 24px 28px; }

#table-rentals { border-collapse: collapse !important; }
#table-rentals thead th {
    font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em;
    color: var(--navy-soft); background: var(--surface-2);
    padding: 12px 16px !important; border-bottom: 1px solid var(--border) !important;
    border-top: none !important; white-space: nowrap;
}
#table-rentals tbody td {
    padding: 12px 16px !important; font-size: 13px; color: var(--navy);
    border-bottom: 1px solid var(--border) !important;
    vertical-align: middle; transition: background var(--t-fast) var(--ease);
}
#table-rentals tbody tr:hover td { background: rgba(255,138,0,.04); }

/* Status Pills */
.status-pill { font-weight: 600; font-size: 11px; padding: 4px 10px; border-radius: 999px; display: inline-block; white-space: nowrap; }
.status-menunggu      { background: #F1F5F9; color: #64748B; }
.status-diproses      { background: #EFF6FF; color: #2563EB; }
.status-sedang_disewa { background: rgba(255,138,0,.12); color: var(--orange-deep); }
.status-selesai       { background: rgba(16,185,129,.12); color: #059669; }
.status-dibatalkan    { background: rgba(239,68,68,.12); color: #DC2626; }

/* Payment Badges */
.pay-pill { font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; display: inline-block; white-space: nowrap; }
.pay-belum_bayar          { background: rgba(239,68,68,.12); color: #DC2626; }
.pay-menunggu_verifikasi  { background: rgba(245,158,11,.12); color: #D97706; }
.pay-lunas                { background: rgba(16,185,129,.12); color: #059669; }
.pay-ditolak              { background: #F1F5F9; color: #64748B; }

.invoice-no {
    font-family: var(--font-display); font-size: 11px; font-weight: 700;
    letter-spacing: .03em; color: var(--navy-soft); background: var(--surface-2);
    border: 1px solid var(--border); padding: 3px 8px; border-radius: 6px;
}

.tr-actions { display: flex; flex-wrap: nowrap; gap: 5px; align-items: center; white-space: nowrap; }
.tr-actions form { margin: 0; }
.tr-btn-action {
    border: none; border-radius: var(--radius-sm); padding: 5px 10px;
    font-size: 12px; font-weight: 600; display: inline-flex; align-items: center;
    gap: 4px; transition: all var(--t-fast) var(--ease); cursor: pointer; white-space: nowrap;
}
.tr-btn-action.bukti  { background: var(--info-light); color: var(--info); }
.tr-btn-action.bukti:hover { background: var(--info); color: #fff; }
.tr-btn-action.approve{ background: var(--success-light); color: var(--success); }
.tr-btn-action.approve:hover { background: var(--success); color: #fff; }
.tr-btn-action.reject { background: var(--danger-light); color: var(--danger); }
.tr-btn-action.reject:hover { background: var(--danger); color: #fff; }

.tr-icon-btn {
    width: 30px; height: 30px; border-radius: var(--radius-sm);
    display: inline-flex; align-items: center; justify-content: center;
    border: 1.5px solid var(--border); background: var(--surface);
    cursor: pointer; font-size: 13px; transition: all var(--t-fast) var(--ease); text-decoration: none;
}
.tr-icon-btn.edit  { color: var(--orange-deep); }
.tr-icon-btn.edit:hover  { background: var(--orange-light); border-color: var(--orange); }
.tr-icon-btn.delete{ color: var(--danger); }
.tr-icon-btn.delete:hover{ background: var(--danger-light); border-color: var(--danger); }

.renter-cell { display: flex; align-items: center; gap: 8px; }
.renter-avatar-sm {
    width: 30px; height: 30px; border-radius: var(--radius-sm);
    background: linear-gradient(135deg, var(--orange), var(--orange-deep)); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
}



.breadcrumb-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--orange-light); color: var(--orange-deep);
    font-size: 11.5px; font-weight: 700; padding: 5px 14px;
    border-radius: 999px; letter-spacing: .05em; text-transform: uppercase; margin-bottom: 12px;
}
</style>
@endpush

@section('content')
<div class="tr-page">

    {{-- Page Header --}}
    <div style="margin-bottom:20px;animation:fadeUp var(--t-slow) var(--ease) both;">
        <div class="breadcrumb-pill"><i class="bi bi-receipt"></i> Manajemen Transaksi</div>
        <h2 style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--navy);margin:0;letter-spacing:-.02em;">Data Transaksi</h2>
        <p style="font-size:13.5px;color:var(--navy-muted);margin:4px 0 0;">Kelola seluruh transaksi penyewaan mobil</p>
    </div>

    {{-- Stat Summary Bar --}}
    @php
        $rentalsCol   = collect($rentals);
        $totalTr      = $rentalsCol->count();
        $menungguVer  = $rentalsCol->where('payment_status','menunggu_verifikasi')->count();
        $aktif        = $rentalsCol->whereIn('status',['diproses','sedang_disewa'])->count();
        $selesai      = $rentalsCol->where('status','selesai')->count();
        $pendapatan   = $rentalsCol->where('payment_status','lunas')->sum('total_price');
    @endphp
    <div class="tr-stat-bar">
        <div class="tr-stat-item orange">
            <div class="tr-stat-icon"><i class="bi bi-receipt-cutoff"></i></div>
            <div>
                <div class="tr-stat-num">{{ $totalTr }}</div>
                <div class="tr-stat-lbl">Total Transaksi</div>
            </div>
        </div>
        <div class="tr-stat-item warning">
            <div class="tr-stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="tr-stat-num">{{ $menungguVer }}</div>
                <div class="tr-stat-lbl">Menunggu Verifikasi</div>
            </div>
        </div>
        <div class="tr-stat-item blue">
            <div class="tr-stat-icon"><i class="bi bi-car-front-fill"></i></div>
            <div>
                <div class="tr-stat-num">{{ $aktif }}</div>
                <div class="tr-stat-lbl">Aktif / Berjalan</div>
            </div>
        </div>
        <div class="tr-stat-item green">
            <div class="tr-stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="tr-stat-num">{{ $selesai }}</div>
                <div class="tr-stat-lbl">Selesai</div>
            </div>
        </div>
        <div class="tr-stat-item navy">
            <div class="tr-stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="tr-stat-num" style="font-size:13px;">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
                <div class="tr-stat-lbl">Total Pendapatan</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="tr-card">
        <div class="tr-head">
            <div class="tr-head-left">
                <div class="tr-head-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <p class="tr-head-title">Daftar Transaksi Rental</p>
                    <p class="tr-head-sub">{{ count($rentals) }} transaksi terdaftar</p>
                </div>
            </div>
            <a href="{{ route('admin.transaksi.create') }}" class="tr-btn-add">
                <i class="bi bi-plus-lg"></i> Tambah Transaksi
            </a>
        </div>

        <div class="tr-body">
            <div class="table-responsive">
                <table id="table-rentals" class="table table-striped w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Penyewa</th>
                            <th>No. HP</th>
                            <th>Mobil</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Durasi</th>
                            <th>Total</th>
                            <th>Invoice</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rentals as $index => $rental)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                           <td>
    <div class="renter-cell">
        <div class="renter-avatar-sm">
            {{ strtoupper(substr($rental->renter->name, 0, 1)) }}
        </div>
        <span style="font-weight:600;font-size:13px;">
            {{ $rental->renter->name }}
        </span>
    </div>
</td>

{{-- Kolom No. HP --}}
<td>
    @if($rental->renter && $rental->renter->phone)
        <a href="https://wa.me/62{{ ltrim($rental->renter->phone, '0') }}"
           target="_blank"
           class="text-decoration-none text-success fw-semibold">
            <i class="bi bi-whatsapp"></i>
            {{ $rental->renter->phone }}
        </a>
    @else
        <span class="text-muted">-</span>
    @endif
</td>

{{-- Kolom Mobil --}}
<td style="font-size:12.5px;">
    {{ $rental->car->brand }} {{ $rental->car->name }}
</td>
                            <td style="font-size:12.5px;white-space:nowrap;">{{ $rental->start_date->format('d/m/Y') }}</td>
                            <td style="font-size:12.5px;white-space:nowrap;">{{ $rental->end_date->format('d/m/Y') }}</td>
                            <td>
                                <span style="font-size:12.5px;font-weight:600;color:var(--navy-soft);">{{ $rental->duration_days }} hari</span>
                            </td>
                            <td style="font-weight:700;font-size:12.5px;white-space:nowrap;color:var(--orange-deep);">
                                Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                            </td>
                            <td><span class="invoice-no">{{ $rental->invoice_number }}</span></td>
                            <td>
                                <span class="pay-pill pay-{{ $rental->payment_status }}">
                                    @if($rental->payment_status == 'belum_bayar') Belum Bayar
                                    @elseif($rental->payment_status == 'menunggu_verifikasi') Menunggu
                                    @elseif($rental->payment_status == 'lunas') Lunas
                                    @elseif($rental->payment_status == 'ditolak') Ditolak
                                    @else {{ ucfirst($rental->payment_status) }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="status-pill status-{{ $rental->status }}">
                                    {{ str_replace('_', ' ', ucfirst($rental->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="tr-actions">
                                    @if ($rental->payment_proof)
                                    <a href="{{ asset('storage/'.$rental->payment_proof) }}" target="_blank" class="tr-btn-action bukti">
                                        <i class="bi bi-image"></i> Bukti
                                    </a>
                                    @endif

                                    @if ($rental->payment_status == 'menunggu_verifikasi')
                                    <form action="{{ route('admin.transaksi.verify', $rental) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="tr-btn-action approve">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.transaksi.reject', $rental) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="tr-btn-action reject">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                    @endif

                                    <a href="{{ route('admin.transaksi.edit', $rental) }}" class="tr-icon-btn edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.transaksi.destroy', $rental) }}" method="POST" class="form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tr-icon-btn delete" title="Hapus">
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
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#table-rentals').DataTable({
        columnDefs: [{ orderable: false, targets: -1 }],
        order: [[0, 'desc']],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: { previous: "&#8249;", next: "&#8250;" },
            zeroRecords: "Data tidak ditemukan",
        },
        scrollX: true,
    });
});
</script>
@endpush