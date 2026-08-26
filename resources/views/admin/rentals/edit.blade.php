@extends('layouts.admin')

@section('title', 'Edit Transaksi #' . $rental->id)

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   EDIT TRANSAKSI — Apple-inspired minimal design
   (route, name field, id JS tetap sama)
═══════════════════════════════════════════════ */
.rf-page {
    max-width: 100%; margin: 0;
    font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", var(--font-body), sans-serif;
    letter-spacing: -0.011em;
    -webkit-font-smoothing: antialiased;
}

.rf-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.rf-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--navy-muted);
    margin-bottom: 10px;
    font-weight: 450;
}

.rf-breadcrumb a { color: var(--navy-soft); text-decoration: none; transition: color var(--t-fast) var(--ease); }
.rf-breadcrumb a:hover { color: var(--orange-deep); }

.rf-title-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

.rf-title-icon {
    width: 34px; height: 34px;
    border-radius: 10px;
    background: var(--surface-2);
    color: var(--navy);
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}

.rf-title {
    font-weight: 650;
    font-size: 22px;
    color: var(--navy);
    letter-spacing: -.02em;
    margin: 0;
}

.rf-subtitle { font-size: 13.5px; color: var(--navy-muted); margin: 4px 0 0 44px; font-weight: 450; }

.rf-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: 980px;
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--navy-soft);
    font-size: 13.5px;
    font-weight: 590;
    text-decoration: none;
    transition: all var(--t-fast) var(--ease);
    white-space: nowrap;
}

.rf-btn-back:hover { border-color: var(--navy-soft); color: var(--navy); }

/* Status Current Badge */
.status-current-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 590;
    padding: 5px 12px;
    border-radius: 980px;
    background: var(--orange-light);
    color: var(--orange-deep);
    border: none;
    vertical-align: middle;
}
.status-current-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--orange-deep);
}

/* Alert */
.rf-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--danger-light);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 22px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}
.rf-alert-icon { font-size: 17px; color: var(--danger); flex-shrink: 0; }
.rf-alert-title { font-size: 14px; font-weight: 600; color: var(--danger); margin: 0 0 6px; }
.rf-alert ul { margin: 0; padding-left: 18px; font-size: 13.5px; color: var(--danger); line-height: 1.7; }

/* Layout: form + summary rail */
.rf-grid {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 24px;
    align-items: start;
}

@media (max-width: 1100px) {
    .rf-grid { grid-template-columns: 1fr; }
}

/* Card */
.rf-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 22px;
    box-shadow: none;
    overflow: hidden;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.rf-card-header {
    background: #101014;
    padding: 22px 28px;
    position: relative;
}

.rf-card-header-eyebrow {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; font-weight: 590;
    color: rgba(255,255,255,.55);
    padding: 0; margin-bottom: 10px;
}
.rf-card-header-title {
    font-weight: 650;
    font-size: 17px; color: #fff; margin: 0; letter-spacing: -.01em;
}
.rf-card-header-sub { font-size: 12.5px; color: rgba(255,255,255,.5); margin-top: 4px; }

.rf-card-body { padding: clamp(24px, 3vw, 36px); }

/* Form Fields */
.rf-field { animation: fadeUp var(--t-slow) both; }

.rf-label {
    font-size: 12.5px;
    font-weight: 590;
    color: var(--navy-muted);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.rf-label i { color: var(--navy-muted); font-size: 12.5px; }

.rf-input {
    background: var(--bg, var(--surface-2));
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 11px 14px;
    font-size: 14px;
    font-weight: 450;
    color: var(--navy);
    width: 100%;
    font-family: inherit;
    transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
}

select.rf-input {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238A8A8E' stroke-width='1.6' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
}

.rf-input:hover { border-color: var(--navy-soft, var(--border)); }
.rf-input:focus {
    outline: none;
    border-color: var(--orange);
    box-shadow: 0 0 0 4px var(--orange-light);
}

.rf-info {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px 16px;
    margin-bottom: 22px;
    font-size: 13px;
    color: var(--navy-muted);
}

.rf-info i { font-size: 14px; margin-top: 1px; flex-shrink: 0; color: var(--orange-deep); }

.rf-section-label {
    font-size: 11px;
    font-weight: 590;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--navy-muted);
    border-bottom: 1px solid var(--border);
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.rf-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
}

.rf-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 980px;
    font-size: 13.5px;
    font-weight: 590;
    border: none;
    cursor: pointer;
    transition: all var(--t-fast) var(--ease);
    min-width: 130px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.rf-btn-secondary {
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--navy-soft);
}
.rf-btn-secondary:hover { border-color: var(--navy-soft); color: var(--navy); }

.rf-btn-primary {
    background: var(--orange);
    color: #fff;
    box-shadow: none;
}
.rf-btn-primary:hover { background: var(--orange-deep); color: #fff; }
.rf-btn-primary:active { transform: scale(.985); }
.rf-btn-primary:disabled { opacity: .75; cursor: progress; }

.rf-btn .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.4);
    transform: scale(0);
    animation: rf-ripple 600ms ease-out;
    pointer-events: none;
}
@keyframes rf-ripple {
    to { transform: scale(2.6); opacity: 0; }
}

