@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->name . ' — DriveX Premium Car Rental')
@section('meta_description', 'Sewa ' . $car->brand . ' ' . $car->name . ' mulai Rp ' . number_format($car->price_per_day, 0, ',', '.') . '/hari. Armada premium, proses mudah, pengiriman fleksibel.')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════════════════
   DRIVEX PREMIUM CAR DETAIL — World-class design
   Inspired by: Porsche.com × Airbnb × Tesla × Apple.com
══════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; }

.px-page {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #fafafa;
    color: #111;
    line-height: 1.5;
    overflow-x: hidden;
}
[data-theme="dark"] .px-page { background: #0a0a0a; color: #f0f0f0; }

/* ── SCROLL REVEAL ── */
.px-reveal { opacity: 0; transform: translateY(32px);
    transition: opacity .8s cubic-bezier(.16,1,.3,1), transform .8s cubic-bezier(.16,1,.3,1); }
.px-reveal.px-in { opacity: 1; transform: none; }
.px-d1 { transition-delay: .12s; }
.px-d2 { transition-delay: .24s; }
.px-d3 { transition-delay: .36s; }

/* ══════════════════════════════════════════
   HERO — Full bleed cinematic
══════════════════════════════════════════ */
.px-hero {
    position: relative;
    height: 100vh;
    min-height: 680px;
    max-height: 900px;
    overflow: hidden;
    background: #0a0a0a;
    display: flex; align-items: flex-end;
}
@media (max-width: 768px) { .px-hero { height: 85vh; min-height: 500px; } }

.px-hero-img {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    opacity: 0;
    transform: scale(1.08);
    transition: transform 2s cubic-bezier(.16,1,.3,1), opacity 1.2s ease;
}
.px-hero.px-loaded .px-hero-img { opacity: 0.88; transform: scale(1); }

.px-hero-no-img {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, #0d0d0d 0%, #1a1a2e 50%, #0d0d0d 100%);
    display: flex; align-items: center; justify-content: center;
}
.px-hero-no-img i { font-size: 120px; color: rgba(255,255,255,.06); }

/* Multi-layer scrim for depth */
.px-hero-scrim {
    position: absolute; inset: 0;
    background:
        linear-gradient(to top, rgba(0,0,0,.92) 0%, rgba(0,0,0,.3) 35%, rgba(0,0,0,0) 65%),
        linear-gradient(to right, rgba(0,0,0,.3) 0%, transparent 60%);
}

/* Vignette overlay */
.px-hero-vignette {
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 80% at 50% 50%, transparent 50%, rgba(0,0,0,.4) 100%);
    pointer-events: none;
}

.px-hero-content {
    position: relative; z-index: 10;
    width: 100%; padding: 0 0 72px;
    color: #fff;
}
@media (max-width: 768px) { .px-hero-content { padding-bottom: 44px; } }

.px-hero-inner {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 32px; flex-wrap: wrap;
}

.px-hero-text {}

