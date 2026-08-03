@extends('layouts.admin')

@section('title', 'Detail Mobil — ' . $car->brand . ' ' . $car->name)

@push('styles')
<style>
.cd-page { font-family: var(--font-body); }

/* ─── Header ─── */
.cd-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.cd-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: var(--radius-md);
    background: var(--surface);
    border: 1.5px solid var(--border);
    color: var(--navy-soft);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all var(--t-fast) var(--ease);
    white-space: nowrap;
}

.cd-btn-back:hover {
    border-color: var(--orange);
    color: var(--orange-deep);
    transform: translateY(-1px);
}

/* ─── Top Grid ─── */
.cd-top {
    display: grid;
    grid-template-columns: 0.85fr 1.3fr;
    gap: 20px;
    margin-bottom: 20px;
    animation: fadeUp var(--t-slow) 60ms var(--ease) both;
}

@media (max-width: 900px) { .cd-top { grid-template-columns: 1fr; } }

/* ─── Photo ─── */
.cd-photo-wrap {
    position: relative;
    border-radius: var(--radius-xl);
    overflow: hidden;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-md);
    background: linear-gradient(135deg, var(--surface-2), var(--border));
}

.cd-photo-wrap img {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    display: block;
    transition: transform var(--t-slow) var(--ease);
}

.cd-photo-wrap:hover img { transform: scale(1.03); }

.cd-photo-placeholder {
    width: 100%;
    aspect-ratio: 4/3;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy-muted);
    font-size: 52px;
}

.cd-photo-price {
    position: absolute;
    top: 14px;
    right: 14px;
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    color: #fff;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 13px;
    padding: 7px 14px;
    border-radius: 999px;
    box-shadow: 0 6px 18px rgba(15,118,110,.5);
    backdrop-filter: blur(8px);
}

.cd-photo-price span { font-weight: 500; font-size: 10px; opacity: .85; }

/* ─── Info Card ─── */
.cd-info-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 26px;
    box-shadow: var(--shadow-sm);
}

.cd-info-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
    flex-wrap: wrap;
}

.cd-car-title {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    color: var(--navy);
    margin: 0;
    letter-spacing: -.02em;
}

.cd-car-year { font-weight: 500; color: var(--navy-muted); }

/* ─── Status ─── */
.cd-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 999px;
    white-space: nowrap;
    flex-shrink: 0;
}

.cd-status .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.cd-status.st-tersedia    { background: var(--success-light); color: var(--success); }
.cd-status.st-disewa      { background: var(--orange-light); color: var(--orange-deep); }
.cd-status.st-maintenance { background: var(--danger-light); color: var(--danger); }

/* ─── Specs Grid ─── */
.cd-specs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin: 20px 0 22px;
}

@media (max-width: 380px) { .cd-specs { grid-template-columns: 1fr; } }

.cd-spec {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 13px 15px;
    transition: all var(--t-fast) var(--ease);
}

.cd-spec:hover {
    border-color: var(--orange);
    box-shadow: 0 4px 12px rgba(15,118,110,.1);
    transform: translateY(-1px);
}

.cd-spec-label {
    font-size: 10.5px;
    font-weight: 700;
    color: var(--navy-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
    margin: 0 0 4px;
}

.cd-spec-value {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 14.5px;
    color: var(--navy);
    margin: 0;
    overflow-wrap: anywhere;
}

/* ─── Description ─── */
.cd-desc {
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--navy-soft);
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 14px 16px;
    margin-bottom: 22px;
    overflow-wrap: anywhere;
}

.cd-desc-label {
    font-size: 10.5px;
    font-weight: 700;
    color: var(--navy-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
    margin: 0 0 6px;
}

/* ─── Action Buttons ─── */
.cd-actions { display: flex; gap: 10px; flex-wrap: wrap; }

.cd-btn-primary {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 14px;
    color: #fff;
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    border: none;
    border-radius: var(--radius-md);
    padding: 11px 22px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 8px 20px -6px rgba(15,118,110,.5);
    transition: all var(--t-fast) var(--ease);
    text-decoration: none;
}

.cd-btn-primary:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(15,118,110,.65); }

.cd-btn-secondary {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 14px;
    color: var(--navy);
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 11px 22px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all var(--t-fast) var(--ease);
    text-decoration: none;
}

.cd-btn-secondary:hover { color: var(--navy); background: var(--surface-2); border-color: var(--navy-soft); transform: translateY(-1px); }

/* ─── History Table ─── */
.cd-history {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    animation: fadeUp var(--t-slow) 120ms var(--ease) both;
}

.cd-history-head {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
}

.cd-history-icon {
    width: 38px; height: 38px;
    border-radius: var(--radius-md);
    flex-shrink: 0;
    background: var(--orange-light);
    display: flex; align-items: center; justify-content: center;
    color: var(--orange);
    font-size: 16px;
}

.cd-history-title {
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 15px;
    margin: 0;
    color: var(--navy);
}

.cd-history-sub {
    font-size: 12px;
    color: var(--navy-muted);
    margin: 2px 0 0;
}

.cd-table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

.cd-table { width: 100%; min-width: 560px; border-collapse: collapse; }

.cd-table thead th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--navy-soft);
    background: var(--surface-2);
    padding: 12px 24px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.cd-table tbody td {
    padding: 13px 24px;
    font-size: 13.5px;
    color: var(--navy);
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}

.cd-table tbody tr:last-child td { border-bottom: none; }
.cd-table tbody tr { transition: background var(--t-fast) var(--ease); }
.cd-table tbody tr:hover td { background: rgba(15,118,110,.04); }

/* ─── Rental Status Badge ─── */
.rs-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    white-space: nowrap;
}

