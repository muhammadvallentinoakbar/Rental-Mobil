@extends('layouts.app')

@section('title', 'DriveX — Premium Car Rental Indonesia')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════════════════
               WELCOME PAGE — Apple-Inspired Premium Hero Design
               DriveX v3 — SF Pro Type + Glassmorphism
            ═══════════════════════════════════════════════════════════ */

        /* Override Bootstrap main padding so hero is edge-to-edge */
        #main-content {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        .wp {
            /* ─── Token alignment with layouts/app.blade.php (Apple/iOS palette) ─── */
            --em: #0071E3;
            /* primary emerald   = --em (layout) */
            --em-deep: #0058B0;
            /* deep emerald      = --em-deep (layout) */
            --em-2: #2997FF;
            /* secondary teal    = --em-2 (layout) */
            --em-3: rgba(0, 113, 227, .10);
            /* emerald tint bg = --em-3 (layout) */
            --em-glow: rgba(0, 113, 227, .22);
            --accent: #0071E3;
            /* accent biru       = --accent (layout) */
            --accent-deep: #0058B0;
            /* accent biru deep  = --accent-deep (layout) */
            --accent-glow: rgba(0, 113, 227, .22);
            --success: #34C759;
            /* semantic success  = --success (layout) */
            --navy: #1D1D1F;
            /* text dark         = --navy (layout) */
            --muted: #86868B;
            /* text muted        = --muted (layout) */
            --border: #E8E8ED;
            /* border            = --border (layout) */
            --surface: #FFFFFF;
            /* surface           = --surface (layout) */
            --bg: #FBFBFD;
            /* background        = --bg (layout) */

            /* ─── Apple system type stack, scoped to this page only ─── */
            --font-display: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Helvetica Neue", Helvetica, Arial, sans-serif;
            --font-body: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", Helvetica, Arial, sans-serif;

            font-family: var(--font-body);
            color: var(--navy);
        }

        /* ── Scroll reveal ── */
        .wp-reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity .7s var(--ease), transform .7s var(--ease);
        }

        .wp-reveal.wp-in {
            opacity: 1;
            transform: translateY(0);
        }

        .wp-reveal.wp-d1 {
            transition-delay: 80ms;
        }

        .wp-reveal.wp-d2 {
            transition-delay: 160ms;
        }

        .wp-reveal.wp-d3 {
            transition-delay: 240ms;
        }

        .wp-reveal.wp-d4 {
            transition-delay: 320ms;
        }

        /* ── Section spacing ── */
        .wp-section {
            padding: 96px 0;
        }

        .wp-section-sm {
            padding: 72px 0;
        }

        /* ── Eyebrow ── */
        .wp-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--em);
            background: var(--em-3);
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid rgba(0, 113, 227, .2);
            margin-bottom: 16px;
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — TOKEN OVERRIDE (WAJIB PALING ATAS)
               Spesifisitas [data-theme="dark"] .wp (0,2,0,0) > .wp (0,1,0,0)
               Ini yang bikin semua section di bawah otomatis ikut gelap
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp {
            --navy: #F5F5F7;
            --muted: #8E8E93;
            --border: #3A3A3C;
            --surface: #1C1C1E;
            --bg: #000000;
            --em-3: rgba(94, 234, 212, .12);
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — Hero & Booking Card
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-hero {
            background: #000000;
        }

        [data-theme="dark"] .wp-hero-badge {
            background: rgba(28, 28, 30, .72);
            border-color: rgba(255, 255, 255, .16);
            color: #E5E5EA;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .3);
        }

        [data-theme="dark"] .wp-hero-trust-pill {
            background: rgba(28, 28, 30, .55);
            border-color: rgba(255, 255, 255, .18);
            color: #E5E5EA;
        }

        [data-theme="dark"] .wp-hero-trust-pill:hover {
            border-color: var(--em-2);
            color: var(--em-2);
        }

        [data-theme="dark"] .wp-hero-card {
            background: #1C1C1E;
            border-color: #3A3A3C;
            box-shadow: 0 4px 6px rgba(0, 0, 0, .3), 0 16px 40px rgba(0, 0, 0, .4);
        }

        [data-theme="dark"] .wp-hero-card-title {
            color: #F5F5F7;
        }

        [data-theme="dark"] .wp-sewa-toggle {
            background: rgba(255, 255, 255, .05);
            border-color: rgba(255, 255, 255, .08);
        }

        [data-theme="dark"] .wp-sewa-btn {
            color: #8E8E93;
        }

        [data-theme="dark"] .wp-sewa-btn:not(.active):hover {
            background: rgba(255, 255, 255, .08);
            color: #F5F5F7;
        }

        [data-theme="dark"] .wp-search-label {
            color: #8E8E93;
        }

        [data-theme="dark"] .wp-search-input {
            background: #000000;
            border-color: #3A3A3C;
            color: #F5F5F7;
        }

        [data-theme="dark"] .wp-search-input::placeholder {
            color: #636366;
        }

        [data-theme="dark"] .wp-search-input:focus {
            background: #1C1C1E;
            border-color: var(--em);
            box-shadow: 0 0 0 3px rgba(0, 113, 227, .2);
        }

        [data-theme="dark"] .wp-search-input option {
            background: #1C1C1E;
            color: #F5F5F7;
        }

        [data-theme="dark"] .wp-avail-badge {
            background: rgba(0, 113, 227, .12);
            border-color: rgba(0, 113, 227, .3);
        }

        [data-theme="dark"] .wp-avail-text {
            color: #E5E5EA;
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — Trust Bar
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-trust-icon {
            background: rgba(0, 113, 227, .2);
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — Why Us
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-why-icon {
            background: rgba(0, 113, 227, .2);
        }

        [data-theme="dark"] .wp-why-card:hover {
            box-shadow: 0 12px 32px -8px rgba(0, 0, 0, .4);
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — Armada / Car Cards
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-car-price-tag {
            background: rgba(0, 0, 0, .75);
            border-color: rgba(255, 255, 255, .1);
        }

        [data-theme="dark"] .wp-car-price-tag small {
            color: rgba(255, 255, 255, .6);
        }

        [data-theme="dark"] .wp-car-spec {
            background: rgba(255, 255, 255, .06);
        }

        [data-theme="dark"] .wp-car-card:hover {
            box-shadow: 0 24px 56px -18px rgba(0, 0, 0, .5);
            border-color: rgba(41, 151, 255, .4);
        }

        [data-theme="dark"] .wp-car-avail.available {
            background: rgba(16, 185, 129, .15);
            border-color: rgba(16, 185, 129, .35);
        }

        [data-theme="dark"] .wp-empty {
            border-color: #3A3A3C;
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — Testimonials
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-testi-text {
            color: #AEAEB2;
        }

        [data-theme="dark"] .wp-testi-card:hover {
            box-shadow: 0 12px 32px -8px rgba(0, 0, 0, .4);
            border-color: rgba(41, 151, 255, .35);
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — FAQ Accordion
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-accordion .accordion-button:not(.collapsed) {
            background: rgba(0, 113, 227, .15);
            color: #5EEAD4;
        }

        [data-theme="dark"] .wp-accordion .accordion-item:hover {
            box-shadow: 0 4px 14px rgba(0, 0, 0, .35);
        }

        [data-theme="dark"] .wp-accordion .accordion-button::after {
            filter: invert(1) brightness(1.8);
        }

        /* ═══════════════════════════════════════════════════════════
               DARK MODE — Stats & CTA Banner (sudah gelap permanen,
               cuma haluskan glow biar nggak terlalu terang di atas bg gelap)
            ═══════════════════════════════════════════════════════════ */
        [data-theme="dark"] .wp-stats::before,
        [data-theme="dark"] .wp-stats::after {
            background: rgba(255, 255, 255, .03);
        }

        [data-theme="dark"] .wp-cta-banner {
            background: linear-gradient(135deg, #050C1A, #0A1628);
        }

        /* ── Section heading ── */
        .wp-heading {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: clamp(26px, 3vw, 38px);
            line-height: 1.2;
            letter-spacing: -.02em;
            color: var(--navy);
            margin: 0 0 16px;
        }

        .wp-heading span {
            color: var(--em);
        }

        .wp-sub {
            font-size: clamp(15px, 1.2vw, 17px);
            color: var(--muted);
            max-width: 560px;
            line-height: 1.65;
            margin: 0;
        }

        /* ═══════════════════════════════════════════════════════════
               HERO — Light Professional Design (DriveX v4)
            ═══════════════════════════════════════════════════════════ */

        /* Keyframes */
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes wpPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(0, 113, 227, .4);
            }

            60% {
                box-shadow: 0 0 0 8px rgba(0, 113, 227, .0);
            }
        }

        /* ── Main padding override (edge-to-edge) ── */
        #main-content {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        /* ── Hero wrapper ── */
        .wp-hero {
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            width: 100vw;
            background: #0a1420;
            overflow: hidden;
            isolation: isolate;
            min-height: 92vh;
            display: flex;
            align-items: center;
        }

        .hero-video-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 42%;
        }

        /* Overlay for text legibility — darker on the left where copy sits */
        .hero-photo-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(100deg, rgba(4, 9, 18, .92) 0%, rgba(4, 9, 18, .72) 30%, rgba(4, 9, 18, .32) 55%, rgba(4, 9, 18, .15) 72%, rgba(4, 9, 18, .55) 100%),
                linear-gradient(180deg, rgba(4, 9, 18, .35) 0%, transparent 22%, transparent 68%, rgba(4, 9, 18, .7) 100%);
        }

        /* Thin emerald brand wash to tie the photo to DriveX palette */
        .hero-photo-overlay::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(100deg, rgba(0, 113, 227, .22) 0%, transparent 45%);
            mix-blend-mode: multiply;
        }

        [data-theme="dark"] .hero-photo-overlay {
            background:
                linear-gradient(100deg, rgba(2, 6, 12, .95) 0%, rgba(2, 6, 12, .8) 30%, rgba(2, 6, 12, .4) 55%, rgba(2, 6, 12, .2) 72%, rgba(2, 6, 12, .65) 100%),
                linear-gradient(180deg, rgba(2, 6, 12, .4) 0%, transparent 22%, transparent 68%, rgba(2, 6, 12, .8) 100%);
        }

        /* ── Inner layout (3-column: left | center | right) ── */
        .wp-hero-inner {
            position: relative;
            z-index: 5;
            width: 100%;
            padding: 100px clamp(16px, 4vw, 60px) 60px;
            display: grid;
            grid-template-columns: 1fr auto 380px;
            align-items: center;
            gap: 20px;
            min-height: 92vh;
        }

        /* ── Left: Text content ── */
        .wp-hero-left {
            max-width: 520px;
        }

        /* Rating badge — frosted glass */
        .wp-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, .4);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 600;
            color: #6E6E73;
            margin-bottom: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
            animation: heroFadeUp .5s ease both;
        }

        .wp-hero-badge .stars {
            color: #FF9F0A;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .wp-hero-badge .badge-sep {
            color: #D2D2D7;
        }

        /* H1 */
        .wp-hero h1 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: clamp(36px, 4.5vw, 62px);
            line-height: 1.08;
            letter-spacing: -.03em;
            color: var(--navy);
            margin: 0 0 20px;
        }

        .wp-hero h1 .h1-line-1 {
            display: block;
            animation: heroFadeUp .55s ease .05s both;
            color: #fff;
            text-shadow: 0 2px 18px rgba(0, 0, 0, .35);
        }

        .wp-hero h1 .h1-line-2 {
            display: block;
            animation: heroFadeUp .55s ease .12s both;
            color: var(--em-2);
            text-shadow: 0 2px 18px rgba(0, 0, 0, .35);
        }

        .wp-hero h1 .h1-line-3 {
            display: block;
            animation: heroFadeUp .55s ease .19s both;
            color: #fff;
            text-shadow: 0 2px 18px rgba(0, 0, 0, .35);
        }

        .wp-hero h1 .accent {
            color: var(--em-2);
        }

        /* Description */
        .wp-hero-desc {
            font-size: clamp(13px, 1vw, 15.5px);
            color: #E5E5EA;
            line-height: 1.72;
            max-width: 420px;
            margin: 0 0 24px;
            animation: heroFadeUp .55s ease .26s both;
            text-shadow: 0 1px 8px rgba(0, 0, 0, .3);
        }

        /* Trust pills — frosted glass */
        .wp-hero-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 28px;
            animation: heroFadeUp .55s ease .33s both;
        }

        .wp-hero-trust-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 600;
            color: #6E6E73;
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, .4);
            padding: 5px 11px;
            border-radius: 999px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, .06);
            transition: all .18s ease;
        }

        .wp-hero-trust-pill:hover {
            border-color: var(--em);
            color: var(--em);
            box-shadow: 0 2px 8px rgba(0, 113, 227, .12);
        }

        .wp-hero-trust-pill i {
            color: var(--em);
            font-size: 11px;
        }

        /* Action buttons — Apple pill CTAs */
        .wp-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 36px;
            animation: heroFadeUp .55s ease .40s both;
        }

        .rm-btn-em,
        .rm-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 600;
            padding: 13px 26px;
            border-radius: 980px;
            border: none;
            cursor: pointer;
            background: var(--em);
            color: #fff;
            box-shadow: 0 6px 20px -4px rgba(0, 113, 227, .45);
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
            letter-spacing: .01em;
        }

        .rm-btn-em:hover,
        .rm-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -6px rgba(0, 113, 227, .5);
        }

        .rm-btn-em:active,
        .rm-btn-primary:active {
            transform: translateY(0);
        }

        .rm-btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 600;
            padding: 12px 22px;
            border-radius: 980px;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .35);
            text-decoration: none;
            transition: all .2s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .15);
        }

        .rm-btn-ghost:hover {
            color: #fff;
            border-color: var(--em-2);
            background: rgba(255, 255, 255, .16);
            box-shadow: 0 4px 14px rgba(0, 0, 0, .2);
        }

        /* Stats row */
        .wp-hero-stats {
            display: flex;
            gap: 28px;
            flex-wrap: wrap;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, .2);
            animation: heroFadeUp .55s ease .47s both;
        }

        .wp-hero-stat strong {
            display: block;
            font-family: var(--font-display);
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            line-height: 1.1;
            text-shadow: 0 1px 8px rgba(0, 0, 0, .35);
        }

        .wp-hero-stat span {
            font-size: 11px;
            color: #E5E5EA;
            margin-top: 2px;
            display: block;
            text-transform: uppercase;
            letter-spacing: .04em;
            font-weight: 600;
        }

        /* Center column spacer for car images */
        .wp-hero-center {
            flex: 1;
            min-width: 0;
        }

        /* ── Right: Booking Card (white) ── */
        .wp-hero-card-wrap {
            animation: heroFadeUp .6s ease .15s both;
        }

        .wp-hero-card {
            background: #fff;
            border: 1px solid #E8E8ED;
            border-radius: 20px;
            padding: 24px;
            box-shadow:
                0 4px 6px rgba(0, 0, 0, .04),
                0 16px 40px rgba(0, 0, 0, .08);
            position: relative;
            overflow: hidden;
        }

        /* Teal top accent line */
        .wp-hero-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--em), #2997FF);
            border-radius: 20px 20px 0 0;
        }

        .wp-hero-card-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            color: var(--navy);
            margin: 0 0 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .wp-hero-card-title i {
            color: var(--em);
            font-size: 17px;
        }

        /* Sewa toggle */
        .wp-sewa-toggle {
            display: flex;
            gap: 0;
            margin-bottom: 14px;
            background: #F1F5F9;
            border-radius: 10px;
            padding: 3px;
        }

        .wp-sewa-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px 10px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #86868B;
            font-family: var(--font-display);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s ease;
            white-space: nowrap;
        }

        .wp-sewa-btn.active {
            background: var(--em);
            color: #fff;
            box-shadow: 0 2px 8px rgba(0, 113, 227, .3);
        }

        .wp-sewa-btn:not(.active):hover {
            color: var(--navy);
            background: #E8E8ED;
        }

        /* Form fields */
        .wp-search-group {
            margin-bottom: 10px;
        }

        .wp-search-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #86868B;
            display: block;
            margin-bottom: 4px;
        }

        .wp-search-input {
            width: 100%;
            padding: 10px 12px;
            background: #FBFBFD;
            border: 1px solid #E8E8ED;
            border-radius: 10px;
            color: var(--navy);
            font-size: 13.5px;
            font-family: var(--font-body);
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
            -webkit-appearance: none;
        }

        .wp-search-input::placeholder {
            color: #C7C7CC;
        }

        .wp-search-input:focus {
            border-color: var(--em);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, .1);
        }

        .wp-search-input option {
            background: #fff;
            color: var(--navy);
        }

        .wp-search-input[type="date"]::-webkit-calendar-picker-indicator {
            opacity: .5;
            cursor: pointer;
        }

        .wp-search-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .wp-search-btn {
            width: 100%;
            padding: 12px;
            background: var(--em);
            color: #fff;
            border: none;
            border-radius: 980px;
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: .01em;
            box-shadow: 0 4px 14px -4px rgba(0, 113, 227, .4);
            transition: transform .18s ease, box-shadow .18s ease;
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .wp-search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -4px rgba(0, 113, 227, .45);
        }

        /* Availability */
        .wp-avail-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding: 8px 10px;
            background: rgba(0, 113, 227, .05);
            border: 1px solid rgba(0, 113, 227, .15);
            border-radius: 10px;
        }

        .wp-avail-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34C759;
            flex-shrink: 0;
            animation: wpPulse 2s ease infinite;
        }

        .wp-avail-text {
            font-size: 12px;
            color: #6E6E73;
            font-weight: 500;
        }

        .wp-avail-text strong {
            color: var(--em);
        }

        /* ── Responsive ── */
        @media (max-width: 1199px) {
            .wp-hero-inner {
                grid-template-columns: 1fr 340px;
            }

            .wp-hero-center {
                display: none;
            }
        }

        @media (max-width: 991px) {
            .wp-hero {
                min-height: auto;
                padding-bottom: 0;
            }

            .wp-hero-inner {
                grid-template-columns: 1fr;
                padding: 80px 20px 48px;
                gap: 28px;
            }

            .wp-hero-left {
                max-width: 100%;
            }

            .wp-hero-card-wrap {
                max-width: 480px;
            }

            .wp-hero h1 {
                font-size: clamp(30px, 6vw, 44px);
            }
        }

        @media (max-width: 575px) {
            .wp-hero-inner {
                padding: 72px 16px 36px;
            }

            .wp-hero-stats {
                gap: 18px;
            }

            .wp-hero h1 {
                font-size: clamp(28px, 8vw, 40px);
            }

            .wp-hero-card-wrap {
                max-width: 100%;
            }
        }

        /* ═══════════════════════════════════════════════════════════
               TRUST BAR
            ═══════════════════════════════════════════════════════════ */
        .wp-trust-bar {
            background: var(--surface);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 24px 0;
            position: relative;
            z-index: 2;
        }

        [data-theme="dark"] .wp-trust-bar {
            background: var(--surface);
        }

        .wp-trust-items {
            display: flex;
            align-items: center;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 24px;
        }

        .wp-trust-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .wp-trust-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--em-3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--em);
            flex-shrink: 0;
        }

        [data-theme="dark"] .wp-trust-icon {
            background: rgba(0, 113, 227, .2);
        }

        .wp-trust-label {
            font-size: 11.5px;
            color: var(--muted);
            margin-bottom: 2px;
        }

        .wp-trust-value {
            font-family: var(--font-display);
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
        }

        /* ═══════════════════════════════════════════════════════════
               WHY US
            ═══════════════════════════════════════════════════════════ */
        .wp-why {
            background: var(--bg);
        }

        [data-theme="dark"] .wp-why {
            background: var(--bg);
        }

        .wp-why-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 28px 24px;
            height: 100%;
            transition: all .25s var(--ease);
            position: relative;
            overflow: hidden;
        }

        .wp-why-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--em), var(--em-2));
            opacity: 0;
            transition: opacity .25s ease;
        }

        .wp-why-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--sh-md);
            border-color: transparent;
        }

        .wp-why-card:hover::before {
            opacity: 1;
        }

        .wp-why-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            margin-bottom: 20px;
            background: var(--em-3);
            color: var(--em);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            transition: all .25s var(--ease);
        }

        [data-theme="dark"] .wp-why-icon {
            background: rgba(0, 113, 227, .2);
        }

        .wp-why-card:hover .wp-why-icon {
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            color: #fff;
            box-shadow: 0 8px 20px -8px var(--em-glow);
        }

        .wp-why-card h6 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .wp-why-card p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
            margin: 0;
        }

        /* ═══════════════════════════════════════════════════════════
               HOW IT WORKS
            ═══════════════════════════════════════════════════════════ */
        .wp-how {
            background: linear-gradient(160deg, #0A1628 0%, #0C1F3A 100%);
            position: relative;
            overflow: hidden;
        }

        [data-theme="dark"] .wp-how {
            background: linear-gradient(160deg, #050C1A 0%, #080F1E 100%);
        }

        .wp-how::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -200px;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 113, 227, .15), transparent 70%);
            pointer-events: none;
        }

        .wp-how-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .wp-how-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 32px;
            left: calc(50% + 40px);
            width: calc(100% - 80px);
            height: 2px;
            background: linear-gradient(90deg, rgba(0, 113, 227, .4), rgba(41, 151, 255, .15));
            pointer-events: none;
        }

        @media (max-width: 767px) {
            .wp-how-step:not(:last-child)::after {
                display: none;
            }
        }

        .wp-how-num {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            color: #fff;
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 12px 28px -10px var(--em-glow);
            position: relative;
            z-index: 1;
        }

        .wp-how-icon {
            font-size: 28px;
            color: var(--em-2);
            margin-bottom: 14px;
        }

        .wp-how h6 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            color: #fff;
            margin-bottom: 8px;
        }

        .wp-how p {
            font-size: 13.5px;
            color: #8E8E93;
            line-height: 1.6;
            margin: 0;
        }

        /* ═══════════════════════════════════════════════════════════
               CAR CARDS
            ═══════════════════════════════════════════════════════════ */
        .wp-cars {
            background: var(--bg);
        }

        .wp-car-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            height: 100%;
            transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .28s var(--ease);
            display: flex;
            flex-direction: column;
        }

        .wp-car-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 56px -18px rgba(0, 113, 227, .22);
            border-color: rgba(0, 113, 227, .35);
        }

        .wp-car-media {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, var(--bg), var(--border));
        }

        .wp-car-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s var(--ease);
        }

        .wp-car-card:hover .wp-car-media img {
            transform: scale(1.07);
        }

        .wp-car-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 36px;
        }

        .wp-car-price-tag {
            position: absolute;
            top: 14px;
            right: 14px;
            background: rgba(5, 15, 32, .88);
            color: #fff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 13.5px;
            padding: 8px 14px;
            border-radius: 14px;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .wp-car-price-tag small {
            color: rgba(255, 255, 255, .6);
            font-size: 10.5px;
            font-weight: 500;
        }

        .wp-car-avail {
            position: absolute;
            top: 14px;
            left: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 999px;
        }

        .wp-car-avail.available {
            background: rgba(16, 185, 129, .15);
            border: 1px solid rgba(16, 185, 129, .3);
            color: var(--success);
        }

        .wp-car-avail.available::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success);
        }

        .wp-car-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .wp-car-brand {
            font-size: 11px;
            font-weight: 700;
            color: var(--em);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 4px;
        }

        .wp-car-name {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 17px;
            color: var(--navy);
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .wp-car-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .wp-car-spec {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--muted);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 5px 10px;
        }

        .wp-car-spec i {
            color: var(--em);
            font-size: 12px;
        }

        .wp-car-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid var(--border);
        }

        .wp-car-cta-price {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 19px;
            color: var(--em);
        }

        .wp-car-cta-price small {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
        }

        .wp-car-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            color: #fff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 13px;
            padding: 10px 18px;
            border-radius: 980px;
            text-decoration: none;
            box-shadow: 0 6px 18px -8px var(--em-glow);
            transition: transform .2s var(--ease), box-shadow .2s var(--ease);
        }

        .wp-car-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -8px var(--em-glow);
        }

        .wp-empty {
            border: 2px dashed var(--border);
            background: var(--bg);
            border-radius: var(--r-xl);
            padding: 64px 32px;
            text-align: center;
            color: var(--muted);
        }

        .wp-empty i {
            font-size: 40px;
            color: var(--em);
            opacity: .4;
            display: block;
            margin-bottom: 14px;
        }

        /* ═══════════════════════════════════════════════════════════
               STATS SECTION
            ═══════════════════════════════════════════════════════════ */
        .wp-stats {
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            position: relative;
            overflow: hidden;
        }

        .wp-stats::before {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            pointer-events: none;
        }

        .wp-stats::after {
            content: '';
            position: absolute;
            bottom: -100px;
            right: -60px;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .04);
            pointer-events: none;
        }

        .wp-stat-item {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .wp-stat-num {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: clamp(36px, 4vw, 52px);
            color: #fff;
            line-height: 1;
            display: block;
        }

        .wp-stat-num .wp-stat-suffix {
            font-size: .55em;
            color: rgba(255, 255, 255, .7);
        }

        .wp-stat-label {
            font-size: 14px;
            color: rgba(255, 255, 255, .7);
            margin-top: 6px;
            font-weight: 500;
        }

        /* ═══════════════════════════════════════════════════════════
               TESTIMONIALS
            ═══════════════════════════════════════════════════════════ */
        .wp-testi {
            background: var(--surface);
        }

        [data-theme="dark"] .wp-testi {
            background: var(--surface);
        }

        .wp-testi-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 28px;
            height: 100%;
            transition: all .25s var(--ease);
            position: relative;
        }

        .wp-testi-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--sh-md);
            border-color: rgba(0, 113, 227, .25);
        }

        .wp-testi-quote {
            font-size: 48px;
            color: var(--em);
            line-height: .6;
            margin-bottom: 16px;
            opacity: .3;
        }

        .wp-testi-stars {
            color: #FF9F0A;
            font-size: 14px;
            letter-spacing: 2px;
            margin-bottom: 14px;
        }

        .wp-testi-text {
            font-size: 15px;
            color: var(--navy);
            line-height: 1.7;
            margin-bottom: 22px;
        }

        [data-theme="dark"] .wp-testi-text {
            color: var(--muted);
        }

        .wp-testi-author {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
        }

        .wp-testi-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            color: #fff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .wp-testi-author-name {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 14.5px;
            color: var(--navy);
        }

        .wp-testi-author-loc {
            font-size: 12px;
            color: var(--muted);
        }

        /* ═══════════════════════════════════════════════════════════
               FAQ
            ═══════════════════════════════════════════════════════════ */
        .wp-faq {
            background: var(--bg);
        }

        .wp-accordion .accordion-item {
            background: var(--surface);
            border: 1px solid var(--border) !important;
            border-radius: var(--r-md) !important;
            overflow: hidden;
            margin-bottom: 12px;
            transition: box-shadow .2s ease;
        }

        .wp-accordion .accordion-item:hover {
            box-shadow: var(--sh-sm);
        }

        .wp-accordion .accordion-button {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 15px;
            color: var(--navy);
            background: var(--surface);
            padding: 20px 24px;
        }

        [data-theme="dark"] .wp-accordion .accordion-button {
            color: var(--navy);
            background: var(--surface);
        }

        .wp-accordion .accordion-button::after {
            transition: transform .25s var(--ease);
        }

        .wp-accordion .accordion-button:not(.collapsed) {
            color: var(--em);
            background: var(--em-3);
            box-shadow: none;
        }

        [data-theme="dark"] .wp-accordion .accordion-button:not(.collapsed) {
            background: rgba(0, 113, 227, .15);
        }

        .wp-accordion .accordion-button:focus {
            box-shadow: none;
        }

        .wp-accordion .accordion-button:focus-visible {
            outline: 2px solid var(--em);
            outline-offset: -2px;
        }

        .wp-accordion .accordion-body {
            font-size: 14.5px;
            color: var(--muted);
            line-height: 1.7;
            padding: 4px 24px 22px;
            background: var(--surface);
        }

        [data-theme="dark"] .wp-accordion .accordion-body {
            background: var(--surface);
        }

        /* ═══════════════════════════════════════════════════════════
               CTA BANNER
            ═══════════════════════════════════════════════════════════ */
        .wp-cta-banner {
            background: linear-gradient(135deg, var(--navy, #0F172A), var(--navy-soft, #1C1C1E));
            border-radius: var(--r-xl);
            padding: clamp(40px, 6vw, 72px) clamp(24px, 5vw, 64px);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 32px;
        }

        [data-theme="dark"] .wp-cta-banner {
            background: linear-gradient(135deg, #050C1A, #0A1628);
        }

        .wp-cta-banner::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 113, 227, .25), transparent 70%);
            pointer-events: none;
        }

        .wp-cta-banner::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 113, 227, .08), transparent 70%);
            pointer-events: none;
        }

        .wp-cta-content {
            position: relative;
            z-index: 1;
        }

        .wp-cta-eyebrow {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--em-2);
            margin-bottom: 12px;
        }

        .wp-cta-banner h3 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: clamp(22px, 2.5vw, 34px);
            color: #fff;
            margin-bottom: 12px;
            letter-spacing: -.02em;
        }

        .wp-cta-banner p {
            font-size: 15px;
            color: rgba(255, 255, 255, .65);
            margin: 0;
        }

        .wp-cta-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .rm-btn-accent {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--accent), var(--accent-deep));
            color: #fff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 14.5px;
            padding: 14px 28px;
            border-radius: 980px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 28px -10px var(--accent-glow);
            transition: transform .22s var(--ease), box-shadow .22s var(--ease);
        }

        .rm-btn-accent:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 16px 36px -10px var(--accent-glow);
        }

        /* ═══════════════════════════════════════════════════════════
               Section layout
            ═══════════════════════════════════════════════════════════ */
        .wp-section-header {
            margin-bottom: 56px;
        }

        .wp-section-header.center {
            text-align: center;
        }

        .wp-section-header.center .wp-sub {
            margin: 0 auto;
        }

        @media (max-width: 575px) {
            .wp-section {
                padding: 64px 0;
            }

            .wp-section-sm {
                padding: 48px 0;
            }

            .wp-section-header {
                margin-bottom: 36px;
            }
        }

        /* legacy compat for rm-* classes used in other pages */
        .rm-btn-primary {
            background: linear-gradient(135deg, var(--em), var(--em-deep)) !important;
            color: #fff !important;
        }

        .rm-btn-primary:hover {
            color: #fff !important;
        }

        .rm-btn-outline-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 1.5px solid var(--border);
            color: var(--navy);
            font-weight: 600;
            font-size: 14px;
            border-radius: 980px;
            padding: 10px 16px;
            text-decoration: none;
            transition: all .2s var(--ease);
            background: var(--surface);
        }

        .rm-btn-outline-gold:hover {
            background: var(--em);
            color: #fff;
            border-color: var(--em);
        }

        /* ─── FAQ eyebrow accent ─── */
        .rm-eyebrow-sm {
            font-family: var(--font-display);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--em);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rm-eyebrow-sm::before {
            content: "";
            width: 18px;
            height: 2px;
            background: var(--em);
            border-radius: 2px;
        }

        /* ── Jenis Sewa Toggle ── */
        .wp-sewa-toggle {
            display: flex;
            gap: 6px;
            margin-bottom: 18px;
            background: rgba(0, 0, 0, .03);
            border: 1px solid rgba(0, 0, 0, .05);
            border-radius: 12px;
            padding: 4px;
        }

        .wp-sewa-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 12px;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: #86868B;
            font-family: var(--font-display);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s var(--ease);
            white-space: nowrap;
        }

        .wp-sewa-btn.active {
            background: var(--em);
            color: #fff;
            box-shadow: 0 4px 14px -6px var(--em-glow);
        }

        .wp-sewa-btn:not(.active):hover {
            background: rgba(0, 0, 0, .05);
        }
    </style>
