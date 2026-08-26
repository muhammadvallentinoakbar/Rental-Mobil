@extends('layouts.app')

@section('title', 'Hubungi Kami — DriveX Premium Car Rental')
@section('meta_description', 'Hubungi tim DriveX untuk pertanyaan seputar penyewaan, pembayaran, atau bantuan lainnya. Kami siap membantu 24/7.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════════════════
   DRIVEX CONTACT — World-class contact page
   Inspired by: Stripe × Linear × Apple × Vercel
══════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; }

.ct-page {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #fafafa; color: #111;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
}
[data-theme="dark"] .ct-page { background: #0a0a0a; color: #f0f0f0; }

/* ── REVEAL ── */
.ct-reveal {
    opacity: 0; transform: translateY(28px);
    transition: opacity .8s cubic-bezier(.16,1,.3,1), transform .8s cubic-bezier(.16,1,.3,1);
}
.ct-reveal.ct-in { opacity: 1; transform: none; }
.ct-d1 { transition-delay: .1s; }
.ct-d2 { transition-delay: .2s; }
.ct-d3 { transition-delay: .3s; }
@media (prefers-reduced-motion: reduce) {
    .ct-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
}

/* ══════════════════════════════════════════
   HERO — Cinematic full-bleed dark
══════════════════════════════════════════ */
.ct-hero {
    background: #000;
    padding: 100px 0 0;
    position: relative; overflow: hidden;
}

/* Animated background gradient blobs */
.ct-hero::before {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 70% 50% at 80% -20%, rgba(0,113,227,.25) 0%, transparent 60%),
        radial-gradient(ellipse 50% 60% at -10% 80%, rgba(0,80,200,.15) 0%, transparent 55%);
    pointer-events: none;
    animation: hero-blob 8s ease-in-out infinite alternate;
}
@keyframes hero-blob {
    from { opacity: .8; }
    to   { opacity: 1; }
}

.ct-hero-inner {
    position: relative; z-index: 2;
    text-align: center;
    padding-bottom: 0;
}

/* Live badge */
.ct-live-badge {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 12px; font-weight: 600; letter-spacing: .06em;
    text-transform: uppercase; color: rgba(255,255,255,.7);
    background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12);
    padding: 7px 16px; border-radius: 999px; margin-bottom: 28px;
}
.ct-live-dot {
    width: 7px; height: 7px; border-radius: 50%; background: #34c759;
    box-shadow: 0 0 0 3px rgba(52,199,89,.2);
    animation: live-pulse 2s ease-in-out infinite;
}
@keyframes live-pulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(52,199,89,.2); }
    50%       { box-shadow: 0 0 0 6px rgba(52,199,89,.05); }
}

