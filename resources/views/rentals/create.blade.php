@extends('layouts.app')

@section('title', 'Pesan ' . $car->brand . ' ' . $car->name . ' — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   CREATE RENTAL — Premium Emerald Design
═══════════════════════════════════════════════════════════ */
.cr { font-family: var(--font-body); color: var(--navy); }

/* ── Breadcrumb ── */
.cr-crumb {
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 28px; flex-wrap: wrap;
}
.cr-crumb a {
    display: inline-flex; align-items: center; gap: 6px;
    color: var(--muted); font-size: 13.5px; font-weight: 600;
    text-decoration: none; transition: color .18s ease;
}
.cr-crumb a:hover { color: var(--em); }
.cr-crumb-sep { color: var(--border-2); font-size: 12px; }
.cr-crumb-current { font-size: 13.5px; color: var(--navy); font-weight: 600; }

/* ── Page layout ── */
.cr-layout {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 32px;
    align-items: start;
}
@media (max-width: 991px) { .cr-layout { grid-template-columns: 1fr; } }

/* ── Form card ── */
.cr-form-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--sh-sm);
}

.cr-form-header {
    background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
    padding: 24px 28px;
    position: relative; overflow: hidden;
}

[data-theme="dark"] .cr-form-header { background: linear-gradient(135deg, #050C1A, #0A1628); }

.cr-form-header::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 160px; height: 160px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.3), transparent 70%);
    pointer-events: none;
}

.cr-form-eyebrow {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 10.5px; font-weight: 700;
    letter-spacing: .08em; text-transform: uppercase;
    color: var(--em-2); background: rgba(20,184,166,.12);
    border: 1px solid rgba(20,184,166,.25);
    padding: 5px 11px; border-radius: 999px;
    margin-bottom: 12px;
}

.cr-form-title {
    font-family: var(--font-display); font-weight: 800;
    font-size: 18px; color: #fff; margin-bottom: 4px;
    position: relative; z-index: 1;
}

.cr-form-subtitle {
    font-size: 13px; color: rgba(255,255,255,.6);
    display: flex; align-items: center; gap: 6px;
    position: relative; z-index: 1;
}
.cr-form-subtitle .price { color: var(--em-2); font-weight: 700; font-size: 15px; }

.cr-form-body { padding: 28px; }

/* ── Form controls ── */
.cr-label {
    font-family: var(--font-display);
    font-weight: 700; font-size: 12.5px;
    color: var(--navy); margin-bottom: 7px;
    display: flex; align-items: center; gap: 6px;
}
.cr-label i { color: var(--em); font-size: 13px; }

.cr-input {
    width: 100%;
    border-radius: var(--r-sm);
    border: 1.5px solid var(--border);
    padding: 12px 15px;
    font-size: 14.5px;
    background: var(--bg);
    color: var(--navy);
    font-family: var(--font-body);
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
}
.cr-input::placeholder { color: var(--muted); }
.cr-input:focus {
    border-color: var(--em);
    box-shadow: 0 0 0 3px var(--em-glow);
    background: var(--surface);
}
[data-theme="dark"] .cr-input { background: var(--bg); color: var(--navy); border-color: var(--border); }
[data-theme="dark"] .cr-input:focus { background: var(--surface); }

.cr-group { margin-bottom: 18px; }

/* Date row */
.cr-date-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 479px) { .cr-date-row { grid-template-columns: 1fr; } }

/* ── Duration preview ── */
.cr-duration-box {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 10px;
    background: var(--em-3);
    border: 1px solid rgba(15,118,110,.2);
    border-radius: var(--r-md); padding: 14px 18px;
    margin-bottom: 18px;
    transition: all .2s ease;
}
[data-theme="dark"] .cr-duration-box { background: rgba(15,118,110,.12); }
.cr-duration-box.hidden { display: none; }
.cr-duration-pill {
    display: flex; align-items: center; gap: 7px;
    font-family: var(--font-display); font-weight: 700;
    font-size: 14px; color: var(--em);
}
.cr-duration-pill i { font-size: 15px; }
.cr-duration-price {
    font-family: var(--font-display); font-weight: 800;
    font-size: 16px; color: var(--em);
}

