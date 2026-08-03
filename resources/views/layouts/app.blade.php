<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Rental Mobil Premium — Sewa kendaraan mewah, nyaman, dan terpercaya dengan proses cepat dan harga transparan.">
    <meta name="theme-color" content="#F8FAFC" id="rmMetaThemeColor">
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
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════════════════
           DESIGN TOKENS — Premium Emerald Palette
        ═══════════════════════════════════════════════════════════ */
        :root {
            /* Brand */
            --em:        #0F766E;
            --em-2:      #14B8A6;
            --em-3:      #CCFBF1;
            --em-glow:   rgba(15, 118, 110, .22);
            --em-deep:   #0C5F59;
            --accent:    #F59E0B;
            --accent-deep:#D97706;
            --accent-glow:rgba(245, 158, 11, .22);

            /* Neutrals */
            --navy:      #0F172A;
            --navy-soft: #334155;
            --muted:     #64748B;
            --bg:        #F8FAFC;
            --surface:   #FFFFFF;
            --border:    #E2E8F0;
            --border-2:  #CBD5E1;

            /* Semantic */
            --success:   #22C55E;
            --danger:    #EF4444;
            --warning:   #F59E0B;

            /* Typography */
            --font-display: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            --font-body:    'Inter', 'Segoe UI', sans-serif;

            /* Radii */
            --r-sm:  10px;
            --r-md:  16px;
            --r-lg:  20px;
            --r-xl:  28px;

            /* Shadows */
            --sh-xs: 0 1px 3px rgba(15,23,42,.06);
            --sh-sm: 0 4px 14px rgba(15,23,42,.07);
            --sh-md: 0 12px 32px rgba(15,23,42,.09);
            --sh-lg: 0 24px 64px rgba(15,23,42,.12);
            --sh-em: 0 12px 32px rgba(15,118,110,.25);

            /* Spacing */
            --sp-sm: clamp(.75rem, .65rem + .5vw, 1rem);
            --sp-md: clamp(1.25rem, 1rem + 1vw, 2rem);
            --sp-lg: clamp(2rem, 1.5rem + 2vw, 3.5rem);
            --pad:   clamp(14px, 3vw, 24px);
            --safe-b: env(safe-area-inset-bottom, 0px);
            --safe-r: env(safe-area-inset-right, 0px);
            --safe-l: env(safe-area-inset-left, 0px);

            /* Easing */
            --ease: cubic-bezier(.16,1,.3,1);

            /* Legacy aliases (other pages still use these) */
            --rm-navy:       var(--navy);
            --rm-navy-soft:  var(--muted);
            --rm-amber:      var(--accent);
            --rm-amber-deep: var(--accent-deep);
            --rm-amber-glow: var(--accent-glow);
            --rm-bg:         var(--bg);
            --rm-surface:    var(--surface);
            --rm-border:     var(--border);
            --rm-text:       var(--navy);
            --rm-text-soft:  var(--muted);
            --rm-success:    var(--success);
            --rm-danger:     var(--danger);
            --rm-radius-sm:  var(--r-md);
            --rm-radius-md:  var(--r-lg);
            --rm-shadow-soft:var(--sh-sm);
            --rm-primary:    var(--em);
            --rm-card:       var(--surface);
            --rm-border-c:   var(--border);
            --rm-text-soft2: var(--muted);
            --rm-badge-text: var(--em);
            --rm-space-sm:   var(--sp-sm);
            --rm-space-md:   var(--sp-md);
            --rm-space-lg:   var(--sp-lg);
            --rm-container-pad: var(--pad);
            --rm-safe-b:     var(--safe-b);
            --rm-safe-r:     var(--safe-r);
            --rm-safe-l:     var(--safe-l);
        }

        [data-theme="dark"] {
            --navy:      #E2E8F0;
            --navy-soft: #CBD5E1;
            --muted:     #94A3B8;
            --bg:        #0A1628;
            --surface:   #111C30;
            --border:    #1E2D45;
            --border-2:  #2A3F5C;
            --em-3:      rgba(15,118,110,.12);
            --sh-sm:     0 4px 14px rgba(0,0,0,.3);
            --sh-md:     0 12px 32px rgba(0,0,0,.4);
            --sh-lg:     0 24px 64px rgba(0,0,0,.5);

            /* Legacy aliases */
            --rm-navy:      var(--navy);
            --rm-navy-soft: var(--muted);
            --rm-bg:        var(--bg);
            --rm-surface:   var(--surface);
            --rm-border:    var(--border);
            --rm-text:      var(--navy);
            --rm-text-soft: var(--muted);
            --rm-card:      var(--surface);
            --rm-border-c:  var(--border);
            --rm-shadow-soft:var(--sh-sm);
        }

        /* ─── Base ─── */
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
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
            transition: background-color .25s ease, color .25s ease;
        }
        main { flex: 1; }
        * { font-family: var(--font-body); }

        /* ─── Focus ─── */
        a:focus-visible, button:focus-visible, [tabindex]:focus-visible {
            outline: 2px solid var(--em);
            outline-offset: 3px;
            border-radius: 6px;
        }

        /* ─── Skip link ─── */
        .rm-skip-link {
            position: fixed; left: 12px; top: -60px;
            background: var(--em); color: #fff;
            padding: 10px 18px; border-radius: 8px;
            font-weight: 600; font-size: 14px;
            text-decoration: none; z-index: 2000;
            transition: top .2s ease;
        }
        .rm-skip-link:focus { top: 12px; }

        /* ═══════════════════════════════════════════════════════════
           NAVBAR — Premium floating glass
        ═══════════════════════════════════════════════════════════ */
        .navbar {
            background: color-mix(in srgb, var(--surface) 90%, transparent) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding-top: 10px;
            padding-bottom: 10px;
            border: 1px solid var(--border);
            border-radius: var(--r-xl);
            margin: 14px auto 0;
            max-width: 1240px;
            width: calc(100% - 28px);
            box-shadow: var(--sh-sm);
            z-index: 1030;
            transition: padding .25s var(--ease), box-shadow .25s var(--ease), margin .25s var(--ease), border-radius .25s var(--ease);
        }

        .navbar.rm-scrolled {
            padding-top: 7px;
            padding-bottom: 7px;
            margin-top: 8px;
            box-shadow: var(--sh-md);
        }

        .navbar > .container {
            display: flex; align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-left: var(--pad);
            padding-right: var(--pad);
        }

        .navbar-brand {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: clamp(15px, 1.4vw + 9px, 19px);
            color: var(--navy) !important;
            display: flex; align-items: center;
            gap: 10px; margin-right: 0;
            white-space: nowrap; text-decoration: none;
        }

        .rm-logo-badge {
            position: relative;
            width: 36px; height: 36px;
            flex-shrink: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
            box-shadow: 0 6px 16px var(--em-glow);
            overflow: hidden;
        }

        .rm-logo-badge::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.3), transparent 60%);
            pointer-events: none;
        }

        .navbar-nav { align-items: center; }

        .navbar-nav .nav-link {
            position: relative;
            color: var(--muted) !important;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 14px !important;
            border-radius: 10px;
            transition: color .18s ease, background .18s ease;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 14px; right: 14px; bottom: 4px;
            height: 2px; border-radius: 2px;
            background: var(--em);
            transform: scaleX(0); transform-origin: left;
            transition: transform .22s var(--ease);
        }

        .navbar-nav .nav-link:hover { color: var(--navy) !important; background: var(--bg); }
        .navbar-nav .nav-link:hover::after { transform: scaleX(1); }

        .navbar-nav .nav-link.active {
            color: var(--em) !important;
            background: var(--em-3);
            font-weight: 700;
        }
        .navbar-nav .nav-link.active::after { transform: scaleX(1); }
        .navbar-nav .nav-link i { margin-right: 5px; }

        /* CTA nav button */
        .nav-cta {
            display: inline-flex; align-items: center; gap: 6px;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            color: #fff !important; font-weight: 700; font-size: 13.5px;
            padding: 9px 18px; border-radius: var(--r-sm);
            text-decoration: none;
            box-shadow: 0 6px 16px var(--em-glow);
            transition: transform .2s var(--ease), box-shadow .2s var(--ease);
        }
        .nav-cta:hover { color: #fff !important; transform: translateY(-2px); box-shadow: 0 10px 24px var(--em-glow); }

        .rm-nav-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

        /* Theme toggle */
        .rm-theme-toggle {
            position: relative; overflow: hidden;
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--muted);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; cursor: pointer;
            transition: all .2s ease;
        }
        .rm-theme-toggle:hover { color: var(--em); border-color: var(--em); }
        .rm-theme-toggle:active { transform: scale(.92); }
        .rm-theme-toggle #rmThemeIcon { display: inline-block; transition: transform .35s cubic-bezier(.34,1.56,.64,1); }
        .rm-theme-toggle.rm-spin #rmThemeIcon { transform: rotate(180deg) scale(1.1); }

        /* Hamburger */
        .rm-hamburger {
            width: 38px; height: 38px; padding: 0;
            border-radius: 10px; border: 1px solid var(--border);
            background: var(--bg);
            display: inline-flex; align-items: center; justify-content: center;
        }
        .rm-hamburger:hover { border-color: var(--em); }
        .rm-hamburger-box { width: 18px; height: 14px; position: relative; display: inline-block; }
        .rm-hamburger-inner,
        .rm-hamburger-inner::before,
        .rm-hamburger-inner::after {
            position: absolute; left: 0; width: 18px; height: 2px;
            border-radius: 2px; background: var(--navy);
            transition: transform .28s ease, opacity .2s ease, top .28s ease, background-color .2s ease;
        }
        .rm-hamburger-inner { top: 6px; }
        .rm-hamburger-inner::before { content: ''; top: -6px; }
        .rm-hamburger-inner::after  { content: ''; top: 6px; }
        .rm-hamburger[aria-expanded="true"] .rm-hamburger-inner { background: transparent; }
        .rm-hamburger[aria-expanded="true"] .rm-hamburger-inner::before { top: 0; transform: rotate(45deg); background: var(--em); }
        .rm-hamburger[aria-expanded="true"] .rm-hamburger-inner::after  { top: 0; transform: rotate(-45deg); background: var(--em); }

        @media (max-width: 991.98px) {
            .navbar-collapse { margin-top: 12px; }
            .navbar-collapse.show, .navbar-collapse.collapsing {
                background: var(--surface); border: 1px solid var(--border);
                border-radius: var(--r-md); box-shadow: var(--sh-sm); padding: 10px;
            }
            .navbar-nav { align-items: stretch; }
            .navbar-nav .nav-item + .nav-item { margin-top: 3px; }
            .navbar-nav .nav-link { padding: 13px 14px !important; font-size: 15px; min-height: 44px; display: flex; align-items: center; }
            .navbar-nav .nav-link::after { display: none; }
        }

        @media (max-width: 767.98px) {
            .navbar {
                border-radius: 0; margin: 0; width: 100%;
                border-left: none; border-right: none; border-top: none;
                padding-left: var(--safe-l); padding-right: var(--safe-r);
            }
        }

        /* ═══════════════════════════════════════════════════════════
           CAR CARDS — legacy global styles
        ═══════════════════════════════════════════════════════════ */
        .car-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            overflow: hidden; color: var(--navy);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }
        .car-card:hover {
            transform: translateY(-5px);
            border-color: rgba(15,118,110,.4);
            box-shadow: 0 20px 40px -18px rgba(15,118,110,.25);
        }
        .car-card img { height: 180px; object-fit: cover; width: 100%; }

        @media (hover: none) { .car-card:hover { transform: none; } }

        /* ═══════════════════════════════════════════════════════════
           SKELETON
        ═══════════════════════════════════════════════════════════ */
        .rm-skeleton {
            position: relative; overflow: hidden;
            background: var(--border); border-radius: 8px;
            color: transparent !important; pointer-events: none;
        }
        .rm-skeleton::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.5), transparent);
            animation: rmShimmer 1.4s infinite;
        }
        [data-theme="dark"] .rm-skeleton::after {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.06), transparent);
        }
        @keyframes rmShimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }

        /* ═══════════════════════════════════════════════════════════
           RIPPLE
        ═══════════════════════════════════════════════════════════ */
        .rm-ripple {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,.5);
            transform: scale(0);
            animation: rmRipple .55s ease-out forwards;
            pointer-events: none;
        }
        @keyframes rmRipple { to { transform: scale(2.8); opacity: 0; } }

        /* ═══════════════════════════════════════════════════════════
           BACK TO TOP
        ═══════════════════════════════════════════════════════════ */
        .rm-top-btn {
            --rm-progress: 0;
            position: fixed;
            bottom: calc(22px + var(--safe-b));
            right: calc(22px + var(--safe-r));
            width: 46px; height: 46px; border-radius: 50%;
            background:
                linear-gradient(var(--surface), var(--surface)) content-box,
                conic-gradient(var(--em) calc(var(--rm-progress) * 1%), var(--border) 0);
            padding: 3px; border: none;
            color: var(--em); font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 10px 24px -8px var(--em-glow);
            opacity: 0; visibility: hidden; transform: translateY(10px);
            transition: opacity .25s ease, visibility .25s ease, transform .25s ease, box-shadow .25s ease;
            z-index: 999;
        }
        .rm-top-btn.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .rm-top-btn:hover { transform: translateY(-3px); box-shadow: 0 14px 30px -8px var(--em-glow); }
        .rm-top-btn:active { transform: translateY(-1px) scale(.94); }

        /* ═══════════════════════════════════════════════════════════
           FOOTER — Premium dark emerald
        ═══════════════════════════════════════════════════════════ */
        footer.rm-footer {
            background: var(--navy-soft, #1E293B);
            color: #94A3B8;
            padding-top: var(--sp-lg);
            border-top: none;
            position: relative;
            overflow: hidden;
        }

        [data-theme="dark"] footer.rm-footer { background: #080F1E; }

        footer.rm-footer::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--em), var(--em-2), var(--accent));
        }
        .dropdown-menu{
    border:none;
    border-radius:18px;
    padding:10px;
    min-width:240px;
    box-shadow:0 15px 45px rgba(0,0,0,.12);
    animation:dropdownFade .25s ease;
}

.dropdown-item{
    border-radius:12px;
    padding:10px 14px;
    font-weight:500;
    transition:.2s;
}

.dropdown-item:hover{
    background:#F0FDF4;
    color:#0F766E;
    transform:translateX(5px);
}

@keyframes dropdownFade{
    from{
        opacity:0;
        transform:translateY(10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
        footer.rm-footer::after {
            content: '';
            position: absolute;
            top: -120px; right: -120px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(15,118,110,.12), transparent 70%);
            pointer-events: none;
        }

        .rm-footer-grid{
    display:grid;
    grid-template-columns:2fr repeat(4,1fr);
    gap:var(--sp-lg) var(--sp-md);
}

        .rm-footer-grid > div { display: flex; flex-direction: column; align-items: flex-start; }

        .rm-footer .rm-footer-brand {
            font-family: var(--font-display);
            font-weight: 800; font-size: 18px;
            color: #fff;
            display: flex; align-items: center; gap: 10px; margin-bottom: 12px;
        }

        .rm-footer p { font-size: 14px; max-width: 300px; line-height: 1.65; color: #94A3B8; }

        .rm-footer h6 {
            font-family: var(--font-display); color: #fff;
            font-weight: 700; font-size: 13px;
            letter-spacing: .05em; margin-bottom: 18px;
        }

        .rm-footer a {
            color: #94A3B8; text-decoration: none;
            font-size: 14px; transition: color .18s ease;
            display: inline-block; width: fit-content;
        }
        .rm-footer a:hover { color: var(--em-2); }

        .rm-footer .rm-social {
            position: relative; overflow: hidden;
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            display: inline-flex; align-items: center; justify-content: center;
            color: #94A3B8;
            transition: all .18s ease;
        }
        .rm-footer .rm-social:hover {
            color: #fff;
            background: var(--em);
            border-color: transparent;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px -8px var(--em-glow);
        }

        .rm-footer-newsletter {
            display: flex; gap: 8px; margin-top: 16px; width: 100%;
        }
        .rm-footer-newsletter input {
            flex: 1; padding: 10px 14px;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: var(--r-sm); color: #fff;
            font-size: 13.5px; outline: none;
            transition: border-color .18s ease;
            min-width: 0;
        }
        .rm-footer-newsletter input::placeholder { color: #64748B; }
        .rm-footer-newsletter input:focus { border-color: var(--em-2); }
        .rm-footer-newsletter button {
            padding: 10px 16px;
            background: var(--em); color: #fff;
            border: none; border-radius: var(--r-sm);
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: background .18s ease;
            white-space: nowrap;
        }
        .rm-footer-newsletter button:hover { background: var(--em-deep); }

        .rm-footer-bottom {
            border-top: 1px solid rgba(255,255,255,.07);
            margin-top: 48px;
            padding: 18px var(--pad);
            padding-bottom: calc(18px + var(--safe-b));
            font-size: 13px; color: #475569;
            display: flex; align-items: center;
            justify-content: space-between; flex-wrap: wrap; gap: 8px;
        }

        .rm-footer-badges { display: flex; gap: 8px; flex-wrap: wrap; }
        .rm-footer-badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 600; color: #64748B;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.08);
            padding: 4px 10px; border-radius: 999px;
        }
        .rm-footer-badge i { color: var(--em-2); }

        @media (max-width: 991.98px) {
            .rm-footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 575.98px) {
            .rm-footer-grid { grid-template-columns: 1fr; }
            .rm-footer-bottom { justify-content: flex-start; }
        }

        /* ═══════════════════════════════════════════════════════════
           SCROLLBAR
        ═══════════════════════════════════════════════════════════ */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-2); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--em-2); }

        /* ═══════════════════════════════════════════════════════════
           REDUCED MOTION
        ═══════════════════════════════════════════════════════════ */
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
            .rm-skeleton::after { animation: none; }
            .rm-ripple { display: none; }
        }

        @stack('styles')
    </style>
</head>

<body>
    <a href="#main-content" class="rm-skip-link">Lewati ke konten utama</a>

    <!-- ── NAVBAR ── -->
    <nav class="navbar navbar-expand-lg sticky-top" id="rmNavbar">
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
       href="#"
       role="button"
       data-bs-toggle="dropdown"
       aria-expanded="false">
        <i class="bi bi-file-earmark-text"></i>
        Informasi
    </a>

    <ul class="dropdown-menu shadow border-0 rounded-4">

        <li>
            <a class="dropdown-item" href="{{ route('terms') }}">
                <i class="bi bi-file-earmark-text me-2 text-success"></i>
                Syarat & Ketentuan
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="{{ route('privacy') }}">
                <i class="bi bi-shield-lock me-2 text-primary"></i>
                Kebijakan Privasi
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="{{ route('faq') }}">
                <i class="bi bi-question-circle me-2 text-warning"></i>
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
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i>Admin
                        </a>
                    </li>
                </ul>
            </div>

            <div class="rm-nav-actions">
                <a href="{{ route('public.cars.index') }}" class="nav-cta d-none d-lg-inline-flex">
                    <i class="bi bi-calendar-check"></i> Sewa Sekarang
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
                    <p class="mb-4">Sewa kendaraan premium dengan armada terawat, proses cepat, dan layanan 24 jam — kapan pun dan di mana pun Anda butuhkan.</p>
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
        <li><a href="{{ route('admin.dashboard') }}">Portal Admin</a></li>
    </ul>