.ct-hero h1 {
    font-size: clamp(42px, 8vw, 96px);
    font-weight: 800; letter-spacing: -.05em; line-height: .92;
    margin: 0 0 24px;
    background: linear-gradient(135deg, #fff 40%, rgba(255,255,255,.65) 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}

.ct-hero-sub {
    font-size: clamp(16px, 1.8vw, 19px); color: rgba(255,255,255,.5);
    max-width: 480px; margin: 0 auto 36px; line-height: 1.6; font-weight: 400;
}

/* CTA row */
.ct-hero-cta {
    display: flex; align-items: center; justify-content: center;
    gap: 16px; flex-wrap: wrap; margin-bottom: 60px;
}
.ct-wa-btn {
    display: inline-flex; align-items: center; gap: 9px;
    background: #25d366; color: #fff; font-weight: 700; font-size: 15px;
    padding: 14px 28px; border-radius: 999px; text-decoration: none;
    transition: background .2s, transform .15s;
    letter-spacing: -.01em;
}
.ct-wa-btn:hover { background: #1ebc59; color: #fff; transform: translateY(-1px); }

.ct-scroll-link {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 15px; font-weight: 600; color: rgba(255,255,255,.6);
    text-decoration: none; transition: color .2s;
}
.ct-scroll-link:hover { color: rgba(255,255,255,.9); }
.ct-scroll-link i { transition: transform .2s; }
.ct-scroll-link:hover i { transform: translateY(2px); }

/* ── QUICK CONTACT STRIP inside hero ── */
.ct-strip {
    max-width: 820px; margin: 0 auto;
    border-top: .5px solid rgba(255,255,255,.1);
}
.ct-strip-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 22px 0; border-bottom: .5px solid rgba(255,255,255,.08);
    gap: 16px; flex-wrap: wrap;
}
.ct-strip-left { display: flex; align-items: center; gap: 16px; }
.ct-strip-icon {
    width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
    background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; color: rgba(255,255,255,.7);
}
.ct-strip-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .07em; color: rgba(255,255,255,.35); margin-bottom: 3px; }
.ct-strip-value { font-size: 16px; font-weight: 700; color: #fff; letter-spacing: -.02em; }
.ct-strip-value a { color: #fff; text-decoration: none; transition: color .15s; }
.ct-strip-value a:hover { color: rgba(255,255,255,.7); }
.ct-strip-action {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 13px; font-weight: 600; color: rgba(255,255,255,.55);
    background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1);
    padding: 8px 16px; border-radius: 999px; text-decoration: none;
    transition: all .2s;
}
.ct-strip-action:hover { background: rgba(255,255,255,.14); color: #fff; }

/* ══════════════════════════════════════════
   BODY LAYOUT
══════════════════════════════════════════ */
.ct-body { background: #fafafa; padding: 80px 0 100px; }
[data-theme="dark"] .ct-body { background: #0a0a0a; }

.ct-wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

.ct-layout {
    display: grid; grid-template-columns: 1fr 380px;
    gap: 32px; align-items: start;
}
@media (max-width: 1100px) { .ct-layout { grid-template-columns: 1fr 340px; } }
@media (max-width: 960px) { .ct-layout { grid-template-columns: 1fr; } }

/* ══════════════════════════════════════════
   CONTACT FORM CARD
══════════════════════════════════════════ */
.ct-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 24px; overflow: hidden; margin-bottom: 24px;
    box-shadow: 0 2px 16px rgba(0,0,0,.04);
}
[data-theme="dark"] .ct-card { background: #161616; border-color: rgba(255,255,255,.08); box-shadow: none; }

.ct-card-head {
    padding: 28px 32px;
    border-bottom: .5px solid rgba(0,0,0,.08);
    display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
}
[data-theme="dark"] .ct-card-head { border-bottom-color: rgba(255,255,255,.07); }
.ct-card-head-label {
    font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .09em;
    color: #0071e3; margin-bottom: 6px;
}
.ct-card-head-title { font-size: 22px; font-weight: 800; letter-spacing: -.03em; color: #111; margin: 0; }
[data-theme="dark"] .ct-card-head-title { color: #f0f0f0; }
.ct-card-head-sub { font-size: 14px; color: #86868b; margin-top: 4px; }

.ct-card-body { padding: 28px 32px; }
@media (max-width: 480px) {
    .ct-card-head, .ct-card-body { padding-left: 20px; padding-right: 20px; }
}

/* ── Alert banners ── */
.ct-alert {
    display: none; align-items: center; gap: 12px;
    padding: 15px 18px; border-radius: 14px;
    font-size: 14px; font-weight: 600; margin-bottom: 22px;
}
.ct-alert.is-visible { display: flex; }
.ct-alert.success { background: rgba(52,199,89,.07); border: 1.5px solid rgba(52,199,89,.2); color: #15803d; }
.ct-alert.error { background: rgba(255,59,48,.06); border: 1.5px solid rgba(255,59,48,.2); color: #b91c1c; }
[data-theme="dark"] .ct-alert.success { color: #4ade80; }
[data-theme="dark"] .ct-alert.error { color: #f87171; }
.ct-alert i { font-size: 20px; flex-shrink: 0; }

/* ── Form grid ── */
.ct-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
@media (max-width: 575px) { .ct-form-row { grid-template-columns: 1fr; } }

/* ── Floating label fields ── */
.ct-fg { position: relative; margin-bottom: 18px; }
.ct-fg:last-child { margin-bottom: 0; }

.ct-input, .ct-textarea, .ct-select {
    width: 100%;
    padding: 20px 16px 8px;
    background: #f5f5f7;
    border: 1.5px solid transparent;
    border-radius: 14px;
    font-size: 15px; font-family: inherit; color: #111;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    appearance: none; -webkit-appearance: none;
}
[data-theme="dark"] .ct-input,
[data-theme="dark"] .ct-textarea { background: #2a2a2a; color: #f0f0f0; }
.ct-textarea { min-height: 130px; resize: vertical; padding-top: 22px; }

.ct-input:focus, .ct-textarea:focus {
    outline: none; border-color: #0071e3;
    box-shadow: 0 0 0 4px rgba(0,113,227,.12);
    background: #fff;
}
[data-theme="dark"] .ct-input:focus,
[data-theme="dark"] .ct-textarea:focus { background: #1a1a1a; }

/* Floating label */
.ct-label {
    position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
    font-size: 15px; color: #86868b; pointer-events: none;
    transform-origin: left top;
    transition: top .18s ease, transform .18s ease, font-size .18s ease, color .18s ease;
}
.ct-textarea + .ct-label { top: 22px; transform: none; }

.ct-input:focus + .ct-label,
.ct-input:not(:placeholder-shown) + .ct-label {
    top: 8px; transform: translateY(0) scale(.76); color: #0071e3; font-weight: 700;
}
.ct-textarea:focus + .ct-label,
.ct-textarea:not(:placeholder-shown) + .ct-label {
    top: 6px; transform: scale(.76); color: #0071e3; font-weight: 700;
}

.ct-fg.has-error .ct-input,
.ct-fg.has-error .ct-textarea { border-color: #ff3b30; box-shadow: 0 0 0 4px rgba(255,59,48,.1); }
.ct-fg.has-error .ct-label { color: #ff3b30; }

.ct-field-err {
    display: none; align-items: center; gap: 5px;
    font-size: 12.5px; color: #ff3b30; margin-top: 7px; font-weight: 600;
}
.ct-field-err.is-visible { display: flex; }

/* Select */
.ct-select-label {
    display: block; font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .07em; color: #86868b; margin-bottom: 8px;
}
.ct-select-wrap { position: relative; }
.ct-select-wrap::after {
    content: '\F282'; font-family: 'bootstrap-icons';
    position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
    color: #86868b; pointer-events: none; font-size: 13px;
}
.ct-select {
    padding: 13px 42px 13px 16px; cursor: pointer;
}
.ct-select:focus { border-color: #0071e3; box-shadow: 0 0 0 4px rgba(0,113,227,.12); }
[data-theme="dark"] .ct-select { background: #2a2a2a; color: #f0f0f0; }

/* ── Submit ── */
.ct-submit {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; padding: 16px;
    background: #111; color: #fff; border: none; border-radius: 999px;
    font-family: inherit; font-weight: 700; font-size: 15px; letter-spacing: -.01em;
    cursor: pointer; transition: background .2s, transform .15s;
    margin-top: 10px;
}
.ct-submit:hover:not(:disabled) { background: #333; transform: translateY(-1px); }
.ct-submit:active { transform: scale(.98); }
.ct-submit:disabled { opacity: .45; cursor: not-allowed; transform: none !important; }
[data-theme="dark"] .ct-submit { background: #f0f0f0; color: #111; }
[data-theme="dark"] .ct-submit:hover:not(:disabled) { background: #fff; }

.ct-spinner {
    width: 18px; height: 18px; border-radius: 50%;
    border: 2px solid rgba(255,255,255,.35); border-top-color: #fff;
    animation: ct-spin .7s linear infinite; display: none;
}
[data-theme="dark"] .ct-spinner { border-color: rgba(0,0,0,.2); border-top-color: #111; }
.ct-submit.is-loading .ct-spinner { display: block; }
.ct-submit.is-loading .ct-btn-label { display: none; }
@keyframes ct-spin { to { transform: rotate(360deg); } }

.ct-form-note {
    text-align: center; font-size: 13px; color: #86868b; margin-top: 14px;
}
.ct-form-note a { color: #0071e3; font-weight: 600; text-decoration: none; }
.ct-form-note a:hover { text-decoration: underline; }

/* ── Info Grid (in Location card) ── */
.ct-info-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 22px;
}
@media (max-width: 575px) { .ct-info-grid { grid-template-columns: 1fr; } }

.ct-info-tile {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 18px; background: #f5f5f7; border-radius: 16px;
    transition: all .2s;
}
[data-theme="dark"] .ct-info-tile { background: #1c1c1e; }
.ct-info-tile:hover { background: #efefef; }
[data-theme="dark"] .ct-info-tile:hover { background: #242424; }
.ct-info-tile-icon {
    width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
    background: rgba(0,113,227,.1); color: #0071e3;
    display: flex; align-items: center; justify-content: center; font-size: 16px;
}
.ct-info-tile-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: #86868b; margin-bottom: 4px; }
.ct-info-tile-value { font-size: 14.5px; font-weight: 700; color: #111; letter-spacing: -.01em; }
[data-theme="dark"] .ct-info-tile-value { color: #f0f0f0; }
.ct-info-tile-value a { color: #111; text-decoration: none; transition: color .15s; }
[data-theme="dark"] .ct-info-tile-value a { color: #f0f0f0; }
.ct-info-tile-value a:hover { color: #0071e3; }

/* ── Map ── */
.ct-map-wrap {
    border-radius: 16px; overflow: hidden; height: 260px;
    border: 1px solid rgba(0,0,0,.08);
}
[data-theme="dark"] .ct-map-wrap { border-color: rgba(255,255,255,.08); }
.ct-map-wrap iframe { width: 100%; height: 100%; border: 0; display: block; }
[data-theme="dark"] .ct-map-wrap iframe { filter: invert(.9) hue-rotate(180deg) brightness(.85) contrast(.9) grayscale(.2); }

/* ══════════════════════════════════════════
   CTA STRIP
══════════════════════════════════════════ */
.ct-cta-strip {
    background: #000; border-radius: 28px; padding: 72px 40px;
    text-align: center; position: relative; overflow: hidden;
}
.ct-cta-strip::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 70% at 80% 0%, rgba(0,113,227,.2), transparent 60%);
    pointer-events: none;
}
@media (max-width: 600px) { .ct-cta-strip { padding: 48px 24px; border-radius: 20px; } }

.ct-cta-eyebrow {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .1em; color: #0071e3;
    display: flex; align-items: center; justify-content: center; gap: 10px;
    margin-bottom: 14px; position: relative; z-index: 1;
}
.ct-cta-eyebrow::before,
.ct-cta-eyebrow::after { content: ''; width: 28px; height: 1.5px; background: #0071e3; border-radius: 999px; }

.ct-cta-strip h3 {
    font-size: clamp(26px, 4vw, 44px); font-weight: 800; letter-spacing: -.04em;
    color: #fff; margin-bottom: 14px; line-height: 1.05;
    position: relative; z-index: 1;
}
.ct-cta-strip p {
    font-size: 16px; color: rgba(255,255,255,.5); margin: 0 auto 36px;
    max-width: 420px; line-height: 1.6; position: relative; z-index: 1;
}
.ct-cta-btns {
    display: flex; gap: 16px; flex-wrap: wrap;
    justify-content: center; position: relative; z-index: 1;
}

.ct-btn-dark {
    display: inline-flex; align-items: center; gap: 8px;
    background: #fff; color: #111; font-weight: 700; font-size: 15px;
    padding: 14px 28px; border-radius: 999px; text-decoration: none;
    transition: background .2s, transform .15s; letter-spacing: -.01em;
}
.ct-btn-dark:hover { background: #f0f0f0; color: #111; transform: translateY(-1px); }

.ct-btn-wa-cta {
    display: inline-flex; align-items: center; gap: 8px;
    background: #25d366; color: #fff; font-weight: 700; font-size: 15px;
    padding: 14px 28px; border-radius: 999px; text-decoration: none;
    transition: background .2s, transform .15s; letter-spacing: -.01em;
}
.ct-btn-wa-cta:hover { background: #1ebc59; color: #fff; transform: translateY(-1px); }

/* ══════════════════════════════════════════
   SIDEBAR
══════════════════════════════════════════ */
.ct-sidebar { position: sticky; top: 80px; }
@media (max-width: 960px) { .ct-sidebar { position: static; } }

.ct-side-card {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 20px; overflow: hidden; margin-bottom: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,.04);
}
[data-theme="dark"] .ct-side-card { background: #161616; border-color: rgba(255,255,255,.08); box-shadow: none; }

.ct-side-card-head {
    padding: 18px 22px;
    border-bottom: .5px solid rgba(0,0,0,.07);
    display: flex; align-items: center; justify-content: space-between;
}
[data-theme="dark"] .ct-side-card-head { border-bottom-color: rgba(255,255,255,.07); }
.ct-side-card-title { font-size: 14px; font-weight: 700; letter-spacing: -.01em; color: #111; }
[data-theme="dark"] .ct-side-card-title { color: #f0f0f0; }
.ct-side-card-sub { font-size: 12px; color: #86868b; }

/* Hours */
.ct-hours-list { padding: 8px 22px 20px; }
.ct-hours-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 0; border-bottom: .5px solid rgba(0,0,0,.06);
    font-size: 14px;
}
[data-theme="dark"] .ct-hours-row { border-bottom-color: rgba(255,255,255,.06); }
.ct-hours-row:last-child { border-bottom: none; }
.ct-hours-day { font-weight: 600; color: #111; }
[data-theme="dark"] .ct-hours-day { color: #f0f0f0; }
.ct-hours-time { font-size: 13px; color: #86868b; }
.ct-hours-badge {
    font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 999px;
    background: rgba(52,199,89,.1); color: #15803d;
    letter-spacing: .03em;
}
[data-theme="dark"] .ct-hours-badge { background: rgba(52,199,89,.15); color: #4ade80; }

/* Social row */
.ct-social-row { display: flex; gap: 8px; padding: 14px 22px 22px; }
.ct-social-btn {
    width: 40px; height: 40px; border-radius: 12px;
    background: #f5f5f7; border: 1px solid rgba(0,0,0,.07);
    display: flex; align-items: center; justify-content: center;
    color: #3a3a3c; font-size: 16px; text-decoration: none;
    transition: all .2s;
}
[data-theme="dark"] .ct-social-btn { background: #2a2a2a; border-color: rgba(255,255,255,.07); color: #d0d0d0; }
.ct-social-btn:hover { background: #0071e3; color: #fff; border-color: transparent; transform: translateY(-2px); }

/* CTA sewa button */
.ct-sewa-btn {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    padding: 15px 20px; background: #111; color: #fff;
    border: none; border-radius: 16px; font-family: inherit;
    font-weight: 700; font-size: 14px; letter-spacing: -.01em;
    text-decoration: none; width: 100%; margin-bottom: 12px;
    transition: background .2s, transform .15s;
}
.ct-sewa-btn:hover { background: #333; color: #fff; transform: translateY(-1px); }
[data-theme="dark"] .ct-sewa-btn { background: #f0f0f0; color: #111; }
[data-theme="dark"] .ct-sewa-btn:hover { background: #fff; }

/* Quick links */
.ct-links-list { padding: 4px 0; }
.ct-link-item {
    display: flex; align-items: center; gap: 12px;
    font-size: 14px; font-weight: 500; color: #111;
    text-decoration: none; padding: 13px 22px;
    border-bottom: .5px solid rgba(0,0,0,.06);
    transition: all .15s;
}
[data-theme="dark"] .ct-link-item { color: #f0f0f0; border-bottom-color: rgba(255,255,255,.06); }
.ct-link-item:last-child { border-bottom: none; }
.ct-link-icon {
    width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
    background: rgba(0,113,227,.08); color: #0071e3;
    display: flex; align-items: center; justify-content: center; font-size: 13px;
}
.ct-link-item:hover { background: #f5f5f7; color: #0071e3; }
[data-theme="dark"] .ct-link-item:hover { background: rgba(255,255,255,.04); }
.ct-link-item:hover .ct-link-icon { background: #0071e3; color: #fff; }
.ct-link-arrow { margin-left: auto; color: #d2d2d7; font-size: 11px; transition: transform .15s; }
.ct-link-item:hover .ct-link-arrow { transform: translateX(3px); color: #0071e3; }
</style>
@endpush

@section('content')
<div class="ct-page">

    {{-- ══ HERO ══ --}}
    <section class="ct-hero" aria-labelledby="ct-page-title">
        <div class="container">
            <div class="ct-hero-inner ct-reveal">
                <div class="ct-live-badge">
                    <span class="ct-live-dot"></span>
                    Support aktif &mdash; Tim kami siap membantu
                </div>
                <h1 id="ct-page-title">Hubungi<br>DriveX.</h1>
                <p class="ct-hero-sub">Ada pertanyaan tentang penyewaan, pembayaran, atau butuh bantuan segera? Tim kami merespons dalam hitungan menit.</p>
                <div class="ct-hero-cta">
                    <a href="https://wa.me/6281234567890" class="ct-wa-btn" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                    <a href="#ctFormCard" class="ct-scroll-link">
                        Isi formulir <i class="bi bi-arrow-down"></i>
                    </a>
                </div>

                {{-- Quick contact strip --}}
                <div class="ct-strip">
                    <div class="ct-strip-row">
                        <div class="ct-strip-left">
                            <div class="ct-strip-icon"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <div class="ct-strip-label">Telepon Langsung</div>
                                <div class="ct-strip-value"><a href="tel:+6281234567890">+62 812-3456-7890</a></div>
                            </div>
                        </div>
                        <a href="tel:+6281234567890" class="ct-strip-action"><i class="bi bi-telephone"></i> Hubungi</a>
                    </div>
                    <div class="ct-strip-row">
                        <div class="ct-strip-left">
                            <div class="ct-strip-icon"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <div class="ct-strip-label">Email</div>
                                <div class="ct-strip-value"><a href="mailto:info@drivex.id">info@drivex.id</a></div>
                            </div>
                        </div>
                        <a href="mailto:info@drivex.id" class="ct-strip-action"><i class="bi bi-send"></i> Kirim</a>
                    </div>
                    <div class="ct-strip-row" style="border-bottom:none;">
                        <div class="ct-strip-left">
                            <div class="ct-strip-icon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <div class="ct-strip-label">Kantor Pusat</div>
                                <div class="ct-strip-value">Jl. Raya Premium No. 88, Jakarta Selatan</div>
                            </div>
                        </div>
                        <a href="https://maps.google.com" target="_blank" rel="noopener" class="ct-strip-action"><i class="bi bi-map"></i> Peta</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ BODY ══ --}}
    <div class="ct-body">
        <div class="ct-wrap">
            <div class="ct-layout">

                {{-- ════ MAIN COLUMN ════ --}}
                <main>

                    {{-- Contact Form --}}
                    <div class="ct-card ct-reveal" id="ctFormCard">
                        <div class="ct-card-head">
                            <div>
                                <div class="ct-card-head-label">Formulir Kontak</div>
                                <h2 class="ct-card-head-title">Kirim Pesan</h2>
                                <div class="ct-card-head-sub">Kami akan membalas dalam waktu kurang dari 24 jam</div>
                            </div>
                            <div style="font-size:28px;opacity:.12;">✉</div>
                        </div>
                        <div class="ct-card-body">

                            {{-- Success / Error alerts --}}
                            <div class="ct-alert success" id="ctAlertSuccess" role="alert" aria-live="polite">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Pesan Anda berhasil terkirim! Tim kami akan segera menghubungi Anda.</span>
                            </div>
                            <div class="ct-alert error" id="ctAlertError" role="alert" aria-live="polite">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>Terjadi kendala saat mengirim. Silakan hubungi kami langsung via WhatsApp.</span>
                            </div>

                            <form id="ctContactForm" method="POST" action="{{ route('contact.store') }}" novalidate>
                                @csrf

                                <div class="ct-form-row">
                                    <div class="ct-fg">
                                        <input type="text" name="name" id="ctName"
                                            class="ct-input" placeholder=" " required autocomplete="name">
                                        <label for="ctName" class="ct-label">Nama Lengkap</label>
                                        <div class="ct-field-err" data-err="ctName">
                                            <i class="bi bi-exclamation-circle"></i> Nama wajib diisi.
                                        </div>
                                    </div>
                                    <div class="ct-fg">
                                        <input type="tel" name="phone" id="ctPhone"
                                            class="ct-input" placeholder=" " autocomplete="tel">
                                        <label for="ctPhone" class="ct-label">Nomor HP (opsional)</label>
                                    </div>
                                </div>

                                <div class="ct-fg">
                                    <input type="email" name="email" id="ctEmail"
                                        class="ct-input" placeholder=" " required autocomplete="email">
                                    <label for="ctEmail" class="ct-label">Alamat Email</label>
                                    <div class="ct-field-err" data-err="ctEmail">
                                        <i class="bi bi-exclamation-circle"></i> Masukkan alamat email yang valid.
                                    </div>
                                </div>

                                <div class="ct-fg" style="margin-bottom:18px;">
                                    <label class="ct-select-label" for="ctSubject">Topik Pertanyaan</label>
                                    <div class="ct-select-wrap">
                                        <select name="subject" id="ctSubject" class="ct-input ct-select">
                                            <option value="">-- Pilih topik --</option>
                                            <option value="sewa">Informasi Penyewaan</option>
                                            <option value="harga">Harga &amp; Paket</option>
                                            <option value="pembayaran">Pembayaran</option>
                                            <option value="armada">Armada Kendaraan</option>
                                            <option value="komplain">Komplain / Feedback</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="ct-fg">
                                    <textarea name="message" id="ctMessage"
                                        class="ct-textarea" placeholder=" " required></textarea>
                                    <label for="ctMessage" class="ct-label">Pesan Anda</label>
                                    <div class="ct-field-err" data-err="ctMessage">
                                        <i class="bi bi-exclamation-circle"></i> Pesan wajib diisi.
                                    </div>
                                </div>

                                <button type="submit" class="ct-submit" id="ctSubmitBtn">
                                    <span class="ct-spinner" aria-hidden="true"></span>
                                    <span class="ct-btn-label">
                                        <i class="bi bi-send-fill" aria-hidden="true"></i>
                                        Kirim Pesan
                                    </span>
                                </button>

                                <p class="ct-form-note">
                                    Atau hubungi langsung via
                                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener">WhatsApp</a>.
                                </p>
                            </form>
                        </div>
                    </div>

                    {{-- Location & Map Card --}}
                    <div class="ct-card ct-reveal ct-d1">
                        <div class="ct-card-head">
                            <div>
                                <div class="ct-card-head-label">Lokasi</div>
                                <h2 class="ct-card-head-title">Kantor DriveX</h2>
                                <div class="ct-card-head-sub">Jakarta Selatan</div>
                            </div>
                        </div>
                        <div class="ct-card-body">
                            <div class="ct-info-grid">
                                <div class="ct-info-tile">
                                    <div class="ct-info-tile-icon"><i class="bi bi-telephone-fill"></i></div>
                                    <div>
                                        <div class="ct-info-tile-label">Telepon</div>
                                        <div class="ct-info-tile-value"><a href="tel:+6281234567890">+62 812-3456-7890</a></div>
                                    </div>
                                </div>
                                <div class="ct-info-tile">
                                    <div class="ct-info-tile-icon"><i class="bi bi-envelope-fill"></i></div>
                                    <div>
                                        <div class="ct-info-tile-label">Email</div>
                                        <div class="ct-info-tile-value"><a href="mailto:info@drivex.id">info@drivex.id</a></div>
                                    </div>
                                </div>
                                <div class="ct-info-tile">
                                    <div class="ct-info-tile-icon"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <div class="ct-info-tile-label">Alamat</div>
                                        <div class="ct-info-tile-value">Jl. Raya Premium No. 88, Jakarta Selatan</div>
                                    </div>
                                </div>
                                <div class="ct-info-tile">
                                    <div class="ct-info-tile-icon"><i class="bi bi-clock-fill"></i></div>
                                    <div>
                                        <div class="ct-info-tile-label">Jam Buka</div>
                                        <div class="ct-info-tile-value">Senin – Minggu, 07.00 – 22.00</div>
                                    </div>
                                </div>
                            </div>

                            <div class="ct-map-wrap">
                                <iframe
                                    title="Peta lokasi kantor DriveX"
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253840.6507804453!2d106.68943961074219!3d-6.229728999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta+Selatan!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>

                    {{-- Bottom CTA Strip --}}
                    <div class="ct-cta-strip ct-reveal ct-d2">
                        <div class="ct-cta-eyebrow">Mulai Sekarang</div>
                        <h3>Siap untuk perjalanan<br>premium Anda?</h3>
                        <p>Pesan kendaraan impian Anda — mudah, cepat, dan terpercaya.</p>
                        <div class="ct-cta-btns">
                            <a href="{{ route('public.cars.index') }}" class="ct-btn-dark">
                                <i class="bi bi-car-front-fill"></i> Pilih Kendaraan
                            </a>
                            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="ct-btn-wa-cta">
                                <i class="bi bi-whatsapp"></i> Chat WhatsApp
                            </a>
                        </div>
                    </div>

                </main>

                {{-- ════ SIDEBAR ════ --}}
                <aside class="ct-sidebar ct-reveal ct-d1" aria-label="Informasi tambahan">

                    {{-- Jam Operasional --}}
                    <div class="ct-side-card">
                        <div class="ct-side-card-head">
                            <div>
                                <div class="ct-side-card-title">Jam Operasional</div>
                                <div class="ct-side-card-sub">Customer service kami</div>
                            </div>
                            <div class="ct-hours-badge" style="font-size:10px;">BUKA</div>
                        </div>
                        <div class="ct-hours-list">
                            <div class="ct-hours-row">
                                <span class="ct-hours-day">Senin – Jumat</span>
                                <span class="ct-hours-time">08.00 – 20.00 WIB</span>
                            </div>
                            <div class="ct-hours-row">
                                <span class="ct-hours-day">Sabtu – Minggu</span>
                                <span class="ct-hours-time">09.00 – 18.00 WIB</span>
                            </div>
                            <div class="ct-hours-row">
                                <span class="ct-hours-day">WhatsApp</span>
                                <span class="ct-hours-badge">24 / 7</span>
                            </div>
                        </div>
                        <div class="ct-social-row">
                            <a href="#" class="ct-social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="ct-social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="ct-social-btn" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="ct-social-btn" aria-label="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    {{-- CTA Button --}}
                    <a href="{{ route('public.cars.index') }}" class="ct-sewa-btn">
                        <i class="bi bi-car-front-fill"></i> Mulai Sewa Kendaraan
                    </a>

                    {{-- Quick Links --}}
                    <div class="ct-side-card">
                        <div class="ct-side-card-head">
                            <div class="ct-side-card-title">Dokumen &amp; Bantuan</div>
                        </div>
                        <div class="ct-links-list">
                            <a href="{{ route('terms') }}" class="ct-link-item">
                                <div class="ct-link-icon"><i class="bi bi-file-earmark-text"></i></div>
                                Syarat &amp; Ketentuan
                                <i class="bi bi-chevron-right ct-link-arrow"></i>
                            </a>
                            <a href="{{ route('privacy') }}" class="ct-link-item">
                                <div class="ct-link-icon"><i class="bi bi-shield-lock"></i></div>
                                Kebijakan Privasi
                                <i class="bi bi-chevron-right ct-link-arrow"></i>
                            </a>
                            <a href="{{ route('faq') }}" class="ct-link-item">
                                <div class="ct-link-icon"><i class="bi bi-question-circle"></i></div>
                                FAQ
                                <i class="bi bi-chevron-right ct-link-arrow"></i>
                            </a>
                            <a href="{{ route('public.about') }}" class="ct-link-item">
                                <div class="ct-link-icon"><i class="bi bi-building"></i></div>
                                Tentang DriveX
                                <i class="bi bi-chevron-right ct-link-arrow"></i>
                            </a>
                        </div>
                    </div>

                </aside>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    /* ── Scroll reveal ── */
    var revEls = document.querySelectorAll('.ct-reveal');
    if ('IntersectionObserver' in window) {
        var ro = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('ct-in'); ro.unobserve(e.target); }
            });
        }, { threshold: 0.08 });
        revEls.forEach(function (el) { ro.observe(el); });
    } else {
        revEls.forEach(function (el) { el.classList.add('ct-in'); });
    }

    /* ── Form validation & submission ── */
    var form      = document.getElementById('ctContactForm');
    var submitBtn = document.getElementById('ctSubmitBtn');
    var alertOk   = document.getElementById('ctAlertSuccess');
    var alertErr  = document.getElementById('ctAlertError');

    function getEl(id)  { return document.getElementById(id); }
    function getErr(id) { return form.querySelector('[data-err="' + id + '"]'); }

    var rules = [
        { id: 'ctName',    test: function (v) { return v.trim().length > 0; } },
        { id: 'ctEmail',   test: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); } },
        { id: 'ctMessage', test: function (v) { return v.trim().length > 0; } }
    ];

    function validate() {
        var ok = true;
        rules.forEach(function (r) {
            var el    = getEl(r.id);
            var group = el.closest('.ct-fg');
            var err   = getErr(r.id);
            var valid = r.test(el.value);
            group.classList.toggle('has-error', !valid);
            if (err) err.classList.toggle('is-visible', !valid);
            if (!valid) ok = false;
        });
        return ok;
    }

    rules.forEach(function (r) {
        getEl(r.id).addEventListener('input', function () {
            if (this.closest('.ct-fg').classList.contains('has-error')) validate();
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validate()) return;

        submitBtn.classList.add('is-loading');
        submitBtn.disabled = true;
        alertOk.classList.remove('is-visible');
        alertErr.classList.remove('is-visible');

        fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form)
        })
        .then(function (res) {
            if (!res.ok) throw new Error('server error');
            alertOk.classList.add('is-visible');
            form.reset();
            form.querySelectorAll('.has-error').forEach(function (g) { g.classList.remove('has-error'); });
            form.querySelectorAll('.ct-field-err.is-visible').forEach(function (e) { e.classList.remove('is-visible'); });
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        })
        .catch(function () { alertErr.classList.add('is-visible'); })
        .finally(function () {
            submitBtn.classList.remove('is-loading');
            submitBtn.disabled = false;
        });
    });
})();
</script>
@endpush