.px-hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,.12);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.9); font-size: 11px; font-weight: 600;
    letter-spacing: .08em; text-transform: uppercase;
    padding: 6px 14px; border-radius: 999px;
    margin-bottom: 20px;
}
.px-hero-badge::before {
    content: ''; width: 6px; height: 6px;
    border-radius: 50%; background: #34d399;
    box-shadow: 0 0 8px rgba(52,211,153,.8);
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: .6; transform: scale(1.3); }
}
.px-hero-badge.unavailable::before { background: #9ca3af; box-shadow: none; animation: none; }

.px-hero-brand {
    font-size: 13px; font-weight: 600; letter-spacing: .12em;
    text-transform: uppercase; color: rgba(255,255,255,.55);
    margin-bottom: 10px;
}

.px-hero-name {
    font-size: clamp(44px, 9vw, 104px);
    font-weight: 800; letter-spacing: -0.04em;
    line-height: .95; margin: 0 0 24px;
    background: linear-gradient(135deg, #ffffff 30%, rgba(255,255,255,.75) 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}

.px-hero-meta {
    display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
    font-size: 14px; color: rgba(255,255,255,.62);
}
.px-hero-meta-dot { color: rgba(255,255,255,.25); }

/* Price pill on hero right */
.px-hero-price-pill {
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 20px; padding: 20px 28px;
    text-align: center; min-width: 200px;
    flex-shrink: 0;
}
@media (max-width: 768px) { .px-hero-price-pill { display: none; } }
.px-hero-price-pill .amount {
    display: block; font-size: 28px; font-weight: 800;
    letter-spacing: -0.03em; color: #fff;
}
.px-hero-price-pill .unit {
    display: block; font-size: 12px; color: rgba(255,255,255,.55);
    margin-top: 2px; font-weight: 500;
}
.px-hero-price-pill .px-hero-cta {
    display: block; margin-top: 14px;
    background: #fff; color: #111; font-weight: 700;
    font-size: 13px; padding: 10px 0; border-radius: 999px;
    text-decoration: none; transition: all .2s;
}
.px-hero-price-pill .px-hero-cta:hover { background: #f0f0f0; }

/* ── SCROLL CUE ── */
.px-scroll-cue {
    position: absolute; bottom: 28px; left: 50%;
    transform: translateX(-50%); z-index: 10;
    display: flex; flex-direction: column; align-items: center; gap: 6px;
    animation: cue-float 2s ease-in-out infinite;
    opacity: .55;
}
@keyframes cue-float {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(6px); }
}
.px-scroll-cue span { display: block; font-size: 10px; color: #fff; letter-spacing: .08em; text-transform: uppercase; }
.px-scroll-cue i { font-size: 14px; color: #fff; }

/* ══════════════════════════════════════════
   SUBNAV — Apple-style sticky glass
══════════════════════════════════════════ */
.px-subnav {
    position: sticky; top: 0; z-index: 50;
    background: rgba(250,250,250,.88);
    backdrop-filter: saturate(200%) blur(24px);
    -webkit-backdrop-filter: saturate(200%) blur(24px);
    border-bottom: .5px solid rgba(0,0,0,.12);
    height: 56px; display: flex; align-items: center;
    transition: background .3s;
}
[data-theme="dark"] .px-subnav {
    background: rgba(10,10,10,.88);
    border-bottom: .5px solid rgba(255,255,255,.1);
}

.px-subnav-inner {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
}

.px-subnav-left {
    display: flex; align-items: center; gap: 12px;
}
.px-breadcrumb {
    display: flex; align-items: center; gap: 6px;
    font-size: 13px; color: #6e6e73;
}
.px-breadcrumb a { color: #6e6e73; text-decoration: none; transition: color .15s; }
.px-breadcrumb a:hover { color: #111; }
[data-theme="dark"] .px-breadcrumb a:hover { color: #f0f0f0; }
.px-breadcrumb .sep { font-size: 10px; color: #c7c7cc; }
.px-breadcrumb .cur { color: #111; font-weight: 600; }
[data-theme="dark"] .px-breadcrumb .cur { color: #f0f0f0; }

.px-subnav-right {
    display: flex; align-items: center; gap: 16px;
}
.px-subnav-price {
    font-size: 14px; font-weight: 700; color: #111; letter-spacing: -.02em;
}
[data-theme="dark"] .px-subnav-price { color: #f0f0f0; }
.px-subnav-price span { font-weight: 400; color: #6e6e73; font-size: 12px; }

.px-subnav-btn {
    background: #111; color: #fff; font-size: 13px; font-weight: 600;
    padding: 8px 20px; border-radius: 999px; text-decoration: none;
    transition: background .2s, transform .15s;
    white-space: nowrap;
}
.px-subnav-btn:hover { background: #333; color: #fff; transform: translateY(-1px); }

[data-theme="dark"] .px-subnav-btn { background: #f0f0f0; color: #111; }
[data-theme="dark"] .px-subnav-btn:hover { background: #fff; }

/* ══════════════════════════════════════════
   BODY LAYOUT
══════════════════════════════════════════ */
.px-body { background: #fafafa; }
[data-theme="dark"] .px-body { background: #0a0a0a; }

.px-wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

.px-layout {
    display: grid; grid-template-columns: 1fr 400px;
    gap: 0; align-items: start; padding: 72px 0 120px;
}
@media (max-width: 1024px) { .px-layout { grid-template-columns: 1fr 360px; } }
@media (max-width: 900px) { .px-layout { grid-template-columns: 1fr; padding: 48px 0 80px; } }

.px-main { padding-right: 64px; }
@media (max-width: 1024px) { .px-main { padding-right: 40px; } }
@media (max-width: 900px) { .px-main { padding-right: 0; } }

/* ── Section ── */
.px-section { margin-bottom: 64px; padding-bottom: 64px; border-bottom: 1px solid rgba(0,0,0,.08); }
[data-theme="dark"] .px-section { border-bottom-color: rgba(255,255,255,.08); }
.px-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

.px-section-label {
    font-size: 11px; font-weight: 700; letter-spacing: .1em;
    text-transform: uppercase; color: #0071e3;
    margin-bottom: 10px;
}

.px-section-title {
    font-size: clamp(22px, 3vw, 30px); font-weight: 700;
    letter-spacing: -.03em; line-height: 1.1;
    margin: 0 0 32px; color: #111;
}
[data-theme="dark"] .px-section-title { color: #f0f0f0; }

/* ══════════════════════════════════════════
   SPEC TILES — Premium card-style
══════════════════════════════════════════ */
.px-spec-grid {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px;
}
@media (max-width: 600px) { .px-spec-grid { grid-template-columns: 1fr; } }

.px-spec-tile {
    background: #fff; border: 1px solid rgba(0,0,0,.08);
    border-radius: 18px; padding: 22px 24px;
    display: flex; align-items: center; gap: 18px;
    transition: all .25s cubic-bezier(.16,1,.3,1);
    cursor: default;
}
[data-theme="dark"] .px-spec-tile { background: #1a1a1a; border-color: rgba(255,255,255,.08); }
.px-spec-tile:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,0,0,.07); border-color: rgba(0,113,227,.2); }
[data-theme="dark"] .px-spec-tile:hover { box-shadow: 0 8px 30px rgba(0,0,0,.4); }

.px-spec-tile-icon {
    width: 50px; height: 50px; border-radius: 14px; flex-shrink: 0;
    background: #f5f5f7; color: #111;
    display: flex; align-items: center; justify-content: center; font-size: 22px;
}
[data-theme="dark"] .px-spec-tile-icon { background: #2a2a2a; color: #f0f0f0; }

.px-spec-tile-label {
    font-size: 11px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .06em; color: #6e6e73; margin: 0 0 4px;
}
.px-spec-tile-value {
    font-size: 17px; font-weight: 700; color: #111;
    letter-spacing: -.02em; margin: 0;
}
[data-theme="dark"] .px-spec-tile-value { color: #f0f0f0; }

/* ══════════════════════════════════════════
   TRUST BADGES
══════════════════════════════════════════ */
.px-trust-bar {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;
}
@media (max-width: 600px) { .px-trust-bar { grid-template-columns: 1fr; } }

.px-trust-item {
    display: flex; align-items: center; gap: 14px;
    padding: 18px 20px; border-radius: 16px;
    background: #fff; border: 1px solid rgba(0,0,0,.07);
    transition: all .2s;
}
[data-theme="dark"] .px-trust-item { background: #1a1a1a; border-color: rgba(255,255,255,.08); }
.px-trust-item:hover { box-shadow: 0 4px 16px rgba(0,0,0,.06); }

.px-trust-icon {
    width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
    background: rgba(0,113,227,.08); color: #0071e3;
    display: flex; align-items: center; justify-content: center; font-size: 16px;
}

.px-trust-title { font-size: 13px; font-weight: 700; color: #111; margin: 0 0 1px; }
[data-theme="dark"] .px-trust-title { color: #f0f0f0; }
.px-trust-sub { font-size: 11px; color: #86868b; margin: 0; }

/* ══════════════════════════════════════════
   DESCRIPTION
══════════════════════════════════════════ */
.px-desc {
    font-size: 17px; line-height: 1.75; color: #3a3a3c; font-weight: 400;
    max-width: 600px;
}
[data-theme="dark"] .px-desc { color: #ababab; }

/* ══════════════════════════════════════════
   POLICIES
══════════════════════════════════════════ */
.px-policy-list { list-style: none; padding: 0; margin: 0; }
.px-policy-list li {
    display: flex; gap: 16px;
    padding: 18px 0; border-bottom: .5px solid rgba(0,0,0,.07);
    font-size: 15px; line-height: 1.6; color: #3a3a3c;
    align-items: flex-start;
}
[data-theme="dark"] .px-policy-list li { color: #ababab; border-bottom-color: rgba(255,255,255,.06); }
.px-policy-list li:last-child { border-bottom: none; padding-bottom: 0; }
.px-policy-num {
    font-size: 11px; font-weight: 800; color: #0071e3;
    background: rgba(0,113,227,.08); padding: 3px 9px;
    border-radius: 8px; flex-shrink: 0; margin-top: 2px;
    letter-spacing: .03em;
}

/* ══════════════════════════════════════════
   BOOKING PANEL — Premium Airbnb-style
══════════════════════════════════════════ */
.px-sidebar { position: sticky; top: 80px; }
@media (max-width: 900px) { .px-sidebar { position: static; } }

.px-panel {
    background: #fff;
    border: 1px solid rgba(0,0,0,.14);
    border-radius: 24px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0 8px 40px rgba(0,0,0,.1), 0 2px 8px rgba(0,0,0,.06);
}
[data-theme="dark"] .px-panel {
    background: #161616; border-color: rgba(255,255,255,.12);
    box-shadow: 0 8px 40px rgba(0,0,0,.5);
}

/* Panel top image strip */
.px-panel-img-strip {
    height: 180px; overflow: hidden; position: relative;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
}
.px-panel-img-strip img {
    width: 100%; height: 100%; object-fit: cover; opacity: .7;
}
.px-panel-img-strip::after {
    content: ''; position: absolute; inset: auto 0 0 0; height: 80px;
    background: linear-gradient(to top, #fff, transparent);
}
[data-theme="dark"] .px-panel-img-strip::after { background: linear-gradient(to top, #161616, transparent); }

.px-panel-body { padding: 24px 28px 28px; }

.px-panel-car-name {
    font-size: 11px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: #6e6e73; margin: 0 0 4px;
}

.px-panel-title {
    font-size: 20px; font-weight: 700; letter-spacing: -.02em;
    color: #111; margin: 0 0 20px; line-height: 1.2;
}
[data-theme="dark"] .px-panel-title { color: #f0f0f0; }

.px-panel-price-row {
    display: flex; align-items: baseline; gap: 6px;
    margin-bottom: 6px;
}
.px-panel-price {
    font-size: 30px; font-weight: 800; letter-spacing: -.04em; color: #111;
}
[data-theme="dark"] .px-panel-price { color: #f0f0f0; }
.px-panel-price-unit { font-size: 14px; color: #6e6e73; font-weight: 400; }

.px-panel-divider { height: .5px; background: rgba(0,0,0,.1); margin: 20px 0; }
[data-theme="dark"] .px-panel-divider { background: rgba(255,255,255,.1); }

/* Mini info rows */
.px-panel-info-row {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 13.5px; padding: 9px 0;
}
.px-panel-info-label { color: #6e6e73; }
.px-panel-info-val { font-weight: 600; color: #111; }
[data-theme="dark"] .px-panel-info-val { color: #f0f0f0; }

/* Status badge inside panel */
.px-avail-badge {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 12.5px; font-weight: 700;
    padding: 6px 14px; border-radius: 999px; margin-bottom: 20px;
}
.px-avail-badge.available { background: #d1fae5; color: #065f46; }
.px-avail-badge.rented    { background: #f3f4f6; color: #6b7280; }
.px-avail-badge.maintenance { background: #fef3c7; color: #92400e; }
[data-theme="dark"] .px-avail-badge.available { background: rgba(52,211,153,.15); color: #34d399; }
[data-theme="dark"] .px-avail-badge.rented { background: rgba(156,163,175,.12); color: #9ca3af; }
[data-theme="dark"] .px-avail-badge.maintenance { background: rgba(251,191,36,.12); color: #fbbf24; }
.px-avail-badge::before {
    content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor;
}

.px-panel-btn-main {
    display: block; width: 100%; text-align: center;
    background: #111; color: #fff;
    font-size: 15px; font-weight: 700;
    padding: 16px 24px; border-radius: 14px;
    text-decoration: none; margin-bottom: 10px;
    border: none; cursor: pointer;
    transition: background .2s, transform .15s;
    letter-spacing: -.01em;
}
.px-panel-btn-main:hover { background: #333; color: #fff; transform: translateY(-1px); }
.px-panel-btn-main:active { transform: scale(.98); }

.px-panel-btn-wa {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; text-align: center; color: #111;
    font-size: 14px; font-weight: 600;
    padding: 14px 24px; border-radius: 14px;
    text-decoration: none; margin-bottom: 6px;
    border: 1.5px solid rgba(0,0,0,.14);
    transition: all .2s;
}
[data-theme="dark"] .px-panel-btn-wa { color: #f0f0f0; border-color: rgba(255,255,255,.14); }
.px-panel-btn-wa:hover { border-color: #25d366; color: #16a34a; background: rgba(37,211,102,.04); }

.px-panel-btn-alt {
    display: block; width: 100%; text-align: center;
    color: #6e6e73; font-size: 13px; font-weight: 500;
    padding: 10px; text-decoration: none; transition: color .15s;
}
.px-panel-btn-alt:hover { color: #111; }
[data-theme="dark"] .px-panel-btn-alt:hover { color: #f0f0f0; }

.px-panel-unavail {
    background: #f9fafb; border: 1.5px dashed rgba(0,0,0,.12);
    border-radius: 14px; padding: 18px; text-align: center;
    margin-bottom: 12px;
}
[data-theme="dark"] .px-panel-unavail { background: rgba(255,255,255,.03); border-color: rgba(255,255,255,.1); }
.px-panel-unavail i { font-size: 24px; display: block; margin-bottom: 8px; color: #9ca3af; }
.px-panel-unavail p { font-size: 13px; color: #6e6e73; margin: 0; }

.px-panel-legal {
    font-size: 11.5px; color: #9ca3af; text-align: center;
    margin-top: 14px; line-height: 1.5;
}
.px-panel-legal a { color: #0071e3; text-decoration: none; }
.px-panel-legal a:hover { text-decoration: underline; }

/* ══════════════════════════════════════════
   RELATED CARS
══════════════════════════════════════════ */
.px-related {
    margin-top: 100px; padding-top: 64px;
    border-top: .5px solid rgba(0,0,0,.1);
}
[data-theme="dark"] .px-related { border-top-color: rgba(255,255,255,.08); }

.px-related-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 40px; gap: 16px; flex-wrap: wrap;
}

.px-related-link {
    font-size: 14px; font-weight: 600; color: #0071e3; text-decoration: none;
    white-space: nowrap;
}
.px-related-link:hover { text-decoration: underline; }

.px-related-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
}
@media (max-width: 900px) { .px-related-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 560px) { .px-related-grid { grid-template-columns: 1fr; } }

.px-related-card {
    text-decoration: none; border-radius: 20px; overflow: hidden;
    background: #fff; border: 1px solid rgba(0,0,0,.07);
    transition: transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s;
    display: block;
}
[data-theme="dark"] .px-related-card { background: #1a1a1a; border-color: rgba(255,255,255,.07); }
.px-related-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.1); }
[data-theme="dark"] .px-related-card:hover { box-shadow: 0 20px 50px rgba(0,0,0,.5); }

.px-related-img {
    aspect-ratio: 16/11; overflow: hidden;
    background: linear-gradient(135deg, #f0f0f0, #e0e0e0); position: relative;
}
[data-theme="dark"] .px-related-img { background: linear-gradient(135deg, #1a1a1a, #2a2a2a); }
.px-related-img img { width: 100%; height: 100%; object-fit: cover;
    transition: transform .6s cubic-bezier(.16,1,.3,1); }
.px-related-card:hover .px-related-img img { transform: scale(1.05); }
.px-related-no-img {
    position: absolute; inset: 0; display: flex;
    align-items: center; justify-content: center;
    font-size: 42px; color: rgba(0,0,0,.1);
}
[data-theme="dark"] .px-related-no-img { color: rgba(255,255,255,.08); }

.px-related-body { padding: 20px 22px; }
.px-related-brand { font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .07em; color: #86868b; margin-bottom: 4px; }
.px-related-name { font-size: 17px; font-weight: 700; color: #111;
    letter-spacing: -.02em; margin-bottom: 10px; }
[data-theme="dark"] .px-related-name { color: #f0f0f0; }
.px-related-footer {
    display: flex; align-items: center; justify-content: space-between;
}
.px-related-price { font-size: 14px; font-weight: 600; color: #111; }
[data-theme="dark"] .px-related-price { color: #f0f0f0; }
.px-related-price span { font-weight: 400; color: #86868b; font-size: 12px; }
.px-related-cta {
    font-size: 12px; font-weight: 600; color: #0071e3;
}
</style>
@endpush

@section('content')
@php
    $statusClass = match ($car->status) {
        'tersedia' => 'available',
        'disewa' => 'rented',
        default => 'maintenance',
    };
    $statusLabel = match ($car->status) {
        'tersedia' => 'Tersedia',
        'disewa' => 'Sedang Disewa',
        default => 'Dalam Perawatan',
    };
    $isAvailable = $car->status === 'tersedia';
@endphp

<div class="px-page">

    {{-- ══ HERO ══ --}}
    <section class="px-hero" id="px-hero">
        @if ($car->photo)
            <img class="px-hero-img" src="{{ asset('storage/' . $car->photo) }}"
                 alt="{{ $car->brand }} {{ $car->name }}" loading="eager">
        @else
            <div class="px-hero-no-img"><i class="bi bi-car-front"></i></div>
        @endif
        <div class="px-hero-scrim"></div>
        <div class="px-hero-vignette"></div>

        <div class="px-hero-content">
            <div class="px-wrap">
                <div class="px-hero-inner px-reveal">
                    <div class="px-hero-text">
                        <div class="px-hero-badge {{ !$isAvailable ? 'unavailable' : '' }}">
                            {{ $statusLabel }}
                        </div>
                        <div class="px-hero-brand">{{ $car->brand }}</div>
                        <h1 class="px-hero-name">{{ $car->name }}</h1>
                        <div class="px-hero-meta">
                            <span>{{ ucfirst($car->transmission) }}</span>
                            <span class="px-hero-meta-dot">·</span>
                            <span>{{ $car->capacity }} Kursi</span>
                            <span class="px-hero-meta-dot">·</span>
                            <span>{{ $car->year }}</span>
                            @if ($car->fuel_type)
                                <span class="px-hero-meta-dot">·</span>
                                <span>{{ ucfirst($car->fuel_type) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="px-hero-price-pill px-reveal px-d1">
                        <span class="amount">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                        <span class="unit">per hari</span>
                        @if ($isAvailable)
                            <a href="{{ route('public.rentals.create', $car) }}" class="px-hero-cta">Sewa Sekarang</a>
                        @else
                            <a href="{{ route('public.cars.index') }}" class="px-hero-cta" style="background:#f0f0f0;color:#6e6e73;">Lihat Lainnya</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="px-scroll-cue">
            <span>Scroll</span>
            <i class="bi bi-chevron-down"></i>
        </div>
    </section>

    {{-- ══ SUBNAV ══ --}}
    <nav class="px-subnav" id="px-subnav" aria-label="Navigasi halaman">
        <div class="px-wrap">
            <div class="px-subnav-inner">
                <div class="px-subnav-left">
                    <div class="px-breadcrumb">
                        <a href="{{ route('public.home') }}">Beranda</a>
                        <i class="bi bi-chevron-right sep"></i>
                        <a href="{{ route('public.cars.index') }}">Armada</a>
                        <i class="bi bi-chevron-right sep"></i>
                        <span class="cur">{{ $car->brand }} {{ $car->name }}</span>
                    </div>
                </div>
                <div class="px-subnav-right">
                    <div class="px-subnav-price d-none d-md-block">
                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }} <span>/ hari</span>
                    </div>
                    @if ($isAvailable)
                        <a href="{{ route('public.rentals.create', $car) }}" class="px-subnav-btn">Sewa Sekarang</a>
                    @else
                        <a href="{{ route('public.cars.index') }}" class="px-subnav-btn" style="background:#9ca3af;">Lihat Lainnya</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- ══ BODY ══ --}}
    <div class="px-body">
        <div class="px-wrap">
            <div class="px-layout">

                {{-- MAIN COLUMN --}}
                <main class="px-main">

                    {{-- Spesifikasi --}}
                    <div class="px-section px-reveal">
                        <div class="px-section-label">Spesifikasi</div>
                        <h2 class="px-section-title">Detail Kendaraan</h2>
                        <div class="px-spec-grid">
                            <div class="px-spec-tile">
                                <div class="px-spec-tile-icon"><i class="bi bi-gear-wide-connected"></i></div>
                                <div>
                                    <p class="px-spec-tile-label">Transmisi</p>
                                    <p class="px-spec-tile-value">{{ ucfirst($car->transmission) }}</p>
                                </div>
                            </div>
                            <div class="px-spec-tile">
                                <div class="px-spec-tile-icon"><i class="bi bi-people-fill"></i></div>
                                <div>
                                    <p class="px-spec-tile-label">Kapasitas</p>
                                    <p class="px-spec-tile-value">{{ $car->capacity }} Penumpang</p>
                                </div>
                            </div>
                            <div class="px-spec-tile">
                                <div class="px-spec-tile-icon"><i class="bi bi-fuel-pump-fill"></i></div>
                                <div>
                                    <p class="px-spec-tile-label">Bahan Bakar</p>
                                    <p class="px-spec-tile-value">{{ ucfirst($car->fuel_type ?? 'Bensin') }}</p>
                                </div>
                            </div>
                            <div class="px-spec-tile">
                                <div class="px-spec-tile-icon"><i class="bi bi-calendar2-check"></i></div>
                                <div>
                                    <p class="px-spec-tile-label">Tahun Produksi</p>
                                    <p class="px-spec-tile-value">{{ $car->year }}</p>
                                </div>
                            </div>
                            @if ($car->type)
                            <div class="px-spec-tile">
                                <div class="px-spec-tile-icon"><i class="bi bi-car-front-fill"></i></div>
                                <div>
                                    <p class="px-spec-tile-label">Tipe</p>
                                    <p class="px-spec-tile-value">{{ $car->type }}</p>
                                </div>
                            </div>
                            @endif
                            <div class="px-spec-tile">
                                <div class="px-spec-tile-icon"><i class="bi bi-123"></i></div>
                                <div>
                                    <p class="px-spec-tile-label">Nomor Plat</p>
                                    <p class="px-spec-tile-value" style="letter-spacing:.06em; font-family:'Courier New', monospace;">{{ $car->license_plate }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Trust Badges --}}
                    <div class="px-section px-reveal px-d1">
                        <div class="px-section-label">Kenapa DriveX</div>
                        <h2 class="px-section-title">Sewa mudah, aman & terpercaya</h2>
                        <div class="px-trust-bar">
                            <div class="px-trust-item">
                                <div class="px-trust-icon"><i class="bi bi-shield-fill-check"></i></div>
                                <div>
                                    <p class="px-trust-title">Armada Terverifikasi</p>
                                    <p class="px-trust-sub">Setiap kendaraan diinspeksi sebelum sewa</p>
                                </div>
                            </div>
                            <div class="px-trust-item">
                                <div class="px-trust-icon"><i class="bi bi-clock-history"></i></div>
                                <div>
                                    <p class="px-trust-title">Proses Cepat</p>
                                    <p class="px-trust-sub">Konfirmasi booking dalam 15 menit</p>
                                </div>
                            </div>
                            <div class="px-trust-item">
                                <div class="px-trust-icon"><i class="bi bi-headset"></i></div>
                                <div>
                                    <p class="px-trust-title">Dukungan 24/7</p>
                                    <p class="px-trust-sub">Tim siap membantu kapanpun</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    @if ($car->description)
                    <div class="px-section px-reveal px-d1">
                        <div class="px-section-label">Tentang</div>
                        <h2 class="px-section-title">Kendaraan Ini</h2>
                        <div class="px-desc">{{ $car->description }}</div>
                    </div>
                    @endif

                    {{-- Kebijakan --}}
                    <div class="px-section px-reveal px-d2">
                        <div class="px-section-label">Ketentuan</div>
                        <h2 class="px-section-title">Syarat & Kebijakan Sewa</h2>
                        <ul class="px-policy-list">
                            <li>
                                <div class="px-policy-num">01</div>
                                <div>KTP dan SIM A yang masih berlaku wajib diserahkan saat pengambilan kendaraan.</div>
                            </li>
                            <li>
                                <div class="px-policy-num">02</div>
                                <div>Kendaraan diserahkan dengan bahan bakar penuh dan wajib dikembalikan dalam kondisi serupa.</div>
                            </li>
                            <li>
                                <div class="px-policy-num">03</div>
                                <div>Keterlambatan pengembalian dikenakan biaya sesuai tarif harian yang berlaku.</div>
                            </li>
                            <li>
                                <div class="px-policy-num">04</div>
                                <div>Penyewa bertanggung jawab penuh atas segala kerusakan yang terjadi selama masa sewa.</div>
                            </li>
                            <li>
                                <div class="px-policy-num">05</div>
                                <div>Kendaraan tidak boleh dipinjamkan atau digunakan untuk keperluan melanggar hukum.</div>
                            </li>
                        </ul>
                    </div>

                </main>

                {{-- BOOKING SIDEBAR --}}
                <div class="px-sidebar px-reveal px-d2">
                    <div class="px-panel">
                        @if ($car->photo)
                        <div class="px-panel-img-strip">
                            <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->name }}">
                        </div>
                        @endif

                        <div class="px-panel-body">
                            <div class="px-panel-car-name">{{ $car->brand }}</div>
                            <div class="px-panel-title">{{ $car->name }}</div>

                            <div class="px-panel-price-row">
                                <div class="px-panel-price">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</div>
                                <div class="px-panel-price-unit">/ hari</div>
                            </div>

                            <div class="px-avail-badge {{ $statusClass }}">{{ $statusLabel }}</div>

                            <div class="px-panel-divider"></div>

                            <div class="px-panel-info-row">
                                <span class="px-panel-info-label">Transmisi</span>
                                <span class="px-panel-info-val">{{ ucfirst($car->transmission) }}</span>
                            </div>
                            <div class="px-panel-info-row">
                                <span class="px-panel-info-label">Kapasitas</span>
                                <span class="px-panel-info-val">{{ $car->capacity }} Orang</span>
                            </div>
                            @if ($car->type)
                            <div class="px-panel-info-row">
                                <span class="px-panel-info-label">Tipe</span>
                                <span class="px-panel-info-val">{{ $car->type }}</span>
                            </div>
                            @endif

                            <div class="px-panel-divider"></div>

                            @if ($isAvailable)
                                <a href="{{ route('public.rentals.create', $car) }}" class="px-panel-btn-main">
                                    Pesan Sekarang
                                </a>
                                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik menyewa ' . $car->brand . ' ' . $car->name . '. Apakah masih tersedia?') }}"
                                   class="px-panel-btn-wa" target="_blank" rel="noopener">
                                    <i class="bi bi-whatsapp"></i> Tanya via WhatsApp
                                </a>
                            @else
                                <div class="px-panel-unavail">
                                    <i class="bi bi-calendar-x"></i>
                                    <p>Kendaraan ini sedang tidak tersedia untuk disewa saat ini.</p>
                                </div>
                                <a href="{{ route('public.cars.index') }}" class="px-panel-btn-main">
                                    Lihat Kendaraan Lain
                                </a>
                            @endif

                            <div class="px-panel-legal">
                                Dengan memesan, Anda menyetujui <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a> kami. Asuransi dasar sudah termasuk.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ══ RELATED CARS ══ --}}
            @if (isset($relatedCars) && $relatedCars->count())
            <div class="px-related px-reveal">
                <div class="px-related-head">
                    <div>
                        <div class="px-section-label">Jelajahi Lebih</div>
                        <h2 class="px-section-title" style="margin-bottom: 0;">Pilihan Lainnya</h2>
                    </div>
                    <a href="{{ route('public.cars.index') }}" class="px-related-link">Lihat Semua Armada →</a>
                </div>
                <div class="px-related-grid">
                    @foreach ($relatedCars->take(3) as $i => $related)
                    <a href="{{ route('public.cars.show', $related) }}"
                       class="px-related-card px-reveal" style="transition-delay: {{ $i * 100 }}ms">
                        <div class="px-related-img">
                            @if ($related->photo)
                                <img src="{{ asset('storage/' . $related->photo) }}" alt="{{ $related->brand }} {{ $related->name }}" loading="lazy">
                            @else
                                <div class="px-related-no-img"><i class="bi bi-car-front"></i></div>
                            @endif
                        </div>
                        <div class="px-related-body">
                            <div class="px-related-brand">{{ $related->brand }}</div>
                            <div class="px-related-name">{{ $related->name }}</div>
                            <div class="px-related-footer">
                                <div class="px-related-price">
                                    Rp {{ number_format($related->price_per_day, 0, ',', '.') }}
                                    <span>/ hari</span>
                                </div>
                                <span class="px-related-cta">Lihat Detail →</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // ── Hero load animation ──
    const hero = document.getElementById('px-hero');
    if (hero) {
        const img = hero.querySelector('.px-hero-img');
        if (img) {
            if (img.complete) hero.classList.add('px-loaded');
            else img.addEventListener('load', () => hero.classList.add('px-loaded'));
        } else {
            hero.classList.add('px-loaded');
        }
    }

    // ── Scroll reveals ──
    const reveals = document.querySelectorAll('.px-reveal');
    const io = window.IntersectionObserver
        ? new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('px-in');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.08 })
        : null;

    reveals.forEach(el => {
        if (io) io.observe(el);
        else el.classList.add('px-in');
    });

    // ── Subnav scroll hide/show ──
    const subnav = document.getElementById('px-subnav');
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const cur = window.scrollY;
        if (subnav) {
            if (cur > 100) {
                subnav.style.transform = cur > lastScroll ? 'translateY(-100%)' : 'translateY(0)';
                subnav.style.transition = 'transform .3s ease';
            } else {
                subnav.style.transform = 'translateY(0)';
            }
        }
        lastScroll = cur;
    }, { passive: true });

})();
</script>
@endpush