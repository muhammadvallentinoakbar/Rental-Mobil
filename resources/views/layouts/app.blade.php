<!DOCTYPE html>
<html lang="id">
{{-- Sudah --}}

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description"
        content="Rental Mobil Premium — Sewa kendaraan mewah, nyaman, dan terpercaya dengan proses cepat dan harga transparan.">
    <meta name="theme-color" content="#FBFBFD" id="rmMetaThemeColor">
    <title>@yield('title', 'DriveX — Premium Car Rental')</title>

    <!-- Dark Mode anti-flicker -->
    <script>
        (function () {
            const s = localStorage.getItem('rm-theme');
            const p = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', s || (p ? 'dark' : 'light'));
        })();
    </script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════════════════
           DESIGN TOKENS — Apple.com style
           Netral hitam/putih, satu aksen biru (#0071E3) untuk link/CTA,
           tipografi -apple-system, radius besar ala pill, tanpa warna
           ramai. Nama variabel lama dipertahankan agar kompatibel
           dengan halaman lain yang sudah memakainya.
        ═══════════════════════════════════════════════════════════ */
        :root {
            /* Brand / accent — satu warna biru khas apple.com */
            --em: #0071E3;
            --em-2: #0077ED;
            --em-3: rgba(0, 113, 227, .08);
            --em-glow: rgba(0, 113, 227, .18);
            --em-deep: #0058B0;
            --accent: #0071E3;
            --accent-deep: #0058B0;
            --accent-glow: rgba(0, 113, 227, .18);

            /* Neutrals — persis palet apple.com */
            --navy: #1D1D1F;
            --navy-soft: #6E6E73;
            --muted: #86868B;
            --bg: #FFFFFF;
            --surface: #F5F5F7;
            --border: #D2D2D7;
            --border-2: #BFBFC3;

            /* Nav gelap permanen (global nav apple.com selalu hitam) */
            --nav-bg: rgba(0, 0, 0, .8);
            --nav-bg-scrolled: rgba(0, 0, 0, .92);
            --nav-text: rgba(255, 255, 255, .92);
            --nav-text-soft: rgba(255, 255, 255, .64);
            --nav-border: rgba(255, 255, 255, .08);

            /* Semantic */
            --success: #34C759;
            --danger: #FF3B30;
            --warning: #FF9F0A;

            /* Typography — sistem font ala SF Pro */
            --font-display: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            --font-body: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', Helvetica, Arial, sans-serif;

            /* Radii */
            --r-sm: 8px;
            --r-md: 12px;
            --r-lg: 18px;
            --r-xl: 22px;

            /* Shadows — sangat halus, khas apple.com */
            --sh-xs: 0 1px 2px rgba(0, 0, 0, .04);
            --sh-sm: 0 2px 8px rgba(0, 0, 0, .06);
            --sh-md: 0 8px 24px rgba(0, 0, 0, .08);
            --sh-lg: 0 16px 40px rgba(0, 0, 0, .10);
            --sh-em: 0 6px 16px rgba(0, 113, 227, .18);

            /* Spacing */
            --sp-sm: clamp(.75rem, .65rem + .5vw, 1rem);
            --sp-md: clamp(1.25rem, 1rem + 1vw, 2rem);
            --sp-lg: clamp(2rem, 1.5rem + 2vw, 3.5rem);
            --pad: clamp(16px, 3vw, 22px);
            --safe-b: env(safe-area-inset-bottom, 0px);
            --safe-r: env(safe-area-inset-right, 0px);
            --safe-l: env(safe-area-inset-left, 0px);

            /* Easing — kurva apple.com */
            --ease: cubic-bezier(.28, .11, .32, 1);

            /* Legacy aliases (halaman lain masih memakai ini) */
            --rm-navy: var(--navy);
            --rm-navy-soft: var(--muted);
            --rm-amber: var(--accent);
            --rm-amber-deep: var(--accent-deep);
            --rm-amber-glow: var(--accent-glow);
            --rm-bg: var(--bg);
            --rm-surface: var(--surface);
            --rm-border: var(--border);
            --rm-text: var(--navy);
            --rm-text-soft: var(--muted);
            --rm-success: var(--success);
            --rm-danger: var(--danger);
            --rm-radius-sm: var(--r-md);
            --rm-radius-md: var(--r-lg);
            --rm-shadow-soft: var(--sh-sm);
            --rm-primary: var(--em);
            --rm-card: var(--surface);
            --rm-border-c: var(--border);
            --rm-text-soft2: var(--muted);
            --rm-badge-text: var(--em);
            --rm-space-sm: var(--sp-sm);
            --rm-space-md: var(--sp-md);
            --rm-space-lg: var(--sp-lg);
            --rm-container-pad: var(--pad);
            --rm-safe-b: var(--safe-b);
            --rm-safe-r: var(--safe-r);
            --rm-safe-l: var(--safe-l);
        }

        [data-theme="dark"] {
            --navy: #F5F5F7;
            --navy-soft: #AEAEB2;
            --muted: #86868B;
            --bg: #000000;
            --surface: #1D1D1F;
            --border: #3A3A3C;
            --border-2: #48484A;
            --em-3: rgba(0, 113, 227, .16);
            --sh-sm: 0 2px 8px rgba(0, 0, 0, .4);
            --sh-md: 0 8px 24px rgba(0, 0, 0, .5);
            --sh-lg: 0 16px 40px rgba(0, 0, 0, .6);

            /* Legacy aliases */
            --rm-navy: var(--navy);
            --rm-navy-soft: var(--muted);
            --rm-bg: var(--bg);
            --rm-surface: var(--surface);
            --rm-border: var(--border);
            --rm-text: var(--navy);
            --rm-text-soft: var(--muted);
            --rm-card: var(--surface);
            --rm-border-c: var(--border);
            --rm-shadow-soft: var(--sh-sm);
        }

        /* ─── Base ─── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--navy);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: hidden;
            font-variant-numeric: tabular-nums;
            -webkit-font-smoothing: antialiased;
            letter-spacing: -0.01em;
            transition: background-color .25s ease, color .25s ease;
        }

        main {
            flex: 1;
            /* navbar bersifat fixed (lepas dari flow), jadi main butuh
               padding-top setinggi navbar supaya konten tidak ketutup. */
            padding-top: 44px;
        }

        * {
            font-family: var(--font-body);
        }

        /* ─── Focus ─── */
        a:focus-visible,
        button:focus-visible,
        [tabindex]:focus-visible {
            outline: 2px solid var(--em);
            outline-offset: 3px;
            border-radius: 6px;
        }

        /* ─── Skip link ─── */
        .rm-skip-link {
            position: fixed;
            left: 12px;
            top: -60px;
            background: var(--em);
            color: #fff;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            z-index: 2000;
            transition: top .2s ease;
        }

        .rm-skip-link:focus {
            top: 12px;
        }

        /* ═══════════════════════════════════════════════════════════
           NAVBAR — global nav apple.com: hitam solid, tipis, full width
        ═══════════════════════════════════════════════════════════ */
        .navbar {
            background: var(--nav-bg) !important;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding-top: 0;
            padding-bottom: 0;
            height: 44px;
            border: none;
            border-bottom: 1px solid var(--nav-border);
            border-radius: 0;
            margin: 0;
            max-width: none;
            width: 100%;
            box-shadow: none;
            z-index: 1030;
            transition: background-color .25s var(--ease);
        }

        .navbar.rm-scrolled {
            background: var(--nav-bg-scrolled) !important;
        }

        .navbar>.container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            height: 44px;
            padding-left: var(--pad);
            padding-right: var(--pad);
            max-width: 1024px;
        }

        .navbar-brand {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 15px;
            color: var(--nav-text) !important;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: 0;
            white-space: nowrap;
            text-decoration: none;
            letter-spacing: 0;
        }

        .rm-logo-badge {
            position: relative;
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            border-radius: 6px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--nav-text);
            font-size: 17px;
            box-shadow: none;
            overflow: hidden;
        }

        .rm-logo-badge::after {
            content: none;
        }

        .navbar-nav {
            align-items: center;
        }

        .navbar-nav .nav-link {
            position: relative;
            color: var(--nav-text-soft) !important;
            font-weight: 400;
            font-size: 12px;
            padding: 8px 12px !important;
            border-radius: 0;
            transition: color .18s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--nav-text) !important;
            background: transparent;
        }

        .navbar-nav .nav-link.active {
            color: var(--nav-text) !important;
            background: transparent;
            font-weight: 600;
        }

        [data-theme="dark"] .navbar-nav .nav-link.active {
            color: var(--nav-text) !important;
        }

        .navbar-nav .nav-link i {
            display: none;
            /* apple.com global nav tidak memakai ikon di teks nav */
        }

        /* CTA nav — link biru bergaya apple.com, bukan tombol besar */
        .nav-cta {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: transparent;
            color: #2997FF !important;
            font-weight: 400;
            font-size: 12px;
            padding: 8px 4px;
            border-radius: 0;
            text-decoration: none;
            box-shadow: none;
            transition: opacity .2s var(--ease);
        }

        .nav-cta::after {
            content: '\203A';
            font-size: 13px;
            transform: translateY(-1px);
        }

        .nav-cta:hover {
            color: #2997FF !important;
            opacity: .7;
        }

        .rm-nav-actions {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }

        /* Theme toggle — ghost circle, tema gelap navbar */
        .rm-theme-toggle {
            position: relative;
            overflow: hidden;
            width: 30px;
            height: 30px;
            border-radius: 999px;
            border: none;
            background: transparent;
            color: var(--nav-text-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .rm-theme-toggle:hover {
            color: var(--nav-text);
            background: rgba(255, 255, 255, .08);
        }

        .rm-theme-toggle:active {
            transform: scale(.92);
        }

        .rm-theme-toggle #rmThemeIcon {
            display: inline-block;
            transition: transform .35s cubic-bezier(.34, 1.56, .64, 1);
        }

        .rm-theme-toggle.rm-spin #rmThemeIcon {
            transform: rotate(180deg) scale(1.1);
        }

        /* Hamburger — ghost circle */
        .rm-hamburger {
            width: 30px;
            height: 30px;
            padding: 0;
            border-radius: 999px;
            border: none;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .rm-hamburger:hover {
            background: rgba(255, 255, 255, .08);
        }

        .rm-hamburger-box {
            width: 16px;
            height: 12px;
            position: relative;
            display: inline-block;
        }

        .rm-hamburger-inner,
        .rm-hamburger-inner::before,
        .rm-hamburger-inner::after {
            position: absolute;
            left: 0;
            width: 16px;
            height: 1.5px;
            border-radius: 2px;
            background: var(--nav-text);
            transition: transform .28s ease, opacity .2s ease, top .28s ease, background-color .2s ease;
        }

        .rm-hamburger-inner {
            top: 5px;
        }

        .rm-hamburger-inner::before {
            content: '';
            top: -5px;
        }

        .rm-hamburger-inner::after {
            content: '';
            top: 5px;
        }

        .rm-hamburger[aria-expanded="true"] .rm-hamburger-inner {
            background: transparent;
        }

        .rm-hamburger[aria-expanded="true"] .rm-hamburger-inner::before {
            top: 0;
            transform: rotate(45deg);
            background: var(--nav-text);
        }

        .rm-hamburger[aria-expanded="true"] .rm-hamburger-inner::after {
            top: 0;
            transform: rotate(-45deg);
            background: var(--nav-text);
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                margin-top: 0;
            }

            .navbar-collapse.show,
            .navbar-collapse.collapsing {
                background: var(--nav-bg-scrolled);
                border: none;
                border-radius: 0;
                box-shadow: var(--sh-md);
                padding: 6px 4px;
            }

            .navbar-nav {
                align-items: stretch;
            }

            .navbar-nav .nav-item+.nav-item {
                margin-top: 1px;
                border-top: 1px solid var(--nav-border);
            }

            .navbar-nav .nav-link {
                padding: 13px 14px !important;
                font-size: 15px;
                min-height: 44px;
                display: flex;
                align-items: center;
                border-radius: 0;
            }
        }

        @media (max-width: 767.98px) {
            .navbar {
                padding-left: var(--safe-l);
                padding-right: var(--safe-r);
            }
        }

        /* ═══════════════════════════════════════════════════════════
           CAR CARDS — legacy global styles, gaya kartu produk apple.com
        ═══════════════════════════════════════════════════════════ */
        .car-card {
            background: var(--surface);
            border: none;
            border-radius: var(--r-xl);
            overflow: hidden;
            color: var(--navy);
            transition: transform .3s var(--ease), box-shadow .3s var(--ease);
        }

        .car-card:hover {
            transform: translateY(-2px);
            border-color: transparent;
            box-shadow: var(--sh-md);
        }

        .car-card img {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }

        @media (hover: none) {
            .car-card:hover {
                transform: none;
            }
        }

        /* ═══════════════════════════════════════════════════════════
           SKELETON
        ═══════════════════════════════════════════════════════════ */
        .rm-skeleton {
            position: relative;
            overflow: hidden;
            background: var(--border);
            border-radius: 8px;
            color: transparent !important;
            pointer-events: none;
        }

        .rm-skeleton::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .5), transparent);
            animation: rmShimmer 1.4s infinite;
        }

        [data-theme="dark"] .rm-skeleton::after {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .06), transparent);
        }

        @keyframes rmShimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        /* ═══════════════════════════════════════════════════════════
           RIPPLE
        ═══════════════════════════════════════════════════════════ */
        .rm-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .5);
            transform: scale(0);
            animation: rmRipple .55s ease-out forwards;
            pointer-events: none;
        }

        @keyframes rmRipple {
            to {
                transform: scale(2.8);
                opacity: 0;
            }
        }

        /* ═══════════════════════════════════════════════════════════
           BACK TO TOP — pill hitam bergaya apple.com
        ═══════════════════════════════════════════════════════════ */
        .rm-top-btn {
            --rm-progress: 0;
            position: fixed;
            bottom: calc(22px + var(--safe-b));
            right: calc(22px + var(--safe-r));
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1D1D1F;
            padding: 0;
            border: none;
            color: #fff;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--sh-md);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity .25s ease, visibility .25s ease, transform .25s ease, box-shadow .25s ease;
            z-index: 999;
        }

        .rm-top-btn.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .rm-top-btn:hover {
            transform: translateY(-3px);
        }

        .rm-top-btn:active {
            transform: translateY(-1px) scale(.94);
        }

        /* ═══════════════════════════════════════════════════════════
           FOOTER — abu-abu terang khas apple.com, hairline, teks kecil
        ═══════════════════════════════════════════════════════════ */
        footer.rm-footer {
            background: var(--surface);
            color: var(--muted);
            padding-top: var(--sp-lg);
            border-top: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 6px;
            min-width: 220px;
            box-shadow: var(--sh-md);
            animation: dropdownFade .2s ease;
        }

        .dropdown-item {
            border-radius: var(--r-sm);
            padding: 9px 14px;
            font-weight: 400;
            font-size: 13px;
            color: var(--navy);
            transition: .18s;
        }

        .dropdown-item:hover {
            background: var(--surface);
            color: var(--em);
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .rm-footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(4, 1fr);
            gap: var(--sp-lg) var(--sp-md);
        }

        .rm-footer-grid>div {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .rm-footer .rm-footer-brand {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 15px;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .rm-footer .rm-footer-brand .rm-logo-badge {
            color: var(--navy);
        }

        .rm-footer p {
            font-size: 12px;
            max-width: 300px;
            line-height: 1.6;
            color: var(--muted);
        }

        .rm-footer h6 {
            font-family: var(--font-display);
            color: var(--navy);
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0;
            margin-bottom: 14px;
        }

        .rm-footer a {
            color: var(--muted);
            text-decoration: none;
            font-size: 12px;
            transition: color .18s ease;
            display: inline-block;
            width: fit-content;
        }

        .rm-footer a:hover {
            color: var(--navy);
            text-decoration: underline;
        }

        .rm-footer .rm-social {
            position: relative;
            overflow: hidden;
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: transparent;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 13px;
            transition: all .18s ease;
        }

        .rm-footer .rm-social:hover {
            color: var(--navy);
            background: var(--bg);
            border-color: var(--border-2);
            transform: none;
        }

        .rm-footer-newsletter {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            width: 100%;
        }

        .rm-footer-newsletter input {
            flex: 1;
            padding: 9px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--navy);
            font-size: 12.5px;
            outline: none;
            transition: border-color .18s ease;
            min-width: 0;
        }

        .rm-footer-newsletter input::placeholder {
            color: var(--muted);
        }

        .rm-footer-newsletter input:focus {
            border-color: var(--em);
        }

        .rm-footer-newsletter button {
            padding: 9px 16px;
            background: var(--navy);
            color: var(--bg);
            border: none;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .18s ease;
            white-space: nowrap;
        }

        .rm-footer-newsletter button:hover {
            opacity: .8;
        }

        .rm-footer-bottom {
            border-top: 1px solid var(--border);
            margin-top: 48px;
            padding: 16px var(--pad);
            padding-bottom: calc(16px + var(--safe-b));
            font-size: 11.5px;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .rm-footer-badges {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .rm-footer-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 400;
            color: var(--muted);
            background: transparent;
            border: none;
            padding: 0;
            border-radius: 0;
        }

        .rm-footer-badge:not(:last-child)::after {
            content: '';
        }

        .rm-footer-badge i {
            color: var(--muted);
            font-size: 11px;
        }

        @media (max-width: 991.98px) {
            .rm-footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 575.98px) {
            .rm-footer-grid {
                grid-template-columns: 1fr;
            }

            .rm-footer-bottom {
                justify-content: flex-start;
            }
        }

        /* ═══════════════════════════════════════════════════════════
           SCROLLBAR
        ═══════════════════════════════════════════════════════════ */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-2);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--muted);
        }

        /* ═══════════════════════════════════════════════════════════
           REDUCED MOTION
        ═══════════════════════════════════════════════════════════ */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }

            .rm-skeleton::after {
                animation: none;
            }

            .rm-ripple {
                display: none;
            }
        }

    </style>
    @stack('styles')
