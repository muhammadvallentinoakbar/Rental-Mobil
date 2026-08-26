@extends('layouts.admin')

@section('title', 'Data Transaksi')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   TRANSAKSI PAGE — Apple-inspired minimal design
   (route, id, field, DataTable config tetap sama)
═══════════════════════════════════════════════ */
.tr-page {
    font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", var(--font-body), sans-serif;
    letter-spacing: -0.011em;
    -webkit-font-smoothing: antialiased;
}

/* ── Stat Bar ── */
.tr-stat-bar {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}
@media (max-width: 1100px) { .tr-stat-bar { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 640px)  { .tr-stat-bar { grid-template-columns: 1fr 1fr; } }

.tr-stat-item {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 16px 18px;
    display: flex; align-items: center; gap: 12px;
    box-shadow: none;
    transition: border-color var(--t-fast) var(--ease);
    cursor: default;
}
.tr-stat-item:hover { border-color: var(--navy-soft, var(--border)); }

.tr-stat-icon {
    width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 16px;
}
.tr-stat-item.orange .tr-stat-icon { background: var(--orange-light); color: var(--orange-deep); }
.tr-stat-item.warning .tr-stat-icon { background: var(--warning-light); color: var(--warning); }
.tr-stat-item.blue    .tr-stat-icon { background: var(--info-light); color: var(--info); }
.tr-stat-item.green   .tr-stat-icon { background: var(--success-light); color: var(--success); }
.tr-stat-item.navy    .tr-stat-icon { background: var(--surface-2); color: var(--navy); }

.tr-stat-num {
    font-weight: 650;
    font-size: 19px; color: var(--navy); line-height: 1.15;
    letter-spacing: -.01em;
}
.tr-stat-lbl { font-size: 11.5px; color: var(--navy-muted); margin-top: 3px; font-weight: 450; }

/* ─── Card ─── */
.tr-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: none;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.tr-head {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 20px 24px;
    border-bottom: 1px solid var(--border); flex-wrap: wrap;
}
.tr-head-left { display: flex; align-items: center; gap: 12px; }
.tr-head-icon {
    width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
    background: var(--surface-2); display: flex; align-items: center; justify-content: center;
    color: var(--navy); font-size: 15px;
}
.tr-head-title { font-weight: 600; font-size: 14.5px; margin: 0; color: var(--navy); letter-spacing: -.005em; }
.tr-head-sub { font-size: 12px; color: var(--navy-muted); margin: 2px 0 0; font-weight: 450; }

.tr-btn-add {
    font-weight: 590; font-size: 13.5px; color: #fff;
    background: var(--orange);
    border: none; border-radius: 980px; padding: 9px 18px;
    display: inline-flex; align-items: center; gap: 7px;
    box-shadow: none;
    transition: background var(--t-fast) var(--ease); text-decoration: none; white-space: nowrap;
}
.tr-btn-add:hover { color: #fff; background: var(--orange-deep); }

.tr-body { padding: 8px 24px 24px; }

#table-rentals { border-collapse: collapse !important; }
#table-rentals thead th {
    font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em;
    color: var(--navy-muted); background: transparent;
    padding: 14px 16px !important; border-bottom: 1px solid var(--border) !important;
    border-top: none !important; white-space: nowrap;
}
#table-rentals tbody td {
    padding: 13px 16px !important; font-size: 13px; color: var(--navy);
    border-bottom: 1px solid var(--border) !important;
    vertical-align: middle; transition: background var(--t-fast) var(--ease);
}
#table-rentals tbody tr:hover td { background: var(--surface-2); }
#table-rentals.table-striped > tbody > tr:nth-of-type(odd) > * { background: transparent; box-shadow: none; }

