@extends('layouts.app')

@section('title', 'Pesan ' . $car->brand . ' ' . $car->name . ' — DriveX')
@section('meta_description', 'Isi formulir pemesanan untuk menyewa ' . $car->brand . ' ' . $car->name . ' dengan mudah dan aman di DriveX.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════════════════
   DRIVEX BOOKING FORM — World-class checkout design
   Inspired by: Airbnb checkout × Apple.com × Stripe
══════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; }

.cr {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: #111; -webkit-font-smoothing: antialiased;
    background: #fafafa;
}
[data-theme="dark"] .cr { color: #f0f0f0; background: #0a0a0a; }

/* ── TOP BANNER — dark edge-to-edge ── */
.cr-banner {
    background: #000; padding: 40px 0 36px;
    position: relative; overflow: hidden;
}
.cr-banner::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 80% at 80% 0%, rgba(0,113,227,.18), transparent 60%);
    pointer-events: none;
}
.cr-banner-inner {
    position: relative; z-index: 1;
    display: flex; align-items: center; justify-content: space-between;
    gap: 24px; flex-wrap: wrap;
}
.cr-banner-crumb {
    display: flex; align-items: center; gap: 8px;
    font-size: 12.5px; color: rgba(255,255,255,.45);
    flex-wrap: wrap;
}
.cr-banner-crumb a { color: rgba(255,255,255,.45); text-decoration: none; transition: color .15s; }
.cr-banner-crumb a:hover { color: rgba(255,255,255,.8); }
.cr-banner-crumb .sep { font-size: 10px; color: rgba(255,255,255,.2); }
.cr-banner-crumb .cur { color: rgba(255,255,255,.8); font-weight: 600; }

.cr-banner-title {
    font-size: clamp(26px, 4vw, 40px); font-weight: 800; letter-spacing: -.04em;
    color: #fff; margin: 10px 0 4px; line-height: 1;
}
.cr-banner-sub { font-size: 14px; color: rgba(255,255,255,.45); font-weight: 400; }

/* ── BODY WRAP ── */
.cr-body {
    max-width: 1180px; margin: 0 auto;
    padding: 48px 24px 100px;
}
@media (max-width: 768px) { .cr-body { padding: 32px 16px 72px; } }

/* ── LAYOUT ── */
.cr-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px; align-items: start;
}
@media (max-width: 1100px) { .cr-layout { grid-template-columns: 1fr 360px; gap: 28px; } }
@media (max-width: 900px) { .cr-layout { grid-template-columns: 1fr; } }