@endpush

@section('content')
    <div class="wp">

        {{-- ═══════════════════════════════════════════════════════════
        HERO — Light Professional
        ═══════════════════════════════════════════════════════════ --}}
        <div class="wp-hero" id="wpHero">

            {{-- Cinematic video background --}}
            <video class="hero-video-bg" autoplay muted loop playsinline poster="{{ asset('images/3.png') }}"
                aria-hidden="true">
                <source src="{{ asset('images/mobil2.mp4') }}" type="video/mp4">
            </video>
            <div class="hero-photo-overlay" aria-hidden="true"></div>

            {{-- Hero content --}}
            <div class="wp-hero-inner container">

                {{-- Left: Text --}}
                <div class="wp-hero-left">

                    <div class="wp-hero-badge">
                        <span class="stars">★</span>
                        <strong style="color:#FF9F0A;margin-right:2px;">4.9/5</strong>
                        <span class="badge-sep">|</span>
                        <span>500+ pelanggan puas</span>
                    </div>

                    <h1>
                        <span class="h1-line-1">Sewa Mobil</span>
                        <span class="h1-line-2">Premium</span>
                        <span class="h1-line-3">Mudah, Cepat &amp; <span class="accent">Aman</span></span>
                    </h1>

                    <p class="wp-hero-desc">
                        Pilihan mobil terbaik untuk perjalanan Anda. Layanan profesional,
                        harga transparan, dan proses sewa yang mudah.
                    </p>

                    <div class="wp-hero-trust">
                        <div class="wp-hero-trust-pill"><i class="bi bi-person-check-fill"></i>Gratis Antar Jemput</div>
                        <div class="wp-hero-trust-pill"><i class="bi bi-person-badge-fill"></i>Driver Profesional</div>
                        <div class="wp-hero-trust-pill"><i class="bi bi-shield-fill-check"></i>Asuransi All Risk</div>
                        <div class="wp-hero-trust-pill"><i class="bi bi-headset"></i>CS 24 Jam</div>
                    </div>

                    <div class="wp-hero-actions">
                        <a href="{{ route('public.cars.index') }}" class="rm-btn-em" id="heroBtnPrimary">
                            <i class="bi bi-search"></i> Pilih Mobil Sekarang
                        </a>
                        <a href="#mobil-tersedia" class="rm-btn-ghost" id="heroBtnSecondary">
                            <i class="bi bi-grid-3x2-gap-fill"></i> Lihat Armada
                        </a>
                    </div>

                    <div class="wp-hero-stats">
                        <div class="wp-hero-stat">
                            <strong>{{ $latestCars->count() }}+</strong>
                            <span>Armada Premium</span>
                        </div>
                        <div class="wp-hero-stat">
                            <strong>500+</strong>
                            <span>Pelanggan Puas</span>
                        </div>
                        <div class="wp-hero-stat">
                            <strong>24/7</strong>
                            <span>Customer Support</span>
                        </div>
                        <div class="wp-hero-stat">
                            <strong>4.9/5</strong>
                            <span>Rating Pelanggan</span>
                        </div>
                    </div>

                </div>

                {{-- Center: spacer (cars are absolute-positioned) --}}
                <div class="wp-hero-center"></div>


            </div>

        </div>
    </div>


    {{-- ═══════════════════════════════════════════════════════════
    TRUST BAR
    ═══════════════════════════════════════════════════════════ --}}
    <div class="wp-trust-bar">
        <div class="container">
            <div class="wp-trust-items">
                <div class="wp-trust-item">
                    <div class="wp-trust-icon"><i class="bi bi-shield-fill-check"></i></div>
                    <div>
                        <div class="wp-trust-label">Perlindungan</div>
                        <div class="wp-trust-value">Full Asuransi</div>
                    </div>
                </div>
                <div class="wp-trust-item">
                    <div class="wp-trust-icon"><i class="bi bi-lightning-fill"></i></div>
                    <div>
                        <div class="wp-trust-label">Konfirmasi</div>
                        <div class="wp-trust-value">Dalam 5 Menit</div>
                    </div>
                </div>
                <div class="wp-trust-item">
                    <div class="wp-trust-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="wp-trust-label">Layanan</div>
                        <div class="wp-trust-value">Antar Jemput Gratis</div>
                    </div>
                </div>
                <div class="wp-trust-item">
                    <div class="wp-trust-icon"><i class="bi bi-headset"></i></div>
                    <div>
                        <div class="wp-trust-label">Dukungan</div>
                        <div class="wp-trust-value">24/7 Customer Service</div>
                    </div>
                </div>
                <div class="wp-trust-item">
                    <div class="wp-trust-icon"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <div class="wp-trust-label">Harga</div>
                        <div class="wp-trust-value">Transparan & Bersaing</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
    WHY US
    ═══════════════════════════════════════════════════════════ --}}
    <section class="wp-why wp-section">
        <div class="container">
            <div class="wp-section-header center wp-reveal">
                <div class="wp-eyebrow"><i class="bi bi-star-fill"></i> Keunggulan Kami</div>
                <h2 class="wp-heading">Mengapa Memilih <span>DriveX</span>?</h2>
                <p class="wp-sub">Kami hadir dengan standar pelayanan premium yang didesain untuk kenyamanan dan
                    kepercayaan Anda.</p>
            </div>

            <div class="row g-4">
                <div class="col-6 col-lg-4 wp-reveal wp-d1">
                    <div class="wp-why-card">
                        <div class="wp-why-icon"><i class="bi bi-car-front-fill"></i></div>
                        <h6>Armada Premium</h6>
                        <p>Mobil selalu dibersihkan, dicek kondisi mesin, dan disiapkan secara profesional sebelum
                            disewakan.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 wp-reveal wp-d2">
                    <div class="wp-why-card">
                        <div class="wp-why-icon"><i class="bi bi-shield-check"></i></div>
                        <h6>Full Asuransi</h6>
                        <p>Perlindungan penuh selama masa sewa — tenang berkendara tanpa khawatir risiko tidak terduga.
                        </p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 wp-reveal wp-d3">
                    <div class="wp-why-card">
                        <div class="wp-why-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <h6>Booking Kilat</h6>
                        <p>Proses pemesanan mudah dan cepat, konfirmasi langsung tanpa antre panjang.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 wp-reveal wp-d1">
                    <div class="wp-why-card">
                        <div class="wp-why-icon"><i class="bi bi-cash-coin"></i></div>
                        <h6>Harga Transparan</h6>
                        <p>Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah harga yang Anda bayar.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 wp-reveal wp-d2">
                    <div class="wp-why-card">
                        <div class="wp-why-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <h6>Antar Jemput</h6>
                        <p>Layanan antar jemput ke lokasi Anda — hemat waktu dan tenaga sejak awal perjalanan.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-4 wp-reveal wp-d3">
                    <div class="wp-why-card">
                        <div class="wp-why-icon"><i class="bi bi-headset"></i></div>
                        <h6>CS 24 Jam</h6>
                        <p>Tim kami siap membantu kapan pun Anda butuhkan, siang atau malam hari.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
    HOW IT WORKS
    ═══════════════════════════════════════════════════════════ --}}
    <section class="wp-how wp-section">
        <div class="container">
            <div class="wp-section-header center wp-reveal" style="margin-bottom:64px;">
                <div class="wp-eyebrow" style="background:rgba(41,151,255,.12);border-color:rgba(41,151,255,.25);">
                    <i class="bi bi-diagram-3-fill"></i> Cara Kerja
                </div>
                <h2 class="wp-heading" style="color:#fff;">Pesan dalam <span style="color:var(--em-2);">3 Langkah</span>
                    Mudah</h2>
                <p class="wp-sub" style="color:#8E8E93;">Dari pilih mobil hingga siap berangkat, prosesnya simpel dan
                    cepat.</p>
            </div>

            <div class="row g-4 g-lg-0">
                <div class="col-6 col-md-3 wp-reveal wp-d1">
                    <div class="wp-how-step">
                        <div class="wp-how-num">01</div>
                        <div class="wp-how-icon"><i class="bi bi-search"></i></div>
                        <h6>Pilih Mobil</h6>
                        <p>Browse armada kami dan pilih kendaraan yang sesuai kebutuhan.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 wp-reveal wp-d2">
                    <div class="wp-how-step">
                        <div class="wp-how-num">02</div>
                        <div class="wp-how-icon"><i class="bi bi-calendar-check-fill"></i></div>
                        <h6>Isi Formulir</h6>
                        <p>Lengkapi data dan tanggal sewa hanya dalam beberapa menit.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 wp-reveal wp-d3">
                    <div class="wp-how-step">
                        <div class="wp-how-num">03</div>
                        <div class="wp-how-icon"><i class="bi bi-check-circle-fill"></i></div>
                        <h6>Konfirmasi</h6>
                        <p>Tim kami menghubungi Anda untuk konfirmasi jadwal dan lokasi.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 wp-reveal wp-d4">
                    <div class="wp-how-step">
                        <div class="wp-how-num">04</div>
                        <div class="wp-how-icon"><i class="bi bi-car-front-fill"></i></div>
                        <h6>Nikmati Perjalanan</h6>
                        <p>Mobil diantar ke lokasi Anda. Selamat menikmati perjalanan!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
    STATS
    ═══════════════════════════════════════════════════════════ --}}
    <section class="wp-stats wp-section-sm">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3 wp-reveal">
                    <div class="wp-stat-item">
                        <span class="wp-stat-num" data-target="{{ $latestCars->count() }}">0<span
                                class="wp-stat-suffix">+</span></span>
                        <div class="wp-stat-label">Mobil Tersedia</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 wp-reveal wp-d1">
                    <div class="wp-stat-item">
                        <span class="wp-stat-num" data-target="500">0<span class="wp-stat-suffix">+</span></span>
                        <div class="wp-stat-label">Pelanggan Puas</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 wp-reveal wp-d2">
                    <div class="wp-stat-item">
                        <span class="wp-stat-num" data-target="24">0<span class="wp-stat-suffix">/7</span></span>
                        <div class="wp-stat-label">Jam Layanan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 wp-reveal wp-d3">
                    <div class="wp-stat-item">
                        <span class="wp-stat-num" data-target="5">0<span class="wp-stat-suffix">★</span></span>
                        <div class="wp-stat-label">Rating Kepuasan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
    ARMADA (CARS)
    ═══════════════════════════════════════════════════════════ --}}
    <section id="mobil-tersedia" class="wp-cars wp-section">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
                <div class="wp-reveal">
                    <div class="wp-eyebrow"><i class="bi bi-grid-3x3-gap-fill"></i> Pilihan Terbaik</div>
                    <h2 class="wp-heading" style="margin-bottom:0;">Armada <span>Unggulan</span> Kami</h2>
                </div>
                <a href="{{ route('public.cars.index') }}" class="rm-btn-em wp-reveal"
                    style="padding:11px 22px;font-size:13.5px;">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if ($latestCars->isEmpty())
                <div class="wp-empty">
                    <i class="bi bi-car-front"></i>
                    <p style="font-size:16px;font-weight:600;color:var(--navy);">Belum ada mobil tersedia</p>
                    <p style="font-size:14px;">Kami sedang mempersiapkan armada terbaik untuk Anda.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($latestCars as $car)
                        <div class="col-md-6 col-lg-4 wp-reveal wp-d{{ ($loop->index % 3) + 1 }}">
                            <div class="wp-car-card">
                                <div class="wp-car-media">
                                    @if ($car->photo)
                                        <img src="{{ asset('storage/' . $car->photo) }}" alt="{{ $car->name }}" loading="lazy">
                                    @else
                                        <div class="wp-car-placeholder">
                                            <i class="bi bi-car-front"></i>
                                        </div>
                                    @endif
                                    <div class="wp-car-avail available">Tersedia</div>
                                    <div class="wp-car-price-tag">
                                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                        <small>/hari</small>
                                    </div>
                                </div>
                                <div class="wp-car-body">
                                    <div class="wp-car-brand">{{ $car->brand }}</div>
                                    <div class="wp-car-name">{{ $car->name }}</div>
                                    <div class="wp-car-specs">
                                        <span class="wp-car-spec"><i class="bi bi-gear-fill"></i>
                                            {{ ucfirst($car->transmission) }}</span>
                                        <span class="wp-car-spec"><i class="bi bi-people-fill"></i> {{ $car->capacity }}
                                            Kursi</span>
                                        <span class="wp-car-spec"><i class="bi bi-calendar3"></i> {{ $car->year }}</span>
                                    </div>
                                    <div class="wp-car-cta">
                                        <div>
                                            <div class="wp-car-cta-price">
                                                Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                                <small>/hari</small>
                                            </div>
                                        </div>
                                        <a href="{{ route('public.cars.show', $car) }}" class="wp-car-btn">
                                            Pesan <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
    TESTIMONIALS
    ═══════════════════════════════════════════════════════════ --}}
    <section class="wp-testi wp-section">
        <div class="container">
            <div class="wp-section-header center wp-reveal">
                <div class="wp-eyebrow"><i class="bi bi-chat-quote-fill"></i> Kata Mereka</div>
                <h2 class="wp-heading">Pelanggan Kami <span>Berkata</span></h2>
                <p class="wp-sub">Kepuasan pelanggan adalah prioritas utama kami. Ini yang mereka katakan tentang
                    pengalaman bersama DriveX.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 wp-reveal wp-d1">
                    <div class="wp-testi-card">
                        <div class="wp-testi-quote">"</div>
                        <div class="wp-testi-stars">★★★★★</div>
                        <p class="wp-testi-text">Pelayanan luar biasa cepat! Prosesnya ga ribet, mobil datang tepat
                            waktu dan kondisinya sangat prima. Pasti sewa lagi!</p>
                        <div class="wp-testi-author">
                            <div class="wp-testi-avatar">B</div>
                            <div>
                                <div class="wp-testi-author-name">Budi Santoso</div>
                                <div class="wp-testi-author-loc"><i class="bi bi-geo-alt-fill"
                                        style="color:var(--em);font-size:10px;"></i> Surabaya</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wp-reveal wp-d2">
                    <div class="wp-testi-card">
                        <div class="wp-testi-quote">"</div>
                        <div class="wp-testi-stars">★★★★★</div>
                        <p class="wp-testi-text">Mobil sangat bersih dan wangi, kondisi mesin mulus. Harga juga sangat
                            transparan — tidak ada biaya tersembunyi sama sekali.</p>
                        <div class="wp-testi-author">
                            <div class="wp-testi-avatar">S</div>
                            <div>
                                <div class="wp-testi-author-name">Siti Rahayu</div>
                                <div class="wp-testi-author-loc"><i class="bi bi-geo-alt-fill"
                                        style="color:var(--em);font-size:10px;"></i> Sidoarjo</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wp-reveal wp-d3">
                    <div class="wp-testi-card">
                        <div class="wp-testi-quote">"</div>
                        <div class="wp-testi-stars">★★★★★</div>
                        <p class="wp-testi-text">Harga bersaing dibanding rental lain, tapi kualitas mobil dan pelayanan
                            jauh di atas ekspektasi. Highly recommended!</p>
                        <div class="wp-testi-author">
                            <div class="wp-testi-avatar">A</div>
                            <div>
                                <div class="wp-testi-author-name">Andi Wijaya</div>
                                <div class="wp-testi-author-loc"><i class="bi bi-geo-alt-fill"
                                        style="color:var(--em);font-size:10px;"></i> Gresik</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
    FAQ
    ═══════════════════════════════════════════════════════════ --}}
    <section class="wp-faq wp-section">
        <div class="container">
            <div class="row align-items-start g-5">
                <div class="col-lg-4 wp-reveal">
                    <div class="wp-eyebrow"><i class="bi bi-question-circle-fill"></i> FAQ</div>
                    <h2 class="wp-heading">Pertanyaan <span>Umum</span></h2>
                    <p class="wp-sub" style="font-size:15px;">Tidak menemukan jawaban yang Anda cari? Hubungi tim kami —
                        kami siap membantu.</p>
                    <a href="https://wa.me/6281234567890" class="rm-btn-em d-inline-flex mt-3"
                        style="font-size:13.5px;padding:12px 22px;" target="_blank">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                </div>
                <div class="col-lg-8 wp-reveal wp-d1">
                    <div class="accordion wp-accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1" aria-expanded="true">
                                    Bagaimana cara menyewa mobil di DriveX?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Pilih mobil di halaman Armada, klik "Pesan", isi formulir data diri dan tanggal
                                    sewa. Tim kami akan menghubungi Anda dalam 5 menit untuk konfirmasi jadwal dan
                                    lokasi antar jemput.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    Apakah diperlukan uang muka (DP)?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ya, DP diperlukan untuk mengamankan jadwal penyewaan Anda sesuai ketentuan yang
                                    berlaku. Sisa pembayaran dapat dilunasi saat mobil diterima.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    Bisa sewa lepas kunci (tanpa driver)?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bisa. Anda dapat memilih opsi sewa lepas kunci atau dengan driver profesional sesuai
                                    kebutuhan. Syarat dan ketentuan berlaku, termasuk melampirkan SIM yang masih aktif.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                    Apa yang terjadi jika terlambat mengembalikan mobil?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Keterlambatan pengembalian dikenakan biaya tambahan per jam. Hubungi customer
                                    service kami sesegera mungkin jika membutuhkan perpanjangan waktu sewa agar dapat
                                    diatur lebih lanjut.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════
    CTA BANNER
    ═══════════════════════════════════════════════════════════ --}}
    <section class="wp-section-sm">
        <div class="container">
            <div class="wp-cta-banner wp-reveal">
                <div class="wp-cta-content">
                    <div class="wp-cta-eyebrow"><i class="bi bi-lightning-charge-fill"></i> Mulai Sekarang</div>
                    <h3>Siap untuk Perjalanan<br>yang Lebih Premium?</h3>
                    <p>Pesan sekarang dan nikmati pengalaman rental kelas satu bersama DriveX.</p>
                </div>
                <div class="wp-cta-actions">
                    <a href="{{ route('public.cars.index') }}" class="rm-btn-em">
                        <i class="bi bi-search"></i> Cari Mobil
                    </a>
                    <a href="https://wa.me/6281234567890" class="rm-btn-accent" target="_blank">
                        <i class="bi bi-whatsapp"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    </div>{{-- .wp --}}

    <script>
        (function () {
            /* ── Scroll reveal ── */
            var items = document.querySelectorAll('.wp-reveal');
            if (!('IntersectionObserver' in window) || !items.length) {
                items.forEach(function (el) { el.classList.add('wp-in'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('wp-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                items.forEach(function (el) { io.observe(el); });
            }

            /* ── Animated counters ── */
            var counts = document.querySelectorAll('.wp-stat-num[data-target]');
            if ('IntersectionObserver' in window && counts.length) {
                var cIo = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        var el = entry.target;
                        var target = parseInt(el.dataset.target, 10);
                        var suffix = el.querySelector('.wp-stat-suffix');
                        var suffixText = suffix ? suffix.outerHTML : '';
                        var start = 0, dur = 1600, t0 = performance.now();
                        function tick(t) {
                            var progress = Math.min((t - t0) / dur, 1);
                            var ease = 1 - Math.pow(1 - progress, 3);
                            el.innerHTML = Math.round(start + (target - start) * ease) + suffixText;
                            if (progress < 1) requestAnimationFrame(tick);
                        }
                        requestAnimationFrame(tick);
                        cIo.unobserve(el);
                    });
                }, { threshold: 0.5 });
                counts.forEach(function (el) { cIo.observe(el); });
            }

            /* ── Hero date defaults ── */
            var today = new Date();
            var tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            var dayAfter = new Date(today);
            dayAfter.setDate(dayAfter.getDate() + 3);
            function fmt(d) { return d.toISOString().split('T')[0]; }
            var s = document.getElementById('heroStartDate');
            var e = document.getElementById('heroEndDate');
            if (s) { s.value = fmt(tomorrow); s.min = fmt(tomorrow); }
            if (e) { e.value = fmt(dayAfter); e.min = fmt(tomorrow); }
            if (s && e) {
                s.addEventListener('change', function () {
                    var minEnd = new Date(s.value);
                    minEnd.setDate(minEnd.getDate() + 1);
                    e.min = fmt(minEnd);
                    if (e.value <= s.value) e.value = fmt(minEnd);
                });
            }

            /* ── Toggle Jenis Sewa ── */
            window.wpSetMode = function (mode) {
                var formHari = document.getElementById('wpFormHari');
                var formJam = document.getElementById('wpFormJam');
                var btnHari = document.getElementById('wpBtnHari');
                var btnJam = document.getElementById('wpBtnJam');
                if (!formHari) return;
                if (mode === 'jam' && formJam) {
                    formHari.style.display = 'none';
                    formJam.style.display = '';
                    if (btnJam) btnJam.classList.add('active');
                    if (btnHari) btnHari.classList.remove('active');
                } else {
                    if (formJam) formJam.style.display = 'none';
                    formHari.style.display = '';
                    if (btnHari) btnHari.classList.add('active');
                    if (btnJam) btnJam.classList.remove('active');
                }
            };
        })();
    </script>
@endsection


@push('scripts')
    <script>
        /* DriveX — Hero JS */

        // Set today + 2 days as default dates
        (function () {
            var today = new Date();
            var d2 = new Date(); d2.setDate(d2.getDate() + 2);
            function fmt(d) { return d.toISOString().slice(0, 10); }
            var s = document.getElementById('heroStartDate');
            var e = document.getElementById('heroEndDate');
            if (s && !s.value) s.value = fmt(today);
            if (e && !e.value) e.value = fmt(d2);
        })();

        // Toggle Per Hari / Per Jam
        function wpSetMode(mode) {
            document.getElementById('wpBtnHari').classList.toggle('active', mode === 'hari');
            document.getElementById('wpBtnJam').classList.toggle('active', mode === 'jam');
            var form = document.getElementById('wpFormHari');
            if (form) { form.querySelector('[name="rental_type"]').value = mode; }
        }
    </script>
@endpush