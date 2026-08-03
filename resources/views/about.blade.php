@extends('layouts.app')

@section('title', 'Tentang DriveX — Premium Car Rental Indonesia')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   ABOUT PAGE — Premium Emerald Design System
═══════════════════════════════════════════════════════════ */
.ab { font-family: var(--font-body); color: var(--navy); }

/* ── Reveal ── */
.ab-reveal {
    opacity: 0; transform: translateY(20px);
    transition: opacity .65s var(--ease), transform .65s var(--ease);
}
.ab-reveal.ab-in { opacity: 1; transform: translateY(0); }
.ab-d1 { transition-delay: 60ms; }
.ab-d2 { transition-delay: 120ms; }
.ab-d3 { transition-delay: 180ms; }
.ab-d4 { transition-delay: 240ms; }

/* ── Section spacing ── */
.ab-section { padding: 96px 0; }
.ab-section-sm { padding: 64px 0; }

/* ── Eyebrow ── */
.ab-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-display);
    font-size: 11.5px; font-weight: 700;
    letter-spacing: .08em; text-transform: uppercase;
    color: var(--em); background: var(--em-3);
    border: 1px solid rgba(15,118,110,.2);
    padding: 6px 14px; border-radius: 999px;
    margin-bottom: 16px;
}
[data-theme="dark"] .ab-eyebrow { background: rgba(15,118,110,.15); }

.ab-heading {
    font-family: var(--font-display); font-weight: 800;
    font-size: clamp(26px, 3vw, 38px);
    line-height: 1.15; letter-spacing: -.02em;
    color: var(--navy); margin: 0 0 16px;
}
.ab-heading span { color: var(--em); }
.ab-heading .accent { color: var(--accent); }

.ab-sub {
    font-size: clamp(15px, 1.2vw, 17px); color: var(--muted);
    max-width: 580px; line-height: 1.65; margin: 0;
}

/* ═══════════════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════════════ */
.ab-hero {
    position: relative; overflow: hidden;
    min-height: 520px; display: flex;
    align-items: center; justify-content: center;
    text-align: center; isolation: isolate;
}

.ab-hero-bg {
    position: absolute; inset: 0;
    background:
        linear-gradient(160deg,
            rgba(5,15,32,.95) 0%,
            rgba(5,15,32,.82) 45%,
            rgba(5,15,32,.88) 100%),
        url('/images/hero1.jpg') center 35% / cover no-repeat;
}

/* Emerald glow orbs */
.ab-hero-orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; filter: blur(60px);
}
.ab-hero-orb-1 {
    width: 400px; height: 400px;
    top: -120px; right: -100px;
    background: radial-gradient(circle, rgba(15,118,110,.22), transparent 70%);
    animation: abOrbFloat 9s ease-in-out infinite alternate;
}
.ab-hero-orb-2 {
    width: 280px; height: 280px;
    bottom: -80px; left: -60px;
    background: radial-gradient(circle, rgba(245,158,11,.1), transparent 70%);
    animation: abOrbFloat 11s ease-in-out infinite alternate-reverse;
}

/* Grid overlay */
.ab-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
    background-size: 56px 56px;
    pointer-events: none;
}

@keyframes abOrbFloat {
    0%   { transform: translate(0,0) scale(1); }
    100% { transform: translate(20px,-20px) scale(1.12); }
}

.ab-hero-content {
    position: relative; z-index: 2;
    max-width: 720px; padding: 80px 24px;
}

.ab-hero-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.18);
    backdrop-filter: blur(10px);
    padding: 7px 16px; border-radius: 999px;
    font-size: 12.5px; color: rgba(255,255,255,.88);
    font-weight: 500; margin-bottom: 22px;
}
.ab-hero-badge i { color: var(--em-2); }

.ab-hero h1 {
    font-family: var(--font-display); font-weight: 800;
    font-size: clamp(32px, 5vw, 60px);
    line-height: 1.08; letter-spacing: -.03em;
    background: linear-gradient(135deg, #fff 40%, var(--em-2) 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 20px;
}

.ab-hero p {
    color: rgba(255,255,255,.68); font-size: 17px;
    line-height: 1.72; max-width: 580px; margin: 0 auto 32px;
}

.ab-hero-cta {
    display: flex; flex-wrap: wrap; gap: 12px;
    justify-content: center;
}

.ab-btn-em {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 14.5px;
    padding: 13px 26px; border-radius: var(--r-sm);
    text-decoration: none; border: none;
    box-shadow: 0 10px 28px -8px var(--em-glow);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease);
}
.ab-btn-em:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 16px 36px -10px var(--em-glow); }

.ab-btn-ghost {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,.09);
    border: 1.5px solid rgba(255,255,255,.28);
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 14.5px;
    padding: 13px 26px; border-radius: var(--r-sm);
    text-decoration: none;
    transition: all .22s var(--ease);
}
.ab-btn-ghost:hover { color: #fff; background: rgba(255,255,255,.18); border-color: rgba(255,255,255,.5); transform: translateY(-2px); }

/* Hero entrance animations */
@keyframes abHeroIn {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
}
.ab-hero-content > * {
    opacity: 0;
    animation: abHeroIn .7s var(--ease) forwards;
}
.ab-hero-content .ab-hero-badge { animation-delay: .05s; }
.ab-hero-content h1 { animation-delay: .15s; }
.ab-hero-content p  { animation-delay: .28s; }
.ab-hero-content .ab-hero-cta { animation-delay: .4s; }

/* ── Trust bar floating ── */
.ab-trust-bar {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    margin-top: -48px; margin-bottom: 0;
    position: relative; z-index: 3;
    padding: 24px 32px;
    box-shadow: var(--sh-md);
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    backdrop-filter: blur(12px);
}

[data-theme="dark"] .ab-trust-bar { background: var(--surface); }

.ab-trust-item {
    display: flex; align-items: center; gap: 14px;
    padding-left: 20px;
    border-left: 1px solid var(--border);
}
.ab-trust-item:first-child { border-left: none; padding-left: 0; }

.ab-trust-icon {
    width: 46px; height: 46px; border-radius: 13px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
    box-shadow: 0 6px 16px -8px var(--em-glow);
    transition: transform .2s var(--ease);
}
.ab-trust-item:hover .ab-trust-icon { transform: scale(1.08) rotate(-4deg); }

.ab-trust-num {
    font-family: var(--font-display); font-weight: 800;
    font-size: 22px; color: var(--navy); line-height: 1;
}
.ab-trust-lbl { font-size: 12px; color: var(--muted); margin-top: 3px; font-weight: 500; }

@media (max-width: 767px) {
    .ab-trust-bar { grid-template-columns: 1fr 1fr; padding: 20px; gap: 16px; margin-top: -24px; }
    .ab-trust-item { padding-left: 14px; }
    .ab-trust-item:nth-child(odd) { border-left: none; padding-left: 0; }
    .ab-trust-item:nth-child(even) { border-left: 1px solid var(--border); }
}

@media (max-width: 479px) {
    .ab-trust-bar { grid-template-columns: 1fr; }
    .ab-trust-item { border-left: none !important; padding-left: 0 !important; }
    .ab-trust-item + .ab-trust-item { border-top: 1px solid var(--border); padding-top: 14px; }
}

/* ═══════════════════════════════════════════════════════════
   WHO WE ARE — PROFILE SECTION
═══════════════════════════════════════════════════════════ */
.ab-profile {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 64px; align-items: center;
}

@media (max-width: 991px) { .ab-profile { grid-template-columns: 1fr; gap: 40px; } }

.ab-profile-img {
    position: relative; border-radius: var(--r-xl);
    overflow: hidden; aspect-ratio: 4 / 3;
    background: linear-gradient(135deg, var(--bg), var(--border));
    box-shadow: var(--sh-lg);
}
.ab-profile-img img { width: 100%; height: 100%; object-fit: cover; }

.ab-profile-img-badge {
    position: absolute; bottom: 20px; left: 20px;
    background: rgba(5,15,32,.82);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: var(--r-md);
    padding: 14px 18px;
    display: flex; align-items: center; gap: 12px;
}
.ab-profile-img-badge .dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: #22C55E; flex-shrink: 0;
    box-shadow: 0 0 0 4px rgba(34,197,94,.2);
    animation: abPulse 2s infinite;
}
@keyframes abPulse {
    0%, 100% { box-shadow: 0 0 0 4px rgba(34,197,94,.2); }
    50%       { box-shadow: 0 0 0 8px rgba(34,197,94,.08); }
}
.ab-profile-img-badge strong { color: #fff; font-size: 14px; font-weight: 700; display: block; }
.ab-profile-img-badge span  { color: rgba(255,255,255,.6); font-size: 11.5px; }

.ab-profile-text {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 32px;
    position: relative; overflow: hidden;
    box-shadow: var(--sh-sm);
    margin-top: 20px;
}
.ab-profile-text::before {
    content: '"'; position: absolute;
    top: -10px; left: 18px;
    font-size: 100px; color: var(--em);
    opacity: .06; font-family: Georgia, serif; line-height: 1;
}
.ab-profile-text p { font-size: 15px; color: var(--muted); line-height: 1.8; margin-bottom: 14px; }
.ab-profile-text p:last-child { margin-bottom: 0; }
.ab-profile-text .em-text { color: var(--em); font-weight: 600; }

/* ═══════════════════════════════════════════════════════════
   VISION & MISSION
═══════════════════════════════════════════════════════════ */
.ab-vm-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-lg); padding: 32px;
    height: 100%; position: relative; overflow: hidden;
    transition: all .25s var(--ease);
    box-shadow: var(--sh-xs);
}
.ab-vm-card::before {
    content: ''; position: absolute;
    inset: 0 0 auto 0; height: 4px;
    background: linear-gradient(90deg, var(--em), var(--em-2), var(--accent));
    background-size: 200% 100%;
    animation: abShimmer 3s ease-in-out infinite;
}
@keyframes abShimmer {
    0%, 100% { background-position: 0% 0%; }
    50% { background-position: 100% 0%; }
}
.ab-vm-card:hover { transform: translateY(-6px); box-shadow: var(--sh-md); }

.ab-vm-icon {
    width: 54px; height: 54px; border-radius: 15px; margin-bottom: 20px;
    background: var(--em-3); color: var(--em);
    display: flex; align-items: center; justify-content: center;
    font-size: 24px;
    transition: all .25s var(--ease);
}
[data-theme="dark"] .ab-vm-icon { background: rgba(15,118,110,.2); }
.ab-vm-card:hover .ab-vm-icon {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; box-shadow: 0 8px 20px -8px var(--em-glow);
}

.ab-vm-card h5 {
    font-family: var(--font-display); font-weight: 700;
    font-size: 18px; color: var(--navy); margin-bottom: 12px;
}
.ab-vm-card p { font-size: 14.5px; color: var(--muted); line-height: 1.7; margin: 0; }

.ab-vm-list { list-style: none; padding: 0; margin: 0; }
.ab-vm-list li {
    display: flex; align-items: flex-start; gap: 10px;
    font-size: 14.5px; color: var(--muted); line-height: 1.6;
    margin-bottom: 10px;
}
.ab-vm-list li:last-child { margin-bottom: 0; }
.ab-vm-list li i { color: var(--em); margin-top: 2px; flex-shrink: 0; font-size: 13px; }

/* ═══════════════════════════════════════════════════════════
   SERVICES
═══════════════════════════════════════════════════════════ */
.ab-services { background: var(--bg); }
[data-theme="dark"] .ab-services { background: var(--bg); }

.ab-svc-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-lg); padding: 28px 22px;
    height: 100%; text-align: center; position: relative; overflow: hidden;
    transition: all .25s var(--ease);
}
.ab-svc-card::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(circle at 50% 0%, rgba(15,118,110,.08), transparent 70%);
    opacity: 0; transition: opacity .25s ease;
}
.ab-svc-card:hover { transform: translateY(-7px); box-shadow: 0 20px 48px -16px rgba(15,118,110,.18); border-color: rgba(15,118,110,.3); }
.ab-svc-card:hover::after { opacity: 1; }
.ab-svc-card > * { position: relative; z-index: 1; }

.ab-svc-icon {
    width: 56px; height: 56px; border-radius: 16px;
    background: var(--em-3); color: var(--em);
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; margin: 0 auto 18px;
    transition: all .25s var(--ease);
}
[data-theme="dark"] .ab-svc-icon { background: rgba(15,118,110,.2); }
.ab-svc-card:hover .ab-svc-icon {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; transform: scale(1.1) rotate(-4deg);
    box-shadow: 0 8px 20px -8px var(--em-glow);
}

.ab-svc-card h6 {
    font-family: var(--font-display); font-weight: 700;
    font-size: 15.5px; color: var(--navy); margin-bottom: 8px;
}
.ab-svc-card p { font-size: 13.5px; color: var(--muted); line-height: 1.65; margin: 0; }

/* ═══════════════════════════════════════════════════════════
   STATS
═══════════════════════════════════════════════════════════ */
.ab-stats {
    background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
    position: relative; overflow: hidden;
}
[data-theme="dark"] .ab-stats { background: linear-gradient(135deg, #050C1A, #0A1628); }

.ab-stats::before {
    content: ''; position: absolute;
    top: -100px; right: -100px; width: 500px; height: 500px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.18), transparent 70%);
    pointer-events: none;
}
.ab-stats::after {
    content: ''; position: absolute;
    bottom: -80px; left: -60px; width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,158,11,.08), transparent 70%);
    pointer-events: none;
}

.ab-stat-card {
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(255,255,255,.09);
    border-radius: var(--r-lg); padding: 32px 20px;
    text-align: center; position: relative; overflow: hidden;
    transition: all .25s var(--ease);
}
.ab-stat-card:hover { transform: translateY(-6px); border-color: rgba(15,118,110,.4); background: rgba(15,118,110,.08); }
.ab-stat-card::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(circle at 80% 0%, rgba(15,118,110,.15), transparent 70%);
    pointer-events: none;
}

.ab-stat-num {
    font-family: var(--font-display); font-weight: 800;
    font-size: clamp(32px, 4vw, 48px); color: var(--em-2);
    line-height: 1; display: block;
}
.ab-stat-suffix { font-size: .55em; color: rgba(255,255,255,.6); }
.ab-stat-label { font-size: 14px; color: rgba(255,255,255,.65); margin-top: 8px; font-weight: 500; }

/* ═══════════════════════════════════════════════════════════
   TEAM
═══════════════════════════════════════════════════════════ */
.ab-team-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-lg); overflow: hidden;
    text-align: center; height: 100%;
    transition: all .25s var(--ease);
    box-shadow: var(--sh-xs);
}
.ab-team-card:hover { transform: translateY(-7px); box-shadow: var(--sh-md); border-color: rgba(15,118,110,.3); }

.ab-team-card.is-lead {
    border-color: rgba(15,118,110,.4);
    background: linear-gradient(180deg, var(--surface), var(--em-3));
}
[data-theme="dark"] .ab-team-card.is-lead { background: linear-gradient(180deg, var(--surface), rgba(15,118,110,.1)); }

.ab-team-photo-wrap {
    width: 96px; height: 96px; border-radius: 50%;
    margin: 28px auto 12px;
    border: 3px solid rgba(15,118,110,.2);
    overflow: hidden; transition: all .25s var(--ease);
}
.ab-team-card:hover .ab-team-photo-wrap { border-color: var(--em); transform: scale(1.06); }
.is-lead .ab-team-photo-wrap { border-color: var(--em); box-shadow: 0 0 0 4px rgba(15,118,110,.12); }

.ab-team-photo-wrap img { width: 100%; height: 100%; object-fit: cover; }
.ab-team-avatar {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; font-family: var(--font-display); font-weight: 800;
    font-size: 32px;
    display: flex; align-items: center; justify-content: center;
}

.ab-team-name {
    font-family: var(--font-display); font-weight: 700;
    font-size: 15.5px; color: var(--navy); margin-bottom: 4px;
}
.ab-team-role { color: var(--em); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 16px; }
.ab-team-bio { font-size: 13px; color: var(--muted); line-height: 1.6; padding: 0 16px; margin-bottom: 18px; }

.ab-team-socials {
    display: flex; justify-content: center; gap: 8px;
    padding-bottom: 22px;
}
.ab-team-socials a {
    width: 34px; height: 34px; border-radius: 10px;
    background: var(--bg); border: 1px solid var(--border);
    color: var(--muted); display: flex; align-items: center; justify-content: center;
    font-size: 13px; text-decoration: none; transition: all .18s ease;
}
.ab-team-socials a:hover {
    background: var(--em); color: #fff;
    border-color: transparent; transform: translateY(-3px);
    box-shadow: 0 6px 16px -6px var(--em-glow);
}

/* ═══════════════════════════════════════════════════════════
   LOCATION
═══════════════════════════════════════════════════════════ */
.ab-location-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-xl); overflow: hidden;
    box-shadow: var(--sh-md);
    display: grid; grid-template-columns: 1fr 1fr;
}
@media (max-width: 767px) { .ab-location-card { grid-template-columns: 1fr; } }

.ab-location-info { padding: 36px 32px; }
.ab-location-item {
    display: flex; align-items: flex-start; gap: 14px;
    margin-bottom: 22px;
}
.ab-location-item:last-of-type { margin-bottom: 28px; }
.ab-location-icon {
    width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
    background: var(--em-3); color: var(--em);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; transition: all .2s ease;
}
[data-theme="dark"] .ab-location-icon { background: rgba(15,118,110,.2); }
.ab-location-item:hover .ab-location-icon {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; transform: scale(1.06);
}
.ab-location-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); margin-bottom: 3px; }
.ab-location-value { font-size: 14.5px; font-weight: 600; color: var(--navy); }

.ab-location-map {
    width: 100%; height: 100%; min-height: 340px;
    border: none; display: block;
}
[data-theme="dark"] .ab-location-map {
    filter: grayscale(.2) invert(.88) hue-rotate(180deg) brightness(.95) contrast(.9);
}

.ab-location-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 13.5px;
    padding: 12px 22px; border-radius: var(--r-sm);
    text-decoration: none; border: none;
    box-shadow: 0 6px 18px -8px var(--em-glow);
    transition: all .2s var(--ease);
}
.ab-location-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 24px -8px var(--em-glow); }

/* ═══════════════════════════════════════════════════════════
   CTA BANNER
═══════════════════════════════════════════════════════════ */
.ab-cta {
    background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
    border-radius: var(--r-xl);
    padding: clamp(40px, 6vw, 72px) clamp(24px, 5vw, 64px);
    position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 32px;
}
[data-theme="dark"] .ab-cta { background: linear-gradient(135deg, #050C1A, #0A1628); }

.ab-cta::before {
    content: ''; position: absolute;
    top: -80px; right: -80px; width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.25), transparent 70%);
    pointer-events: none;
}
.ab-cta-eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: var(--em-2); margin-bottom: 10px; }
.ab-cta h3 {
    font-family: var(--font-display); font-weight: 800;
    font-size: clamp(22px, 2.5vw, 34px); color: #fff;
    margin-bottom: 10px; letter-spacing: -.02em;
}
.ab-cta p { font-size: 15px; color: rgba(255,255,255,.6); margin: 0; }
.ab-cta-content { position: relative; z-index: 1; }
.ab-cta-actions { display: flex; gap: 12px; flex-wrap: wrap; position: relative; z-index: 1; }

.ab-btn-accent {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, var(--accent), var(--accent-deep));
    color: #fff; font-family: var(--font-display);
    font-weight: 700; font-size: 14.5px;
    padding: 13px 26px; border-radius: var(--r-sm);
    text-decoration: none; border: none;
    box-shadow: 0 10px 28px -10px var(--accent-glow);
    transition: all .22s var(--ease);
}
.ab-btn-accent:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 16px 36px -10px var(--accent-glow); }
</style>
@endpush

@section('content')
<div class="ab">

{{-- ═══════════════════════════════════════════════════════════
     HERO
═══════════════════════════════════════════════════════════ --}}
<div class="ab-hero">
    <div class="ab-hero-bg"></div>
    <div class="ab-hero-orb ab-hero-orb-1"></div>
    <div class="ab-hero-orb ab-hero-orb-2"></div>
    <div class="ab-hero-grid"></div>

    <div class="ab-hero-content">
        <div class="ab-hero-badge">
            <i class="bi bi-award-fill"></i>
            Premium Car Rental Indonesia
        </div>

        <h1>Tentang<br>DriveX</h1>

        <p>
            Kami hadir sebagai solusi transportasi premium yang mengutamakan
            kenyamanan, keamanan, dan pengalaman berkendara terbaik untuk setiap pelanggan.
        </p>

        <div class="ab-hero-cta">
            <a href="{{ route('public.cars.index') }}" class="ab-btn-em">
                <i class="bi bi-car-front-fill"></i> Lihat Armada
            </a>
            <a href="https://wa.me/6281234567890" class="ab-btn-ghost" target="_blank">
                <i class="bi bi-whatsapp"></i> Hubungi Kami
            </a>
        </div>
    </div>
</div>

{{-- ── Trust bar ── --}}
<div class="container">
    <div class="ab-trust-bar ab-reveal">
        <div class="ab-trust-item">
            <div class="ab-trust-icon"><i class="bi bi-calendar2-check-fill"></i></div>
            <div>
                <div class="ab-trust-num" data-target="2021">2021</div>
                <div class="ab-trust-lbl">Berdiri Sejak</div>
            </div>
        </div>
        <div class="ab-trust-item">
            <div class="ab-trust-icon"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="ab-trust-num">500<span style="font-size:.7em;color:var(--muted);">+</span></div>
                <div class="ab-trust-lbl">Pelanggan Puas</div>
            </div>
        </div>
        <div class="ab-trust-item">
            <div class="ab-trust-icon"><i class="bi bi-car-front-fill"></i></div>
            <div>
                <div class="ab-trust-num">50<span style="font-size:.7em;color:var(--muted);">+</span></div>
                <div class="ab-trust-lbl">Armada Aktif</div>
            </div>
        </div>
        <div class="ab-trust-item">
            <div class="ab-trust-icon"><i class="bi bi-star-fill"></i></div>
            <div>
                <div class="ab-trust-num">4.9<span style="font-size:.6em;color:var(--muted);">/5</span></div>
                <div class="ab-trust-lbl">Rating Rata-rata</div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     WHO WE ARE
═══════════════════════════════════════════════════════════ --}}
<section class="ab-section">
    <div class="container">
        <div class="ab-profile">
            {{-- Image side --}}
            <div class="ab-reveal">
                <div class="ab-profile-img">
                    <img src="/images/hero1.jpg" alt="Tim DriveX" loading="lazy">
                    <div class="ab-profile-img-badge">
                        <div class="dot"></div>
                        <div>
                            <strong>Beroperasi 24/7</strong>
                            <span>Siap melayani Anda</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Text side --}}
            <div class="ab-reveal ab-d1">
                <div class="ab-eyebrow"><i class="bi bi-building"></i> Profil Perusahaan</div>
                <h2 class="ab-heading">Siapa <span>DriveX</span>?</h2>
                <p class="ab-sub" style="margin-bottom:24px;">
                    Layanan rental kendaraan premium yang berdiri atas semangat memberikan pengalaman berkendara terbaik.
                </p>

                <div class="ab-profile-text">
                    <p>
                        <span class="em-text">DriveX</span> adalah perusahaan rental mobil modern yang lahir dari kebutuhan akan
                        layanan transportasi yang lebih <span class="em-text">personal, cepat, dan terpercaya</span>. Kami tidak hanya
                        menyewakan kendaraan — kami menyediakan pengalaman perjalanan yang sesungguhnya premium.
                    </p>
                    <p>
                        Dengan armada kendaraan terawat yang rutin dicek dan dibersihkan, proses pemesanan yang cepat dan
                        transparan, serta tim customer service yang selalu siap 24/7, kami hadir sebagai mitra perjalanan
                        terpercaya Anda — untuk keperluan bisnis maupun liburan keluarga.
                    </p>
                    <p style="margin:0;">
                        Kepuasan dan keamanan Anda adalah prioritas utama kami. Setiap kendaraan dilengkapi asuransi penuh
                        dan layanan antar jemput gratis ke lokasi Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     VISI & MISI
═══════════════════════════════════════════════════════════ --}}
<section class="ab-section" style="padding-top:0;">
    <div class="container">
        <div class="text-center mb-5 ab-reveal">
            <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-compass-fill"></i> Arah & Tujuan</div>
            <h2 class="ab-heading">Visi & <span>Misi</span> Kami</h2>
            <p class="ab-sub mx-auto">Landasan nilai yang memandu setiap keputusan dan layanan yang kami berikan.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 ab-reveal ab-d1">
                <div class="ab-vm-card h-100">
                    <div class="ab-vm-icon"><i class="bi bi-eye-fill"></i></div>
                    <h5>Visi Kami</h5>
                    <p>
                        Menjadi perusahaan rental mobil paling terpercaya dan terdepan di Indonesia, dengan standar pelayanan
                        premium yang setara dengan brand internasional — namun dengan harga yang tetap bersaing dan transparan.
                    </p>
                </div>
            </div>
            <div class="col-md-6 ab-reveal ab-d2">
                <div class="ab-vm-card h-100">
                    <div class="ab-vm-icon"><i class="bi bi-bullseye"></i></div>
                    <h5>Misi Kami</h5>
                    <ul class="ab-vm-list">
                        <li><i class="bi bi-check-circle-fill"></i> Menyediakan armada kendaraan premium yang selalu dalam kondisi prima dan terawat.</li>
                        <li><i class="bi bi-check-circle-fill"></i> Memberikan layanan pemesanan yang cepat, mudah, dan transparan tanpa biaya tersembunyi.</li>
                        <li><i class="bi bi-check-circle-fill"></i> Memastikan keamanan dan kenyamanan pelanggan dengan asuransi penuh dan driver profesional.</li>
                        <li><i class="bi bi-check-circle-fill"></i> Membangun hubungan jangka panjang berbasis kepercayaan dengan seluruh pelanggan kami.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     SERVICES
═══════════════════════════════════════════════════════════ --}}
<section class="ab-services ab-section">
    <div class="container">
        <div class="text-center mb-5 ab-reveal">
            <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-grid-fill"></i> Yang Kami Tawarkan</div>
            <h2 class="ab-heading">Layanan <span>Unggulan</span></h2>
            <p class="ab-sub mx-auto">Setiap layanan dirancang untuk memberikan kenyamanan dan nilai terbaik bagi Anda.</p>
        </div>

        <div class="row g-4">
            <div class="col-6 col-md-4 col-lg ab-reveal ab-d1">
                <div class="ab-svc-card">
                    <div class="ab-svc-icon"><i class="bi bi-car-front-fill"></i></div>
                    <h6>Sewa Harian</h6>
                    <p>Fleksibel per hari, cocok untuk keperluan bisnis maupun perjalanan singkat.</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ab-reveal ab-d2">
                <div class="ab-svc-card">
                    <div class="ab-svc-icon"><i class="bi bi-calendar-range-fill"></i></div>
                    <h6>Sewa Bulanan</h6>
                    <p>Harga spesial untuk penyewaan jangka panjang dengan lebih hemat.</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ab-reveal ab-d3">
                <div class="ab-svc-card">
                    <div class="ab-svc-icon"><i class="bi bi-person-fill-check"></i></div>
                    <h6>Dengan Driver</h6>
                    <p>Driver profesional berpengalaman siap menemani perjalanan Anda.</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ab-reveal ab-d1">
                <div class="ab-svc-card">
                    <div class="ab-svc-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <h6>Antar Jemput</h6>
                    <p>Kami antar dan jemput kendaraan langsung ke lokasi Anda.</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ab-reveal ab-d2">
                <div class="ab-svc-card">
                    <div class="ab-svc-icon"><i class="bi bi-shield-fill-check"></i></div>
                    <h6>Full Asuransi</h6>
                    <p>Proteksi menyeluruh selama masa sewa — berkendara dengan tenang.</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ab-reveal ab-d3">
                <div class="ab-svc-card">
                    <div class="ab-svc-icon"><i class="bi bi-headset"></i></div>
                    <h6>CS 24 Jam</h6>
                    <p>Tim kami selalu siap membantu kapan pun Anda membutuhkan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     STATS
