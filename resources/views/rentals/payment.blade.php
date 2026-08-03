@extends('layouts.app')

@section('title', 'Pembayaran #' . $rental->invoice_number . ' — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   PAYMENT PAGE — Premium Emerald Design
═══════════════════════════════════════════════════════════ */
.py-page { font-family: var(--font-body); color: var(--navy); }

/* ── Layout ── */
.py-layout {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 32px;
    align-items: start;
    max-width: 1060px;
    margin: 0 auto;
}
@media (max-width: 991px) { .py-layout { grid-template-columns: 1fr; } }

/* ── Ticket card (left) ── */
.py-ticket {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--sh-md);
    animation: pyTicketIn .55s var(--ease) both;
}
@keyframes pyTicketIn {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Ticket stub */
.py-stub {
    background: linear-gradient(135deg, #0A1628 0%, #0F1F3D 100%);
    padding: 28px 32px 32px;
    position: relative; overflow: hidden;
}
[data-theme="dark"] .py-stub { background: linear-gradient(135deg, #050C1A 0%, #0A1628 100%); }

.py-stub::before {
    content: '';
    position: absolute; top: -80px; right: -80px;
    width: 280px; height: 280px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.25), transparent 70%);
    pointer-events: none;
}
.py-stub::after {
    content: '';
    position: absolute; bottom: -60px; left: -40px;
    width: 180px; height: 180px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,158,11,.1), transparent 70%);
    pointer-events: none;
}

/* Stub grid bg */
.py-stub-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
    background-size: 48px 48px;
    pointer-events: none;
}

.py-stub-inner { position: relative; z-index: 1; }

.py-stub-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 10.5px; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: var(--em-2);
    background: rgba(20,184,166,.12);
    border: 1px solid rgba(20,184,166,.25);
    padding: 5px 12px; border-radius: 999px;
    margin-bottom: 14px;
}
.py-stub-eyebrow::before {
    content: ''; width: 6px; height: 6px;
    border-radius: 50%; background: var(--em-2);
    box-shadow: 0 0 0 3px rgba(20,184,166,.25);
    animation: pyPulse 2s infinite;
}
@keyframes pyPulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(20,184,166,.25); }
    50%       { box-shadow: 0 0 0 6px rgba(20,184,166,.08); }
}

.py-stub-title {
    font-family: var(--font-display); font-weight: 800;
    font-size: clamp(18px, 2.5vw, 24px);
    color: #fff; margin: 0 0 16px;
    letter-spacing: -.02em; line-height: 1.2;
}

/* Invoice code badge */
.py-invoice-badge {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: 'Courier New', monospace;
    font-size: 13px; font-weight: 700; letter-spacing: .1em;
    color: var(--em-2);
    background: rgba(20,184,166,.1);
    border: 1px dashed rgba(20,184,166,.4);
    border-radius: 10px; padding: 9px 16px;
    margin-bottom: 24px;
}
.py-invoice-badge i { font-size: 14px; }

/* Ticket grid */
.py-stub-grid-data {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 18px 24px;
}
@media (max-width: 479px) { .py-stub-grid-data { grid-template-columns: 1fr; } }

.py-field-label {
    font-size: 10px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .1em; color: rgba(255,255,255,.5);
    display: block; margin-bottom: 5px;
}
.py-field-value {
    font-size: 14.5px; font-weight: 600; color: #fff; line-height: 1.3;
}
.py-field-value.fare {
    font-family: var(--font-display); font-weight: 800;
    font-size: 22px; color: var(--em-2);
}

/* Perforasi */
.py-perf {
    position: relative; height: 1px;
    border-top: 2px dashed var(--border);
    margin: 0;
}
.py-perf::before, .py-perf::after {
    content: ''; position: absolute; top: -13px;
    width: 26px; height: 26px; border-radius: 50%;
    background: var(--bg);
}
.py-perf::before { left: -13px; }
.py-perf::after  { right: -13px; }

/* ── Form body ── */
.py-body { padding: 28px 32px; }

@media (max-width: 575px) {
    .py-stub, .py-body { padding-left: 20px; padding-right: 20px; }
}