.rs-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.rs-badge.rs-menunggu      { background: var(--surface-2); color: var(--navy-muted); }
.rs-badge.rs-diproses      { background: var(--info-light); color: var(--info); }
.rs-badge.rs-sedang_disewa { background: var(--orange-light); color: var(--orange-deep); }
.rs-badge.rs-selesai       { background: var(--success-light); color: var(--success); }
.rs-badge.rs-dibatalkan    { background: var(--danger-light); color: var(--danger); }

.cd-empty {
    text-align: center;
    color: var(--navy-muted);
    padding: 40px;
    font-size: 13.5px;
}

/* ─── Breadcrumb Pill ─── */
.breadcrumb-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--orange-light);
    color: var(--orange-deep);
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 999px;
    letter-spacing: .05em;
    text-transform: uppercase;
    margin-bottom: 12px;
}
</style>
@endpush

@section('content')
@php
    $statusClass = $car->status == 'tersedia' ? 'st-tersedia' : ($car->status == 'disewa' ? 'st-disewa' : 'st-maintenance');
@endphp

<div class="cd-page">
    {{-- Header --}}
    <div class="cd-header">
        <div>
            <div class="breadcrumb-pill">
                <i class="bi bi-car-front-fill"></i> Detail Mobil
            </div>
            <h2 style="font-family:var(--font-display);font-size:22px;font-weight:700;color:var(--navy);margin:0;letter-spacing:-.02em;">
                {{ $car->brand }} {{ $car->name }}
            </h2>
            <p style="font-size:13.5px;color:var(--navy-muted);margin:4px 0 0;">Informasi lengkap kendaraan</p>
        </div>
        <a href="{{ route('admin.mobil.index') }}" class="cd-btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- Top: Photo + Info --}}
    <div class="cd-top">
        <div class="cd-photo-wrap">
            @if ($car->photo)
                <img src="{{ asset('storage/'.$car->photo) }}" alt="{{ $car->brand }} {{ $car->name }}" loading="lazy">
            @else
                <div class="cd-photo-placeholder">
                    <i class="bi bi-car-front"></i>
                </div>
            @endif
            <span class="cd-photo-price">
                Rp {{ number_format($car->price_per_day, 0, ',', '.') }}<span>/hari</span>
            </span>
        </div>

        <div class="cd-info-card">
            <div class="cd-info-head">
                <h4 class="cd-car-title">
                    {{ $car->brand }} {{ $car->name }}
                    <span class="cd-car-year">({{ $car->year }})</span>
                </h4>
                <span class="cd-status {{ $statusClass }}">
                    <span class="dot"></span>{{ ucfirst($car->status) }}
                </span>
            </div>

            <div class="cd-specs">
                <div class="cd-spec">
                    <p class="cd-spec-label"><i class="bi bi-card-text" style="color:var(--orange);"></i> Plat Nomor</p>
                    <p class="cd-spec-value">{{ $car->license_plate }}</p>
                </div>
                <div class="cd-spec">
                    <p class="cd-spec-label"><i class="bi bi-gear" style="color:var(--orange);"></i> Transmisi</p>
                    <p class="cd-spec-value">{{ ucfirst($car->transmission) }}</p>
                </div>
                <div class="cd-spec">
                    <p class="cd-spec-label"><i class="bi bi-droplet" style="color:var(--orange);"></i> Bahan Bakar</p>
                    <p class="cd-spec-value">{{ ucfirst($car->fuel_type) }}</p>
                </div>
                <div class="cd-spec">
                    <p class="cd-spec-label"><i class="bi bi-people" style="color:var(--orange);"></i> Kapasitas</p>
                    <p class="cd-spec-value">{{ $car->capacity }} Orang</p>
                </div>
            </div>

            @if ($car->description)
            <div class="cd-desc">
                <p class="cd-desc-label"><i class="bi bi-info-circle" style="color:var(--orange);"></i> Deskripsi</p>
                {{ $car->description }}
            </div>
            @endif

            <div class="cd-actions">
                <a href="{{ route('admin.mobil.edit', $car) }}" class="cd-btn-primary">
                    <i class="bi bi-pencil"></i> Edit Mobil
                </a>
                <a href="{{ route('admin.mobil.index') }}" class="cd-btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Rental History --}}
    <div class="cd-history">
        <div class="cd-history-head">
            <div class="cd-history-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <p class="cd-history-title">Riwayat Penyewaan</p>
                <p class="cd-history-sub">{{ $car->rentals->count() }} transaksi untuk unit ini</p>
            </div>
        </div>

        <div class="cd-table-scroll">
            <table class="cd-table">
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Periode Sewa</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($car->rentals as $rental)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,var(--orange),var(--orange-deep));color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($rental->renter->name, 0, 1)) }}
                                </div>
                                <span style="font-weight:600;font-size:13px;">{{ $rental->renter->name }}</span>
                            </div>
                        </td>
                        <td style="font-size:13px;white-space:nowrap;">
                            {{ $rental->start_date->format('d/m/Y') }} – {{ $rental->end_date->format('d/m/Y') }}
                        </td>
                        <td style="font-size:13px;">{{ $rental->duration_days }} hari</td>
                        <td style="font-family:var(--font-display);font-weight:700;font-size:13px;color:var(--orange-deep);white-space:nowrap;">
                            Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="rs-badge rs-{{ $rental->status }}">
                                <span class="dot"></span>
                                {{ str_replace('_', ' ', ucfirst($rental->status)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="cd-empty">
                            <i class="bi bi-clock-history" style="font-size:32px;display:block;margin-bottom:10px;opacity:.35;"></i>
                            Belum ada riwayat penyewaan untuk unit ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection