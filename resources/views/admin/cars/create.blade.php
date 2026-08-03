@extends('layouts.admin')

@section('title', 'Tambah Mobil')

@push('styles')
<style>
.cf {
    --cf-navy: var(--navy);
    --cf-navy-soft: var(--navy-soft);
    --cf-amber: var(--orange);
    --cf-amber-dark: var(--orange-deep);
    --cf-amber-tint: var(--orange-light);
    --cf-bg: var(--surface-2);
    --cf-line: var(--border);
    --cf-red: var(--danger);
    --cf-red-tint: var(--danger-light);
    --cf-font-display: var(--font-display);
    --cf-font-body: var(--font-body);
    font-family: var(--cf-font-body);
    color: var(--cf-navy);
}

.cf-page { max-width: 1100px; margin: 0 auto; }

.cf-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.cf-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--navy-muted);
    margin-bottom: 10px;
}

.cf-breadcrumb a { color: var(--navy-soft); text-decoration: none; transition: color var(--t-fast) var(--ease); }
.cf-breadcrumb a:hover { color: var(--orange-deep); }
.cf-breadcrumb i { font-size: 12px; }

.cf-title-row { display: flex; align-items: center; gap: 10px; }

.cf-title-icon {
    width: 36px; height: 36px;
    border-radius: var(--radius-md);
    background: var(--orange-light);
    color: var(--orange-deep);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.cf-title {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    color: var(--navy);
    letter-spacing: -.02em;
    margin: 0;
}

.cf-subtitle { font-size: 13.5px; color: var(--navy-muted); margin: 4px 0 0 46px; }

.cf-btn-back {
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

.cf-btn-back:hover { border-color: var(--orange); color: var(--orange-deep); transform: translateY(-1px); }

.cf-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--danger-light);
    border: 1px solid rgba(239,68,68,.2);
    border-radius: var(--radius-lg);
    padding: 16px 20px;
    margin-bottom: 22px;
    animation: fadeUp var(--t-mid) var(--ease) both;
}

.cf-alert-icon { font-size: 18px; color: var(--danger); flex-shrink: 0; margin-top: 1px; }
.cf-alert-body { flex: 1; min-width: 0; }
.cf-alert-title { font-size: 14px; font-weight: 700; color: var(--danger); margin: 0 0 6px; }
.cf-alert ul { margin: 0; padding-left: 18px; font-size: 13.5px; color: #A5333A; line-height: 1.7; }

.cf-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.cf-card-header {
    background: linear-gradient(135deg, #0A1628, #0F1F3D);
    padding: 22px 28px;
    position: relative; overflow: hidden;
}
.cf-card-header::before {
    content: ''; position: absolute; top: -60px; right: -60px;
    width: 200px; height: 200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(255,138,0,.18), transparent 70%);
    pointer-events: none;
}
.cf-card-header-eyebrow {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: var(--orange); background: rgba(255,138,0,.12);
    border: 1px solid rgba(255,138,0,.25);
    padding: 4px 11px; border-radius: 999px; margin-bottom: 10px;
}
.cf-card-header-title {
    font-family: var(--font-display); font-weight: 800;
    font-size: 17px; color: #fff; margin: 0; position: relative; z-index: 1;
}
.cf-card-header-sub { font-size: 12.5px; color: rgba(255,255,255,.55); margin-top: 4px; position: relative; z-index: 1; }
.cf-card-body { padding: clamp(20px, 4vw, 32px); }

.cf-card .form-label {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--navy-soft);
    margin-bottom: 8px;
    display: inline-block;
}

.cf-card .form-control,
.cf-card .form-select,
.cf-card textarea.form-control {
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 11px 14px;
    font-size: 14px;
    color: var(--navy);
    width: 100%;
    box-sizing: border-box;
    transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
}