/* ── Section header ── */
.py-section-head {
    display: flex; align-items: center; gap: 8px;
    font-family: var(--font-display); font-weight: 700;
    font-size: 14px; color: var(--navy);
    margin-bottom: 14px;
}
.py-section-head i { color: var(--em); font-size: 15px; }

/* ── Payment method select ── */
.py-select {
    width: 100%;
    border: 1.5px solid var(--border);
    border-radius: var(--r-sm);
    padding: 12px 15px;
    font-size: 14.5px;
    background: var(--bg);
    color: var(--navy);
    font-family: var(--font-body);
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
}
.py-select:focus { border-color: var(--em); box-shadow: 0 0 0 3px var(--em-glow); }
[data-theme="dark"] .py-select { background: var(--bg); color: var(--navy); border-color: var(--border); }
[data-theme="dark"] .py-select option { background: var(--surface); }

/* ── Bank transfer card ── */
.py-bank-card {
    background: linear-gradient(135deg, var(--em-3), rgba(20,184,166,.08));
    border: 1px solid rgba(15,118,110,.25);
    border-radius: var(--r-md); padding: 18px 20px;
    display: flex; align-items: center; gap: 16px;
    margin: 14px 0 22px;
    transition: all .2s ease;
}
[data-theme="dark"] .py-bank-card { background: rgba(15,118,110,.12); border-color: rgba(15,118,110,.3); }

.py-bank-icon {
    width: 48px; height: 48px; border-radius: 13px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    box-shadow: 0 6px 16px -8px var(--em-glow);
}
.py-bank-name {
    font-size: 11px; font-weight: 800; text-transform: uppercase;
    letter-spacing: .07em; color: var(--em); margin-bottom: 4px;
}
.py-bank-number {
    font-family: 'Courier New', monospace;
    font-size: 18px; font-weight: 700; color: var(--navy);
    letter-spacing: .06em; line-height: 1;
}
.py-bank-owner { font-size: 12px; color: var(--muted); margin-top: 3px; }

/* Copy button */
.py-copy-btn {
    margin-left: auto; flex-shrink: 0;
    width: 36px; height: 36px; border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--surface); color: var(--muted);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; cursor: pointer;
    transition: all .18s ease;
}
.py-copy-btn:hover { background: var(--em); color: #fff; border-color: var(--em); }
.py-copy-btn.copied { background: var(--success, #22C55E); color: #fff; border-color: transparent; }

/* ── Upload zone ── */
.py-upload-zone {
    border: 2px dashed var(--border);
    border-radius: var(--r-md); padding: 20px;
    background: var(--bg);
    transition: border-color .2s ease, background .2s ease;
    cursor: pointer; margin-bottom: 0;
}
.py-upload-zone:hover, .py-upload-zone:focus-within {
    border-color: var(--em);
    background: var(--em-3);
}
[data-theme="dark"] .py-upload-zone:hover,
[data-theme="dark"] .py-upload-zone:focus-within { background: rgba(15,118,110,.1); }

.py-upload-hint {
    text-align: center; pointer-events: none;
    padding: 10px 0 4px;
}
.py-upload-hint i { font-size: 28px; color: var(--em); opacity: .6; display: block; margin-bottom: 8px; }
.py-upload-hint p { font-size: 13px; color: var(--muted); margin: 0; }
.py-upload-hint strong { color: var(--em); }

.py-upload-input {
    width: 100%; border: none; background: transparent;
    font-size: 13.5px; color: var(--navy); outline: none;
    cursor: pointer;
}

/* Preview */
.py-preview-wrap {
    display: none; margin-top: 16px;
    border-radius: var(--r-md); overflow: hidden;
    border: 1px solid var(--border);
    position: relative;
}
.py-preview-wrap img {
    max-height: 280px; width: 100%; object-fit: contain;
    background: var(--bg); display: block;
}
.py-preview-label {
    position: absolute; top: 10px; left: 10px;
    background: rgba(34,197,94,.9); color: #fff;
    font-size: 11px; font-weight: 700; border-radius: 999px;
    padding: 4px 10px; display: flex; align-items: center; gap: 5px;
}

/* ── Submit button ── */
.py-submit-btn {
    width: 100%; padding: 16px;
    background: linear-gradient(135deg, #22C55E, #16A34A);
    color: #fff; border: none; border-radius: var(--r-md);
    font-family: var(--font-display); font-weight: 800;
    font-size: 15.5px; cursor: pointer;
    box-shadow: 0 12px 32px -10px rgba(34,197,94,.4);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease);
    display: flex; align-items: center; justify-content: center; gap: 9px;
    position: relative; overflow: hidden;
    margin-top: 22px;
}
.py-submit-btn::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.14), transparent 55%);
    pointer-events: none;
}
.py-submit-btn:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 18px 40px -12px rgba(34,197,94,.5); }
.py-submit-btn:active { transform: translateY(-1px); }