═══════════════════════════════════════════════════════════ --}}
<section class="ab-stats ab-section-sm">
    <div class="container" style="position:relative;z-index:1;">
        <div class="row g-4">
            <div class="col-6 col-md-3 ab-reveal">
                <div class="ab-stat-card">
                    <span class="ab-stat-num" data-target="500">0<span class="ab-stat-suffix">+</span></span>
                    <div class="ab-stat-label">Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-6 col-md-3 ab-reveal ab-d1">
                <div class="ab-stat-card">
                    <span class="ab-stat-num" data-target="50">0<span class="ab-stat-suffix">+</span></span>
                    <div class="ab-stat-label">Armada Kendaraan</div>
                </div>
            </div>
            <div class="col-6 col-md-3 ab-reveal ab-d2">
                <div class="ab-stat-card">
                    <span class="ab-stat-num" data-target="24">0<span class="ab-stat-suffix">/7</span></span>
                    <div class="ab-stat-label">Jam Layanan</div>
                </div>
            </div>
            <div class="col-6 col-md-3 ab-reveal ab-d3">
                <div class="ab-stat-card">
                    <span class="ab-stat-num" data-target="5">0<span class="ab-stat-suffix">★</span></span>
                    <div class="ab-stat-label">Rating Kepuasan</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     TEAM