/* ── Alert ── */
.cr-alert {
    background: rgba(239,68,68,.08);
    border: 1px solid rgba(239,68,68,.25);
    border-radius: var(--r-md); padding: 14px 18px;
    margin-bottom: 22px; color: var(--danger, #EF4444);
}
.cr-alert-title {
    font-family: var(--font-display); font-weight: 700;
    font-size: 13.5px; margin-bottom: 8px;
    display: flex; align-items: center; gap: 7px;
}
.cr-alert ul { padding-left: 20px; margin: 0; font-size: 13.5px; }
.cr-alert li + li { margin-top: 4px; }

/* ── Submit button ── */
.cr-submit-btn {
    width: 100%; padding: 16px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; border: none; border-radius: var(--r-md);
    font-family: var(--font-display); font-weight: 800;
    font-size: 15.5px; cursor: pointer;
    box-shadow: 0 12px 32px -10px var(--em-glow);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease);
    display: flex; align-items: center; justify-content: center; gap: 9px;
    position: relative; overflow: hidden;
}
.cr-submit-btn::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.13), transparent 55%);
    pointer-events: none;
}
.cr-submit-btn:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 18px 40px -12px var(--em-glow); }
.cr-submit-btn:active { transform: translateY(-1px); }

/* ── Checkbox Syarat & Ketentuan ── */
.cr-terms-box {
    display: flex; align-items: flex-start; gap: 10px;
    margin-bottom: 18px; padding: 14px 16px;
    background: var(--bg); border: 1px solid var(--border);
    border-radius: var(--r-md);
}
.cr-terms-checkbox {
    width: 18px; height: 18px; margin-top: 2px;
    accent-color: var(--em); cursor: pointer; flex-shrink: 0;
}
.cr-terms-label {
    font-size: 13px; color: var(--muted); line-height: 1.5; cursor: pointer;
}
.cr-terms-label a {
    color: var(--em); font-weight: 700; text-decoration: none;
}
.cr-terms-label a:hover { text-decoration: underline; }

.cr-submit-btn:disabled {
    opacity: .5; cursor: not-allowed;
    box-shadow: none; transform: none !important;
}

/* ── Sidebar: Car summary ── */
.cr-sidebar-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--sh-sm);
    position: sticky; top: 90px;
}

.cr-car-img {
    aspect-ratio: 16 / 10; overflow: hidden;
    background: linear-gradient(135deg, var(--bg), var(--border));
    position: relative;
}
.cr-car-img img { width: 100%; height: 100%; object-fit: cover; }
.cr-car-img-placeholder {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    color: var(--border-2); font-size: 40px;
}
.cr-car-price-tag {
    position: absolute; top: 12px; right: 12px;
    background: rgba(5,15,32,.88);
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 13px;
    padding: 7px 13px; border-radius: 10px;
    backdrop-filter: blur(6px);
}
.cr-car-price-tag small { color: rgba(255,255,255,.6); font-size: 10px; }

.cr-sidebar-body { padding: 22px; }
.cr-car-brand-tag { font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: .07em; color: var(--em); margin-bottom: 4px; }
.cr-car-name { font-family: var(--font-display); font-weight: 700; font-size: 17px; color: var(--navy); margin-bottom: 14px; line-height: 1.3; }

.cr-car-specs { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 18px; }
.cr-spec-tag {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; color: var(--muted);
    background: var(--bg); border: 1px solid var(--border);
    border-radius: 8px; padding: 5px 10px;
}
.cr-spec-tag i { color: var(--em); font-size: 11px; }

.cr-sidebar-divider { border-color: var(--border); margin: 0 0 18px; }

.cr-price-row {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 10px; font-size: 14px;
}
.cr-price-row .label { color: var(--muted); }
.cr-price-row .val { font-weight: 600; color: var(--navy); }

.cr-total-row {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 14px; border-top: 2px solid var(--border);
    margin-top: 4px;
}
.cr-total-row .label {
    font-family: var(--font-display); font-weight: 700;
    font-size: 13.5px; color: var(--navy);
}
.cr-total-row .val {
    font-family: var(--font-display); font-weight: 800;
    font-size: 20px; color: var(--em);
}
.cr-total-row .val small { font-size: 12px; color: var(--muted); font-weight: 500; }

