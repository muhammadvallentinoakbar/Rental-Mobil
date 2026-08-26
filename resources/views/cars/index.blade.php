@extends('layouts.app')

@section('title', 'Armada Kendaraan — DriveX Premium Car Rental')
@section('meta_description', 'Temukan kendaraan premium pilihan Anda di DriveX. Armada lengkap, terawat, dan siap diantar ke lokasi Anda.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════════════════
   DRIVEX ARMADA — World-class fleet listing
   Inspired by: Tesla × Airbnb × Booking.com × Apple
══════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; }

.fl-page {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f5f5f7;
    color: #111;
    line-height: 1.5;
}
[data-theme="dark"] .fl-page { background: #0a0a0a; color: #f0f0f0; }

/* ── REVEAL ── */
.fl-reveal {
    opacity: 0; transform: translateY(24px);
    transition: opacity .75s cubic-bezier(.16,1,.3,1), transform .75s cubic-bezier(.16,1,.3,1);
}
.fl-reveal.fl-in { opacity: 1; transform: none; }
.fl-d1 { transition-delay: .08s; }
.fl-d2 { transition-delay: .16s; }
.fl-d3 { transition-delay: .24s; }
@media (prefers-reduced-motion: reduce) {
    .fl-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
}

/* ══════════════════════════════════════════
   HERO — Cinematic dark
══════════════════════════════════════════ */
.fl-hero {
    background: #000;
    padding: 96px 0 80px;
    position: relative; overflow: hidden;
}

/* Subtle noise texture overlay */
.fl-hero::before {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 70% -20%, rgba(0,113,227,.18) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at -10% 100%, rgba(0,80,160,.12) 0%, transparent 55%);
    pointer-events: none;
}

.fl-hero-inner {
    position: relative; z-index: 2;
    display: flex; align-items: flex-end;
    justify-content: space-between; flex-wrap: wrap; gap: 32px;
}

.fl-hero-eyebrow {
    font-size: 12px; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: rgba(255,255,255,.45);
    margin-bottom: 14px;
}