.rf-spinner {
    width: 14px; height: 14px;
    border: 2px solid rgba(255,255,255,.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: rf-spin .6s linear infinite;
}
@keyframes rf-spin { to { transform: rotate(360deg); } }

/* Summary rail */
.rf-summary {
    position: sticky;
    top: 20px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 22px;
    box-shadow: none;
    overflow: hidden;
    animation: fadeUp var(--t-slow) 140ms var(--ease) both;
}

.rf-summary-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 14px;
    color: var(--navy);
}
.rf-summary-header i { color: var(--navy-muted); font-size: 14px; }

.rf-summary-body { padding: 18px 22px; }

.rf-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: var(--navy-muted);
    padding: 8px 0;
    font-weight: 450;
}
.rf-summary-row + .rf-summary-row { border-top: 1px solid var(--border); }
.rf-summary-row span:last-child { font-weight: 590; color: var(--navy); text-align: right; }

.rf-summary-total {
    margin-top: 12px;
    padding-top: 14px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: baseline;
}
.rf-summary-total-label { font-size: 12px; color: var(--navy-muted); font-weight: 590; }
.rf-summary-total-value {
    font-size: 20px;
    font-weight: 650;
    color: var(--orange-deep);
}

.rf-summary-empty {
    font-size: 13px;
    color: var(--navy-muted);
    text-align: center;
    padding: 10px 0 4px;
}

.rf-summary-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid var(--border);
    font-size: 11.5px;
    line-height: 1.5;
    color: var(--navy-muted);
}
.rf-summary-note i { color: var(--navy-muted); margin-top: 1px; flex-shrink: 0; }

@media (max-width: 1100px) {
    .rf-summary { position: static; }
}

@media (max-width: 768px) {
    .rf-header { flex-direction: column; align-items: stretch; }
    .rf-btn-back { align-self: flex-start; }
    .rf-actions { flex-direction: column-reverse; }
    .rf-btn { width: 100%; }
    .rf-subtitle { margin-left: 0; }
}
</style>
@endpush