/* ── Right panel: Order summary ── */
.py-summary-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--sh-sm);
    position: sticky; top: 90px;
    animation: pyTicketIn .55s var(--ease) .1s both;
}

.py-summary-header {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    padding: 20px 22px;
    position: relative; overflow: hidden;
}
.py-summary-header::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.12), transparent 55%);
    pointer-events: none;
}
.py-summary-title {
    font-family: var(--font-display); font-weight: 800;
    font-size: 15px; color: #fff; margin-bottom: 2px;
    position: relative; z-index: 1;
}
.py-summary-subtitle { font-size: 12px; color: rgba(255,255,255,.7); position: relative; z-index: 1; }

.py-summary-body { padding: 22px; }

/* Car mini card */
.py-car-mini {
    display: flex; align-items: center; gap: 13px;
    margin-bottom: 20px; padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}
.py-car-mini-img {
    width: 72px; height: 52px; border-radius: 10px;
    object-fit: cover; flex-shrink: 0;
    background: var(--bg); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--muted); font-size: 22px; overflow: hidden;
}
.py-car-mini-img img { width: 100%; height: 100%; object-fit: cover; }
.py-car-mini-brand { font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color: var(--em); }
.py-car-mini-name { font-family: var(--font-display); font-weight: 700; font-size: 14px; color: var(--navy); }

/* Summary rows */
.py-sum-row {
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 10px; margin-bottom: 12px; font-size: 13.5px;
}
.py-sum-row .lbl { color: var(--muted); }
.py-sum-row .val { font-weight: 600; color: var(--navy); text-align: right; }

.py-sum-divider { border-color: var(--border); margin: 14px 0; }

.py-sum-total {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 18px;
    background: linear-gradient(135deg, var(--em-3), rgba(20,184,166,.05));
    border: 1px solid rgba(15,118,110,.2);
    border-radius: var(--r-md);
    margin-bottom: 0;
}
[data-theme="dark"] .py-sum-total { background: rgba(15,118,110,.12); }
.py-sum-total .lbl {
    font-family: var(--font-display); font-weight: 700;
    font-size: 13px; color: var(--navy);
}
.py-sum-total .val {
    font-family: var(--font-display); font-weight: 800;
    font-size: 22px; color: var(--em);
    line-height: 1;
}

