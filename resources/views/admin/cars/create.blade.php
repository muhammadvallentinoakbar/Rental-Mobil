@extends('layouts.admin')

@section('title', 'Tambah Mobil')

@push('styles')
<style>
/* Scope sengaja dinamai .cfw (car-form-wrapper), BUKAN .cf — partial
   admin.cars._form sudah memakai scope .cf sendiri (lengkap dengan hero,
   kartu bersegmen, dan tombol submit di preview card-nya). Memakai nama
   scope yang sama di sini akan bentrok dengan aturan .cf-actions/.cf-card
   milik partial dan bisa saling menimpa. Halaman ini HANYA menyediakan
   chrome tipis di luar form: breadcrumb, tombol kembali, dan alert error.

   Update: gaya dirapikan ke arah apple.com — flat, tanpa shadow berlebih,
   pill button, tipografi SF Pro, whitespace lega. Warna aksen tetap
   memakai token tema situs (--orange / --orange-deep) supaya konsisten
   dengan halaman admin lain dan dark mode tetap ikut otomatis. Tetap
   hanya menyentuh shell ini, tidak menyentuh partial _form. */
.cfw {
    font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", var(--font-body), sans-serif;
    letter-spacing: -0.011em;
    -webkit-font-smoothing: antialiased;
    color: var(--navy);
    max-width: 100%;
    margin: 0;
}

.cfw-crumbs {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.cfw-crumb-trail {
    display: flex;
    align-items: center;
    gap: 8px;
}

.cfw-crumb-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 590;
    color: var(--navy-soft);
    text-decoration: none;
    transition: color var(--t-fast) var(--ease);
}
.cfw-crumb-link:hover { color: var(--orange-deep); }

.cfw-crumb-sep { font-size: 11px; color: var(--navy-muted); }
.cfw-crumb-current { font-size: 13px; font-weight: 590; color: var(--navy); }

.cfw-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: 980px;
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--navy-soft);
    font-size: 13px;
    font-weight: 590;
    text-decoration: none;
    transition: border-color var(--t-fast) var(--ease), color var(--t-fast) var(--ease);
    white-space: nowrap;
}
.cfw-btn-back:hover { border-color: var(--navy-soft); color: var(--navy); }

.cfw-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--danger-light);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 24px;
    animation: fadeUp var(--t-mid) var(--ease) both;
}
.cfw-alert-icon { font-size: 17px; color: var(--danger); flex-shrink: 0; margin-top: 1px; }
.cfw-alert-body { flex: 1; min-width: 0; }
.cfw-alert-title { font-size: 14px; font-weight: 600; color: var(--danger); margin: 0 0 6px; }
.cfw-alert ul { margin: 0; padding-left: 18px; font-size: 13.5px; color: var(--danger); line-height: 1.7; }

@media (max-width: 768px) {
    .cfw-crumbs { flex-direction: column; align-items: flex-start; }
    .cfw-btn-back { align-self: flex-start; }
}
</style>
@endpush

@section('content')
<div class="cfw">
    {{-- Breadcrumb + back link --}}
    <div class="cfw-crumbs">
        <div class="cfw-crumb-trail">
            <a href="{{ route('admin.mobil.index') }}" class="cfw-crumb-link">
                <i class="bi bi-car-front-fill"></i> Data Mobil
            </a>
            <i class="bi bi-chevron-right cfw-crumb-sep"></i>
            <span class="cfw-crumb-current">Tambah Mobil</span>
        </div>
        <a href="{{ route('admin.mobil.index') }}" class="cfw-btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- Error Alert --}}
    @if ($errors->any())
    <div class="cfw-alert">
        <i class="bi bi-exclamation-circle-fill cfw-alert-icon"></i>
        <div class="cfw-alert-body">
            <p class="cfw-alert-title">Periksa kembali isian berikut</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Form: hero, kartu bersegmen, preview, dan tombol submit disediakan
         oleh partial admin.cars._form di bawah ini. --}}
    <form method="POST" action="{{ route('admin.mobil.store') }}" enctype="multipart/form-data" id="cfwCarForm">
        @csrf
        @include('admin.cars._form')
    </form>
</div>
@endsection