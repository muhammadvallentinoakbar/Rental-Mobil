@extends('layouts.app')

@section('title', 'Pembayaran #' . $rental->invoice_number . ' — DriveX')
@section('meta_description', 'Selesaikan pembayaran untuk pemesanan DriveX Anda dengan aman dan mudah.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════════════════
   DRIVEX PAYMENT — World-class payment page
   Inspired by: Airbnb Checkout × Stripe × Apple Pay
   (All route, field names, IDs for JS — unchanged)
══════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; }

.py-page {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    -webkit-font-smoothing: antialiased; color: #111;
    background: #fafafa;
}
[data-theme="dark"] .py-page { color: #f0f0f0; background: #0a0a0a; }

/* ══════════════════════════════════════════
   TOP BANNER — Dark edge-to-edge
══════════════════════════════════════════ */
.py-banner {
    background: #000; padding: 44px 0 36px;
    position: relative; overflow: hidden;
}
.py-banner::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse 70% 80% at 80% -20%, rgba(0,113,227,.22), transparent 60%);
    pointer-events: none;
}
.py-banner-inner {
    position: relative; z-index: 1;
    max-width: 1160px; margin: 0 auto; padding: 0 24px;
}
.py-banner-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .09em; color: rgba(255,255,255,.45); margin-bottom: 10px;
}
.py-banner-eyebrow::before {
    content: ''; width: 7px; height: 7px; border-radius: 50%;
    background: #34c759; box-shadow: 0 0 0 3px rgba(52,199,89,.2);
    animation: py-dot 2s ease-in-out infinite;
}
@keyframes py-dot {
    0%, 100% { box-shadow: 0 0 0 3px rgba(52,199,89,.2); }
    50%       { box-shadow: 0 0 0 6px rgba(52,199,89,.05); }
}
.py-banner-title {
    font-size: clamp(28px, 4.5vw, 46px); font-weight: 800;
    letter-spacing: -.05em; line-height: .95;
    background: linear-gradient(135deg, #fff 50%, rgba(255,255,255,.6));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    margin-bottom: 8px;
}
.py-banner-sub { font-size: 14px; color: rgba(255,255,255,.38); font-weight: 400; }

/* ══════════════════════════════════════════
   BODY
══════════════════════════════════════════ */
.py-body-wrap {
    max-width: 1160px; margin: 0 auto;
    padding: 40px 24px 96px;
}
@media (max-width: 768px) { .py-body-wrap { padding: 28px 16px 72px; } }

/* ── Layout ── */
.py-layout {
    display: grid; grid-template-columns: 1fr 400px;
    gap: 28px; align-items: start;
}
@media (max-width: 1100px) { .py-layout { grid-template-columns: 1fr 360px; gap: 20px; } }
@media (max-width: 900px)  { .py-layout { grid-template-columns: 1fr; } }

/* ══════════════════════════════════════════
   TICKET CARD — Boarding-pass style
══════════════════════════════════════════ */
.py-ticket {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 28px; overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
    animation: py-fadein .6s cubic-bezier(.16,1,.3,1) both;
}
[data-theme="dark"] .py-ticket { background: #161616; border-color: rgba(255,255,255,.08); }
@keyframes py-fadein { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }

/* ── Stub (dark top of ticket) ── */
.py-stub {
    background: #0a0a0c; padding: 44px 44px 38px; position: relative; overflow: hidden;
}
.py-stub::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 100% at 100% -10%, rgba(0,113,227,.18), transparent 55%);
    pointer-events: none;
}
/* Subtle dot grid */
.py-stub::after {
    content: ''; position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.05) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
}
[data-theme="dark"] .py-stub { background: #050506; border-bottom: 1px solid rgba(255,255,255,.06); }

.py-stub-inner { position: relative; z-index: 1; }

.py-stub-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 10.5px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: rgba(255,255,255,.35); margin-bottom: 18px;
}
.py-stub-eyebrow::before {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: rgba(0,113,227,.8);
}

.py-stub-title {
    font-weight: 800; font-size: clamp(24px, 3vw, 36px);
    color: #fff; margin: 0 0 20px; letter-spacing: -.05em; line-height: 1;
}

.py-invoice-badge {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,.8);
    background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12);
    border-radius: 999px; padding: 7px 16px; margin-bottom: 28px;
    letter-spacing: .01em;
}
.py-invoice-badge i { font-size: 12px; opacity: .7; }