.fl-hero h1 {
    font-size: clamp(36px, 5.5vw, 72px);
    font-weight: 800; letter-spacing: -.04em; line-height: .96;
    margin: 0 0 18px;
    background: linear-gradient(135deg, #fff 40%, rgba(255,255,255,.65) 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}

.fl-hero-sub {
    font-size: 17px; color: rgba(255,255,255,.52); margin: 0;
    font-weight: 400; max-width: 440px; line-height: 1.6;
}

/* Stats on hero right */
.fl-hero-stats {
    display: flex; align-items: center; gap: 32px; flex-shrink: 0;
}
.fl-stat { text-align: right; }
.fl-stat-num {
    font-size: 42px; font-weight: 800; letter-spacing: -.04em;
    color: #fff; line-height: 1;
}
.fl-stat-lbl { font-size: 12px; color: rgba(255,255,255,.4); margin-top: 4px; font-weight: 500; }

/* Mobile filter toggle */
.fl-filter-toggle {
    display: none; align-items: center; gap: 8px;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
    color: #fff; font-weight: 600; font-size: 13px;
    padding: 10px 18px; border-radius: 999px; cursor: pointer;
    transition: background .2s;
}
.fl-filter-toggle:hover { background: rgba(255,255,255,.14); color: #fff; }
@media (max-width: 991px) { .fl-filter-toggle { display: inline-flex; } }

/* ── ACTIVE FILTER CHIPS ── */
.fl-chips {
    display: none; align-items: center; gap: 8px; flex-wrap: wrap;
    padding: 14px 18px; background: #fff;
    border: 1px solid rgba(0,0,0,.08); border-radius: 16px;
    margin-bottom: 24px;
}
[data-theme="dark"] .fl-chips { background: #1a1a1a; border-color: rgba(255,255,255,.08); }
.fl-chips.active { display: flex; }
.fl-chips-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: #86868b; }
.fl-chip {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12.5px; font-weight: 600; color: #0071e3;
    background: rgba(0,113,227,.08); border: 1px solid rgba(0,113,227,.18);
    padding: 5px 12px; border-radius: 999px;
}
.fl-chip a { color: inherit; margin-left: 2px; text-decoration: none; opacity: .6; transition: opacity .15s; }
.fl-chip a:hover { opacity: 1; }
.fl-chips-clear { font-size: 12px; font-weight: 700; color: #86868b; text-decoration: none; margin-left: auto; transition: color .15s; }
.fl-chips-clear:hover { color: #ff3b30; }

/* ══════════════════════════════════════════
   LAYOUT
══════════════════════════════════════════ */
.fl-body { padding: 48px 0 100px; }
@media (max-width: 768px) { .fl-body { padding: 32px 0 72px; } }

.fl-wrap { max-width: 1280px; margin: 0 auto; padding: 0 24px; }

.fl-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 32px; align-items: start;
}
@media (max-width: 1024px) { .fl-layout { grid-template-columns: 260px 1fr; gap: 24px; } }
@media (max-width: 991px) { .fl-layout { grid-template-columns: 1fr; } }

/* ══════════════════════════════════════════
   SIDEBAR FILTER
══════════════════════════════════════════ */
.fl-sidebar { position: sticky; top: 80px; }
@media (max-width: 991px) { .fl-sidebar { position: static; display: none; }
    .fl-sidebar.is-open { display: block; } }

.fl-filter-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 20px; overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.04);
}
[data-theme="dark"] .fl-filter-card { background: #1a1a1a; border-color: rgba(255,255,255,.08); }

.fl-filter-top {
    padding: 18px 22px;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid rgba(0,0,0,.07);
}
[data-theme="dark"] .fl-filter-top { border-bottom-color: rgba(255,255,255,.07); }
.fl-filter-top h6 { font-size: 14px; font-weight: 700; margin: 0; letter-spacing: -.01em; }
[data-theme="dark"] .fl-filter-top h6 { color: #f0f0f0; }
.fl-filter-reset { font-size: 12px; font-weight: 600; color: #0071e3; text-decoration: none; }
.fl-filter-reset:hover { text-decoration: underline; }

.fl-filter-body { padding: 20px 22px; }

.fl-field { margin-bottom: 20px; }
.fl-field:last-child { margin-bottom: 0; }
.fl-field-label {
    display: block; font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .07em;
    color: #86868b; margin-bottom: 8px;
}

.fl-input {
    width: 100%; padding: 11px 14px;
    background: #f5f5f7; border: 1px solid rgba(0,0,0,.08);
    border-radius: 12px; font-size: 14px; font-family: inherit; color: #111;
    appearance: none; outline: none;
    transition: border-color .2s, box-shadow .2s;
}
[data-theme="dark"] .fl-input { background: #2a2a2a; border-color: rgba(255,255,255,.1); color: #f0f0f0; }
.fl-input:focus { border-color: #0071e3; box-shadow: 0 0 0 3px rgba(0,113,227,.12); }

.fl-select-wrap { position: relative; }
.fl-select-wrap::after {
    content: '\F282'; font-family: 'bootstrap-icons';
    position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
    color: #86868b; pointer-events: none; font-size: 12px;
}

.fl-price-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }

/* Type Chips */
.fl-type-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.fl-type-chip {
    font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 999px;
    border: 1px solid rgba(0,0,0,.1); background: #f5f5f7; color: #3a3a3c;
    text-decoration: none; cursor: pointer; transition: all .2s;
}
[data-theme="dark"] .fl-type-chip { background: #2a2a2a; border-color: rgba(255,255,255,.1); color: #d0d0d0; }
.fl-type-chip:hover { border-color: #0071e3; color: #0071e3; }
.fl-type-chip.active { background: #111; border-color: #111; color: #fff; }
[data-theme="dark"] .fl-type-chip.active { background: #f0f0f0; border-color: #f0f0f0; color: #111; }

.fl-filter-sep { height: .5px; background: rgba(0,0,0,.07); margin: 18px 0; }
[data-theme="dark"] .fl-filter-sep { background: rgba(255,255,255,.07); }

.fl-btn-apply {
    display: flex; align-items: center; justify-content: center; gap: 7px;
    width: 100%; padding: 13px; background: #111; color: #fff;
    border: none; border-radius: 14px; font-family: inherit;
    font-size: 14px; font-weight: 700; cursor: pointer;
    transition: background .2s, transform .15s; margin-bottom: 8px;
}
.fl-btn-apply:hover { background: #333; transform: translateY(-1px); }
[data-theme="dark"] .fl-btn-apply { background: #f0f0f0; color: #111; }
[data-theme="dark"] .fl-btn-apply:hover { background: #fff; }

.fl-btn-reset-full {
    display: flex; align-items: center; justify-content: center; gap: 7px;
    width: 100%; padding: 11px; background: transparent; color: #86868b;
    border: 1px solid rgba(0,0,0,.1); border-radius: 14px; font-family: inherit;
    font-size: 13px; font-weight: 600; text-decoration: none;
    transition: all .2s;
}
.fl-btn-reset-full:hover { border-color: #111; color: #111; }
[data-theme="dark"] .fl-btn-reset-full { border-color: rgba(255,255,255,.1); color: #86868b; }
[data-theme="dark"] .fl-btn-reset-full:hover { border-color: #f0f0f0; color: #f0f0f0; }

/* ══════════════════════════════════════════
   SORT / RESULT BAR
══════════════════════════════════════════ */
.fl-topbar {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px; margin-bottom: 24px;
}
.fl-results-text { font-size: 14px; color: #86868b; }
.fl-results-text strong { font-weight: 700; color: #111; }
[data-theme="dark"] .fl-results-text strong { color: #f0f0f0; }

.fl-view-btns { display: flex; align-items: center; gap: 6px; }
.fl-view-btn {
    width: 36px; height: 36px; border-radius: 10px;
    background: #fff; border: 1px solid rgba(0,0,0,.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; color: #86868b; cursor: pointer; transition: all .2s;
}
[data-theme="dark"] .fl-view-btn { background: #1a1a1a; border-color: rgba(255,255,255,.1); }
.fl-view-btn:hover { border-color: #0071e3; color: #0071e3; }
.fl-view-btn.active { background: #111; border-color: #111; color: #fff; }
[data-theme="dark"] .fl-view-btn.active { background: #f0f0f0; border-color: #f0f0f0; color: #111; }

/* ══════════════════════════════════════════
   CAR CARD — Premium
══════════════════════════════════════════ */
.fl-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
@media (max-width: 1280px) { .fl-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) { .fl-grid { grid-template-columns: 1fr; } }

/* Grid is inside col-lg-9 via Bootstrap — override that */
#fl-car-grid.list-mode { grid-template-columns: 1fr; }

.fl-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 20px; overflow: hidden;
    display: flex; flex-direction: column;
    transition: transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s, border-color .2s;
    text-decoration: none; color: inherit;
}
[data-theme="dark"] .fl-card { background: #1a1a1a; border-color: rgba(255,255,255,.07); }
.fl-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 48px rgba(0,0,0,.1);
    border-color: rgba(0,0,0,.14);
    color: inherit;
}
[data-theme="dark"] .fl-card:hover { box-shadow: 0 16px 48px rgba(0,0,0,.5); border-color: rgba(255,255,255,.14); }
.fl-card.unavailable { opacity: .75; }

/* Image */
.fl-card-img {
    position: relative; aspect-ratio: 16/11;
    background: linear-gradient(135deg, #e8e8ed, #f5f5f7);
    overflow: hidden; flex-shrink: 0;
}
[data-theme="dark"] .fl-card-img { background: linear-gradient(135deg, #1c1c1e, #2c2c2e); }
.fl-card-img img {
    width: 100%; height: 100%; object-fit: cover; display: block;
    transition: transform .6s cubic-bezier(.16,1,.3,1);
}
.fl-card:hover .fl-card-img img { transform: scale(1.05); }
.fl-card-no-img {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 52px; color: rgba(0,0,0,.08);
}
[data-theme="dark"] .fl-card-no-img { color: rgba(255,255,255,.06); }

/* Status badge */
.fl-badge-status {
    position: absolute; top: 14px; left: 14px;
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; font-weight: 700; padding: 5px 12px;
    border-radius: 999px; backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
.fl-badge-status.available { background: rgba(255,255,255,.9); color: #117838; }
.fl-badge-status.available::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #34c759; }
.fl-badge-status.rented { background: rgba(0,0,0,.55); color: #ccc; }
.fl-badge-status.maintenance { background: rgba(255,159,10,.18); color: #92400e; border: 1px solid rgba(255,159,10,.3); }

/* Price badge */
.fl-badge-price {
    position: absolute; top: 14px; right: 14px;
    background: rgba(0,0,0,.7); backdrop-filter: blur(8px);
    color: #fff; font-weight: 700; font-size: 13px;
    padding: 7px 14px; border-radius: 999px;
    letter-spacing: -.02em;
}
.fl-badge-price span { font-size: 10px; font-weight: 400; color: rgba(255,255,255,.6); }

/* Hover "quick sewa" overlay */
.fl-card-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,.35);
    display: flex; align-items: center; justify-content: center;
    opacity: 0;
    transition: opacity .25s;
}
.fl-card:hover .fl-card-overlay { opacity: 1; }
.fl-card.unavailable .fl-card-overlay { display: none; }
.fl-overlay-btn {
    background: #fff; color: #111; font-weight: 700; font-size: 13px;
    padding: 10px 24px; border-radius: 999px;
    transform: translateY(8px);
    transition: transform .3s cubic-bezier(.16,1,.3,1), background .2s;
}
.fl-card:hover .fl-overlay-btn { transform: translateY(0); }
.fl-overlay-btn:hover { background: #f0f0f0; }

/* Card body */
.fl-card-body { padding: 20px 22px; flex: 1; display: flex; flex-direction: column; }

.fl-card-brand {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: #86868b; margin-bottom: 4px;
}

.fl-card-name {
    font-size: 18px; font-weight: 700; letter-spacing: -.02em;
    color: #111; margin-bottom: 10px; line-height: 1.2;
}
[data-theme="dark"] .fl-card-name { color: #f0f0f0; }

.fl-card-specs {
    font-size: 13px; color: #86868b; margin-bottom: 18px;
    display: flex; flex-wrap: wrap; gap: 0;
}
.fl-card-specs span:not(:last-child)::after {
    content: '·'; margin: 0 7px; color: #d2d2d7;
}

/* Card footer */
.fl-card-footer {
    margin-top: auto; padding-top: 16px;
    border-top: 1px solid rgba(0,0,0,.06);
    display: flex; align-items: center; justify-content: space-between;
}
[data-theme="dark"] .fl-card-footer { border-top-color: rgba(255,255,255,.06); }

.fl-card-price {
    font-size: 17px; font-weight: 800; letter-spacing: -.03em; color: #111;
}
[data-theme="dark"] .fl-card-price { color: #f0f0f0; }
.fl-card-price span { font-size: 12px; font-weight: 400; color: #86868b; letter-spacing: normal; }

.fl-card-cta {
    font-size: 13px; font-weight: 700; color: #0071e3;
    display: flex; align-items: center; gap: 5px;
    transition: gap .2s ease;
    text-decoration: none;
}
.fl-card:hover .fl-card-cta { gap: 9px; }
.fl-card.unavailable .fl-card-cta { color: #86868b; }

/* ── List Mode override ── */
#fl-car-grid.list-mode .fl-card {
    flex-direction: row;
}
#fl-car-grid.list-mode .fl-card-img {
    width: 240px; aspect-ratio: auto; flex-shrink: 0;
}
@media (max-width: 640px) {
    #fl-car-grid.list-mode .fl-card { flex-direction: column; }
    #fl-car-grid.list-mode .fl-card-img { width: 100%; aspect-ratio: 16/11; }
}

/* ── Empty State ── */
.fl-empty {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 24px; padding: 80px 32px; text-align: center;
    grid-column: 1 / -1;
}
[data-theme="dark"] .fl-empty { background: #1a1a1a; border-color: rgba(255,255,255,.07); }
.fl-empty-icon {
    width: 72px; height: 72px; border-radius: 20px; margin: 0 auto 20px;
    background: #f5f5f7; display: flex; align-items: center;
    justify-content: center; font-size: 30px; color: #86868b;
}
[data-theme="dark"] .fl-empty-icon { background: #2a2a2a; }
.fl-empty h4 { font-size: 22px; font-weight: 700; letter-spacing: -.02em; margin-bottom: 8px; }
.fl-empty p { font-size: 15px; color: #86868b; margin-bottom: 24px; }
.fl-empty-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: #111; color: #fff; font-weight: 700; font-size: 14px;
    padding: 12px 28px; border-radius: 999px; text-decoration: none;
    transition: background .2s;
}
.fl-empty-btn:hover { background: #333; color: #fff; }
[data-theme="dark"] .fl-empty-btn { background: #f0f0f0; color: #111; }

/* ── Pagination ── */
.fl-pagination { margin-top: 40px; display: flex; justify-content: center; }
.fl-pagination .pagination .page-link {
    border-radius: 999px !important; margin: 0 3px;
    color: #111; border: 1px solid rgba(0,0,0,.1);
    background: #fff; font-weight: 600; font-size: 13.5px;
    transition: all .18s;
}
[data-theme="dark"] .fl-pagination .pagination .page-link {
    background: #1a1a1a; border-color: rgba(255,255,255,.08); color: #f0f0f0;
}
.fl-pagination .pagination .page-link:hover { border-color: #0071e3; color: #0071e3; }
.fl-pagination .pagination .page-item.active .page-link { background: #111; border-color: #111; color: #fff; }
[data-theme="dark"] .fl-pagination .pagination .page-item.active .page-link { background: #f0f0f0; border-color: #f0f0f0; color: #111; }
.fl-pagination .pagination .page-item.disabled .page-link { opacity: .35; }
</style>
@endpush

@section('content')
<div class="fl-page">

    {{-- ══ HERO ══ --}}
    <section class="fl-hero" aria-labelledby="fl-hero-title">
        <div class="fl-wrap">
            <div class="fl-hero-inner fl-reveal">
                <div>
                    <div class="fl-hero-eyebrow">DriveX · Armada Premium</div>
                    <h1 id="fl-hero-title">Temukan<br>Kendaraan Ideal.</h1>
                    <p class="fl-hero-sub">Koleksi armada pilihan — terawat, terverifikasi, dan siap diantar ke lokasi Anda.</p>
                </div>
                <div class="fl-hero-stats fl-reveal fl-d1">
                    @if(method_exists($cars, 'total'))
                    <div class="fl-stat">
                        <div class="fl-stat-num">{{ $cars->total() }}</div>
                        <div class="fl-stat-lbl">Unit tersedia</div>
                    </div>
                    @endif
                    <button type="button" class="fl-filter-toggle" id="fl-filter-toggle" aria-label="Toggle filter">
                        <i class="bi bi-sliders"></i> Filter
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ BODY ══ --}}
    <div class="fl-body">
        <div class="fl-wrap">

            {{-- Active filter chips --}}
            @php
                $activeFilters = array_filter(request()->only(['search','brand','transmission','min_price','max_price','capacity','year','status','type']));
            @endphp
            <div class="fl-chips {{ count($activeFilters) ? 'active' : '' }}" id="fl-chips">
                <span class="fl-chips-label">Filter aktif</span>
                @if(request('search'))
                    <span class="fl-chip"><i class="bi bi-search"></i>"{{ request('search') }}"
                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}">×</a></span>
                @endif
                @if(request('brand'))
                    <span class="fl-chip"><i class="bi bi-tag-fill"></i>{{ request('brand') }}
                        <a href="{{ request()->fullUrlWithQuery(['brand' => null]) }}">×</a></span>
                @endif
                @if(request('transmission'))
                    <span class="fl-chip"><i class="bi bi-gear-fill"></i>{{ ucfirst(request('transmission')) }}
                        <a href="{{ request()->fullUrlWithQuery(['transmission' => null]) }}">×</a></span>
                @endif
                @if(request('type'))
                    <span class="fl-chip"><i class="bi bi-car-front-fill"></i>{{ request('type') }}
                        <a href="{{ request()->fullUrlWithQuery(['type' => null]) }}">×</a></span>
                @endif
                @if(request('capacity'))
                    <span class="fl-chip"><i class="bi bi-people-fill"></i>{{ request('capacity') }} Kursi
                        <a href="{{ request()->fullUrlWithQuery(['capacity' => null]) }}">×</a></span>
                @endif
                @if(request('status'))
                    <span class="fl-chip"><i class="bi bi-circle-fill"></i>{{ ucfirst(request('status')) }}
                        <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}">×</a></span>
                @endif
                @if(count($activeFilters) > 1)
                    <a href="{{ route('public.cars.index') }}" class="fl-chips-clear">Hapus semua</a>
                @endif
            </div>

            {{-- Layout: Sidebar + Grid --}}
            <div class="fl-layout">

                {{-- SIDEBAR --}}
                <aside class="fl-sidebar" id="fl-sidebar">
                    <form method="GET" action="{{ route('public.cars.index') }}" id="fl-filter-form">
                        <div class="fl-filter-card">
                            <div class="fl-filter-top">
                                <h6>Filter Pencarian</h6>
                                <a href="{{ route('public.cars.index') }}" class="fl-filter-reset">Reset</a>
                            </div>
                            <div class="fl-filter-body">
                                <div class="fl-field">
                                    <label class="fl-field-label" for="fSearch">Cari Kendaraan</label>
                                    <input type="text" name="search" id="fSearch" class="fl-input"
                                        placeholder="Nama atau merek..." value="{{ request('search') }}">
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label" for="fBrand">Merek</label>
                                    <div class="fl-select-wrap">
                                        <select name="brand" id="fBrand" class="fl-input">
                                            <option value="">Semua Merek</option>
                                            @foreach ($brands ?? [] as $brand)
                                                <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label" for="fTransmission">Transmisi</label>
                                    <div class="fl-select-wrap">
                                        <select name="transmission" id="fTransmission" class="fl-input">
                                            <option value="">Semua Transmisi</option>
                                            <option value="manual" {{ request('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                                            <option value="automatic" {{ request('transmission') == 'automatic' ? 'selected' : '' }}>Otomatis</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label">Harga / Hari (Rp)</label>
                                    <div class="fl-price-row">
                                        <input type="number" name="min_price" class="fl-input"
                                            placeholder="Min" value="{{ request('min_price') }}" min="0">
                                        <input type="number" name="max_price" class="fl-input"
                                            placeholder="Maks" value="{{ request('max_price') }}" min="0">
                                    </div>
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label" for="fCapacity">Kapasitas</label>
                                    <div class="fl-select-wrap">
                                        <select name="capacity" id="fCapacity" class="fl-input">
                                            <option value="">Semua Kapasitas</option>
                                            @foreach ($capacities as $cap)
                                                <option value="{{ $cap }}" {{ (string)request('capacity') === (string)$cap ? 'selected' : '' }}>{{ $cap }} Kursi</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label" for="fYear">Tahun</label>
                                    <div class="fl-select-wrap">
                                        <select name="year" id="fYear" class="fl-input">
                                            <option value="">Semua Tahun</option>
                                            @foreach ($years ?? [] as $year)
                                                <option value="{{ $year }}" {{ (string)request('year') === (string)$year ? 'selected' : '' }}>{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label" for="fStatus">Status</label>
                                    <div class="fl-select-wrap">
                                        <select name="status" id="fStatus" class="fl-input">
                                            <option value="">Semua Status</option>
                                            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                            <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="fl-field">
                                    <label class="fl-field-label">Jenis Kendaraan</label>
                                    <div class="fl-type-chips">
                                        <a href="{{ request()->fullUrlWithQuery(['type' => null]) }}"
                                           class="fl-type-chip {{ !request('type') ? 'active' : '' }}">Semua</a>
                                        @foreach (['SUV', 'MPV', 'Sedan', 'Pickup', 'Minibus'] as $type)
                                            <a href="{{ request()->fullUrlWithQuery(['type' => $type]) }}"
                                               class="fl-type-chip {{ request('type') == $type ? 'active' : '' }}">{{ $type }}</a>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="fl-filter-sep"></div>

                                <button type="submit" class="fl-btn-apply">
                                    <i class="bi bi-search"></i> Terapkan Filter
                                </button>
                                <a href="{{ route('public.cars.index') }}" class="fl-btn-reset-full">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                                </a>
                            </div>
                        </div>
                    </form>
                </aside>

                {{-- MAIN CONTENT --}}
                <div>
                    @if ($cars->isEmpty())
                        <div class="fl-grid">
                            <div class="fl-empty">
                                <div class="fl-empty-icon"><i class="bi bi-search"></i></div>
                                <h4>Tidak ada kendaraan ditemukan</h4>
                                <p>Coba ubah filter pencarian Anda atau reset semua filter.</p>
                                <a href="{{ route('public.cars.index') }}" class="fl-empty-btn">
                                    <i class="bi bi-arrow-counterclockwise"></i> Lihat Semua Kendaraan
                                </a>
                            </div>
                        </div>
                    @else

                        {{-- Topbar --}}
                        <div class="fl-topbar">
                            @if(method_exists($cars, 'total'))
                            <p class="fl-results-text">
                                Menampilkan <strong>{{ $cars->count() }}</strong> dari <strong>{{ $cars->total() }}</strong> kendaraan
                            </p>
                            @endif
                            <div class="fl-view-btns">
                                <button class="fl-view-btn active" id="fl-grid-btn" title="Grid View" aria-label="Grid View">
                                    <i class="bi bi-grid-3x3-gap-fill"></i>
                                </button>
                                <button class="fl-view-btn" id="fl-list-btn" title="List View" aria-label="List View">
                                    <i class="bi bi-list-ul"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Car Grid --}}
                        <div class="fl-grid" id="fl-car-grid">
                            @foreach ($cars as $car)
                            @php
                                $statusClass = match($car->status) {
                                    'tersedia' => 'available',
                                    'disewa' => 'rented',
                                    default => 'maintenance',
                                };
                                $statusLabel = match($car->status) {
                                    'tersedia' => 'Tersedia',
                                    'disewa' => 'Disewa',
                                    default => 'Maintenance',
                                };
                                $isUnavailable = $car->status !== 'tersedia';
                            @endphp

                            <a href="{{ route('public.cars.show', $car) }}"
                               class="fl-card {{ $isUnavailable ? 'unavailable' : '' }} fl-reveal fl-d{{ ($loop->index % 3) + 1 }}"
                               aria-label="{{ $car->brand }} {{ $car->name }}">

                                <div class="fl-card-img">
                                    @if ($car->photo)
                                        <img src="{{ asset('storage/' . $car->photo) }}"
                                             alt="{{ $car->brand }} {{ $car->name }}" loading="lazy">
                                    @else
                                        <div class="fl-card-no-img"><i class="bi bi-car-front"></i></div>
                                    @endif

                                    {{-- Hover overlay --}}
                                    <div class="fl-card-overlay">
                                        <div class="fl-overlay-btn">Lihat Detail</div>
                                    </div>

                                    {{-- Status badge --}}
                                    <div class="fl-badge-status {{ $statusClass }}">{{ $statusLabel }}</div>

                                    {{-- Price badge --}}
                                    <div class="fl-badge-price">
                                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                        <span>/hr</span>
                                    </div>
                                </div>

                                <div class="fl-card-body">
                                    <div class="fl-card-brand">{{ $car->brand }}</div>
                                    <div class="fl-card-name">{{ $car->name }}</div>
                                    <div class="fl-card-specs">
                                        <span>{{ ucfirst($car->transmission) }}</span>
                                        <span>{{ $car->capacity }} Kursi</span>
                                        <span>{{ $car->year }}</span>
                                        @if ($car->type)<span>{{ $car->type }}</span>@endif
                                    </div>
                                    <div class="fl-card-footer">
                                        <div class="fl-card-price">
                                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                            <span>/ hari</span>
                                        </div>
                                        <div class="fl-card-cta">
                                            {{ $isUnavailable ? 'Detail' : 'Sewa' }}
                                            <i class="bi bi-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="fl-pagination">
                            {{ $cars->links() }}
                        </div>

                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    // ── Scroll reveal ──
    const items = document.querySelectorAll('.fl-reveal');
    const io = window.IntersectionObserver
        ? new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('fl-in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.07 })
        : null;
    items.forEach(el => io ? io.observe(el) : el.classList.add('fl-in'));

    // ── Mobile filter toggle ──
    const toggleBtn = document.getElementById('fl-filter-toggle');
    const sidebar   = document.getElementById('fl-sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('is-open');
            toggleBtn.innerHTML = sidebar.classList.contains('is-open')
                ? '<i class="bi bi-x-lg"></i> Tutup'
                : '<i class="bi bi-sliders"></i> Filter';
        });
    }

    // ── Grid / List View ──
    const gridBtn  = document.getElementById('fl-grid-btn');
    const listBtn  = document.getElementById('fl-list-btn');
    const carGrid  = document.getElementById('fl-car-grid');

    if (gridBtn && listBtn && carGrid) {
        gridBtn.addEventListener('click', () => {
            carGrid.classList.remove('list-mode');
            gridBtn.classList.add('active');
            listBtn.classList.remove('active');
        });
        listBtn.addEventListener('click', () => {
            carGrid.classList.add('list-mode');
            listBtn.classList.add('active');
            gridBtn.classList.remove('active');
        });
    }
})();
</script>
@endpush