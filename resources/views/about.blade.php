@extends('layouts.app')

@section('title', 'Tentang DriveX — Premium Car Rental Indonesia')
@section('meta_description', 'Kenali DriveX — layanan rental mobil premium Indonesia yang mengutamakan kenyamanan, keamanan, dan pengalaman berkendara terbaik.')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ══════════════════════════════════════════════════════════════
       DRIVEX ABOUT — World-class premium design
       Inspired by: Apple × Linear × Stripe × Porsche
    ══════════════════════════════════════════════════════════════ */

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --ap-bg: #fbfbfd;
            --ap-bg-soft: #f5f5f7;
            --ap-text: #111;
            --ap-text-secondary: #3a3a3c;
            --ap-border: rgba(0, 0, 0, .08);
            --ap-blue: #0071e3;
            --ap-blue-dark: #0058b3;
        }

        [data-theme="dark"] {
            --ap-bg: #0a0a0a;
            --ap-bg-soft: #161616;
            --ap-text: #f0f0f0;
            --ap-text-secondary: #ababab;
            --ap-border: rgba(255, 255, 255, .08);
            --ap-blue: #2997ff;
            --ap-blue-dark: #5cb1ff;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Scroll reveal */
        .ab-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .85s cubic-bezier(.16, 1, .3, 1), transform .85s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-reveal.ab-in {
            opacity: 1;
            transform: translateY(0);
        }

        .ab-d1 {
            transition-delay: 80ms;
        }

        .ab-d2 {
            transition-delay: 160ms;
        }

        .ab-d3 {
            transition-delay: 240ms;
        }

        .ab-d4 {
            transition-delay: 320ms;
        }

        .ab-d5 {
            transition-delay: 400ms;
        }

        @media (prefers-reduced-motion: reduce) {
            .ab-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        /* Section spacing */
        .ab-section {
            padding: 110px 0;
        }

        .ab-section-sm {
            padding: 72px 0;
        }

        /* Eyebrow */
        .ab-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--ap-blue);
            margin-bottom: 18px;
        }

        .ab-heading {
            font-weight: 800;
            font-size: clamp(28px, 3.4vw, 46px);
            line-height: 1.06;
            letter-spacing: -.04em;
            color: var(--ap-text);
            margin: 0 0 16px;
        }

        .ab-heading span {
            color: var(--ap-blue);
        }

        .ab-sub {
            font-size: clamp(15px, 1.2vw, 17.5px);
            color: var(--ap-text-secondary);
            max-width: 600px;
            line-height: 1.65;
            margin: 0;
            font-weight: 400;
        }

        /* ══════════════════════════════════════════
       HERO — Cinematic dark (matches other pages)
    ══════════════════════════════════════════ */
        .ab-hero {
            position: relative;
            overflow: hidden;
            min-height: 560px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            isolation: isolate;
            background: #000;
        }

        .ab-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 85% 65% at 50% -15%, rgba(0, 113, 227, .3) 0%, transparent 65%),
                radial-gradient(ellipse 50% 45% at 90% 85%, rgba(0, 60, 180, .14) 0%, transparent 55%);
            animation: ab-hero-glow 9s ease-in-out infinite alternate;
            pointer-events: none;
        }

        @keyframes ab-hero-glow {
            from {
                opacity: .65;
            }

            to {
                opacity: 1;
            }
        }

        .ab-hero-bg {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
            background-size: 64px 64px;
        }

        .ab-hero-content {
            position: relative;
            z-index: 2;
            max-width: 860px;
            padding: 120px 24px 160px;
        }

        .ab-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .13);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 12px;
            color: rgba(255, 255, 255, .75);
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            margin-bottom: 32px;
            backdrop-filter: blur(12px);
        }

        .ab-hero-badge .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34c759;
            box-shadow: 0 0 0 3px rgba(52, 199, 89, .25);
            animation: abDotPulse 2s ease-in-out infinite;
        }

        @keyframes abDotPulse {

            0%,
            100% {
                box-shadow: 0 0 0 3px rgba(52, 199, 89, .25);
            }

            50% {
                box-shadow: 0 0 0 7px rgba(52, 199, 89, .06);
            }
        }

        .ab-hero h1 {
            font-weight: 800;
            font-size: clamp(52px, 10vw, 108px);
            line-height: .92;
            letter-spacing: -.055em;
            margin: 0 0 24px;
        }

        .ab-hero h1 .line-white {
            display: block;
            background: linear-gradient(135deg, #fff 60%, rgba(255, 255, 255, .7));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .ab-hero h1 .line-em {
            display: block;
            background: linear-gradient(135deg, #2997ff 30%, #5ac8fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .ab-hero p {
            color: rgba(255, 255, 255, .48);
            font-size: clamp(16px, 1.5vw, 19px);
            line-height: 1.65;
            max-width: 520px;
            margin: 0 auto 44px;
            font-weight: 400;
        }

        .ab-hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: center;
            margin-bottom: 56px;
        }

        .ab-scroll-hint {
            position: absolute;
            bottom: 36px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, .28);
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
            animation: abFadeIn 1s 1.2s both;
        }

        .ab-scroll-hint .scroll-line {
            width: 1px;
            height: 44px;
            background: linear-gradient(180deg, rgba(255, 255, 255, .4), transparent);
            animation: abScrollLine 2.2s ease-in-out infinite;
        }

        @keyframes abScrollLine {
            0% {
                transform: scaleY(0) translateY(-100%);
                opacity: 0;
            }

            40% {
                opacity: 1;
            }

            100% {
                transform: scaleY(1) translateY(0);
                opacity: 0;
            }
        }

        @keyframes abFadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .ab-hero-badge {
            animation: abFadeIn .8s .1s both;
        }

        .ab-hero h1 {
            animation: abFadeIn .8s .25s both;
        }

        .ab-hero p {
            animation: abFadeIn .8s .4s both;
        }

        .ab-hero-cta {
            animation: abFadeIn .8s .55s both;
        }

        /* CTA buttons */
        .ab-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #fff;
            color: #111;
            font-weight: 700;
            font-size: 14.5px;
            letter-spacing: -.01em;
            padding: 14px 28px;
            border-radius: 999px;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }

        .ab-btn-primary:hover {
            background: #f0f0f0;
            color: #111;
            transform: translateY(-1px);
        }

        .ab-btn-glass {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .15);
            color: rgba(255, 255, 255, .85);
            font-weight: 600;
            font-size: 14.5px;
            letter-spacing: -.01em;
            padding: 13px 26px;
            border-radius: 999px;
            text-decoration: none;
            backdrop-filter: blur(20px);
            transition: background .2s, transform .15s;
        }

        .ab-btn-glass:hover {
            color: #fff;
            background: rgba(255, 255, 255, .16);
            transform: translateY(-1px);
        }

        /* ── Floating metrics bar ── */
        .ab-metrics-bar {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .08);
            border-radius: 24px;
            padding: 28px 36px;
            margin-top: -64px;
            position: relative;
            z-index: 10;
            box-shadow: 0 20px 50px -20px rgba(0, 0, 0, .12);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
        }

        [data-theme="dark"] .ab-metrics-bar {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
            box-shadow: 0 20px 50px -20px rgba(0, 0, 0, .7);
        }

        .ab-metric-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 8px 28px;
            border-right: .5px solid rgba(0, 0, 0, .08);
        }

        [data-theme="dark"] .ab-metric-item {
            border-right-color: rgba(255, 255, 255, .07);
        }

        .ab-metric-item:first-child {
            padding-left: 8px;
        }

        .ab-metric-item:last-child {
            padding-right: 8px;
            border-right: none;
        }

        .ab-metric-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            flex-shrink: 0;
            background: rgba(0, 113, 227, .1);
            color: var(--ap-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            transition: all .28s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-metric-item:hover .ab-metric-icon {
            background: var(--ap-blue);
            color: #fff;
            transform: scale(1.08) rotate(-5deg);
        }

        .ab-metric-num {
            font-weight: 800;
            font-size: 28px;
            color: var(--ap-text);
            line-height: 1;
            letter-spacing: -.04em;
        }

        .ab-metric-lbl {
            font-size: 12px;
            color: var(--ap-text-secondary);
            margin-top: 4px;
            font-weight: 500;
        }

        @media (max-width: 767px) {
            .ab-metrics-bar {
                grid-template-columns: 1fr 1fr;
                padding: 20px;
                margin-top: -36px;
                border-radius: 18px;
            }

            .ab-metric-item {
                padding: 12px 16px;
                border-right: none;
                border-bottom: .5px solid rgba(0, 0, 0, .07);
            }

            .ab-metric-item:nth-child(odd) {
                border-right: .5px solid rgba(0, 0, 0, .07);
            }

            .ab-metric-item:nth-child(3),
            .ab-metric-item:nth-child(4) {
                border-bottom: none;
            }
        }

        @media (max-width: 479px) {
            .ab-metrics-bar {
                grid-template-columns: 1fr;
            }

            .ab-metric-item {
                border-right: none !important;
                border-bottom: .5px solid rgba(0, 0, 0, .07) !important;
            }

            .ab-metric-item:last-child {
                border-bottom: none !important;
            }
        }

        /* ══════════════════════════════════════════
       STORY SECTION
    ══════════════════════════════════════════ */
        .ab-story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        @media (max-width: 991px) {
            .ab-story-grid {
                grid-template-columns: 1fr;
                gap: 48px;
            }
        }

        .ab-story-visual {
            position: relative;
        }

        .ab-story-img-main {
            border-radius: 28px;
            overflow: hidden;
            aspect-ratio: 4/3;
            position: relative;
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, .14);
        }

        .ab-story-img-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ab-story-img-main::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 28px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .1);
            pointer-events: none;
        }

        .ab-story-float-card {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .08);
            border-radius: 20px;
            padding: 18px 22px;
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, .13);
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 210px;
        }

        [data-theme="dark"] .ab-story-float-card {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-story-float-card .live-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #22c55e;
            flex-shrink: 0;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .2);
            animation: abPulse 2s infinite;
        }

        @keyframes abPulse {

            0%,
            100% {
                box-shadow: 0 0 0 4px rgba(34, 197, 94, .2);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(34, 197, 94, .05);
            }
        }

        .ab-story-float-card .fc-text strong {
            color: #111;
            font-size: 14px;
            font-weight: 800;
            display: block;
            letter-spacing: -.01em;
        }

        [data-theme="dark"] .ab-story-float-card .fc-text strong {
            color: #f0f0f0;
        }

        .ab-story-float-card .fc-text span {
            color: #86868b;
            font-size: 12.5px;
        }

        .ab-story-accent-card {
            position: absolute;
            top: -20px;
            left: -20px;
            background: linear-gradient(135deg, #0071e3, #0050b0);
            border-radius: 18px;
            padding: 18px 22px;
            box-shadow: 0 16px 36px -10px rgba(0, 113, 227, .4);
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            min-width: 110px;
            text-align: center;
        }

        .ab-story-accent-card .num {
            font-weight: 800;
            font-size: 30px;
            line-height: 1;
            color: #fff;
        }

        .ab-story-accent-card .lbl {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, .7);
        }

        .ab-story-quote {
            background: var(--ap-bg-soft);
            border: 1px solid var(--ap-border);
            border-left: 4px solid var(--ap-blue);
            border-radius: 16px;
            padding: 24px 28px;
            margin-top: 28px;
        }

        .ab-story-quote p {
            font-size: 15px;
            color: var(--ap-text-secondary);
            line-height: 1.8;
            margin: 0 0 12px;
        }

        .ab-story-quote p:last-child {
            margin: 0;
        }

        .ab-story-quote .em {
            color: var(--ap-blue);
            font-weight: 700;
        }

        /* ══════════════════════════════════════════
       VALUES
    ══════════════════════════════════════════ */
        .ab-values {
            background: var(--ap-bg-soft);
        }

        .ab-values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        @media (max-width: 991px) {
            .ab-values-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575px) {
            .ab-values-grid {
                grid-template-columns: 1fr;
            }
        }

        .ab-value-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .07);
            border-radius: 22px;
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
            box-shadow: 0 1px 8px rgba(0, 0, 0, .04);
        }

        [data-theme="dark"] .ab-value-card {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-value-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 56px -18px rgba(0, 0, 0, .1);
            border-color: rgba(0, 113, 227, .18);
        }

        .ab-value-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 100%;
            height: 2.5px;
            background: linear-gradient(90deg, #0071e3, #5ac8fa);
            transition: right .4s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-value-card:hover::after {
            right: 0;
        }

        .ab-value-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: rgba(0, 113, 227, .1);
            color: var(--ap-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-value-card:hover .ab-value-icon {
            background: var(--ap-blue);
            color: #fff;
            transform: scale(1.08) rotate(-6deg);
        }

        .ab-value-card h5 {
            font-weight: 800;
            font-size: 17px;
            color: var(--ap-text);
            margin-bottom: 10px;
            letter-spacing: -.02em;
        }

        .ab-value-card p {
            font-size: 14px;
            color: var(--ap-text-secondary);
            line-height: 1.7;
            margin: 0;
        }

        /* ══════════════════════════════════════════
       VISION & MISSION
    ══════════════════════════════════════════ */
        .ab-vm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        @media (max-width: 767px) {
            .ab-vm-grid {
                grid-template-columns: 1fr;
            }
        }

        .ab-vm-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .07);
            border-radius: 22px;
            padding: 36px;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
            box-shadow: 0 1px 8px rgba(0, 0, 0, .04);
        }

        [data-theme="dark"] .ab-vm-card {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-vm-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 56px -18px rgba(0, 0, 0, .1);
            border-color: rgba(0, 113, 227, .18);
        }

        .ab-vm-card::before {
            content: '';
            position: absolute;
            inset: 0 0 auto 0;
            height: 2.5px;
            background: linear-gradient(90deg, #0071e3, #5ac8fa);
        }

        .ab-vm-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            margin-bottom: 22px;
            background: rgba(0, 113, 227, .1);
            color: var(--ap-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-vm-card:hover .ab-vm-icon {
            background: var(--ap-blue);
            color: #fff;
        }

        .ab-vm-card h5 {
            font-weight: 800;
            font-size: 20px;
            color: var(--ap-text);
            margin-bottom: 14px;
            letter-spacing: -.03em;
        }

        .ab-vm-card p {
            font-size: 15px;
            color: var(--ap-text-secondary);
            line-height: 1.78;
            margin: 0;
        }

        .ab-vm-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .ab-vm-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 15px;
            color: var(--ap-text-secondary);
            line-height: 1.65;
            margin-bottom: 13px;
        }

        .ab-vm-list li:last-child {
            margin-bottom: 0;
        }

        .ab-vm-list li i {
            color: var(--ap-blue);
            margin-top: 3px;
            flex-shrink: 0;
            font-size: 13px;
        }

        /* ══════════════════════════════════════════
       SERVICES
    ══════════════════════════════════════════ */
        .ab-svc-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        @media (max-width: 991px) {
            .ab-svc-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575px) {
            .ab-svc-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .ab-svc-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .07);
            border-radius: 20px;
            padding: 28px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
            box-shadow: 0 1px 8px rgba(0, 0, 0, .04);
        }

        [data-theme="dark"] .ab-svc-card {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-svc-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 56px -18px rgba(0, 0, 0, .1);
            border-color: rgba(0, 113, 227, .18);
        }

        .ab-svc-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            background: rgba(0, 113, 227, .1);
            color: var(--ap-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 18px;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-svc-card:hover .ab-svc-icon {
            background: var(--ap-blue);
            color: #fff;
            transform: scale(1.1) rotate(-5deg);
        }

        .ab-svc-card h6 {
            font-weight: 800;
            font-size: 15.5px;
            color: var(--ap-text);
            margin-bottom: 8px;
            letter-spacing: -.02em;
        }

        .ab-svc-card p {
            font-size: 13.5px;
            color: var(--ap-text-secondary);
            line-height: 1.65;
            margin: 0;
        }

        /* ══════════════════════════════════════════
       STATS — Cinematic dark
    ══════════════════════════════════════════ */
        .ab-stats {
            background: #000;
            position: relative;
            overflow: hidden;
        }

        .ab-stats::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -200px;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 113, 227, .2), transparent 65%);
            pointer-events: none;
        }

        .ab-stats::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 60, 180, .14), transparent 65%);
            pointer-events: none;
        }

        .ab-stats-inner {
            position: relative;
            z-index: 1;
        }

        .ab-stat-card {
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 22px;
            padding: 44px 24px;
            text-align: center;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-stat-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 113, 227, .3);
            background: rgba(0, 113, 227, .07);
            box-shadow: 0 28px 60px -20px rgba(0, 113, 227, .2);
        }

        .ab-stat-num {
            font-weight: 800;
            font-size: clamp(42px, 5.5vw, 62px);
            color: #0071e3;
            line-height: 1;
            display: block;
            letter-spacing: -.05em;
        }

        .ab-stat-suf {
            font-size: .5em;
            color: rgba(255, 255, 255, .35);
        }

        .ab-stat-label {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .5);
            margin-top: 12px;
            font-weight: 500;
        }

        /* ══════════════════════════════════════════
       TEAM
    ══════════════════════════════════════════ */
        .ab-team-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .07);
            border-radius: 22px;
            overflow: hidden;
            text-align: center;
            height: 100%;
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
            box-shadow: 0 1px 8px rgba(0, 0, 0, .04);
        }

        [data-theme="dark"] .ab-team-card {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 56px -18px rgba(0, 0, 0, .1);
            border-color: rgba(0, 113, 227, .2);
        }

        .ab-team-card.is-lead {
            border-color: rgba(0, 113, 227, .22);
        }

        .ab-team-photo-wrap {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            margin: 32px auto 14px;
            overflow: hidden;
            border: 3px solid rgba(0, 113, 227, .15);
            transition: all .3s cubic-bezier(.16, 1, .3, 1);
        }

        .ab-team-card:hover .ab-team-photo-wrap {
            border-color: var(--ap-blue);
            transform: scale(1.08);
        }

        .is-lead .ab-team-photo-wrap {
            border-color: var(--ap-blue);
        }

        .ab-team-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ab-team-avatar {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0071e3, #0050b0);
            color: #fff;
            font-weight: 800;
            font-size: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ab-team-lead-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(0, 113, 227, .1);
            border: 1px solid rgba(0, 113, 227, .2);
            color: var(--ap-blue);
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .ab-team-name {
            font-weight: 800;
            font-size: 16px;
            color: var(--ap-text);
            margin-bottom: 4px;
            letter-spacing: -.02em;
        }

        .ab-team-role {
            color: var(--ap-blue);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .09em;
            margin-bottom: 12px;
        }

        .ab-team-bio {
            font-size: 13px;
            color: var(--ap-text-secondary);
            line-height: 1.65;
            padding: 0 20px;
            margin-bottom: 20px;
        }

        .ab-team-socials {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding-bottom: 24px;
        }

        .ab-team-socials a {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(0, 0, 0, .04);
            border: 1px solid rgba(0, 0, 0, .07);
            color: #86868b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            text-decoration: none;
            transition: all .2s;
        }

        [data-theme="dark"] .ab-team-socials a {
            background: rgba(255, 255, 255, .06);
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-team-socials a:hover {
            background: var(--ap-blue);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
        }

        /* ══════════════════════════════════════════
       TIMELINE
    ══════════════════════════════════════════ */
        .ab-timeline {
            position: relative;
            padding-left: 2px;
        }

        .ab-timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 1.5px;
            background: linear-gradient(180deg, #0071e3, rgba(0, 113, 227, .08));
            border-radius: 999px;
        }

        .ab-tl-item {
            display: flex;
            gap: 28px;
            margin-bottom: 28px;
            position: relative;
        }

        .ab-tl-item:last-child {
            margin-bottom: 0;
        }

        .ab-tl-dot {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            flex-shrink: 0;
            background: linear-gradient(135deg, #0071e3, #0050b0);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 4px #fbfbfd, 0 0 0 6px rgba(0, 113, 227, .25);
            position: relative;
            z-index: 1;
            transition: transform .2s;
        }

        [data-theme="dark"] .ab-tl-dot {
            box-shadow: 0 0 0 4px #0a0a0a, 0 0 0 6px rgba(0, 113, 227, .3);
        }

        .ab-tl-item:hover .ab-tl-dot {
            transform: scale(1.15);
        }

        .ab-tl-body {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .07);
            border-radius: 18px;
            padding: 20px 24px;
            flex: 1;
            transition: all .25s cubic-bezier(.16, 1, .3, 1);
            box-shadow: 0 1px 6px rgba(0, 0, 0, .04);
        }

        [data-theme="dark"] .ab-tl-body {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        .ab-tl-item:hover .ab-tl-body {
            border-color: rgba(0, 113, 227, .18);
            box-shadow: 0 8px 24px -12px rgba(0, 113, 227, .1);
        }

        .ab-tl-year {
            font-size: 11px;
            font-weight: 700;
            color: var(--ap-blue);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 6px;
        }

        .ab-tl-title {
            font-weight: 800;
            font-size: 16px;
            color: var(--ap-text);
            margin-bottom: 6px;
            letter-spacing: -.02em;
        }

        .ab-tl-desc {
            font-size: 14px;
            color: var(--ap-text-secondary);
            line-height: 1.65;
            margin: 0;
        }

        /* ══════════════════════════════════════════
       LOCATION CARD
    ══════════════════════════════════════════ */
        .ab-location-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .07);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 8px 32px -12px rgba(0, 0, 0, .08);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        [data-theme="dark"] .ab-location-card {
            background: #161616;
            border-color: rgba(255, 255, 255, .08);
        }

        @media (max-width: 767px) {
            .ab-location-card {
                grid-template-columns: 1fr;
            }
        }

        .ab-location-info {
            padding: 40px 36px;
        }

        .ab-location-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }

        .ab-location-item:last-of-type {
            margin-bottom: 32px;
        }

        .ab-location-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            flex-shrink: 0;
            background: rgba(0, 113, 227, .08);
            color: var(--ap-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all .2s;
        }

        .ab-location-item:hover .ab-location-icon {
            background: var(--ap-blue);
            color: #fff;
            transform: scale(1.08);
        }

        .ab-location-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--ap-text-secondary);
            margin-bottom: 3px;
        }

        .ab-location-value {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--ap-text);
            letter-spacing: -.01em;
        }

        .ab-location-map {
            width: 100%;
            height: 100%;
            min-height: 360px;
            border: none;
            display: block;
        }

        [data-theme="dark"] .ab-location-map {
            filter: invert(.9) hue-rotate(180deg) brightness(.85) contrast(.9) grayscale(.2);
        }

        .ab-loc-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--ap-blue);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            padding: 12px 22px;
            border-radius: 999px;
            text-decoration: none;
            transition: all .2s;
            letter-spacing: -.01em;
        }

        .ab-loc-btn:hover {
            color: #fff;
            background: var(--ap-blue-dark);
            transform: translateY(-1px);
        }

        /* ══════════════════════════════════════════
       CTA BANNER — Cinematic (matches all pages)
    ══════════════════════════════════════════ */
        .ab-cta-section {
            background: #000;
            border-radius: 28px;
            padding: clamp(52px, 7vw, 92px) clamp(28px, 6vw, 72px);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
        }

        .ab-cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 65% 75% at 90% 0%, rgba(0, 113, 227, .22), transparent 62%);
            pointer-events: none;
        }

        @media (max-width: 767px) {
            .ab-cta-section {
                border-radius: 20px;
                flex-direction: column;
            }
        }

        .ab-cta-tag {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #0071e3;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ab-cta-tag::before {
            content: '';
            width: 28px;
            height: 1.5px;
            background: #0071e3;
            border-radius: 999px;
        }

        .ab-cta-section h3 {
            font-weight: 800;
            font-size: clamp(24px, 3.2vw, 44px);
            color: #fff;
            margin-bottom: 12px;
            letter-spacing: -.04em;
            line-height: 1.04;
        }

        .ab-cta-section p {
            font-size: 16px;
            color: rgba(255, 255, 255, .48);
            margin: 0;
            line-height: 1.6;
        }

        .ab-cta-content {
            position: relative;
            z-index: 1;
        }

        .ab-cta-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
            align-items: center;
        }

        .ab-btn-cta-em {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #fff;
            color: #111;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: -.01em;
            padding: 15px 30px;
            border-radius: 999px;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }

        .ab-btn-cta-em:hover {
            color: #111;
            background: #f0f0f0;
            transform: translateY(-1px);
        }

        .ab-btn-cta-wa {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #25d366;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: -.01em;
            padding: 15px 30px;
            border-radius: 999px;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }

        .ab-btn-cta-wa:hover {
            color: #fff;
            background: #1ebc59;
            transform: translateY(-1px);
        }

        /* Responsive */
        @media (max-width: 767px) {
            .ab-section {
                padding: 72px 0;
            }

            .ab-section-sm {
                padding: 48px 0;
            }

            .ab-story-accent-card {
                display: none;
            }

            .ab-story-float-card {
                right: 12px;
                bottom: -16px;
            }

            .ab-vm-card {
                padding: 28px;
            }

            .ab-location-info {
                padding: 28px;
            }

            .ab-timeline::before {
                left: 16px;
            }

            .ab-tl-dot {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="ab">

        {{-- HERO --}}
        <div class="ab-hero">
            <div class="ab-hero-bg"></div>

            <div class="ab-hero-content">
                <div class="ab-hero-badge">
                    <span class="pulse-dot"></span>
                    Premium Car Rental &middot; Berdiri Sejak 2021
                </div>

                <h1>
                    <span class="line-white">Tentang</span>
                    <span class="line-em">DriveX</span>
                </h1>

                <p>
                    Kami hadir sebagai solusi transportasi premium yang mengutamakan
                    kenyamanan, keamanan, dan pengalaman berkendara terbaik untuk setiap pelanggan.
                </p>

                <div class="ab-hero-cta">
                    <a href="{{ route('public.cars.index') }}" class="ab-btn-primary">
                        <i class="bi bi-car-front-fill"></i> Lihat Armada Kami
                    </a>
                    <a href="https://wa.me/6281234567890" class="ab-btn-glass" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i> Hubungi Kami
                    </a>
                </div>
            </div>

            <div class="ab-scroll-hint">
                <div class="scroll-line"></div>
                <span>Scroll</span>
            </div>
        </div>

        {{-- Floating Metrics Bar --}}
        <div class="container">
            <div class="ab-metrics-bar ab-reveal">
                <div class="ab-metric-item">
                    <div class="ab-metric-icon"><i class="bi bi-calendar2-check-fill"></i></div>
                    <div>
                        <div class="ab-metric-num">2021</div>
                        <div class="ab-metric-lbl">Tahun Berdiri</div>
                    </div>
                </div>
                <div class="ab-metric-item">
                    <div class="ab-metric-icon"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="ab-metric-num">500<span style="font-size:.65em;color:#86868b;">+</span></div>
                        <div class="ab-metric-lbl">Pelanggan Puas</div>
                    </div>
                </div>
                <div class="ab-metric-item">
                    <div class="ab-metric-icon"><i class="bi bi-car-front-fill"></i></div>
                    <div>
                        <div class="ab-metric-num">50<span style="font-size:.65em;color:#86868b;">+</span></div>
                        <div class="ab-metric-lbl">Armada Aktif</div>
                    </div>
                </div>
                <div class="ab-metric-item">
                    <div class="ab-metric-icon"><i class="bi bi-star-fill"></i></div>
                    <div>
                        <div class="ab-metric-num">4.9<span style="font-size:.55em;color:#86868b;">/5</span></div>
                        <div class="ab-metric-lbl">Rating Pelanggan</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STORY SECTION --}}
        <section class="ab-section">
            <div class="container">
                <div class="ab-story-grid">
                    <div class="ab-reveal">
                        <div class="ab-story-visual">
                            <div class="ab-story-accent-card">
                                <span class="num">5+</span>
                                <span class="lbl">Tahun Pengalaman</span>
                            </div>

                            <div class="ab-story-img-main">
                                <img src="{{ asset('images/tentang.png') }}" alt="Tim DriveX" loading="lazy">
                            </div>

                            <div class="ab-story-float-card">
                                <div class="live-dot"></div>
                                <div class="fc-text">
                                    <strong>Beroperasi 24/7</strong>
                                    <span>Siap melayani Anda</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ab-reveal ab-d1">
                        <div class="ab-eyebrow"><i class="bi bi-building"></i> Profil Perusahaan</div>
                        <h2 class="ab-heading">Siapa <span>DriveX</span>?</h2>
                        <p class="ab-sub" style="margin-bottom:28px;">
                            Layanan rental kendaraan premium yang lahir dari semangat memberikan pengalaman berkendara
                            terbaik — personal, cepat, dan terpercaya.
                        </p>

                        <div class="ab-story-quote">
                            <p>
                                <span class="em">DriveX</span> adalah perusahaan rental mobil modern yang lahir dari
                                kebutuhan akan
                                layanan transportasi yang lebih <span class="em">personal, cepat, dan terpercaya</span>.
                                Kami tidak hanya
                                menyewakan kendaraan — kami menyediakan pengalaman perjalanan yang sesungguhnya premium.
                            </p>
                            <p>
                                Dengan armada kendaraan terawat yang rutin dicek dan dibersihkan, proses pemesanan yang
                                cepat dan
                                transparan, serta tim customer service yang selalu siap 24/7, kami hadir sebagai mitra
                                perjalanan
                                terpercaya Anda.
                            </p>
                            <p style="margin:0;">
                                Kepuasan dan keamanan Anda adalah prioritas utama kami. Setiap kendaraan dilengkapi asuransi
                                penuh
                                dan layanan antar jemput gratis ke lokasi Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- OUR VALUES --}}
        <section class="ab-values ab-section" style="padding-top:0;">
            <div class="container">
                <div class="text-center mb-5 ab-reveal">
                    <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-gem"></i> Nilai Kami</div>
                    <h2 class="ab-heading">Mengapa Memilih <span>DriveX</span>?</h2>
                    <p class="ab-sub mx-auto">Setiap aspek layanan kami dirancang untuk memberikan nilai dan kenyamanan
                        tertinggi.</p>
                </div>

                <div class="ab-values-grid">
                    <div class="ab-value-card ab-reveal ab-d1">
                        <div class="ab-value-icon"><i class="bi bi-shield-fill-check"></i></div>
                        <h5>Asuransi Penuh</h5>
                        <p>Setiap kendaraan dilindungi asuransi komprehensif selama masa sewa. Berkendara dengan ketenangan
                            pikiran penuh.</p>
                    </div>
                    <div class="ab-value-card ab-reveal ab-d2">
                        <div class="ab-value-icon"><i class="bi bi-clock-fill"></i></div>
                        <h5>Layanan 24/7</h5>
                        <p>Tim customer service kami siap membantu kapan saja — pagi, siang, malam, dan bahkan di hari libur
                            nasional.</p>
                    </div>
                    <div class="ab-value-card ab-reveal ab-d3">
                        <div class="ab-value-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <h5>Antar Jemput Gratis</h5>
                        <p>Kami antarkan kendaraan langsung ke lokasi Anda tanpa biaya tambahan di seluruh area layanan
                            kami.</p>
                    </div>
                    <div class="ab-value-card ab-reveal ab-d1">
                        <div class="ab-value-icon"><i class="bi bi-currency-dollar"></i></div>
                        <h5>Harga Transparan</h5>
                        <p>Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah yang Anda bayar — jelas, jujur, dan
                            kompetitif.</p>
                    </div>
                    <div class="ab-value-card ab-reveal ab-d2">
                        <div class="ab-value-icon"><i class="bi bi-car-front-fill"></i></div>
                        <h5>Armada Prima</h5>
                        <p>Semua kendaraan rutin diinspeksi, dibersihkan, dan dirawat oleh mekanik bersertifikat untuk
                            kondisi optimal.</p>
                    </div>
                    <div class="ab-value-card ab-reveal ab-d3">
                        <div class="ab-value-icon"><i class="bi bi-person-fill-check"></i></div>
                        <h5>Driver Profesional</h5>
                        <p>Driver berpengalaman, berlisensi resmi, dan telah melalui pelatihan service excellence standar
                            internasional.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- VISI & MISI --}}
        <section class="ab-section" style="padding-top:0;">
            <div class="container">
                <div class="text-center mb-5 ab-reveal">
                    <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-compass-fill"></i> Arah &amp;
                        Tujuan</div>
                    <h2 class="ab-heading">Visi &amp; <span>Misi</span> Kami</h2>
                    <p class="ab-sub mx-auto">Landasan nilai yang memandu setiap keputusan dan layanan yang kami berikan
                        kepada pelanggan.</p>
                </div>

                <div class="ab-vm-grid">
                    <div class="ab-reveal ab-d1">
                        <div class="ab-vm-card h-100">
                            <div class="ab-vm-icon"><i class="bi bi-eye-fill"></i></div>
                            <h5>Visi Kami</h5>
                            <p>
                                Menjadi perusahaan rental mobil paling terpercaya dan terdepan di Indonesia, dengan standar
                                pelayanan
                                premium yang setara dengan brand internasional — namun dengan harga yang tetap bersaing dan
                                transparan.
                            </p>
                        </div>
                    </div>
                    <div class="ab-reveal ab-d2">
                        <div class="ab-vm-card h-100">
                            <div class="ab-vm-icon"><i class="bi bi-bullseye"></i></div>
                            <h5>Misi Kami</h5>
                            <ul class="ab-vm-list">
                                <li><i class="bi bi-check-circle-fill"></i> Menyediakan armada kendaraan premium yang selalu
                                    dalam kondisi prima dan terawat.</li>
                                <li><i class="bi bi-check-circle-fill"></i> Memberikan layanan pemesanan yang cepat, mudah,
                                    dan transparan tanpa biaya tersembunyi.</li>
                                <li><i class="bi bi-check-circle-fill"></i> Memastikan keamanan dan kenyamanan pelanggan
                                    dengan asuransi penuh dan driver profesional.</li>
                                <li><i class="bi bi-check-circle-fill"></i> Membangun hubungan jangka panjang berbasis
                                    kepercayaan dengan seluruh pelanggan kami.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SERVICES --}}
        <section class="ab-section" style="background:var(--ap-bg-soft);padding-top:0;" id="ab-services">
            <div class="container">
                <div class="text-center mb-5 ab-reveal">
                    <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-grid-fill"></i> Yang Kami Tawarkan
                    </div>
                    <h2 class="ab-heading">Layanan <span>Unggulan</span></h2>
                    <p class="ab-sub mx-auto">Setiap layanan dirancang untuk memberikan kenyamanan dan nilai terbaik bagi
                        Anda.</p>
                </div>

                <div class="ab-svc-grid">
                    <div class="ab-svc-card ab-reveal ab-d1">
                        <div class="ab-svc-icon"><i class="bi bi-car-front-fill"></i></div>
                        <h6>Sewa Harian</h6>
                        <p>Fleksibel per hari, cocok untuk keperluan bisnis maupun perjalanan singkat Anda.</p>
                    </div>
                    <div class="ab-svc-card ab-reveal ab-d2">
                        <div class="ab-svc-icon"><i class="bi bi-calendar-range-fill"></i></div>
                        <h6>Sewa Bulanan</h6>
                        <p>Harga spesial untuk penyewaan jangka panjang dengan paket yang lebih hemat.</p>
                    </div>
                    <div class="ab-svc-card ab-reveal ab-d3">
                        <div class="ab-svc-icon"><i class="bi bi-person-fill-check"></i></div>
                        <h6>Dengan Driver</h6>
                        <p>Driver profesional berpengalaman siap menemani perjalanan Anda ke mana saja.</p>
                    </div>
                    <div class="ab-svc-card ab-reveal ab-d1">
                        <div class="ab-svc-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <h6>Antar Jemput</h6>
                        <p>Kami antar dan jemput kendaraan langsung ke lokasi yang Anda tentukan.</p>
                    </div>
                    <div class="ab-svc-card ab-reveal ab-d2">
                        <div class="ab-svc-icon"><i class="bi bi-shield-fill-check"></i></div>
                        <h6>Full Asuransi</h6>
                        <p>Proteksi menyeluruh selama masa sewa — berkendara dengan penuh ketenangan.</p>
                    </div>
                    <div class="ab-svc-card ab-reveal ab-d3">
                        <div class="ab-svc-icon"><i class="bi bi-headset"></i></div>
                        <h6>CS 24 Jam</h6>
                        <p>Tim kami selalu siap membantu kapan pun dan di mana pun Anda membutuhkan.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATS — Dark Banner --}}
        <section class="ab-stats ab-section-sm">
            <div class="container ab-stats-inner">
                <div class="row g-4">
                    <div class="col-6 col-md-3 ab-reveal">
                        <div class="ab-stat-card">
                            <span class="ab-stat-num" data-target="500">0<span class="ab-stat-suf">+</span></span>
                            <div class="ab-stat-label">Pelanggan Puas</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 ab-reveal ab-d1">
                        <div class="ab-stat-card">
                            <span class="ab-stat-num" data-target="50">0<span class="ab-stat-suf">+</span></span>
                            <div class="ab-stat-label">Armada Kendaraan</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 ab-reveal ab-d2">
                        <div class="ab-stat-card">
                            <span class="ab-stat-num" data-target="24">0<span class="ab-stat-suf">/7</span></span>
                            <div class="ab-stat-label">Jam Layanan</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 ab-reveal ab-d3">
                        <div class="ab-stat-card">
                            <span class="ab-stat-num" data-target="5">0<span class="ab-stat-suf">★</span></span>
                            <div class="ab-stat-label">Rating Kepuasan</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- COMPANY TIMELINE --}}
        <section class="ab-section">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5 ab-reveal">
                        <div class="ab-eyebrow"><i class="bi bi-clock-history"></i> Perjalanan Kami</div>
                        <h2 class="ab-heading">Dari Mimpi <span>Menjadi Nyata</span></h2>
                        <p class="ab-sub">
                            Setiap langkah yang kami ambil didasari oleh satu tujuan — memberikan layanan transportasi
                            premium
                            yang dapat diandalkan oleh setiap pelanggan.
                        </p>
                    </div>
                    <div class="col-lg-7 ab-reveal ab-d1">
                        <div class="ab-timeline">
                            <div class="ab-tl-item">
                                <div class="ab-tl-dot">21</div>
                                <div class="ab-tl-body">
                                    <div class="ab-tl-year">2021 &middot; Awal Mula</div>
                                    <div class="ab-tl-title">DriveX Resmi Berdiri</div>
                                    <p class="ab-tl-desc">Dimulai dengan 5 unit kendaraan dan tekad kuat untuk mengubah
                                        industri rental mobil di Indonesia menjadi lebih premium dan terpercaya.</p>
                                </div>
                            </div>
                            <div class="ab-tl-item">
                                <div class="ab-tl-dot">22</div>
                                <div class="ab-tl-body">
                                    <div class="ab-tl-year">2022 &middot; Ekspansi</div>
                                    <div class="ab-tl-title">Armada &amp; Tim Berkembang</div>
                                    <p class="ab-tl-desc">Armada bertumbuh menjadi 20+ unit. Tim profesional diperkuat
                                        dengan driver terlatih dan sistem pemesanan digital pertama kami.</p>
                                </div>
                            </div>
                            <div class="ab-tl-item">
                                <div class="ab-tl-dot">23</div>
                                <div class="ab-tl-body">
                                    <div class="ab-tl-year">2023 &middot; Digitalisasi</div>
                                    <div class="ab-tl-title">Platform Online Diluncurkan</div>
                                    <p class="ab-tl-desc">Platform booking online resmi diluncurkan. Pelanggan kini dapat
                                        memesan kendaraan kapan saja dan di mana saja dengan mudah.</p>
                                </div>
                            </div>
                            <div class="ab-tl-item">
                                <div class="ab-tl-dot">26</div>
                                <div class="ab-tl-body">
                                    <div class="ab-tl-year">2024–2026 &middot; Saat Ini</div>
                                    <div class="ab-tl-title">500+ Pelanggan, 50+ Armada</div>
                                    <p class="ab-tl-desc">Kini DriveX melayani ratusan pelanggan setia setiap bulannya
                                        dengan armada 50+ unit premium dan rating kepuasan 4.9/5.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- TEAM --}}
        <section class="ab-section" style="padding-top:0;">
            <div class="container">
                <div class="text-center mb-5 ab-reveal">
                    <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-people-fill"></i> Tim Kami</div>
                    <h2 class="ab-heading">Orang-orang di Balik <span>DriveX</span></h2>
                    <p class="ab-sub mx-auto">Tim profesional berdedikasi yang memastikan setiap layanan berjalan sempurna
                        untuk Anda.</p>
                </div>

                <div class="row g-4 justify-content-center">
                    <div class="col-6 col-md-4 col-lg-3 ab-reveal ab-d1">
                        <div class="ab-team-card is-lead">
                            <div class="ab-team-photo-wrap">
                                <div class="ab-team-avatar">A</div>
                            </div>
                            <div class="ab-team-lead-badge"><i class="bi bi-crown-fill"></i> Founder</div>
                            <div class="ab-team-name">Ahmad Fauzi</div>
                            <div class="ab-team-role">CEO &amp; Founder</div>
                            <div class="ab-team-bio">Visioner di balik DriveX dengan pengalaman 10+ tahun di industri
                                transportasi premium Indonesia.</div>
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
                            <div class="ab-team-bio">Memastikan setiap armada dalam kondisi prima dan operasional berjalan
                                tanpa hambatan.</div>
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
                            <div class="ab-team-bio">Berdedikasi memastikan setiap pelanggan mendapatkan pengalaman terbaik
                                bersama DriveX.</div>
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
                            <div class="ab-team-bio">Memimpin tim teknisi untuk memastikan setiap kendaraan selalu dalam
                                kondisi sempurna.</div>
                            <div class="ab-team-socials">
                                <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                                <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- LOCATION --}}
        <section class="ab-section" style="padding-top:0;">
            <div class="container">
                <div class="text-center mb-5 ab-reveal">
                    <div class="ab-eyebrow" style="display:inline-flex;"><i class="bi bi-pin-map-fill"></i> Lokasi</div>
                    <h2 class="ab-heading">Temukan <span>Kami</span></h2>
                    <p class="ab-sub mx-auto">Kunjungi kantor kami atau hubungi tim kami — kami selalu siap menyambut Anda
                        kapan saja.</p>
                </div>

                <div class="ab-location-card ab-reveal">
                    <div class="ab-location-info">
                        <div class="ab-eyebrow"><i class="bi bi-geo-alt-fill"></i> Kantor Pusat</div>
                        <h4 class="ab-heading" style="font-size:22px;margin-bottom:28px;">Informasi <span>Kontak</span></h4>

                        <div class="ab-location-item">
                            <div class="ab-location-icon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <div class="ab-location-label">Alamat</div>
                                <div class="ab-location-value">Jl. Raya Premium No. 88, Jakarta Selatan, 12345</div>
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
                        <div class="ab-location-item" style="margin-bottom:32px;">
                            <div class="ab-location-icon"><i class="bi bi-clock-fill"></i></div>
                            <div>
                                <div class="ab-location-label">Jam Operasional</div>
                                <div class="ab-location-value">Senin – Minggu, 07.00 – 22.00 WIB</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 flex-wrap">
                            <a href="https://maps.google.com" target="_blank" rel="noopener" class="ab-loc-btn">
                                <i class="bi bi-map-fill"></i> Buka di Maps
                            </a>
                            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="ab-loc-btn"
                                style="background:#25d366;">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <div>
                        <iframe class="ab-location-map"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253840.6507804453!2d106.68943961074219!3d-6.229728999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta+Selatan!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid"
                            allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi DriveX"></iframe>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA BANNER --}}
        <section class="ab-section-sm">
            <div class="container">
                <div class="ab-cta-section ab-reveal">
                    <div class="ab-cta-content">
                        <div class="ab-cta-tag">Mulai Perjalanan Anda</div>
                        <h3>Siap Rasakan Pengalaman<br>Rental yang Sesungguhnya?</h3>
                        <p>Pesan sekarang dan nikmati layanan premium DriveX — cepat, aman, dan transparan tanpa biaya
                            tersembunyi.</p>
                    </div>
                    <div class="ab-cta-actions">
                        <a href="{{ route('public.cars.index') }}" class="ab-btn-cta-em">
                            <i class="bi bi-car-front-fill"></i> Pilih Mobil Sekarang
                        </a>
                        <a href="https://wa.me/6281234567890" class="ab-btn-cta-wa" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp"></i> Chat via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>{{-- .ab --}}

    <script>
        (function () {
            'use strict';

            /* Scroll reveal */
            var items = document.querySelectorAll('.ab-reveal');
            if (!('IntersectionObserver' in window)) {
                items.forEach(function (el) { el.classList.add('ab-in'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (e.isIntersecting) { e.target.classList.add('ab-in'); io.unobserve(e.target); }
                    });
                }, { threshold: 0.12 });
                items.forEach(function (el) { io.observe(el); });
            }

            /* Animated counters */
            function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

            var counters = document.querySelectorAll('.ab-stat-num[data-target]');
            if ('IntersectionObserver' in window) {
                var cIo = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        var el = entry.target;
                        var target = parseFloat(el.dataset.target);
                        var suffix = el.querySelector('.ab-stat-suf');
                        var suffixHTML = suffix ? suffix.outerHTML : '';
                        var dur = 1800;
                        var t0 = performance.now();
                        function tick(t) {
                            var p = Math.min((t - t0) / dur, 1);
                            var val = easeOutCubic(p) * target;
                            el.innerHTML = (Number.isInteger(target) ? Math.round(val) : val.toFixed(1)) + suffixHTML;
                            if (p < 1) requestAnimationFrame(tick);
                        }
                        requestAnimationFrame(tick);
                        cIo.unobserve(el);
                    });
                }, { threshold: 0.5 });
                counters.forEach(function (el) { cIo.observe(el); });
            }

            /* Parallax subtle on hero */
            var heroBg = document.querySelector('.ab-hero-bg');
            if (heroBg) {
                window.addEventListener('scroll', function () {
                    heroBg.style.transform = 'translateY(' + (window.scrollY * 0.28) + 'px)';
                }, { passive: true });
            }
        })();
    </script>
@endsection