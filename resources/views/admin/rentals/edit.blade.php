@extends('layouts.admin')

@section('title', 'Edit Transaksi #' . $rental->id)

@push('styles')
<style>
.rf-page { max-width: 900px; margin: 0 auto; }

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
}

.rf-breadcrumb a { color: var(--navy-soft); text-decoration: none; transition: color var(--t-fast) var(--ease); }
.rf-breadcrumb a:hover { color: var(--orange-deep); }

.rf-title-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

.rf-title-icon {
    width: 36px; height: 36px;
    border-radius: var(--radius-md);
    background: var(--orange-light);
    color: var(--orange-deep);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.rf-title {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    color: var(--navy);
    letter-spacing: -.02em;
    margin: 0;
}

.rf-subtitle { font-size: 13.5px; color: var(--navy-muted); margin: 4px 0 0 46px; }

.rf-btn-back {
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

.rf-btn-back:hover { border-color: var(--orange); color: var(--orange-deep); transform: translateY(-1px); }

/* Status Current Badge */
.status-current-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    background: var(--orange-light);
    color: var(--orange-deep);
    border: 1px solid rgba(255,138,0,.3);
    vertical-align: middle;
}
.status-current-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--orange-deep);
    animation: rf-pulse 1.8s ease-in-out infinite;
}
@keyframes rf-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: .45; transform: scale(1.3); }
}

/* Alert */
.rf-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--danger-light);
    border: 1px solid rgba(239,68,68,.2);
    border-radius: var(--radius-lg);
    padding: 16px 20px;
    margin-bottom: 22px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}
.rf-alert-icon { font-size: 18px; color: var(--danger); flex-shrink: 0; }
.rf-alert-title { font-size: 14px; font-weight: 700; color: var(--danger); margin: 0 0 6px; }
.rf-alert ul { margin: 0; padding-left: 18px; font-size: 13.5px; color: #A5333A; line-height: 1.7; }

/* Layout: form + summary rail */
.rf-grid {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
    align-items: start;
}

@media (max-width: 900px) {
    .rf-grid { grid-template-columns: 1fr; }
}

/* Card */
.rf-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.rf-card-header {
    background: linear-gradient(135deg, #0A1628, #0F1F3D);
    padding: 22px 28px;
    position: relative; overflow: hidden;
}
.rf-card-header::before {
    content: ''; position: absolute; top: -60px; right: -60px;
    width: 200px; height: 200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(255,138,0,.18), transparent 70%);
    pointer-events: none;
}
.rf-card-header::after {
    content: ''; position: absolute; bottom: -40px; left: 30%;
    width: 140px; height: 140px; border-radius: 50%;
    background: radial-gradient(circle, rgba(20,184,166,.12), transparent 70%);
    pointer-events: none;
}
.rf-card-header-eyebrow {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: var(--orange); background: rgba(255,138,0,.12);
    border: 1px solid rgba(255,138,0,.25);
    padding: 4px 11px; border-radius: 999px; margin-bottom: 10px;
}
.rf-card-header-title {
    font-family: var(--font-display); font-weight: 800;
    font-size: 17px; color: #fff; margin: 0; position: relative; z-index: 1;
}
.rf-card-header-sub { font-size: 12.5px; color: rgba(255,255,255,.55); margin-top: 4px; position: relative; z-index: 1; }

.rf-card-body { padding: clamp(20px, 4vw, 32px); }

/* Form Fields */
.rf-field { animation: fadeUp var(--t-slow) both; }

.rf-label {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--navy-soft);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.rf-label i { color: var(--orange); font-size: 13px; }

.rf-input {
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 11px 14px;
    font-size: 14px;
    color: var(--navy);
    width: 100%;
    font-family: var(--font-body);
    transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease), background var(--t-fast) var(--ease);
}

select.rf-input {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2364748B' stroke-width='1.6' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
}

.rf-input:hover { border-color: #CBD0E6; }
.rf-input:focus {
    outline: none;
    background-color: var(--surface);
    border-color: var(--orange);
    box-shadow: 0 0 0 4px var(--orange-light);
}

.rf-info {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: var(--orange-light);
    border: 1px solid rgba(255,138,0,.25);
    border-radius: var(--radius-md);
    padding: 12px 16px;
    margin-bottom: 22px;
    font-size: 13px;
    color: var(--orange-deep);
}

.rf-info i { font-size: 15px; margin-top: 1px; flex-shrink: 0; }

.rf-section-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--navy-muted);
    border-bottom: 1px solid var(--border);
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.rf-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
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
    border-radius: var(--radius-md);
    font-size: 13.5px;
    font-weight: 700;
    font-family: var(--font-display);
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
    border: 1.5px solid var(--border);
    color: var(--navy-soft);
}
.rf-btn-secondary:hover { border-color: var(--navy-soft); color: var(--navy); transform: translateY(-1px); }

.rf-btn-primary {
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    color: #fff;
    box-shadow: 0 8px 20px -6px rgba(255,138,0,.5);
}
.rf-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(255,138,0,.65); color: #fff; }
.rf-btn-primary:active { transform: translateY(0); }
.rf-btn-primary:disabled { opacity: .75; cursor: progress; transform: none; }

.rf-btn .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.55);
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
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    animation: fadeUp var(--t-slow) 140ms var(--ease) both;
}

.rf-summary-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 14px;
    color: var(--navy);
}
.rf-summary-header i { color: var(--orange); }

.rf-summary-body { padding: 18px 22px; }

.rf-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: var(--navy-soft);
    padding: 8px 0;
}
.rf-summary-row + .rf-summary-row { border-top: 1px dashed var(--border); }
.rf-summary-row span:last-child { font-weight: 600; color: var(--navy); text-align: right; }

.rf-summary-total {
    margin-top: 12px;
    padding-top: 14px;
    border-top: 1.5px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: baseline;
}
.rf-summary-total-label { font-size: 12px; color: var(--navy-muted); text-transform: uppercase; letter-spacing: .05em; font-weight: 700; }
.rf-summary-total-value {
    font-family: var(--font-display);
    font-size: 20px;
    font-weight: 800;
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
    border-top: 1px dashed var(--border);
    font-size: 11.5px;
    line-height: 1.5;
    color: var(--navy-muted);
}
.rf-summary-note i { color: var(--orange); margin-top: 1px; flex-shrink: 0; }

@media (max-width: 768px) {
    .rf-header { flex-direction: column; align-items: stretch; }
    .rf-btn-back { align-self: flex-start; }
    .rf-actions { flex-direction: column-reverse; }
    .rf-btn { width: 100%; }
    .rf-subtitle { margin-left: 0; }
    .rf-summary { position: static; }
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