</head>

<body>
    <a href="#main-content" class="rm-skip-link">Lewati ke konten utama</a>

    <!-- ── NAVBAR ── -->
    <nav class="navbar navbar-expand-lg" id="rmNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.home') }}">
                <span class="rm-logo-badge"><i class="bi bi-car-front-fill"></i></span>
                DriveX
            </a>

            <div class="collapse navbar-collapse flex-lg-grow-1 justify-content-lg-center" id="navMain">
                <ul class="navbar-nav mx-lg-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}"
                            href="{{ route('public.home') }}">
                            <i class="bi bi-house-door"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.cars.*') ? 'active' : '' }}"
                            href="{{ route('public.cars.index') }}">
                            <i class="bi bi-grid-3x3-gap"></i>Armada
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('terms') || request()->routeIs('privacy') || request()->routeIs('faq') ? 'active' : '' }}"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-file-earmark-text"></i>
                            Informasi
                        </a>

                        <ul class="dropdown-menu shadow border-0 rounded-4">

                            <li>
                                <a class="dropdown-item" href="{{ route('terms') }}">
                                    <i class="bi bi-file-earmark-text me-2" style="color:var(--em);"></i>
                                    Syarat & Ketentuan
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('privacy') }}">
                                    <i class="bi bi-shield-lock me-2" style="color:var(--em);"></i>
                                    Kebijakan Privasi
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('faq') }}">
                                    <i class="bi bi-question-circle me-2" style="color:var(--em);"></i>
                                    FAQ
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}"
                            href="{{ route('public.about') }}">
                            <i class="bi bi-info-circle"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}"
                            href="{{ route('public.contact') }}">
                            <i class="bi bi-telephone"></i>Hubungi Kami
                        </a>
                    </li>
                </ul>
            </div>

            <div class="rm-nav-actions">
                <a href="{{ route('public.cars.index') }}" class="nav-cta d-none d-lg-inline-flex">
                    Sewa Sekarang
                </a>
                <button class="rm-theme-toggle" id="rmThemeToggle" aria-label="Ganti mode gelap/terang">
                    <i class="bi bi-moon-stars-fill" id="rmThemeIcon"></i>
                </button>
                <button class="navbar-toggler rm-hamburger" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false"
                    aria-label="Buka menu navigasi">
                    <span class="rm-hamburger-box"><span class="rm-hamburger-inner"></span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- ── CONTENT ── -->
    <main class="py-4" id="main-content">
        @yield('content')
    </main>

    <!-- ── FOOTER ── -->
    <footer class="rm-footer">
        <div class="container" style="position:relative;z-index:1;">
            <div class="rm-footer-grid">
                <!-- Brand -->
                <div>
                    <div class="rm-footer-brand">
                        <span class="rm-logo-badge"><i class="bi bi-car-front-fill"></i></span>
                        DriveX
                    </div>
                    <p class="mb-4">Sewa kendaraan premium dengan armada terawat, proses cepat, dan layanan 24 jam —
                        kapan pun dan di mana pun Anda butuhkan.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="rm-social" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="rm-social" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="rm-social" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="rm-social" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    </div>
                    <div class="rm-footer-newsletter">
                        <input type="email" placeholder="Email Anda..." aria-label="Newsletter email">
                        <button type="button"><i class="bi bi-send-fill"></i></button>
                    </div>
                </div>
                <!-- Links -->
                <div>
                    <h6>Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="{{ route('public.home') }}">Beranda</a></li>
                        <li><a href="{{ route('public.cars.index') }}">Armada</a></li>
                        <li><a href="{{ route('public.about') }}">Tentang Kami</a></li>
                    </ul>
                </div>

                <!-- Informasi -->
                <div>
                    <h6>Informasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li>
                            <a href="{{ route('terms') }}">
                                Syarat & Ketentuan
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('privacy') }}">
                                Kebijakan Privasi
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('faq') }}">
                                FAQ
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('public.contact') }}">
                                Hubungi Kami
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Layanan -->
                <div>
                    <h6>Layanan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#">Sewa Harian</a></li>
                        <li><a href="#">Sewa Bulanan</a></li>
                        <li><a href="#">Antar Jemput</a></li>
                        <li><a href="#">Driver Profesional</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h6>Kontak</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2" style="color:var(--muted);font-size:12px;">
                        <li>+62 812-3456-7890</li>
                        <li>info@drivex.id</li>
                        <li>Jakarta, Indonesia</li>
                        <li>24/7 Customer Service</li>
                    </ul>
                </div>
            </div>

            <div class="rm-footer-bottom">
                <span>&copy; {{ date('Y') }} DriveX. Seluruh hak dilindungi. <a href="{{ route('admin.dashboard') }}" style="color:var(--muted); text-decoration:none; margin-left:6px;" aria-label="Admin Portal">Admin</a></span>
                <div class="rm-footer-badges">
                    <span class="rm-footer-badge">Full Asuransi</span>
                    <span class="rm-footer-badge">Terpercaya</span>
                    <span class="rm-footer-badge">Pembayaran Aman</span>
                </div>
            </div>
        </div>
    </footer>

    <button id="rmTopBtn" class="rm-top-btn" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        var rmReduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* ── Navbar scroll ── */
        (function () {
            var nav = document.getElementById('rmNavbar');
            var topBtn = document.getElementById('rmTopBtn');
            function onScroll() {
                nav.classList.toggle('rm-scrolled', window.scrollY > 40);
                topBtn.classList.toggle('show', window.scrollY > 400);
                var docH = document.documentElement.scrollHeight - window.innerHeight;
                topBtn.style.setProperty('--rm-progress', docH > 0 ? (window.scrollY / docH * 100).toFixed(1) : '0');
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();

        /* ── Back to top ── */
        (function () {
            var btn = document.getElementById('rmTopBtn');
            if (btn) btn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        })();

        /* ── Theme toggle ── */
        (function () {
            var toggle = document.getElementById('rmThemeToggle');
            var icon = document.getElementById('rmThemeIcon');
            var meta = document.getElementById('rmMetaThemeColor');
            function applyTheme(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem('rm-theme', theme);
                if (icon) {
                    icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
                }
                if (meta) meta.content = theme === 'dark' ? '#000000' : '#FFFFFF';
            }
            applyTheme(document.documentElement.getAttribute('data-theme') || 'light');
            if (toggle) {
                toggle.addEventListener('click', function () {
                    var cur = document.documentElement.getAttribute('data-theme');
                    toggle.classList.add('rm-spin');
                    setTimeout(function () { toggle.classList.remove('rm-spin'); }, 400);
                    applyTheme(cur === 'dark' ? 'light' : 'dark');
                });
            }
        })();

        /* ── Ripple effect ── */
        document.querySelectorAll('.nav-cta, .rm-btn-em, .rm-btn-primary').forEach(function (btn) {
            btn.style.position = 'relative';
            btn.style.overflow = 'hidden';
            btn.addEventListener('click', function (e) {
                var r = document.createElement('span');
                r.className = 'rm-ripple';
                var rect = btn.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height);
                r.style.cssText = 'width:' + size + 'px;height:' + size + 'px;left:' + (e.clientX - rect.left - size / 2) + 'px;top:' + (e.clientY - rect.top - size / 2) + 'px;';
                btn.appendChild(r);
                setTimeout(function () { r.remove(); }, 600);
            });
        });

        /* ── Flash message toast (session success/error) ── */
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Periksa kembali form Anda',
                html: `@foreach($errors->all() as $error){{ $error }}<br>@endforeach`,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        @endif
    </script>

    @stack('scripts')
</body>