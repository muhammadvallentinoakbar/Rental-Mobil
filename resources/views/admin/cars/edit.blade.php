@extends('layouts.admin')

@section('title', 'Edit Mobil — ' . $car->brand . ' ' . $car->name)

@push('styles')
<style>
/* ============================================================
   Shell halaman Edit Mobil — SENGAJA MINIMAL.
   Desain utama (hero, split layout, preview, tombol aksi) sudah
   sepenuhnya ditangani oleh admin.cars._form (dipakai bareng
   create & edit). Shell ini hanya menyediakan breadcrumb, tombol
   kembali, dan alert error di ATAS partial tersebut.

   PENTING: semua class di sini pakai prefix "cfw-" (Car Form
   Wrapper) yang unik — TIDAK BOLEH disamakan dengan class "cf-*"
   di dalam _form.blade.php (mis. .cf-hero, .cf-actions,
   .cf-btn-primary, .cf-btn-secondary sudah dipakai di sana).
   Karena CSS di kedua file bersifat global (bukan scoped), nama
   yang sama akan saling menimpa gaya satu sama lain. Jangan
   menambahkan komponen visual besar (hero/card/actions) lagi di
   shell ini — taruh di _form.blade.php supaya satu sumber desain.

   Update: gaya dirapikan ke arah apple.com — flat, pill button,
   tipografi SF Pro, whitespace lega. Warna aksen tetap memakai
   token tema situs (--orange / --orange-deep) supaya konsisten
   dengan halaman admin lain (termasuk Tambah Mobil) dan dark
   mode tetap ikut otomatis. Halaman juga dilebarkan full-width
   supaya sepadan dengan shell Tambah Mobil. Tetap hanya
   menyentuh shell ini.
   ============================================================ */
.cfw-page {
    max-width: 100%;
    margin: 0;
    padding: 0 4px clamp(24px, 6vw, 40px);
    font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", var(--font-body), sans-serif;
    letter-spacing: -0.011em;
    -webkit-font-smoothing: antialiased;
}

@keyframes cfwFadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

.cfw-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 22px;
    animation: cfwFadeUp .35s ease both;
}

.cfw-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--navy-muted);
    font-weight: 450;
}

.cfw-breadcrumb a {
    color: var(--navy-soft);
    text-decoration: none;
    font-weight: 590;
    transition: color .18s ease;
}
.cfw-breadcrumb a:hover { color: var(--orange-deep); }
.cfw-breadcrumb i { font-size: 10px; opacity: .7; }
.cfw-breadcrumb strong { color: var(--navy); font-weight: 590; }

.cfw-back {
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
    box-shadow: none;
    transition: border-color .18s ease, color .18s ease;
    white-space: nowrap;
}
.cfw-back:hover {
    border-color: var(--navy-soft);
    color: var(--navy);
    transform: none;
}

.cfw-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--danger-light);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 22px;
    box-shadow: none;
    animation: cfwFadeUp .3s ease both;
}
.cfw-alert-icon { font-size: 17px; color: var(--danger); flex-shrink: 0; margin-top: 1px; }
.cfw-alert-body { flex: 1; min-width: 0; }
.cfw-alert-title { font-size: 13.5px; font-weight: 600; color: var(--danger); margin: 0 0 6px; }
.cfw-alert ul { margin: 0; padding-left: 18px; font-size: 13px; color: var(--danger); line-height: 1.7; }

@media (max-width: 768px) {
    .cfw-page { padding-left: 0; padding-right: 0; }
    .cfw-topbar { flex-direction: column; align-items: stretch; }
    .cfw-back { justify-content: center; }
}

@media (prefers-reduced-motion: reduce) {
    .cfw-topbar, .cfw-alert { animation: none !important; }
    .cfw-back:hover { transform: none; }
}
</style>
@endpush

@section('content')

<div class="cfw-page">
    {{-- Top bar: breadcrumb + kembali. Hero utama ada di dalam partial di bawah. --}}
    <div class="cfw-topbar">
        <div class="cfw-breadcrumb">
            <a href="{{ route('admin.mobil.index') }}">Data Mobil</a>
            <i class="bi bi-chevron-right"></i>
            <strong>{{ $car->brand }} {{ $car->name }}</strong>
        </div>
        <a href="{{ route('admin.mobil.index') }}" class="cfw-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    {{-- Error alert --}}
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

    {{-- Form utama: seluruh hero, split layout, preview, dan tombol aksi
         datang dari partial ini (shared dengan halaman create). --}}
    <form method="POST" action="{{ route('admin.mobil.update', $car) }}" enctype="multipart/form-data" id="cfwCarForm">
        @csrf
        @method('PUT')
        @include('admin.cars._form')
    </form>
</div>
@endsection