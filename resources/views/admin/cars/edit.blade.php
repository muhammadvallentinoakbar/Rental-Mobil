@extends('layouts.admin')

@section('title', 'Edit Mobil — ' . $car->brand . ' ' . $car->name)

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<style>
/* ============================================================
   Rental Mobil Premium — Design Tokens (Emerald/Teal)
   Token --cf-* di sini disambungkan LANGSUNG ke token global
   layout (--orange, --navy, --surface, dst di layouts.admin)
   yang sudah theme-aware lewat [data-theme="dark"]. Jangan
   hardcode hex atau bikin blok dark-mode manual terpisah lagi —
   itu sumber bug sebelumnya (selector tidak match + palet beda).
   ============================================================ */
.cf {
    --cf-primary: var(--orange);
    --cf-primary-dark: var(--orange-deep);
    --cf-secondary: #14B8A6;
    --cf-accent: var(--warning);
    --cf-accent-dark: #D97706;
    --cf-dark: var(--navy);
    --cf-text-soft: var(--navy-soft);
    --cf-text-muted: var(--navy-muted);
    --cf-bg: var(--bg);
    --cf-surface: var(--surface);
    --cf-surface-2: var(--surface-2);
    --cf-line: var(--border);
    --cf-red: var(--danger);
    --cf-red-tint: var(--danger-light);
    --cf-primary-tint: var(--orange-light);
    --cf-radius-md: var(--radius-md);
    --cf-radius-lg: var(--radius-lg);
    --cf-radius-xl: var(--radius-xl);
    --cf-shadow-sm: var(--shadow-sm);
    --cf-shadow-md: var(--shadow-md);
    --cf-t-fast: var(--t-fast);
    --cf-t-mid: var(--t-mid);
    --cf-t-slow: var(--t-slow);
    --cf-ease: var(--ease);
    --cf-font-display: var(--font-display);
    --cf-font-body: var(--font-body);
    font-family: var(--cf-font-body);
    color: var(--cf-dark);
}

@keyframes cfFadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.cf-page { max-width: 1140px; margin: 0 auto; padding: 0 4px; }

/* Header */
.cf-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 28px;
    animation: cfFadeUp var(--cf-t-slow) var(--cf-ease) both;
}

.cf-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--cf-text-muted);
    margin-bottom: 12px;
}

.cf-breadcrumb a {
    color: var(--cf-primary);
    text-decoration: none;
    font-weight: 600;
    transition: color var(--cf-t-fast) var(--cf-ease);
}

.cf-breadcrumb a:hover { color: var(--cf-secondary); }
.cf-breadcrumb i { font-size: 11px; }

.cf-title-row { display: flex; align-items: center; gap: 12px; }

.cf-title-icon {
    width: 40px; height: 40px;
    border-radius: var(--cf-radius-md);
    background: linear-gradient(135deg, var(--cf-primary-tint), rgba(20,184,166,.18));
    color: var(--cf-primary);
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(15,118,110,.15);
}

.cf-title {
    font-family: var(--cf-font-display);
    font-size: 24px;
    font-weight: 700;
    color: var(--cf-dark);
    letter-spacing: -.02em;
    margin: 0;
}

.cf-subtitle {
    font-size: 13.5px;
    color: var(--cf-text-muted);
    margin: 6px 0 0 52px;
}

.cf-accent-bar {
    width: 44px;
    height: 4px;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--cf-primary), var(--cf-secondary));
    margin: 10px 0 0 52px;
}

.cf-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: var(--cf-radius-md);
    background: var(--cf-surface);
    border: 1.5px solid var(--cf-line);
    color: var(--cf-text-soft);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: var(--cf-shadow-sm);
    transition: all var(--cf-t-fast) var(--cf-ease);
    white-space: nowrap;
}

.cf-btn-back:hover {
    border-color: var(--cf-primary);
    color: var(--cf-primary);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15,118,110,.15);
}

/* Alert */
.cf-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--cf-red-tint);
    border: 1px solid rgba(239,68,68,.18);
    border-radius: var(--cf-radius-lg);
    padding: 18px 22px;
    margin-bottom: 24px;
    box-shadow: var(--cf-shadow-sm);
    animation: cfFadeUp var(--cf-t-mid) var(--cf-ease) both;
}

.cf-alert-icon { font-size: 18px; color: var(--cf-red); flex-shrink: 0; margin-top: 1px; }
.cf-alert-body { flex: 1; min-width: 0; }
.cf-alert-title { font-size: 14px; font-weight: 700; color: var(--cf-red); margin: 0 0 6px; }
.cf-alert ul { margin: 0; padding-left: 18px; font-size: 13.5px; color: var(--cf-red); line-height: 1.7; }

/* Card */
.cf-card {
    position: relative;
    background: var(--cf-surface);
    border: 1px solid var(--cf-line);
    border-radius: var(--cf-radius-xl);
    box-shadow: var(--cf-shadow-md);
    padding: clamp(24px, 4vw, 44px);
    animation: cfFadeUp var(--cf-t-slow) 80ms var(--cf-ease) both;
    transition: opacity var(--cf-t-mid) var(--cf-ease), background var(--cf-t-mid) var(--cf-ease), border-color var(--cf-t-mid) var(--cf-ease);
}