.cf-card .form-control:hover, .cf-card .form-select:hover { border-color: #CBD0E6; }

.cf-card .form-control:focus, .cf-card .form-select:focus {
    outline: none;
    background: var(--surface);
    border-color: var(--orange);
    box-shadow: 0 0 0 4px var(--orange-light);
}

.cf-card .form-control.is-invalid, .cf-card .form-select.is-invalid {
    border-color: var(--danger);
    background: var(--danger-light);
}

.cf-card .invalid-feedback { font-size: 12.5px; color: var(--danger); margin-top: 6px; }
.cf-card .form-text { font-size: 12.5px; color: var(--navy-muted); margin-top: 6px; }
.cf-card .mb-3, .cf-card .mb-4, .cf-card .form-group { margin-bottom: 22px !important; }
.cf-card .row { margin-left: -12px; margin-right: -12px; }
.cf-card .row > [class*="col-"] { padding-left: 12px; padding-right: 12px; }
.cf-card input[type="file"].form-control { padding: 9px 14px; }
.cf-card .form-check { display: flex; align-items: center; gap: 8px; padding-left: 0; }
.cf-card .form-check-input { width: 18px; height: 18px; margin: 0; border-radius: 6px; border: 1.5px solid var(--border); cursor: pointer; }
.cf-card .form-check-input:checked { background-color: var(--orange); border-color: var(--orange-deep); }
.cf-card .form-check-label { font-size: 14px; color: var(--navy-soft); }

.cf-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
}

.cf-btn {
    position: relative;
    overflow: hidden;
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
    min-width: 140px;
    text-decoration: none;
}

.cf-btn-secondary {
    background: var(--surface);
    border: 1.5px solid var(--border);
    color: var(--navy-soft);
}
.cf-btn-secondary:hover { border-color: var(--navy-soft); color: var(--navy); transform: translateY(-1px); }

.cf-btn-primary {
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    color: #fff;
    box-shadow: 0 8px 20px -6px rgba(255,138,0,.5);
}
.cf-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(255,138,0,.65); color: #fff; }
.cf-btn-primary:active { transform: translateY(0); }

.cf-btn-primary .cf-spinner {
    display: none;
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: cfSpin 700ms linear infinite;
}
.cf-btn-primary.is-loading .cf-spinner { display: inline-block; }
.cf-btn-primary.is-loading .cf-btn-label { opacity: .85; }

@keyframes cfSpin { to { transform: rotate(360deg); } }

@media (max-width: 768px) {
    .cf-title { font-size: 19px; }
    .cf-subtitle { margin-left: 0; }
    .cf-title-row { flex-wrap: wrap; }
    .cf-card { border-radius: var(--radius-lg); }
    .cf-header { flex-direction: column; align-items: stretch; }
    .cf-btn-back { align-self: flex-start; }
    .cf-actions { flex-direction: column-reverse; }
    .cf-btn { width: 100%; }
}
</style>
@endpush

@section('content')
<div class="cf cf-page">
    {{-- Header --}}
    <div class="cf-header">
        <div>
            <div class="cf-breadcrumb">
                <a href="{{ route('admin.mobil.index') }}">Data Mobil</a>
                <i class="bi bi-chevron-right"></i>
                <span>Tambah</span>
            </div>
            <div class="cf-title-row">
                <div class="cf-title-icon"><i class="bi bi-car-front-fill"></i></div>
                <h1 class="cf-title">Tambah Mobil Baru</h1>
            </div>
            <p class="cf-subtitle">Lengkapi detail kendaraan untuk menambahkannya ke armada.</p>
        </div>
        <a href="{{ route('admin.mobil.index') }}" class="cf-btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- Error Alert --}}
    @if ($errors->any())
    <div class="cf-alert">
        <i class="bi bi-exclamation-circle-fill cf-alert-icon"></i>
        <div class="cf-alert-body">
            <p class="cf-alert-title">Periksa kembali isian berikut</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Form Card --}}
    <div class="cf-card">
        <div class="cf-card-header">
            <div class="cf-card-header-eyebrow"><i class="bi bi-car-front-fill"></i> Data Kendaraan</div>
            <div class="cf-card-header-title">Tambah Mobil Baru</div>
            <div class="cf-card-header-sub">Lengkapi detail kendaraan untuk menambahkan ke armada</div>
        </div>
        <div class="cf-card-body">
        <form method="POST" action="{{ route('admin.mobil.store') }}" enctype="multipart/form-data" id="cfCarForm">
            @csrf
            @include('admin.cars._form')

            <div class="cf-actions">
                <a href="{{ route('admin.mobil.index') }}" class="cf-btn cf-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="cf-btn cf-btn-primary" id="cfSubmitBtn">
                    <span class="cf-spinner"></span>
                    <span class="cf-btn-label"><i class="bi bi-floppy"></i> Simpan Mobil</span>
                </button>
            </div>
        </form>
        </div>{{-- cf-card-body --}}
    </div>
</div>

<script>
(function () {
    var form      = document.getElementById('cfCarForm');
    var submitBtn = document.getElementById('cfSubmitBtn');
    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;
        });
    }
})();
</script>
@endsection