/* ══════════════════════════════════════════
   FORM CARD
══════════════════════════════════════════ */
.cr-form-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 24px; overflow: hidden;
    box-shadow: 0 2px 16px rgba(0,0,0,.04);
}
[data-theme="dark"] .cr-form-card { background: #161616; border-color: rgba(255,255,255,.08); }

/* Form header */
.cr-form-header {
    padding: 28px 32px 24px;
    border-bottom: 1px solid rgba(0,0,0,.07);
}
[data-theme="dark"] .cr-form-header { border-bottom-color: rgba(255,255,255,.07); }

.cr-form-eyebrow {
    font-size: 11px; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: #0071e3; margin-bottom: 8px;
}

.cr-form-title {
    font-size: clamp(22px, 3vw, 28px); font-weight: 800;
    letter-spacing: -.03em; color: #111; margin-bottom: 6px; line-height: 1.1;
}
[data-theme="dark"] .cr-form-title { color: #f0f0f0; }

.cr-form-subtitle {
    font-size: 14px; color: #86868b; display: flex; align-items: center; gap: 6px;
}
.cr-form-subtitle .price { color: #111; font-weight: 700; }
[data-theme="dark"] .cr-form-subtitle .price { color: #f0f0f0; }

/* Segmented Control */
.cr-sewa-toggle {
    display: inline-flex; background: #f5f5f7;
    border: 1px solid rgba(0,0,0,.08); border-radius: 999px;
    padding: 4px; margin-top: 20px;
}
[data-theme="dark"] .cr-sewa-toggle { background: #2a2a2a; border-color: rgba(255,255,255,.1); }

.cr-sewa-btn {
    flex: 0 0 auto; display: inline-flex; align-items: center;
    justify-content: center; gap: 7px;
    padding: 9px 22px; border-radius: 999px;
    border: none; background: transparent;
    color: #86868b; font-family: inherit; font-size: 13.5px; font-weight: 600;
    cursor: pointer; transition: all .2s;
}
.cr-sewa-btn.active {
    background: #fff; color: #111;
    box-shadow: 0 1px 6px rgba(0,0,0,.1), 0 0 0 1px rgba(0,0,0,.05);
}
[data-theme="dark"] .cr-sewa-btn.active { background: #1a1a1a; color: #f0f0f0; box-shadow: 0 1px 6px rgba(0,0,0,.4); }
.cr-sewa-btn:not(.active):hover { color: #111; }
[data-theme="dark"] .cr-sewa-btn:not(.active):hover { color: #f0f0f0; }

/* Form body */
.cr-form-body { padding: 28px 32px; }
@media (max-width: 480px) { .cr-form-header, .cr-form-body { padding-left: 20px; padding-right: 20px; } }

/* ── Section divider inside form ── */
.cr-form-section {
    margin-bottom: 28px; padding-bottom: 28px;
    border-bottom: 1px solid rgba(0,0,0,.06);
}
[data-theme="dark"] .cr-form-section { border-bottom-color: rgba(255,255,255,.06); }
.cr-form-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

.cr-form-section-title {
    font-size: 12px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: #86868b; margin-bottom: 20px;
}

/* Fields */
.cr-group { margin-bottom: 18px; }
.cr-group:last-child { margin-bottom: 0; }

.cr-label {
    display: flex; align-items: center; gap: 5px;
    font-size: 13px; font-weight: 600; color: #111;
    margin-bottom: 7px;
}
[data-theme="dark"] .cr-label { color: #f0f0f0; }
.cr-label i { color: #86868b; font-size: 13px; }

.cr-input {
    width: 100%; padding: 12px 16px;
    background: #f5f5f7; border: 1.5px solid transparent;
    border-radius: 14px; font-size: 14.5px; font-family: inherit;
    color: #111; outline: none;
    transition: border-color .2s, background .2s, box-shadow .2s;
    appearance: none; -webkit-appearance: none;
}
[data-theme="dark"] .cr-input { background: #2a2a2a; color: #f0f0f0; }
.cr-input::placeholder { color: #86868b; }
.cr-input:focus {
    background: #fff; border-color: #0071e3;
    box-shadow: 0 0 0 4px rgba(0,113,227,.12);
}
[data-theme="dark"] .cr-input:focus { background: #1a1a1a; }

select.cr-input {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2386868b' stroke-width='1.6' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 16px center;
    padding-right: 42px; cursor: pointer;
}

textarea.cr-input { resize: vertical; min-height: 80px; line-height: 1.5; }

.cr-date-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 480px) { .cr-date-row { grid-template-columns: 1fr; } }

/* ── Duration Preview Box ── */
.cr-duration-box {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
    background: rgba(0,113,227,.05); border: 1.5px solid rgba(0,113,227,.14);
    border-radius: 14px; padding: 14px 18px; margin-bottom: 18px;
    transition: all .2s;
}
.cr-duration-box.hidden { display: none; }
.cr-duration-pill {
    display: flex; align-items: center; gap: 8px;
    font-weight: 600; font-size: 14px; color: #111;
}
[data-theme="dark"] .cr-duration-pill { color: #f0f0f0; }
.cr-duration-pill i { color: #0071e3; }
.cr-duration-price { font-weight: 800; font-size: 16px; color: #0071e3; letter-spacing: -.02em; }

/* ── Hour Info ── */
.cr-hour-info {
    display: flex; align-items: flex-start; gap: 10px;
    background: #f5f5f7; border-radius: 14px;
    padding: 14px 18px; margin-bottom: 18px;
    font-size: 14px; color: #3a3a3c; line-height: 1.5;
}
[data-theme="dark"] .cr-hour-info { background: #2a2a2a; color: #d0d0d0; }
.cr-hour-info i { color: #0071e3; margin-top: 2px; flex-shrink: 0; }

/* ── No Hourly Warning ── */
.cr-no-hourly {
    display: flex; align-items: flex-start; gap: 12px;
    background: rgba(255,159,10,.07); border: 1.5px solid rgba(255,159,10,.2);
    border-radius: 14px; padding: 16px 18px; margin-bottom: 20px;
    font-size: 14px; color: #92400e; line-height: 1.5;
}
[data-theme="dark"] .cr-no-hourly { color: #fbbf24; background: rgba(255,159,10,.1); border-color: rgba(255,159,10,.25); }
.cr-no-hourly i { flex-shrink: 0; margin-top: 2px; }

/* ── Error Alert ── */
.cr-alert {
    background: rgba(255,59,48,.05); border: 1.5px solid rgba(255,59,48,.18);
    border-radius: 14px; padding: 16px 20px; margin-bottom: 24px;
}
.cr-alert-title {
    font-weight: 700; font-size: 13.5px; margin-bottom: 10px;
    display: flex; align-items: center; gap: 8px; color: #ff3b30;
}
.cr-alert ul { padding-left: 20px; margin: 0; font-size: 13.5px; color: #ff3b30; }
.cr-alert li + li { margin-top: 4px; }

/* ── Terms ── */
.cr-terms-box {
    display: flex; align-items: flex-start; gap: 12px;
    background: #f5f5f7; border: 1.5px solid rgba(0,0,0,.07);
    border-radius: 14px; padding: 16px 18px; margin-bottom: 20px;
}
[data-theme="dark"] .cr-terms-box { background: #2a2a2a; border-color: rgba(255,255,255,.08); }
.cr-terms-checkbox {
    width: 18px; height: 18px; margin-top: 1px;
    accent-color: #0071e3; cursor: pointer; flex-shrink: 0;
}
.cr-terms-label { font-size: 13.5px; color: #3a3a3c; line-height: 1.5; cursor: pointer; }
[data-theme="dark"] .cr-terms-label { color: #ababab; }
.cr-terms-label a { color: #0071e3; font-weight: 600; text-decoration: none; }
.cr-terms-label a:hover { text-decoration: underline; }

/* ── Submit Button ── */
.cr-submit-btn {
    width: 100%; padding: 16px 24px;
    background: #111; color: #fff; border: none;
    border-radius: 999px; font-family: inherit;
    font-weight: 700; font-size: 15px; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    transition: background .2s, transform .15s;
    letter-spacing: -.01em;
}
.cr-submit-btn:hover { background: #333; }
.cr-submit-btn:active { transform: scale(.98); }
.cr-submit-btn:disabled { opacity: .4; cursor: not-allowed; transform: none !important; }
[data-theme="dark"] .cr-submit-btn { background: #f0f0f0; color: #111; }
[data-theme="dark"] .cr-submit-btn:hover { background: #fff; }

/* ══════════════════════════════════════════
   SIDEBAR — Sticky summary card
══════════════════════════════════════════ */
.cr-sidebar { position: sticky; top: 80px; }
@media (max-width: 900px) { .cr-sidebar { position: static; } }

.cr-sidebar-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 24px; overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
}
[data-theme="dark"] .cr-sidebar-card { background: #161616; border-color: rgba(255,255,255,.08); }

/* Car Image in sidebar */
.cr-car-img {
    position: relative; aspect-ratio: 16/10; overflow: hidden;
    background: linear-gradient(135deg, #e8e8ed, #f5f5f7);
}
[data-theme="dark"] .cr-car-img { background: linear-gradient(135deg, #1c1c1e, #2c2c2e); }
.cr-car-img img { width: 100%; height: 100%; object-fit: cover; }
.cr-car-img-placeholder {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 48px; color: rgba(0,0,0,.1);
}
[data-theme="dark"] .cr-car-img-placeholder { color: rgba(255,255,255,.08); }

/* Gradient overlay on image */
.cr-car-img::after {
    content: '';
    position: absolute; inset: auto 0 0 0; height: 60px;
    background: linear-gradient(to top, #fff, transparent);
}
[data-theme="dark"] .cr-car-img::after { background: linear-gradient(to top, #161616, transparent); }

.cr-car-price-tag {
    position: absolute; top: 14px; right: 14px; z-index: 2;
    background: rgba(0,0,0,.65); backdrop-filter: blur(10px);
    color: #fff; font-weight: 700; font-size: 13px;
    padding: 7px 14px; border-radius: 999px; letter-spacing: -.02em;
}
.cr-car-price-tag small { color: rgba(255,255,255,.5); font-size: 10.5px; font-weight: 400; }

/* Sidebar body */
.cr-sidebar-body { padding: 22px 26px 26px; }

.cr-car-brand-tag {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: #86868b; margin-bottom: 4px;
}
.cr-car-name {
    font-size: 20px; font-weight: 800; letter-spacing: -.03em;
    color: #111; margin-bottom: 16px; line-height: 1.15;
}
[data-theme="dark"] .cr-car-name { color: #f0f0f0; }

.cr-car-specs { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 22px; }
.cr-spec-tag {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; color: #3a3a3c;
    background: #f5f5f7; border-radius: 8px; padding: 5px 10px;
}
[data-theme="dark"] .cr-spec-tag { background: #2a2a2a; color: #d0d0d0; }
.cr-spec-tag i { font-size: 11px; color: #86868b; }

.cr-sidebar-divider { height: .5px; background: rgba(0,0,0,.08); margin: 0 0 18px; }
[data-theme="dark"] .cr-sidebar-divider { background: rgba(255,255,255,.08); }

.cr-price-row {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 13.5px; padding: 7px 0;
}
.cr-price-row .label { color: #86868b; }
.cr-price-row .val { font-weight: 700; color: #111; }
[data-theme="dark"] .cr-price-row .val { color: #f0f0f0; }

.cr-total-row {
    display: flex; align-items: center; justify-content: space-between;
    background: #f5f5f7; border-radius: 14px;
    padding: 16px 18px; margin-top: 12px;
}
[data-theme="dark"] .cr-total-row { background: #2a2a2a; }
.cr-total-row .label { font-weight: 600; font-size: 13px; color: #111; }
[data-theme="dark"] .cr-total-row .label { color: #f0f0f0; }
.cr-total-row .val {
    font-weight: 800; font-size: 22px; color: #0071e3;
    letter-spacing: -.03em;
}
.cr-total-row .val small { font-size: 11px; color: #86868b; font-weight: 400; letter-spacing: normal; }

/* Trust items */
.cr-trust-list {
    display: flex; flex-direction: column; gap: 11px;
    margin-top: 20px; padding-top: 20px;
    border-top: .5px solid rgba(0,0,0,.08);
}
[data-theme="dark"] .cr-trust-list { border-top-color: rgba(255,255,255,.08); }
.cr-trust-item {
    display: flex; align-items: center; gap: 10px;
    font-size: 13px; color: #3a3a3c; font-weight: 500;
}
[data-theme="dark"] .cr-trust-item { color: #ababab; }
.cr-trust-item i { color: #0071e3; font-size: 14px; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="cr">

    {{-- ── BANNER ── --}}
    <div class="cr-banner">
        <div class="container">
            <div class="cr-banner-inner">
                <div>
                    <nav class="cr-banner-crumb" aria-label="Breadcrumb">
                        <a href="{{ route('public.home') }}"><i class="bi bi-house-door"></i> Beranda</a>
                        <span class="sep"><i class="bi bi-chevron-right"></i></span>
                        <a href="{{ route('public.cars.index') }}">Armada</a>
                        <span class="sep"><i class="bi bi-chevron-right"></i></span>
                        <a href="{{ route('public.cars.show', $car) }}">{{ $car->brand }} {{ $car->name }}</a>
                        <span class="sep"><i class="bi bi-chevron-right"></i></span>
                        <span class="cur">Pemesanan</span>
                    </nav>
                    <h1 class="cr-banner-title">Formulir Pemesanan</h1>
                    <p class="cr-banner-sub">{{ $car->brand }} {{ $car->name }} &mdash; Rp {{ number_format($car->price_per_day, 0, ',', '.') }} / hari</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── BODY ── --}}
    <div class="cr-body">
        <div class="cr-layout">

            {{-- ════ FORM COLUMN ════ --}}
            <div>
                <div class="cr-form-card">
                    <div class="cr-form-header">
                        <div class="cr-form-eyebrow">Formulir Pemesanan</div>
                        <h2 class="cr-form-title">Detail Penyewa</h2>
                        <div class="cr-form-subtitle">
                            {{ $car->brand }} {{ $car->name }} &mdash;
                            <span class="price">Rp {{ number_format($car->price_per_day, 0, ',', '.') }} / hari</span>
                        </div>
                        <div class="cr-sewa-toggle" id="crSewaToggle">
                            <button type="button" class="cr-sewa-btn {{ $rentalType === 'hari' ? 'active' : '' }}"
                                    id="crBtnHari" onclick="crSetMode('hari')">
                                <i class="bi bi-calendar-week"></i> Per Hari
                            </button>
                            <button type="button" class="cr-sewa-btn {{ $rentalType === 'jam' ? 'active' : '' }}"
                                    id="crBtnJam" onclick="crSetMode('jam')">
                                <i class="bi bi-clock"></i> Per Jam
                            </button>
                        </div>
                    </div>

                    <div class="cr-form-body">

                        {{-- Error Alert --}}
                        @if ($errors->any())
                        <div class="cr-alert">
                            <div class="cr-alert-title"><i class="bi bi-exclamation-triangle-fill"></i> Mohon periksa kembali:</div>
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- ══════════════════ FORM PER HARI ══════════════════ --}}
                        <form method="POST" action="{{ route('public.rentals.store') }}" id="crFormHari"
                              style="{{ $rentalType === 'jam' ? 'display:none;' : '' }}">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $car->id }}">
                            <input type="hidden" name="rental_type" value="hari">

                            <div class="cr-form-section">
                                <div class="cr-form-section-title">Informasi Penyewa</div>
                                <div class="cr-group">
                                    <label for="crHariName" class="cr-label"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                                    <input type="text" id="crHariName" name="name" class="cr-input"
                                        placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required>
                                </div>
                                <div class="cr-group">
                                    <label for="crHariEmail" class="cr-label"><i class="bi bi-envelope-fill"></i> Alamat Email</label>
                                    <input type="email" id="crHariEmail" name="email" class="cr-input"
                                        placeholder="email@contoh.com" value="{{ old('email') }}" required>
                                </div>
                                <div class="cr-group">
                                    <label for="crHariPhone" class="cr-label"><i class="bi bi-telephone-fill"></i> Nomor HP / WhatsApp</label>
                                    <input type="text" id="crHariPhone" name="phone" class="cr-input"
                                        placeholder="08xx-xxxx-xxxx" value="{{ old('phone') }}" required>
                                </div>
                                <div class="cr-group">
                                    <label for="crHariAddress" class="cr-label"><i class="bi bi-geo-alt-fill"></i> Alamat Lengkap</label>
                                    <textarea id="crHariAddress" name="address" class="cr-input" rows="2"
                                        placeholder="Jl. Nama Jalan No. 00, Kota, Provinsi" required>{{ old('address') }}</textarea>
                                </div>
                            </div>

                            <div class="cr-form-section">
                                <div class="cr-form-section-title">Periode Sewa</div>
                                <div class="cr-date-row cr-group">
                                    <div>
                                        <label for="crHariStart" class="cr-label"><i class="bi bi-calendar-event-fill"></i> Tanggal Mulai</label>
                                        <input type="date" id="crHariStart" name="start_date" class="cr-input"
                                            value="{{ old('start_date') }}" required>
                                    </div>
                                    <div>
                                        <label for="crHariEnd" class="cr-label"><i class="bi bi-calendar-check-fill"></i> Tanggal Selesai</label>
                                        <input type="date" id="crHariEnd" name="end_date" class="cr-input"
                                            value="{{ old('end_date') }}" required>
                                    </div>
                                </div>

                                <div class="cr-duration-box hidden" id="crDurationBoxHari">
                                    <div class="cr-duration-pill">
                                        <i class="bi bi-calendar3"></i>
                                        <span id="crDurationTextHari">—</span>
                                    </div>
                                    <div class="cr-duration-price" id="crDurationPriceHari">—</div>
                                </div>
                            </div>

                            <div class="cr-form-section">
                                <div class="cr-form-section-title">Informasi Tambahan</div>
                                <div class="cr-group">
                                    <label for="crHariNotes" class="cr-label">
                                        <i class="bi bi-chat-left-text-fill"></i> Catatan
                                        <span style="color:#86868b;font-weight:400;font-size:12px;">(opsional)</span>
                                    </label>
                                    <textarea id="crHariNotes" name="notes" class="cr-input" rows="2"
                                        placeholder="Contoh: butuh antar jemput, waktu pengambilan, dll.">{{ old('notes') }}</textarea>
                                </div>

                                <div class="cr-terms-box">
                                    <input type="checkbox" id="crHariTerms" name="agree_terms"
                                        class="cr-terms-checkbox" value="1"
                                        {{ old('agree_terms') ? 'checked' : '' }} required>
                                    <label for="crHariTerms" class="cr-terms-label">
                                        Saya telah membaca dan menyetujui
                                        <a href="{{ route('terms') }}" target="_blank" rel="noopener">Syarat &amp; Ketentuan</a> sewa mobil ini.
                                    </label>
                                </div>

                                <button type="submit" class="cr-submit-btn" id="crSubmitHari" disabled>
                                    <i class="bi bi-send-check-fill"></i>
                                    Ajukan Pemesanan Per Hari
                                </button>
                            </div>
                        </form>

                        {{-- ══════════════════ FORM PER JAM ══════════════════ --}}
                        <form method="POST" action="{{ route('public.rentals.store') }}" id="crFormJam"
                              style="{{ $rentalType === 'jam' ? '' : 'display:none;' }}">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $car->id }}">
                            <input type="hidden" name="rental_type" value="jam">

                            @if (!$car->supportsHourlyRental())
                            <div class="cr-no-hourly">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <div>
                                    <strong>Mobil ini belum mendukung sewa per jam.</strong><br>
                                    Silakan pilih <strong>Sewa Per Hari</strong> atau hubungi admin untuk informasi lebih lanjut.
                                </div>
                            </div>
                            @else

                            <div class="cr-form-section">
                                <div class="cr-form-section-title">Informasi Penyewa</div>
                                <div class="cr-group">
                                    <label for="crJamName" class="cr-label"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                                    <input type="text" id="crJamName" name="name" class="cr-input"
                                        placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required>
                                </div>
                                <div class="cr-group">
                                    <label for="crJamEmail" class="cr-label"><i class="bi bi-envelope-fill"></i> Alamat Email</label>
                                    <input type="email" id="crJamEmail" name="email" class="cr-input"
                                        placeholder="email@contoh.com" value="{{ old('email') }}" required>
                                </div>
                                <div class="cr-group">
                                    <label for="crJamPhone" class="cr-label"><i class="bi bi-telephone-fill"></i> Nomor HP / WhatsApp</label>
                                    <input type="text" id="crJamPhone" name="phone" class="cr-input"
                                        placeholder="08xx-xxxx-xxxx" value="{{ old('phone') }}" required>
                                </div>
                                <div class="cr-group">
                                    <label for="crJamAddress" class="cr-label"><i class="bi bi-geo-alt-fill"></i> Alamat Lengkap</label>
                                    <textarea id="crJamAddress" name="address" class="cr-input" rows="2"
                                        placeholder="Jl. Nama Jalan No. 00, Kota, Provinsi" required>{{ old('address') }}</textarea>
                                </div>
                            </div>

                            <div class="cr-form-section">
                                <div class="cr-form-section-title">Waktu Sewa</div>
                                <div class="cr-group">
                                    <label for="crJamDate" class="cr-label"><i class="bi bi-calendar-event-fill"></i> Tanggal</label>
                                    <input type="date" id="crJamDate" name="rental_date" class="cr-input"
                                        value="{{ old('rental_date') }}" required>
                                </div>

                                <div class="cr-date-row cr-group">
                                    <div>
                                        <label for="crJamTime" class="cr-label"><i class="bi bi-clock-fill"></i> Jam Mulai</label>
                                        <input type="time" id="crJamTime" name="start_time" class="cr-input"
                                            value="{{ old('start_time', '09:00') }}" required>
                                    </div>
                                    <div>
                                        <label for="crJamDuration" class="cr-label"><i class="bi bi-hourglass-split"></i> Durasi</label>
                                        <select id="crJamDuration" name="duration_hours" class="cr-input" required>
                                            <option value="3"  {{ old('duration_hours') == 3  ? 'selected' : '' }}>3 Jam</option>
                                            <option value="4"  {{ old('duration_hours', 4) == 4  ? 'selected' : '' }}>4 Jam</option>
                                            <option value="5"  {{ old('duration_hours') == 5  ? 'selected' : '' }}>5 Jam</option>
                                            <option value="6"  {{ old('duration_hours') == 6  ? 'selected' : '' }}>6 Jam</option>
                                            <option value="8"  {{ old('duration_hours') == 8  ? 'selected' : '' }}>8 Jam</option>
                                            <option value="10" {{ old('duration_hours') == 10 ? 'selected' : '' }}>10 Jam</option>
                                            <option value="12" {{ old('duration_hours') == 12 ? 'selected' : '' }}>12 Jam</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="cr-hour-info" id="crJamInfo">
                                    <i class="bi bi-info-circle-fill"></i>
                                    <span id="crJamInfoText">Pilih jam mulai dan durasi untuk melihat jadwal &amp; harga.</span>
                                </div>
                            </div>

                            <div class="cr-form-section">
                                <div class="cr-form-section-title">Informasi Tambahan</div>
                                <div class="cr-group">
                                    <label for="crJamNotes" class="cr-label">
                                        <i class="bi bi-chat-left-text-fill"></i> Catatan
                                        <span style="color:#86868b;font-weight:400;font-size:12px;">(opsional)</span>
                                    </label>
                                    <textarea id="crJamNotes" name="notes" class="cr-input" rows="2"
                                        placeholder="Contoh: lokasi antar jemput, catatan khusus, dll.">{{ old('notes') }}</textarea>
                                </div>

                                <div class="cr-terms-box">
                                    <input type="checkbox" id="crJamTerms" name="agree_terms"
                                        class="cr-terms-checkbox" value="1"
                                        {{ old('agree_terms') ? 'checked' : '' }} required>
                                    <label for="crJamTerms" class="cr-terms-label">
                                        Saya telah membaca dan menyetujui
                                        <a href="{{ route('terms') }}" target="_blank" rel="noopener">Syarat &amp; Ketentuan</a> sewa mobil ini.
                                    </label>
                                </div>

                                <button type="submit" class="cr-submit-btn" id="crSubmitJam" disabled>
                                    <i class="bi bi-send-check-fill"></i>
                                    Ajukan Pemesanan Per Jam
                                </button>
                            </div>

                            @endif
                        </form>

                    </div>
                </div>
            </div>

            {{-- ════ SIDEBAR ════ --}}
            <div class="cr-sidebar">
                <div class="cr-sidebar-card">
                    <div class="cr-car-img">
                        @if ($car->photo)
                            <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->name }}" loading="lazy">
                        @else
                            <div class="cr-car-img-placeholder"><i class="bi bi-car-front"></i></div>
                        @endif
                        <div class="cr-car-price-tag" id="crSidebarPriceTag">
                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}<small>/hari</small>
                        </div>
                    </div>

                    <div class="cr-sidebar-body">
                        <div class="cr-car-brand-tag">{{ $car->brand }}</div>
                        <div class="cr-car-name">{{ $car->name }}</div>

                        <div class="cr-car-specs">
                            <span class="cr-spec-tag"><i class="bi bi-gear-fill"></i> {{ ucfirst($car->transmission) }}</span>
                            <span class="cr-spec-tag"><i class="bi bi-people-fill"></i> {{ $car->capacity }} Kursi</span>
                            <span class="cr-spec-tag"><i class="bi bi-calendar3"></i> {{ $car->year }}</span>
                            @if ($car->type)
                            <span class="cr-spec-tag"><i class="bi bi-tag-fill"></i> {{ $car->type }}</span>
                            @endif
                        </div>

                        <div class="cr-sidebar-divider"></div>

                        <div class="cr-price-row" id="crSidebarHariPrice">
                            <span class="label">Harga per hari</span>
                            <span class="val">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                        </div>

                        @if ($car->supportsHourlyRental())
                        <div class="cr-price-row" id="crSidebarJamPrice" style="{{ $rentalType === 'jam' ? '' : 'display:none;' }}">
                            <span class="label">Harga per jam</span>
                            <span class="val">Rp {{ number_format($car->price_per_hour, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        <div class="cr-price-row" id="crSidebarDays" style="display:none;">
                            <span class="label">Durasi sewa</span>
                            <span class="val" id="crSidebarDaysVal">—</span>
                        </div>

                        <div class="cr-total-row">
                            <span class="label">Total Estimasi</span>
                            <span class="val" id="crSidebarTotal">
                                <small>Pilih periode sewa</small>
                            </span>
                        </div>

                        <div class="cr-trust-list">
                            <div class="cr-trust-item"><i class="bi bi-shield-fill-check"></i> Full Asuransi Perlindungan</div>
                            <div class="cr-trust-item"><i class="bi bi-geo-alt-fill"></i> Antar Jemput ke Lokasi Anda</div>
                            <div class="cr-trust-item"><i class="bi bi-cash-coin"></i> Tidak Ada Biaya Tersembunyi</div>
                            <div class="cr-trust-item"><i class="bi bi-headset"></i> Customer Service 24/7</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    var pricePerDay  = {{ (float)$car->price_per_day }};
    var pricePerHour = {{ (float)($car->price_per_hour ?? 0) }};
    var supportsHourly = {{ $car->supportsHourlyRental() ? 'true' : 'false' }};
    var currentMode  = '{{ $rentalType }}';

    var startHari   = document.getElementById('crHariStart');
    var endHari     = document.getElementById('crHariEnd');
    var durationBoxHari = document.getElementById('crDurationBoxHari');
    var durationTxtHari = document.getElementById('crDurationTextHari');
    var durationPrcHari = document.getElementById('crDurationPriceHari');
    var jamDate     = document.getElementById('crJamDate');
    var jamTime     = document.getElementById('crJamTime');
    var jamDuration = document.getElementById('crJamDuration');
    var jamInfo     = document.getElementById('crJamInfoText');
    var sidebarDaysRow = document.getElementById('crSidebarDays');
    var sidebarDaysVal = document.getElementById('crSidebarDaysVal');
    var sidebarTotal   = document.getElementById('crSidebarTotal');
    var sidebarHariPrice = document.getElementById('crSidebarHariPrice');
    var sidebarJamPrice  = document.getElementById('crSidebarJamPrice');
    var sidebarPriceTag  = document.getElementById('crSidebarPriceTag');
    var agreeHari = document.getElementById('crHariTerms');
    var agreeJam  = document.getElementById('crJamTerms');
    var submitHari = document.getElementById('crSubmitHari');
    var submitJam  = document.getElementById('crSubmitJam');

    function formatRp(num) { return 'Rp ' + Math.round(num).toLocaleString('id-ID'); }
    function fmt(d) { return d.toISOString().split('T')[0]; }

    var today    = new Date();
    var tomorrow = new Date(today); tomorrow.setDate(tomorrow.getDate() + 1);
    var dayAfter = new Date(today); dayAfter.setDate(dayAfter.getDate() + 3);

    if (startHari) { startHari.min = fmt(tomorrow); if (!startHari.value) startHari.value = fmt(tomorrow); }
    if (endHari)   { endHari.min   = fmt(tomorrow); if (!endHari.value)   endHari.value   = fmt(dayAfter); }
    if (jamDate)   { jamDate.min   = fmt(tomorrow); if (!jamDate.value)   jamDate.value   = fmt(tomorrow); }

    function calcHari() {
        if (!startHari || !endHari) return;
        var s = startHari.value, e = endHari.value;
        if (!s || !e) {
            if (durationBoxHari) durationBoxHari.classList.add('hidden');
            sidebarDaysRow.style.display = 'none';
            sidebarTotal.innerHTML = '<small style="color:#86868b">Pilih tanggal</small>';
            return;
        }
        var days = Math.round((new Date(e) - new Date(s)) / 86400000);
        if (days < 1) {
            if (durationBoxHari) durationBoxHari.classList.add('hidden');
            sidebarDaysRow.style.display = 'none';
            sidebarTotal.innerHTML = '<small style="color:#ff3b30">Tanggal tidak valid</small>';
            return;
        }
        var total = days * pricePerDay;
        if (durationBoxHari) {
            durationBoxHari.classList.remove('hidden');
            durationTxtHari.textContent = days + ' hari sewa';
            durationPrcHari.textContent = formatRp(total);
        }
        sidebarDaysRow.style.display = 'flex';
        sidebarDaysVal.textContent = days + ' hari';
        sidebarTotal.textContent = formatRp(total);
    }

    function calcJam() {
        if (!jamTime || !jamDuration || !supportsHourly) return;
        var timeVal = jamTime.value, dur = parseInt(jamDuration.value, 10);
        if (!timeVal || isNaN(dur)) {
            if (jamInfo) jamInfo.textContent = 'Pilih jam mulai dan durasi untuk melihat jadwal & harga.';
            sidebarDaysRow.style.display = 'none';
            sidebarTotal.innerHTML = '<small style="color:#86868b">Pilih durasi sewa</small>';
            return;
        }
        var parts = timeVal.split(':'), startH = parseInt(parts[0], 10), startM = parseInt(parts[1], 10);
        var endHDisp = (startH + dur) % 24;
        var endHStr = String(endHDisp).padStart(2,'0') + ':' + String(startM).padStart(2,'0');
        var total = dur * pricePerHour;
        if (jamInfo) {
            jamInfo.innerHTML = '<strong>Jam ' + timeVal + ' – ' + endHStr + '</strong> &nbsp;|&nbsp; '
                + '<strong style="color:#0071e3">' + formatRp(total) + '</strong>';
        }
        sidebarDaysRow.style.display = 'flex';
        sidebarDaysVal.textContent = dur + ' jam';
        sidebarTotal.textContent = formatRp(total);
    }

    window.crSetMode = function(mode) {
        currentMode = mode;
        var formHari = document.getElementById('crFormHari'), formJam = document.getElementById('crFormJam');
        var btnHari  = document.getElementById('crBtnHari'),  btnJam  = document.getElementById('crBtnJam');
        if (mode === 'jam') {
            if (formHari) formHari.style.display = 'none';
            if (formJam)  formJam.style.display  = '';
            if (btnJam)   btnJam.classList.add('active');
            if (btnHari)  btnHari.classList.remove('active');
            if (sidebarHariPrice) sidebarHariPrice.style.display = 'none';
            if (sidebarJamPrice)  sidebarJamPrice.style.display  = '';
            if (sidebarPriceTag) sidebarPriceTag.innerHTML = 'Rp ' + pricePerHour.toLocaleString('id-ID') + '<small>/jam</small>';
            calcJam();
        } else {
            if (formJam)  formJam.style.display  = 'none';
            if (formHari) formHari.style.display = '';
            if (btnHari)  btnHari.classList.add('active');
            if (btnJam)   btnJam.classList.remove('active');
            if (sidebarJamPrice)  sidebarJamPrice.style.display  = 'none';
            if (sidebarHariPrice) sidebarHariPrice.style.display = '';
            if (sidebarPriceTag) sidebarPriceTag.innerHTML = 'Rp ' + pricePerDay.toLocaleString('id-ID') + '<small>/hari</small>';
            calcHari();
        }
    };

    if (startHari) {
        startHari.addEventListener('change', function() {
            var minEnd = new Date(this.value); minEnd.setDate(minEnd.getDate() + 1);
            endHari.min = fmt(minEnd);
            if (endHari.value && endHari.value <= this.value) endHari.value = fmt(minEnd);
            calcHari();
        });
    }
    if (endHari)     endHari.addEventListener('change', calcHari);
    if (jamTime)     jamTime.addEventListener('change', calcJam);
    if (jamDuration) jamDuration.addEventListener('change', calcJam);

    function toggleSubmitHari() { if (submitHari) submitHari.disabled = !agreeHari.checked; }
    function toggleSubmitJam()  { if (submitJam)  submitJam.disabled  = !agreeJam.checked; }
    if (agreeHari) { toggleSubmitHari(); agreeHari.addEventListener('change', toggleSubmitHari); }
    if (agreeJam)  { toggleSubmitJam();  agreeJam.addEventListener('change', toggleSubmitJam); }

    if (currentMode === 'jam') crSetMode('jam'); else calcHari();
})();
</script>
@endsection