═══════════════════════════════════════════════════════════ --}}
<section class="ab-section">
    <div class="container">
        <div class="text-center mb-5 ab-reveal">
            <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-people-fill"></i> Tim Kami</div>
            <h2 class="ab-heading">Orang-orang di Balik <span>DriveX</span></h2>
            <p class="ab-sub mx-auto">Tim profesional berdedikasi yang memastikan setiap layanan berjalan sempurna.</p>
        </div>

        <div class="row g-4 justify-content-center">
            {{-- Lead card --}}
            <div class="col-6 col-md-4 col-lg-3 ab-reveal ab-d1">
                <div class="ab-team-card is-lead">
                    <div class="ab-team-photo-wrap">
                        <div class="ab-team-avatar">A</div>
                    </div>
                    <div class="ab-team-name">Ahmad Fauzi</div>
                    <div class="ab-team-role">Founder & CEO</div>
                    <div class="ab-team-bio">Visioner di balik DriveX dengan pengalaman 10+ tahun di industri transportasi premium.</div>
                    <div class="ab-team-socials">
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3 ab-reveal ab-d2">
                <div class="ab-team-card">
                    <div class="ab-team-photo-wrap">
                        <div class="ab-team-avatar">S</div>
                    </div>
                    <div class="ab-team-name">Siti Rahayu</div>
                    <div class="ab-team-role">Operations Manager</div>
                    <div class="ab-team-bio">Memastikan setiap armada dalam kondisi prima dan operasional berjalan tanpa hambatan.</div>
                    <div class="ab-team-socials">
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3 ab-reveal ab-d3">
                <div class="ab-team-card">
                    <div class="ab-team-photo-wrap">
                        <div class="ab-team-avatar">B</div>
                    </div>
                    <div class="ab-team-name">Budi Santoso</div>
                    <div class="ab-team-role">Head of Customer Service</div>
                    <div class="ab-team-bio">Berdedikasi memastikan setiap pelanggan mendapatkan pengalaman terbaik bersama DriveX.</div>
                    <div class="ab-team-socials">
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3 ab-reveal ab-d4">
                <div class="ab-team-card">
                    <div class="ab-team-photo-wrap">
                        <div class="ab-team-avatar">R</div>
                    </div>
                    <div class="ab-team-name">Rina Putri</div>
                    <div class="ab-team-role">Fleet Supervisor</div>
                    <div class="ab-team-bio">Memimpin tim teknisi untuk memastikan setiap kendaraan selalu dalam kondisi sempurna.</div>
                    <div class="ab-team-socials">
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     LOCATION
═══════════════════════════════════════════════════════════ --}}
<section class="ab-section" style="padding-top:0;">
    <div class="container">
        <div class="text-center mb-5 ab-reveal">
            <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-pin-map-fill"></i> Lokasi</div>
            <h2 class="ab-heading">Temukan <span>Kami</span></h2>
            <p class="ab-sub mx-auto">Kunjungi kantor kami atau hubungi tim kami — kami selalu siap menyambut Anda.</p>
        </div>

        <div class="ab-location-card ab-reveal">
            <div class="ab-location-info">
                <div class="ab-eyebrow"><i class="bi bi-geo-alt-fill"></i> Kantor Pusat</div>
                <h4 class="ab-heading" style="font-size:22px;margin-bottom:24px;">Informasi <span>Kontak</span></h4>

                <div class="ab-location-item">
                    <div class="ab-location-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="ab-location-label">Alamat</div>
                        <div class="ab-location-value">Jl. Raya Premium No. 88, Jakarta Selatan, Indonesia 12345</div>
                    </div>
                </div>
                <div class="ab-location-item">
                    <div class="ab-location-icon"><i class="bi bi-telephone-fill"></i></div>
                    <div>
                        <div class="ab-location-label">Telepon</div>
                        <div class="ab-location-value">+62 812-3456-7890</div>
                    </div>
                </div>
                <div class="ab-location-item">
                    <div class="ab-location-icon"><i class="bi bi-envelope-fill"></i></div>
                    <div>
                        <div class="ab-location-label">Email</div>
                        <div class="ab-location-value">info@drivex.id</div>
                    </div>
                </div>
                <div class="ab-location-item" style="margin-bottom:28px;">
                    <div class="ab-location-icon"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <div class="ab-location-label">Jam Operasional</div>
                        <div class="ab-location-value">Senin – Minggu, 07.00 – 22.00 WIB</div>
                    </div>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="https://maps.google.com" target="_blank" class="ab-location-btn">
                        <i class="bi bi-map-fill"></i> Buka di Maps
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="ab-location-btn" style="background:linear-gradient(135deg,#25D366,#128C7E);box-shadow:0 6px 18px -8px rgba(37,211,102,.4);">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>

            <div>
                <iframe class="ab-location-map"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253840.6507804453!2d106.68943961074219!3d-6.229728999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta+Selatan!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid"
                    allowfullscreen loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi DriveX"></iframe>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     CTA BANNER
═══════════════════════════════════════════════════════════ --}}
<section class="ab-section-sm">
    <div class="container">
        <div class="ab-cta ab-reveal">
            <div class="ab-cta-content">
                <div class="ab-cta-eyebrow"><i class="bi bi-lightning-charge-fill"></i> Mulai Perjalanan</div>
                <h3>Siap Rasakan Pengalaman<br>Rental yang Sesungguhnya?</h3>
                <p>Pesan sekarang dan nikmati layanan premium DriveX — cepat, aman, dan transparan.</p>
            </div>
            <div class="ab-cta-actions">
                <a href="{{ route('public.cars.index') }}" class="ab-btn-em">
                    <i class="bi bi-car-front-fill"></i> Pilih Mobil
                </a>
                <a href="https://wa.me/6281234567890" class="ab-btn-accent" target="_blank">
                    <i class="bi bi-whatsapp"></i> Chat Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

</div>{{-- .ab --}}

<script>
(function () {
    /* ── Scroll reveal ── */
    var items = document.querySelectorAll('.ab-reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach(function (el) { el.classList.add('ab-in'); });
        return;
    }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { e.target.classList.add('ab-in'); io.unobserve(e.target); }
        });
    }, { threshold: 0.1 });
    items.forEach(function (el) { io.observe(el); });

    /* ── Animated counters ── */
    var counters = document.querySelectorAll('.ab-stat-num[data-target]');
    var cIo = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            var target = parseInt(el.dataset.target, 10);
            var suffix = el.querySelector('.ab-stat-suffix');
            var suffixHTML = suffix ? suffix.outerHTML : '';
            var dur = 1500; var t0 = performance.now();
            function tick(t) {
                var p = Math.min((t - t0) / dur, 1);
                var ease = 1 - Math.pow(1 - p, 3);
                el.innerHTML = Math.round(ease * target) + suffixHTML;
                if (p < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
            cIo.unobserve(el);
        });
    }, { threshold: .5 });
    counters.forEach(function (el) { cIo.observe(el); });
})();
</script>
@endsection