@section('content')
<div class="rf-page">
    {{-- Header --}}
    <div class="rf-header">
        <div>
            <div class="rf-breadcrumb">
                <a href="{{ route('admin.transaksi.index') }}">Transaksi</a>
                <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                <span>Edit #{{ $rental->id }}</span>
            </div>
            <div class="rf-title-row">
                <div class="rf-title-icon"><i class="bi bi-pencil-square"></i></div>
                <h1 class="rf-title">Edit Transaksi</h1>
                <span class="status-current-badge">{{ str_replace('_', ' ', ucfirst($rental->status)) }}</span>
            </div>
            <p class="rf-subtitle">Invoice: {{ $rental->invoice_number }}</p>
        </div>
        <a href="{{ route('admin.transaksi.index') }}" class="rf-btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
    <div class="rf-alert">
        <i class="bi bi-exclamation-circle-fill rf-alert-icon"></i>
        <div>
            <p class="rf-alert-title">Periksa isian berikut</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="rf-grid">
        {{-- Form Card --}}
        <div class="rf-card">
            <div class="rf-card-header">
                <div class="rf-card-header-eyebrow"><i class="bi bi-pencil-square"></i> Edit Transaksi</div>
                <div class="rf-card-header-title">{{ $rental->invoice_number }}</div>
                <div class="rf-card-header-sub">Perbarui data penyewa, kendaraan, dan periode sewa</div>
            </div>
            <div class="rf-card-body">
            <form method="POST" action="{{ route('admin.transaksi.update', $rental) }}" id="rfForm">
                @csrf
                @method('PUT')

                <p class="rf-section-label"><i class="bi bi-person-circle"></i> Informasi Penyewa & Kendaraan</p>

                <div class="row g-3 mb-3">
                    <div class="col-md-6 rf-field" style="animation-delay:40ms">
                        <label class="rf-label"><i class="bi bi-person-circle"></i> Penyewa</label>
                        <select name="renter_id" class="rf-input" required>
                            @foreach ($renters as $renter)
                            <option value="{{ $renter->id }}" {{ old('renter_id', $rental->renter_id) == $renter->id ? 'selected' : '' }}>
                                {{ $renter->name }} ({{ $renter->email }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 rf-field" style="animation-delay:90ms">
                        <label class="rf-label"><i class="bi bi-car-front-fill"></i> Mobil</label>
                        <select name="car_id" id="rfCarSelect" class="rf-input" required>
                            @foreach ($cars as $car)
                            <option
                                value="{{ $car->id }}"
                                data-price="{{ $car->price_per_day }}"
                                data-label="{{ $car->brand }} {{ $car->name }}"
                                {{ old('car_id', $rental->car_id) == $car->id ? 'selected' : '' }}>
                                {{ $car->brand }} {{ $car->name }} — Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <p class="rf-section-label" style="margin-top:8px;"><i class="bi bi-calendar3"></i> Periode & Status</p>

                <div class="row g-3 mb-3">
                    <div class="col-md-6 rf-field" style="animation-delay:140ms">
                        <label class="rf-label"><i class="bi bi-calendar-event"></i> Tanggal Mulai</label>
                        <input type="date" name="start_date" id="rfStartDate" class="rf-input"
                               value="{{ old('start_date', $rental->start_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6 rf-field" style="animation-delay:180ms">
                        <label class="rf-label"><i class="bi bi-calendar-check"></i> Tanggal Selesai</label>
                        <input type="date" name="end_date" id="rfEndDate" class="rf-input"
                               value="{{ old('end_date', $rental->end_date->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="mb-3 rf-field" style="animation-delay:220ms">
                    <label class="rf-label"><i class="bi bi-flag"></i> Status Transaksi</label>
                    <select name="status" class="rf-input" required>
                        @foreach (['menunggu', 'diproses', 'sedang_disewa', 'selesai', 'dibatalkan'] as $status)
                        <option value="{{ $status }}" {{ old('status', $rental->status) == $status ? 'selected' : '' }}>
                            {{ str_replace('_', ' ', ucfirst($status)) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 rf-field" style="animation-delay:260ms">
                    <label class="rf-label"><i class="bi bi-chat-left-text"></i> Catatan (Opsional)</label>
                    <textarea name="notes" class="rf-input" rows="3" style="resize:vertical;">{{ old('notes', $rental->notes) }}</textarea>
                </div>

                <div class="rf-info">
                    <i class="bi bi-lightbulb-fill"></i>
                    <span>Total harga akan dihitung ulang otomatis dari harga mobil yang dipilih dan durasi sewa.</span>
                </div>

                <div class="rf-actions">
                    <a href="{{ route('admin.transaksi.index') }}" class="rf-btn rf-btn-secondary">Batal</a>
                    <button type="submit" class="rf-btn rf-btn-primary" id="rfSubmitBtn">
                        <i class="bi bi-floppy"></i> <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
            </div>{{-- rf-card-body --}}
        </div>

        {{-- Summary rail (visual preview only — actual total is computed server-side on submit) --}}
        <aside class="rf-summary">
            <div class="rf-summary-header"><i class="bi bi-calculator"></i> Estimasi Biaya</div>
            <div class="rf-summary-body" id="rfSummaryBody">
                <p class="rf-summary-empty">Pilih mobil & tanggal sewa untuk melihat estimasi.</p>
            </div>
        </aside>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const carSelect = document.getElementById('rfCarSelect');
    const startInput = document.getElementById('rfStartDate');
    const endInput = document.getElementById('rfEndDate');
    const summaryBody = document.getElementById('rfSummaryBody');
    const form = document.getElementById('rfForm');
    const submitBtn = document.getElementById('rfSubmitBtn');

    function formatRupiah(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function renderSummary() {
        const opt = carSelect.options[carSelect.selectedIndex];
        const price = opt ? parseFloat(opt.getAttribute('data-price')) : null;
        const label = opt ? opt.getAttribute('data-label') : null;
        const start = startInput.value ? new Date(startInput.value) : null;
        const end = endInput.value ? new Date(endInput.value) : null;

        if (!price || !label) {
            summaryBody.innerHTML = '<p class="rf-summary-empty">Pilih mobil & tanggal sewa untuk melihat estimasi.</p>';
            return;
        }

        let days = null;
        if (start && end && end > start) {
            days = Math.round((end - start) / (1000 * 60 * 60 * 24));
        }

        let html = ''
            + '<div class="rf-summary-row"><span>Mobil</span><span>' + label + '</span></div>'
            + '<div class="rf-summary-row"><span>Harga / hari</span><span>' + formatRupiah(price) + '</span></div>';

        if (days) {
            html += '<div class="rf-summary-row"><span>Durasi</span><span>' + days + ' hari</span></div>'
                + '<div class="rf-summary-total">'
                +   '<span class="rf-summary-total-label">Estimasi Total</span>'
                +   '<span class="rf-summary-total-value">' + formatRupiah(price * days) + '</span>'
                + '</div>';
        } else {
            html += '<p class="rf-summary-empty" style="margin-top:6px;">Lengkapi tanggal mulai & selesai untuk estimasi total.</p>';
        }

        html += '<p class="rf-summary-note"><i class="bi bi-info-circle-fill"></i> Angka di atas hanya pratinjau. Total resmi tetap dihitung ulang oleh sistem saat perubahan disimpan.</p>';

        summaryBody.innerHTML = html;
    }

    [carSelect, startInput, endInput].forEach(function (el) {
        el.addEventListener('change', renderSummary);
    });
    renderSummary();

    // Ripple + loading state on submit
    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="rf-spinner"></span> <span>Menyimpan...</span>';
    });

    document.querySelectorAll('.rf-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const rect = btn.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.className = 'ripple';
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            btn.appendChild(ripple);
            setTimeout(function () { ripple.remove(); }, 600);
        });
    });
})();
</script>
@endpush
@endsection