/* Status steps */
.py-steps { margin-top: 22px; padding-top: 22px; border-top: 1px solid var(--border); }
.py-steps-title {
    font-size: 11.5px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .07em; color: var(--muted); margin-bottom: 14px;
}
.py-step {
    display: flex; align-items: flex-start; gap: 12px;
    position: relative; margin-bottom: 16px;
}
.py-step:last-child { margin-bottom: 0; }
.py-step:not(:last-child)::after {
    content: '';
    position: absolute; top: 28px; left: 13px;
    width: 2px; height: calc(100% + 2px);
    background: var(--border);
}
.py-step-dot {
    width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; z-index: 1;
}
.py-step-dot.done { background: var(--em); color: #fff; box-shadow: 0 0 0 3px rgba(15,118,110,.2); }
.py-step-dot.active { background: var(--surface); border: 2px solid var(--em); color: var(--em); }
.py-step-dot.pending { background: var(--bg); border: 2px solid var(--border); color: var(--muted); }
.py-step-label {
    font-family: var(--font-display); font-weight: 700;
    font-size: 13px; color: var(--navy); margin-bottom: 2px;
}
.py-step-sub { font-size: 11.5px; color: var(--muted); }

/* ── Secure note ── */
.py-secure-note {
    display: flex; align-items: center; gap: 8px;
    font-size: 12px; color: var(--muted); margin-top: 14px;
    padding: 10px 14px; border-radius: var(--r-sm);
    background: var(--bg); border: 1px solid var(--border);
}
.py-secure-note i { color: var(--em); font-size: 14px; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="py-page container py-4">

    <div class="py-layout">

        {{-- ══ LEFT: Ticket + Form ══ --}}
        <div>
            <div class="py-ticket">

                {{-- Stub --}}
                <div class="py-stub">
                    <div class="py-stub-grid"></div>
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

                <div class="py-perf"></div>

                {{-- Form body --}}
                <div class="py-body">
                    <form method="POST"
                          action="{{ route('public.payment.store', $rental) }}"
                          enctype="multipart/form-data"
                          id="pyForm">
                        @csrf

                        {{-- Payment method --}}
                        <div style="margin-bottom:20px;">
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
                            <button type="button" class="py-copy-btn" id="pyCopyBtn" title="Salin nomor rekening" aria-label="Salin nomor rekening">
                                <i class="bi bi-copy" id="pyCopyIcon"></i>
                            </button>
                        </div>

                        {{-- Upload proof --}}
                        <div style="margin-bottom:0;">
                            <div class="py-section-head">
                                <i class="bi bi-cloud-arrow-up-fill"></i> Upload Bukti Pembayaran
                            </div>

                            <div class="py-upload-zone" id="pyDropZone">
                                <div class="py-upload-hint" id="pyHint">
                                    <i class="bi bi-image-fill"></i>
                                    <p><strong>Klik atau seret</strong> gambar bukti transfer ke sini</p>
                                    <p style="font-size:11.5px;margin-top:4px;">PNG, JPG, WEBP — Maks 5 MB</p>
                                </div>
                                <input type="file"
                                       id="payment_proof"
                                       name="payment_proof"
                                       class="py-upload-input"
                                       accept="image/*"
                                       required>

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

        {{-- ══ RIGHT: Order summary ══ --}}
        <div>
            <div class="py-summary-card">
                <div class="py-summary-header">
                    <div class="py-summary-title">Ringkasan Pesanan</div>
                    <div class="py-summary-subtitle">Invoice #{{ $rental->invoice_number }}</div>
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

                    {{-- Details --}}
                    <div class="py-sum-row">
                        <span class="lbl"><i class="bi bi-person-fill" style="color:var(--em);margin-right:5px;"></i>Penyewa</span>
                        <span class="val">{{ $rental->renter->name }}</span>
                    </div>
                    <div class="py-sum-row">
                        <span class="lbl"><i class="bi bi-calendar-event-fill" style="color:var(--em);margin-right:5px;"></i>Mulai</span>
                        <span class="val">{{ $rental->start_date->format('d M Y') }}</span>
                    </div>
                    <div class="py-sum-row">
                        <span class="lbl"><i class="bi bi-calendar-check-fill" style="color:var(--em);margin-right:5px;"></i>Selesai</span>
                        <span class="val">{{ $rental->end_date->format('d M Y') }}</span>
                    </div>
                    <div class="py-sum-row">
                        <span class="lbl"><i class="bi bi-clock-fill" style="color:var(--em);margin-right:5px;"></i>Durasi</span>
                        <span class="val">{{ $rental->duration_days }} Hari</span>
                    </div>
                    <div class="py-sum-row">
                        <span class="lbl"><i class="bi bi-cash-coin" style="color:var(--em);margin-right:5px;"></i>Harga/hari</span>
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
            dropZone.style.borderColor = 'var(--em)';
            dropZone.style.background  = 'var(--em-3)';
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
        } else if (method === 'qris') {
            bankCard.style.display = 'flex';
            bankCard.querySelector('.py-bank-name').textContent = 'QRIS · Scan QR Code';
            bankCard.querySelector('.bi-bank').className = 'bi bi-qr-code';
            bankCard.querySelector('#pyBankNum').textContent = 'Scan via aplikasi dompet digital';
        } else if (method === 'ewallet') {
            bankCard.style.display = 'flex';
            bankCard.querySelector('.py-bank-name').textContent = 'E-Wallet · GoPay / OVO / Dana';
            bankCard.querySelector('.bi-bank, .bi-qr-code').className = 'bi bi-phone-fill';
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