/* Trust chips */
.cr-trust-list {
    display: flex; flex-direction: column; gap: 8px;
    margin-top: 18px; padding-top: 18px;
    border-top: 1px solid var(--border);
}
.cr-trust-item {
    display: flex; align-items: center; gap: 9px;
    font-size: 12.5px; color: var(--muted);
}
.cr-trust-item i { color: var(--em); font-size: 13px; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="cr container py-4" style="max-width:1100px;">

    {{-- Breadcrumb --}}
    <nav class="cr-crumb" aria-label="Breadcrumb">
        <a href="{{ route('public.home') }}"><i class="bi bi-house-door"></i> Beranda</a>
        <span class="cr-crumb-sep"><i class="bi bi-chevron-right"></i></span>
        <a href="{{ route('public.cars.index') }}">Armada</a>
        <span class="cr-crumb-sep"><i class="bi bi-chevron-right"></i></span>
        <a href="{{ route('public.cars.show', $car) }}">{{ $car->brand }} {{ $car->name }}</a>
        <span class="cr-crumb-sep"><i class="bi bi-chevron-right"></i></span>
        <span class="cr-crumb-current">Formulir Pemesanan</span>
    </nav>

    <div class="cr-layout">

        {{-- ══ FORM COLUMN ══ --}}
        <div>
            <div class="cr-form-card">
                <div class="cr-form-header">
                    <div class="cr-form-eyebrow"><i class="bi bi-file-earmark-text-fill"></i> Formulir Pemesanan</div>
                    <div class="cr-form-title">Detail Penyewa</div>
                    <div class="cr-form-subtitle">
                        {{ $car->brand }} {{ $car->name }} &mdash;
                        <span class="price">Rp {{ number_format($car->price_per_day, 0, ',', '.') }} / hari</span>
                    </div>
                </div>

                <div class="cr-form-body">

                    {{-- Error alert --}}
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

                    <form method="POST" action="{{ route('public.rentals.store') }}" id="crForm">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id }}">

                        {{-- Nama --}}
                        <div class="cr-group">
                            <label for="name" class="cr-label">
                                <i class="bi bi-person-fill"></i> Nama Lengkap
                            </label>
                            <input type="text" id="name" name="name"
                                class="cr-input" placeholder="Masukkan nama lengkap Anda"
                                value="{{ old('name') }}" required>
                        </div>

                        {{-- Email --}}
                        <div class="cr-group">
                            <label for="email" class="cr-label">
                                <i class="bi bi-envelope-fill"></i> Alamat Email
                            </label>
                            <input type="email" id="email" name="email"
                                class="cr-input" placeholder="email@contoh.com"
                                value="{{ old('email') }}" required>
                        </div>

                        {{-- Phone --}}
                        <div class="cr-group">
                            <label for="phone" class="cr-label">
                                <i class="bi bi-telephone-fill"></i> Nomor HP / WhatsApp
                            </label>
                            <input type="text" id="phone" name="phone"
                                class="cr-input" placeholder="08xx-xxxx-xxxx"
                                value="{{ old('phone') }}" required>
                        </div>

                        {{-- Address --}}
                        <div class="cr-group">
                            <label for="address" class="cr-label">
                                <i class="bi bi-geo-alt-fill"></i> Alamat Lengkap
                            </label>
                            <textarea id="address" name="address"
                                class="cr-input" rows="2"
                                placeholder="Jl. Nama Jalan No. 00, Kota, Provinsi"
                                required>{{ old('address') }}</textarea>
                        </div>

                        {{-- Dates --}}
                        <div class="cr-date-row cr-group">
                            <div>
                                <label for="start_date" class="cr-label">
                                    <i class="bi bi-calendar-event-fill"></i> Tanggal Mulai
                                </label>
                                <input type="date" id="start_date" name="start_date"
                                    class="cr-input" value="{{ old('start_date') }}" required>
                            </div>
                            <div>
                                <label for="end_date" class="cr-label">
                                    <i class="bi bi-calendar-check-fill"></i> Tanggal Selesai
                                </label>
                                <input type="date" id="end_date" name="end_date"
                                    class="cr-input" value="{{ old('end_date') }}" required>
                            </div>
                        </div>

                        {{-- Duration preview --}}
                        <div class="cr-duration-box hidden" id="crDurationBox">
                            <div class="cr-duration-pill">
                                <i class="bi bi-clock-fill"></i>
                                <span id="crDurationText">—</span>
                            </div>
                            <div class="cr-duration-price" id="crDurationPrice">—</div>
                        </div>

                        {{-- Notes --}}
                        <div class="cr-group">
                            <label for="notes" class="cr-label">
                                <i class="bi bi-chat-left-text-fill"></i> Catatan <span style="color:var(--muted);font-weight:500;">(opsional)</span>
                            </label>
                            <textarea id="notes" name="notes"
                                class="cr-input" rows="2"
                                placeholder="Contoh: butuh antar jemput, waktu pengambilan, dll.">{{ old('notes') }}</textarea>
                        </div>

                        {{-- Syarat & Ketentuan --}}
                        <div class="cr-terms-box">
                            <input type="checkbox" id="agree_terms" name="agree_terms"
                                class="cr-terms-checkbox" value="1"
                                {{ old('agree_terms') ? 'checked' : '' }} required>
                            <label for="agree_terms" class="cr-terms-label">
                                Saya telah membaca dan menyetujui
                                <a href="{{ route('terms') }}" target="_blank" rel="noopener">Syarat & Ketentuan</a> sewa mobil ini.
                            </label>
                        </div>

                        <button type="submit" class="cr-submit-btn" id="crSubmitBtn" disabled>
                            <i class="bi bi-send-check-fill"></i>
                            Ajukan Pemesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ══ SIDEBAR ══ --}}
        <div>
            <div class="cr-sidebar-card">
                <div class="cr-car-img">
                    @if ($car->photo)
                        <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->name }}" loading="lazy">
                    @else
                        <div class="cr-car-img-placeholder"><i class="bi bi-car-front"></i></div>
                    @endif
                    <div class="cr-car-price-tag">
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

                    <hr class="cr-sidebar-divider">

                    <div class="cr-price-row">
                        <span class="label">Harga per hari</span>
                        <span class="val">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                    </div>
                    <div class="cr-price-row" id="crSidebarDays" style="display:none;">
                        <span class="label">Durasi sewa</span>
                        <span class="val" id="crSidebarDaysVal">—</span>
                    </div>

                    <div class="cr-total-row">
                        <span class="label">Total Estimasi</span>
                        <span class="val" id="crSidebarTotal">
                            <small>Pilih tanggal</small>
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