/* Status Pills — flat, no bg tint, just dot + text (Apple-like) */
.status-pill { font-weight: 590; font-size: 11.5px; padding: 4px 11px; border-radius: 980px; display: inline-block; white-space: nowrap; }
.status-menunggu      { background: var(--surface-2); color: var(--navy-muted); }
.status-diproses      { background: var(--info-light); color: var(--info); }
.status-sedang_disewa { background: var(--orange-light); color: var(--orange-deep); }
.status-selesai       { background: var(--success-light); color: var(--success); }
.status-dibatalkan    { background: var(--danger-light); color: var(--danger); }

/* Payment Badges */
.pay-pill { font-size: 11.5px; font-weight: 590; padding: 4px 11px; border-radius: 980px; display: inline-block; white-space: nowrap; }
.pay-belum_bayar          { background: var(--danger-light); color: var(--danger); }
.pay-menunggu_verifikasi  { background: var(--warning-light); color: var(--warning); }
.pay-lunas                { background: var(--success-light); color: var(--success); }
.pay-ditolak              { background: var(--surface-2); color: var(--navy-muted); }

.invoice-no {
    font-size: 11px; font-weight: 590;
    letter-spacing: .01em; color: var(--navy-muted); background: var(--surface-2);
    border: 1px solid var(--border); padding: 3px 9px; border-radius: 8px;
}

.tr-actions { display: flex; flex-wrap: nowrap; gap: 5px; align-items: center; white-space: nowrap; }
.tr-actions form { margin: 0; }
.tr-btn-action {
    border: none; border-radius: 8px; padding: 5px 10px;
    font-size: 12px; font-weight: 590; display: inline-flex; align-items: center;
    gap: 4px; transition: all var(--t-fast) var(--ease); cursor: pointer; white-space: nowrap;
}
.tr-btn-action.bukti  { background: var(--info-light); color: var(--info); }
.tr-btn-action.bukti:hover { background: var(--info); color: #fff; }
.tr-btn-action.approve{ background: var(--success-light); color: var(--success); }
.tr-btn-action.approve:hover { background: var(--success); color: #fff; }
.tr-btn-action.reject { background: var(--danger-light); color: var(--danger); }
.tr-btn-action.reject:hover { background: var(--danger); color: #fff; }

.tr-icon-btn {
    width: 28px; height: 28px; border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid var(--border); background: var(--surface);
    cursor: pointer; font-size: 12.5px; transition: all var(--t-fast) var(--ease); text-decoration: none;
}
.tr-icon-btn.edit  { color: var(--orange-deep); }
.tr-icon-btn.edit:hover  { background: var(--orange-light); border-color: var(--orange); }
.tr-icon-btn.delete{ color: var(--danger); }
.tr-icon-btn.delete:hover{ background: var(--danger-light); border-color: var(--danger); }

.renter-cell { display: flex; align-items: center; gap: 9px; }
.renter-avatar-sm {
    width: 28px; height: 28px; border-radius: 9px;
    background: var(--orange); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 11.5px; font-weight: 600; flex-shrink: 0;
}

.breadcrumb-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--surface-2); color: var(--navy-muted);
    font-size: 11px; font-weight: 590; padding: 5px 13px;
    border-radius: 980px; letter-spacing: .02em; margin-bottom: 12px;
}
</style>
@endpush

@section('content')
<div class="tr-page">

    {{-- Page Header --}}
    <div style="margin-bottom:22px;animation:fadeUp var(--t-slow) var(--ease) both;">
        <div class="breadcrumb-pill"><i class="bi bi-receipt"></i> Manajemen Transaksi</div>
        <h2 style="font-weight:650;font-size:22px;color:var(--navy);margin:0;letter-spacing:-.02em;">Data Transaksi</h2>
        <p style="font-size:13.5px;color:var(--navy-muted);margin:4px 0 0;font-weight:450;">Kelola seluruh transaksi penyewaan mobil</p>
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
        <span style="font-weight:590;font-size:13px;">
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
                                <span style="font-size:12.5px;font-weight:590;color:var(--navy-muted);">{{ $rental->duration_days }} hari</span>
                            </td>
                            <td style="font-weight:650;font-size:12.5px;white-space:nowrap;color:var(--orange-deep);">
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