</div>

<!-- Informasi -->
<div>
    <h6>Informasi</h6>
    <ul class="list-unstyled d-flex flex-column gap-2">
        <li>
            <a href="{{ route('terms') }}">
                <i class="bi bi-file-earmark-text me-2"></i>
                Syarat & Ketentuan
            </a>
        </li>

        <li>
            <a href="{{ route('privacy') }}">
                <i class="bi bi-shield-lock me-2"></i>
                Kebijakan Privasi
            </a>
        </li>

        <li>
            <a href="{{ route('faq') }}">
                <i class="bi bi-question-circle me-2"></i>
                FAQ
            </a>
        </li>

        <li>
            <a href="{{ route('public.contact') }}">
                <i class="bi bi-headset me-2"></i>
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
    <ul class="list-unstyled d-flex flex-column gap-2" style="color:#94A3B8;font-size:14px;">
        <li><i class="bi bi-telephone me-2"></i>+62 812-3456-7890</li>
        <li><i class="bi bi-envelope me-2"></i>info@drivex.id</li>
        <li><i class="bi bi-geo-alt me-2"></i>Jakarta, Indonesia</li>
        <li><i class="bi bi-clock me-2"></i>24/7 Customer Service</li>
    </ul>
</div>
            </div>

            <div class="rm-footer-bottom">
                <span>&copy; {{ date('Y') }} DriveX. Seluruh hak dilindungi.</span>
                <div class="rm-footer-badges">
                    <span class="rm-footer-badge"><i class="bi bi-shield-check"></i>Full Asuransi</span>
                    <span class="rm-footer-badge"><i class="bi bi-award"></i>Terpercaya</span>
                    <span class="rm-footer-badge"><i class="bi bi-lock"></i>Pembayaran Aman</span>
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
                if (meta) meta.content = theme === 'dark' ? '#0A1628' : '#F8FAFC';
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
</html>