.py-stub-grid-data {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 22px 24px; border-top: .5px solid rgba(255,255,255,.1); padding-top: 26px;
}
@media (max-width: 767px) { .py-stub-grid-data { grid-template-columns: 1fr 1fr; } }
@media (max-width: 479px) { .py-stub-grid-data { grid-template-columns: 1fr; } }

.py-field-label {
    font-size: 10.5px; font-weight: 700; letter-spacing: .07em;
    text-transform: uppercase; color: rgba(255,255,255,.3);
    display: block; margin-bottom: 6px;
}
.py-field-value {
    font-size: 14.5px; font-weight: 700; color: #fff; line-height: 1.3;
}
.py-field-value.fare {
    font-weight: 800; font-size: 28px; letter-spacing: -.04em;
    background: linear-gradient(135deg, #fff 60%, rgba(255,255,255,.7));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}

/* Perforation divider */
.py-perf {
    height: 0; border-top: 1.5px dashed rgba(0,0,0,.1); margin: 0;
    position: relative;
}
[data-theme="dark"] .py-perf { border-top-color: rgba(255,255,255,.07); }
.py-perf::before,
.py-perf::after {
    content: ''; position: absolute; top: 50%; transform: translateY(-50%);
    width: 24px; height: 24px; border-radius: 50%;
    background: #fafafa;
}
[data-theme="dark"] .py-perf::before,
[data-theme="dark"] .py-perf::after { background: #0a0a0a; }
.py-perf::before { left: -12px; }
.py-perf::after  { right: -12px; }

/* ── Form body ── */
.py-form-body { padding: 36px 44px 42px; }
@media (max-width: 575px) {
    .py-stub      { padding: 28px 22px 24px; }
    .py-form-body { padding: 26px 22px 32px; }
}

.py-section-head {
    display: flex; align-items: center; gap: 9px;
    font-weight: 700; font-size: 12px; letter-spacing: .07em;
    text-transform: uppercase; color: #86868b;
    margin-bottom: 14px;
}
.py-section-head i { color: #0071e3; font-size: 14px; }

/* Payment method select */
.py-select {
    width: 100%; appearance: none; -webkit-appearance: none;
    border: 1.5px solid rgba(0,0,0,.1); border-radius: 14px;
    padding: 14px 42px 14px 16px; font-size: 14.5px; font-weight: 500;
    font-family: inherit; color: #111;
    background: #f5f5f7 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2386868b' stroke-width='1.6' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 16px center;
    outline: none; transition: border-color .2s, box-shadow .2s, background .2s;
    cursor: pointer;
}
[data-theme="dark"] .py-select { background-color: #2a2a2a; color: #f0f0f0; border-color: rgba(255,255,255,.1); }
.py-select:focus { border-color: #0071e3; box-shadow: 0 0 0 4px rgba(0,113,227,.12); background-color: #fff; }
[data-theme="dark"] .py-select:focus { background-color: #1a1a1a; }
[data-theme="dark"] .py-select option { background: #2a2a2a; }

/* Bank card */
.py-bank-card {
    background: #f5f5f7; border: 1px solid rgba(0,0,0,.07);
    border-radius: 16px; padding: 18px 20px;
    display: flex; align-items: center; gap: 16px;
    margin: 14px 0 26px; transition: border-color .2s;
}
[data-theme="dark"] .py-bank-card { background: #1c1c1e; border-color: rgba(255,255,255,.08); }

.py-bank-icon {
    width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
    background: #0071e3; color: #fff;
    display: flex; align-items: center; justify-content: center; font-size: 20px;
}
.py-bank-name {
    font-size: 10.5px; font-weight: 700; letter-spacing: .07em;
    text-transform: uppercase; color: #86868b; margin-bottom: 4px;
}
.py-bank-number {
    font-size: 18px; font-weight: 800; color: #111; letter-spacing: .02em;
    font-variant-numeric: tabular-nums;
}
[data-theme="dark"] .py-bank-number { color: #f0f0f0; }
.py-bank-owner { font-size: 12px; color: #86868b; margin-top: 3px; }

.py-copy-btn {
    margin-left: auto; flex-shrink: 0;
    width: 38px; height: 38px; border-radius: 50%;
    border: 1px solid rgba(0,0,0,.1); background: #fff;
    color: #86868b; display: flex; align-items: center; justify-content: center;
    font-size: 14px; cursor: pointer; transition: all .2s;
}
[data-theme="dark"] .py-copy-btn { background: #2a2a2a; border-color: rgba(255,255,255,.1); }
.py-copy-btn:hover { background: #0071e3; color: #fff; border-color: transparent; transform: translateY(-1px); }
.py-copy-btn.copied { background: #22c55e; color: #fff; border-color: transparent; }

/* Upload zone */
.py-upload-zone {
    border: 1.5px dashed rgba(0,0,0,.15); border-radius: 16px;
    padding: 30px 22px; background: #f5f5f7;
    transition: border-color .2s, background .2s; cursor: pointer;
}
[data-theme="dark"] .py-upload-zone { background: #1c1c1e; border-color: rgba(255,255,255,.1); }
.py-upload-zone:hover,
.py-upload-zone:focus-within {
    border-color: #0071e3; background: rgba(0,113,227,.04);
}
.py-upload-hint { text-align: center; pointer-events: none; padding: 8px 0 4px; }
.py-upload-hint i { font-size: 28px; color: #0071e3; display: block; margin-bottom: 12px; }
.py-upload-hint p { font-size: 13.5px; color: #86868b; margin: 0; }
.py-upload-hint strong { color: #111; font-weight: 700; }
[data-theme="dark"] .py-upload-hint strong { color: #f0f0f0; }

.py-upload-input {
    width: 100%; border: none; background: transparent;
    font-size: 13.5px; color: #111; outline: none; cursor: pointer;
}
[data-theme="dark"] .py-upload-input { color: #f0f0f0; }

.py-preview-wrap {
    display: none; margin-top: 16px; border-radius: 14px;
    overflow: hidden; border: 1px solid rgba(0,0,0,.08); position: relative;
}
[data-theme="dark"] .py-preview-wrap { border-color: rgba(255,255,255,.08); }
.py-preview-wrap img { max-height: 260px; width: 100%; object-fit: contain; background: #f5f5f7; display: block; }
.py-preview-label {
    position: absolute; top: 12px; left: 12px;
    background: rgba(0,0,0,.65); backdrop-filter: blur(8px);
    color: #fff; font-size: 11px; font-weight: 700;
    border-radius: 999px; padding: 5px 12px;
    display: flex; align-items: center; gap: 5px;
}

/* Submit button */
.py-submit-btn {
    width: 100%; padding: 17px 24px;
    background: #111; color: #fff; border: none;
    border-radius: 999px; font-family: inherit; font-weight: 800;
    font-size: 15px; cursor: pointer; letter-spacing: -.01em;
    display: flex; align-items: center; justify-content: center; gap: 9px;
    margin-top: 28px; transition: background .2s, transform .15s;
}
.py-submit-btn:hover { background: #333; }
.py-submit-btn:active { transform: scale(.98); }
[data-theme="dark"] .py-submit-btn { background: #f0f0f0; color: #111; }
[data-theme="dark"] .py-submit-btn:hover { background: #fff; }

.py-secure-note {
    display: flex; align-items: center; gap: 10px;
    font-size: 12.5px; color: #86868b; line-height: 1.5;
    margin-top: 16px; padding: 14px 16px;
    border-radius: 14px; background: #f5f5f7; border: 1px solid rgba(0,0,0,.06);
}
[data-theme="dark"] .py-secure-note { background: #1c1c1e; border-color: rgba(255,255,255,.06); }
.py-secure-note i { color: #0071e3; font-size: 14px; flex-shrink: 0; }

/* ══════════════════════════════════════════
   SIDEBAR — Order summary + steps
══════════════════════════════════════════ */
.py-sidebar { position: sticky; top: 80px; }
@media (max-width: 900px) { .py-sidebar { position: static; } }

.py-summary-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 24px; overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
    animation: py-fadein .6s cubic-bezier(.16,1,.3,1) .08s both;
}
[data-theme="dark"] .py-summary-card { background: #161616; border-color: rgba(255,255,255,.08); }

.py-summary-header {
    padding: 24px 28px; border-bottom: .5px solid rgba(0,0,0,.08);
    display: flex; align-items: center; justify-content: space-between;
}
[data-theme="dark"] .py-summary-header { border-bottom-color: rgba(255,255,255,.07); }
.py-summary-title { font-weight: 800; font-size: 16px; color: #111; letter-spacing: -.02em; }
[data-theme="dark"] .py-summary-title { color: #f0f0f0; }
.py-summary-subtitle { font-size: 12px; color: #86868b; font-weight: 500; }

.py-summary-body { padding: 24px 28px; }

/* Car mini card */
.py-car-mini {
    display: flex; align-items: center; gap: 14px;
    margin-bottom: 22px; padding-bottom: 22px;
    border-bottom: .5px solid rgba(0,0,0,.07);
}
[data-theme="dark"] .py-car-mini { border-bottom-color: rgba(255,255,255,.07); }
.py-car-mini-img {
    width: 72px; height: 54px; border-radius: 12px; object-fit: cover;
    flex-shrink: 0; background: #f5f5f7; border: 1px solid rgba(0,0,0,.07);
    display: flex; align-items: center; justify-content: center;
    color: #86868b; font-size: 22px; overflow: hidden;
}
[data-theme="dark"] .py-car-mini-img { background: #2a2a2a; border-color: rgba(255,255,255,.08); }
.py-car-mini-img img { width: 100%; height: 100%; object-fit: cover; }
.py-car-mini-brand {
    font-size: 10px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: #86868b; margin-bottom: 4px;
}
.py-car-mini-name {
    font-weight: 800; font-size: 15px; color: #111; letter-spacing: -.02em;
}
[data-theme="dark"] .py-car-mini-name { color: #f0f0f0; }

/* Summary rows */
.py-sum-row {
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 10px; padding: 8px 0; font-size: 13.5px;
    border-bottom: .5px solid rgba(0,0,0,.05);
}
[data-theme="dark"] .py-sum-row { border-bottom-color: rgba(255,255,255,.05); }
.py-sum-row:last-of-type { border-bottom: none; }
.py-sum-row .lbl { color: #86868b; display: flex; align-items: center; gap: 6px; }
.py-sum-row .lbl i { font-size: 12px; }
.py-sum-row .val { font-weight: 700; color: #111; text-align: right; }
[data-theme="dark"] .py-sum-row .val { color: #f0f0f0; }

.py-sum-divider { height: .5px; background: rgba(0,0,0,.08); margin: 12px 0; border: none; }
[data-theme="dark"] .py-sum-divider { background: rgba(255,255,255,.08); }

.py-sum-total {
    display: flex; align-items: center; justify-content: space-between;
    background: #f5f5f7; border-radius: 14px; padding: 16px 18px; margin-top: 12px;
}
[data-theme="dark"] .py-sum-total { background: #1c1c1e; }
.py-sum-total .lbl { font-weight: 700; font-size: 13px; color: #111; }
[data-theme="dark"] .py-sum-total .lbl { color: #f0f0f0; }
.py-sum-total .val {
    font-weight: 800; font-size: 22px; color: #0071e3;
    font-variant-numeric: tabular-nums; letter-spacing: -.03em;
}

/* Progress steps */
.py-steps {
    margin-top: 22px; padding-top: 22px;
    border-top: .5px solid rgba(0,0,0,.08);
}
[data-theme="dark"] .py-steps { border-top-color: rgba(255,255,255,.07); }
.py-steps-title {
    font-size: 10.5px; font-weight: 700; letter-spacing: .09em;
    text-transform: uppercase; color: #86868b; margin-bottom: 18px;
}

.py-step {
    display: flex; align-items: flex-start; gap: 14px;
    position: relative; margin-bottom: 18px;
}
.py-step:last-child { margin-bottom: 0; }
.py-step:not(:last-child)::after {
    content: ''; position: absolute; top: 26px; left: 12.5px;
    width: 1px; height: calc(100% + 8px);
    background: rgba(0,0,0,.08);
}
[data-theme="dark"] .py-step:not(:last-child)::after { background: rgba(255,255,255,.07); }

.py-step-dot {
    width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 800; z-index: 1;
}
.py-step-dot.done   { background: #22c55e; color: #fff; }
.py-step-dot.active { background: #fff; border: 2px solid #0071e3; color: #0071e3; box-shadow: 0 0 0 4px rgba(0,113,227,.1); }
[data-theme="dark"] .py-step-dot.active { background: #161616; }
.py-step-dot.pending { background: #f5f5f7; border: 1.5px solid rgba(0,0,0,.1); color: #86868b; }
[data-theme="dark"] .py-step-dot.pending { background: #2a2a2a; border-color: rgba(255,255,255,.1); }

.py-step-label { font-weight: 700; font-size: 13.5px; color: #111; margin-bottom: 2px; letter-spacing: -.01em; }
[data-theme="dark"] .py-step-label { color: #f0f0f0; }
.py-step-sub { font-size: 11.5px; color: #86868b; }

@media (prefers-reduced-motion: reduce) { .py-ticket, .py-summary-card { animation: none; } }
</style>
@endpush

@section('content')
<div class="py-page">

    {{-- ── TOP BANNER ── --}}
    <div class="py-banner">
        <div class="py-banner-inner">
            <div class="py-banner-eyebrow">Satu langkah lagi</div>
            <h1 class="py-banner-title">Selesaikan<br>Pembayaran.</h1>
            <p class="py-banner-sub">Konfirmasi detail pesanan dan unggah bukti transfer — diverifikasi dalam 1×24 jam.</p>
        </div>
    </div>

    {{-- ── BODY ── --}}
    <div class="py-body-wrap">
        <div class="py-layout">

            {{-- ════ LEFT: Ticket + Form ════ --}}
            <div>
                <div class="py-ticket">

                    {{-- Boarding-pass stub --}}
                    <div class="py-stub">
                        <div class="py-stub-inner">
                            <div class="py-stub-eyebrow">
                                E-Tiket &middot; Konfirmasi Sewa
                            </div>
                            <h2 class="py-stub-title">Konfirmasi &amp; Pembayaran</h2>
                            <div class="py-invoice-badge">
                                <i class="bi bi-receipt"></i>
                                {{ $rental->invoice_number }}
                            </div>
                            <div class="py-stub-grid-data">
                                <div>
                                    <span class="py-field-label">Penyewa</span>
                                    <span class="py-field-value">{{ $rental->renter->name }}</span>
                                </div>
                                <div>
                                    <span class="py-field-label">Kendaraan</span>
                                    <span class="py-field-value">{{ $rental->car->brand }} {{ $rental->car->name }}</span>
                                </div>
                                <div>
                                    <span class="py-field-label">Tanggal Mulai</span>
                                    <span class="py-field-value">{{ $rental->start_date->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="py-field-label">Tanggal Selesai</span>
                                    <span class="py-field-value">{{ $rental->end_date->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="py-field-label">Durasi Sewa</span>
                                    <span class="py-field-value">{{ $rental->duration_days }} Hari</span>
                                </div>
                                <div>
                                    <span class="py-field-label">Total Pembayaran</span>
                                    <span class="py-field-value fare">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Perforation divider --}}
                    <div class="py-perf"></div>

                    {{-- Form body --}}
                    <div class="py-form-body">
                        <form method="POST" action="{{ route('public.payment.store', $rental) }}"
                            enctype="multipart/form-data" id="pyForm">
                            @csrf

                            {{-- Payment method --}}
                            <div style="margin-bottom:24px;">
                                <div class="py-section-head">
                                    <i class="bi bi-wallet2"></i> Metode Pembayaran
                                </div>
                                <select name="payment_method" class="py-select" id="pyMethod" required>
                                    <option value="">— Pilih Metode Pembayaran —</option>
                                    <option value="transfer" selected>Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                    <option value="ewallet">E-Wallet (GoPay / OVO / Dana)</option>
                                    <option value="cash">Cash / Tunai</option>
                                </select>
                            </div>

                            {{-- Bank info card --}}
                            <div class="py-bank-card" id="pyBankCard">
                                <div class="py-bank-icon"><i class="bi bi-bank"></i></div>
                                <div>
                                    <div class="py-bank-name">BCA &middot; a.n DriveX Indonesia</div>
                                    <div class="py-bank-number" id="pyBankNum">1234 5678 90</div>
                                    <div class="py-bank-owner">Transfer sesuai total tagihan</div>
                                </div>
                                <button type="button" class="py-copy-btn" id="pyCopyBtn"
                                    title="Salin nomor rekening" aria-label="Salin nomor rekening">
                                    <i class="bi bi-copy" id="pyCopyIcon"></i>
                                </button>
                            </div>

                            {{-- Upload bukti --}}
                            <div style="margin-bottom:0;">
                                <div class="py-section-head">
                                    <i class="bi bi-cloud-arrow-up-fill"></i> Upload Bukti Pembayaran
                                </div>
                                <div class="py-upload-zone" id="pyDropZone">
                                    <div class="py-upload-hint" id="pyHint">
                                        <i class="bi bi-image-fill"></i>
                                        <p><strong>Klik atau seret</strong> gambar bukti transfer ke sini</p>
                                        <p style="font-size:11.5px;margin-top:5px;">PNG, JPG, WEBP — Maks 5 MB</p>
                                    </div>
                                    <input type="file" id="payment_proof" name="payment_proof" class="py-upload-input"
                                        accept="image/*" required>
                                    <div class="py-preview-wrap" id="pyPreviewWrap">
                                        <div class="py-preview-label"><i class="bi bi-check-circle-fill"></i> Bukti dipilih</div>
                                        <img id="pyPreview" alt="Pratinjau bukti pembayaran">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="py-submit-btn" id="pySubmit">
                                <i class="bi bi-check-circle-fill"></i>
                                Konfirmasi Pembayaran
                            </button>

                            <div class="py-secure-note">
                                <i class="bi bi-shield-lock-fill"></i>
                                Data Anda diproses secara aman dan terenkripsi. Pembayaran diverifikasi oleh tim kami dalam 1×24 jam.
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ════ RIGHT: Order summary ════ --}}
            <div class="py-sidebar">
                <div class="py-summary-card">
                    <div class="py-summary-header">
                        <div>
                            <div class="py-summary-title">Ringkasan Pesanan</div>
                            <div class="py-summary-subtitle">Invoice #{{ $rental->invoice_number }}</div>
                        </div>
                    </div>

                    <div class="py-summary-body">
                        {{-- Car mini --}}
                        <div class="py-car-mini">
                            <div class="py-car-mini-img">
                                @if ($rental->car->photo)
                                    <img src="{{ asset('storage/' . $rental->car->photo) }}" alt="{{ $rental->car->name }}">
                                @else
                                    <i class="bi bi-car-front"></i>
                                @endif
                            </div>
                            <div>
                                <div class="py-car-mini-brand">{{ $rental->car->brand }}</div>
                                <div class="py-car-mini-name">{{ $rental->car->name }}</div>
                            </div>
                        </div>

                        {{-- Detail rows --}}
                        <div class="py-sum-row">
                            <span class="lbl"><i class="bi bi-person-fill"></i> Penyewa</span>
                            <span class="val">{{ $rental->renter->name }}</span>
                        </div>
                        <div class="py-sum-row">
                            <span class="lbl"><i class="bi bi-calendar-event-fill"></i> Mulai</span>
                            <span class="val">{{ $rental->start_date->format('d M Y') }}</span>
                        </div>
                        <div class="py-sum-row">
                            <span class="lbl"><i class="bi bi-calendar-check-fill"></i> Selesai</span>
                            <span class="val">{{ $rental->end_date->format('d M Y') }}</span>
                        </div>
                        <div class="py-sum-row">
                            <span class="lbl"><i class="bi bi-clock-fill"></i> Durasi</span>
                            <span class="val">{{ $rental->duration_days }} Hari</span>
                        </div>
                        <div class="py-sum-row">
                            <span class="lbl"><i class="bi bi-cash-coin"></i> Harga/hari</span>
                            <span class="val">Rp {{ number_format($rental->car->price_per_day, 0, ',', '.') }}</span>
                        </div>

                        <hr class="py-sum-divider">

                        <div class="py-sum-total">
                            <div class="lbl">Total Tagihan</div>
                            <div class="val">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</div>
                        </div>

                        {{-- Progress steps --}}
                        <div class="py-steps">
                            <div class="py-steps-title">Status Pemesanan</div>
                            <div class="py-step">
                                <div class="py-step-dot done"><i class="bi bi-check-lg"></i></div>
                                <div>
                                    <div class="py-step-label">Pemesanan Dibuat</div>
                                    <div class="py-step-sub">Formulir berhasil disubmit</div>
                                </div>
                            </div>
                            <div class="py-step">
                                <div class="py-step-dot active">2</div>
                                <div>
                                    <div class="py-step-label">Konfirmasi Pembayaran</div>
                                    <div class="py-step-sub">Upload bukti transfer sekarang</div>
                                </div>
                            </div>
                            <div class="py-step">
                                <div class="py-step-dot pending">3</div>
                                <div>
                                    <div class="py-step-label">Verifikasi Admin</div>
                                    <div class="py-step-sub">Diproses dalam 1×24 jam</div>
                                </div>
                            </div>
                            <div class="py-step">
                                <div class="py-step-dot pending">4</div>
                                <div>
                                    <div class="py-step-label">Siap Berangkat</div>
                                    <div class="py-step-sub">Mobil diantar ke lokasi Anda</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    /* ── Preview image on file select ── */
    var fileInput   = document.getElementById('payment_proof');
    var previewWrap = document.getElementById('pyPreviewWrap');
    var previewImg  = document.getElementById('pyPreview');
    var hint        = document.getElementById('pyHint');

    fileInput.addEventListener('change', function () {
        var file = this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewWrap.style.display = 'block';
            hint.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    /* ── Drag & drop ── */
    var dropZone = document.getElementById('pyDropZone');
    ['dragover', 'dragenter'].forEach(function (ev) {
        dropZone.addEventListener(ev, function (e) {
            e.preventDefault();
            dropZone.style.borderColor = '#0071e3';
            dropZone.style.background  = 'rgba(0,113,227,.05)';
        });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        dropZone.addEventListener(ev, function () {
            dropZone.style.borderColor = '';
            dropZone.style.background  = '';
        });
    });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        var file = e.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        fileInput.files = e.dataTransfer.files;
        var reader = new FileReader();
        reader.onload = function (ev) {
            previewImg.src = ev.target.result;
            previewWrap.style.display = 'block';
            hint.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    /* ── Copy rekening ── */
    var copyBtn  = document.getElementById('pyCopyBtn');
    var copyIcon = document.getElementById('pyCopyIcon');
    var bankNum  = document.getElementById('pyBankNum');

    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var text = bankNum.textContent.replace(/\s/g, '');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function () { flashCopied(); });
            } else {
                var t = document.createElement('textarea');
                t.value = text; document.body.appendChild(t);
                t.select(); document.execCommand('copy'); document.body.removeChild(t);
                flashCopied();
            }
        });
    }

    function flashCopied() {
        copyBtn.classList.add('copied');
        copyIcon.className = 'bi bi-check-lg';
        setTimeout(function () {
            copyBtn.classList.remove('copied');
            copyIcon.className = 'bi bi-copy';
        }, 2000);
    }

    /* ── Payment method switching ── */
    var methodSelect = document.getElementById('pyMethod');
    var bankCard     = document.getElementById('pyBankCard');

    methodSelect.addEventListener('change', function () {
        var method = this.value;
        if (method === 'transfer') {
            bankCard.style.display = 'flex';
            bankCard.querySelector('.py-bank-name').textContent = 'BCA · a.n DriveX Indonesia';
            bankCard.querySelector('.bi').className = 'bi bi-bank';
            bankCard.querySelector('#pyBankNum').textContent = '1234 5678 90';
        } else if (method === 'qris') {
            bankCard.style.display = 'flex';
            bankCard.querySelector('.py-bank-name').textContent = 'QRIS · Scan QR Code';
            bankCard.querySelector('.bi').className = 'bi bi-qr-code';
            bankCard.querySelector('#pyBankNum').textContent = 'Scan via aplikasi dompet digital';
        } else if (method === 'ewallet') {
            bankCard.style.display = 'flex';
            bankCard.querySelector('.py-bank-name').textContent = 'E-Wallet · GoPay / OVO / Dana';
            bankCard.querySelector('.bi').className = 'bi bi-phone-fill';
            bankCard.querySelector('#pyBankNum').textContent = '0812-3456-7890';
        } else {
            bankCard.style.display = 'none';
        }
    });

    /* ── Submit loading state ── */
    var form      = document.getElementById('pyForm');
    var submitBtn = document.getElementById('pySubmit');
    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Mengirim…';
    });
})();
</script>
@endpush