.cf-card.is-submitting { opacity: .6; pointer-events: none; }

/* Form overrides — untuk _form.blade.php */
.cf-card .form-label {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--cf-text-soft);
    margin-bottom: 8px;
    display: inline-block;
}

.cf-card .form-control,
.cf-card .form-select,
.cf-card textarea.form-control {
    background: var(--cf-surface-2);
    border: 1.5px solid var(--cf-line);
    border-radius: var(--cf-radius-md);
    padding: 12px 15px;
    font-size: 14px;
    color: var(--cf-dark);
    width: 100%;
    box-sizing: border-box;
    transition: border-color var(--cf-t-fast) var(--cf-ease), box-shadow var(--cf-t-fast) var(--cf-ease), background var(--cf-t-fast) var(--cf-ease);
}

.cf-card .form-control:hover, .cf-card .form-select:hover { border-color: var(--cf-text-muted); }

.cf-card .form-control:focus, .cf-card .form-select:focus {
    outline: none;
    background: var(--cf-surface);
    border-color: var(--cf-primary);
    box-shadow: 0 0 0 4px var(--cf-primary-tint);
}

.cf-card .form-control.is-invalid, .cf-card .form-select.is-invalid {
    border-color: var(--cf-red);
    background: var(--cf-red-tint);
}

.cf-card .invalid-feedback { font-size: 12.5px; color: var(--cf-red); margin-top: 6px; }
.cf-card .form-text { font-size: 12.5px; color: var(--cf-text-muted); margin-top: 6px; }
.cf-card .mb-3, .cf-card .mb-4, .cf-card .form-group { margin-bottom: 24px !important; }
.cf-card .row { margin-left: -12px; margin-right: -12px; }
.cf-card .row > [class*="col-"] { padding-left: 12px; padding-right: 12px; }
.cf-card input[type="file"].form-control { padding: 10px 15px; }

.cf-card .form-check { display: flex; align-items: center; gap: 8px; padding-left: 0; }
.cf-card .form-check-input {
    width: 18px; height: 18px;
    margin: 0;
    border-radius: 6px;
    border: 1.5px solid var(--cf-line);
    cursor: pointer;
    accent-color: var(--cf-primary);
}
.cf-card .form-check-input:checked { background-color: var(--cf-primary); border-color: var(--cf-primary-dark); }
.cf-card .form-check-label { font-size: 14px; color: var(--cf-text-soft); }

/* Actions */
.cf-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid var(--cf-line);
    flex-wrap: wrap;
}

.cf-btn {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 26px;
    border-radius: var(--cf-radius-md);
    font-size: 13.5px;
    font-weight: 700;
    font-family: var(--cf-font-display);
    border: none;
    cursor: pointer;
    transition: all var(--cf-t-fast) var(--cf-ease);
    min-width: 150px;
    text-decoration: none;
}

.cf-btn-secondary {
    background: var(--cf-surface);
    border: 1.5px solid var(--cf-line);
    color: var(--cf-text-soft);
}
.cf-btn-secondary:hover { border-color: var(--cf-text-muted); color: var(--cf-dark); transform: translateY(-2px); }

.cf-btn-primary {
    background: linear-gradient(135deg, var(--cf-primary), var(--cf-secondary));
    color: #fff;
    box-shadow: 0 10px 24px -6px rgba(15,118,110,.5);
}
.cf-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 32px -6px rgba(15,118,110,.6); color: #fff; }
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
    .cf-title { font-size: 20px; }
    .cf-subtitle, .cf-accent-bar { margin-left: 0; }
    .cf-title-row { flex-wrap: wrap; }
    .cf-card { border-radius: var(--cf-radius-lg); }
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
                <span>Edit</span>
            </div>
            <div class="cf-title-row">
                <div class="cf-title-icon"><i class="bi bi-pencil-fill"></i></div>
                <h1 class="cf-title">Edit Mobil</h1>
            </div>
            <p class="cf-subtitle">Perbarui detail dan ketersediaan kendaraan ini.</p>
            <div class="cf-accent-bar"></div>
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
    <div class="cf-card" id="cfCarCard">
        <form method="POST" action="{{ route('admin.mobil.update', $car) }}" enctype="multipart/form-data" id="cfCarForm">
            @csrf
            @method('PUT')
            @include('admin.cars._form')

            <div class="cf-actions">
                <a href="{{ route('admin.mobil.index') }}" class="cf-btn cf-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="cf-btn cf-btn-primary" id="cfSubmitBtn">
                    <span class="cf-spinner"></span>
                    <span class="cf-btn-label"><i class="bi bi-floppy"></i> Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var form      = document.getElementById('cfCarForm');
    var submitBtn = document.getElementById('cfSubmitBtn');
    var card      = document.getElementById('cfCarCard');

    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;
            if (card) card.classList.add('is-submitting');
        });
    }
})();
</script>
@endsection