<script>
(function () {
    var pricePerDay = {{ $car->price_per_day }};
    var startInput = document.getElementById('start_date');
    var endInput   = document.getElementById('end_date');
    var durationBox = document.getElementById('crDurationBox');
    var durationTxt = document.getElementById('crDurationText');
    var durationPrc = document.getElementById('crDurationPrice');
    var sidebarDaysRow = document.getElementById('crSidebarDays');
    var sidebarDaysVal = document.getElementById('crSidebarDaysVal');
    var sidebarTotal   = document.getElementById('crSidebarTotal');

    /* Default dates */
    var today = new Date();
    var tomorrow = new Date(today); tomorrow.setDate(tomorrow.getDate() + 1);
    var dayAfter = new Date(today); dayAfter.setDate(dayAfter.getDate() + 3);
    function fmt(d) { return d.toISOString().split('T')[0]; }
    startInput.min = fmt(tomorrow);
    endInput.min   = fmt(tomorrow);
    if (!startInput.value) startInput.value = fmt(tomorrow);
    if (!endInput.value)   endInput.value   = fmt(dayAfter);

    function formatRp(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function calc() {
        var s = startInput.value;
        var e = endInput.value;
        if (!s || !e) {
            durationBox.classList.add('hidden');
            sidebarDaysRow.style.display = 'none';
            sidebarTotal.innerHTML = '<small style="color:var(--muted)">Pilih tanggal</small>';
            return;
        }
        var ms = new Date(e) - new Date(s);
        var days = Math.round(ms / 86400000);
        if (days < 1) {
            durationBox.classList.add('hidden');
            sidebarDaysRow.style.display = 'none';
            sidebarTotal.innerHTML = '<small style="color:var(--danger,#EF4444)">Tanggal tidak valid</small>';
            return;
        }
        var total = days * pricePerDay;
        durationBox.classList.remove('hidden');
        durationTxt.textContent = days + ' hari sewa';
        durationPrc.textContent = formatRp(total);
        sidebarDaysRow.style.display = 'flex';
        sidebarDaysVal.textContent = days + ' hari';
        sidebarTotal.textContent = formatRp(total);
    }

    startInput.addEventListener('change', function () {
        /* bump end date if needed */
        var minEnd = new Date(this.value);
        minEnd.setDate(minEnd.getDate() + 1);
        endInput.min = fmt(minEnd);
        if (endInput.value && endInput.value <= this.value) {
            endInput.value = fmt(minEnd);
        }
        calc();
    });

    endInput.addEventListener('change', calc);
    calc(); /* initial */

    /* ── Syarat & Ketentuan: enable/disable tombol submit ── */
    var agreeCheckbox = document.getElementById('agree_terms');
    var submitBtn = document.getElementById('crSubmitBtn');

    function toggleSubmit() {
        submitBtn.disabled = !agreeCheckbox.checked;
    }
    toggleSubmit(); /* respect old('agree_terms') on validation-error reload */
    agreeCheckbox.addEventListener('change', toggleSubmit);
})();
</script>
@endsection