<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <meta name="description" content="Admin Dashboard - Rental Mobil Premium">
    <title>@yield('title', 'Dashboard') — Admin Rental Mobil</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════
           DESIGN TOKENS
        ═══════════════════════════════════════════════ */
        :root {
            /* Brand */
            --orange:        #0F766E;
            --orange-deep:   #115E59;
            --orange-light:  rgba(15,118,110,.12);
            --orange-glow:   rgba(15,118,110,.35);
            --navy:          #0F172A;
            --navy-2:        #134E4A;
            --navy-soft:     #475569;
            --navy-muted:    #64748B;

            /* Surface */
            --bg:            #F8FAFC;
            --surface:       #FFFFFF;
            --surface-2:     #F1F5F9;
            --border:        #E2E8F0;
            --border-soft:   rgba(226,232,240,.6);

            /* Semantic */
            --success:       #10B981;
            --success-light: rgba(16,185,129,.12);
            --danger:        #EF4444;
            --danger-light:  rgba(239,68,68,.12);
            --info:          #3B82F6;
            --info-light:    rgba(59,130,246,.12);
            --warning:       #F59E0B;
            --warning-light: rgba(245,158,11,.12);

            /* Typography */
            --font-display:  'Sora', 'Plus Jakarta Sans', sans-serif;
            --font-body:     'Plus Jakarta Sans', 'Segoe UI', sans-serif;

            /* Layout */
            --sidebar-w:     260px;
            --topbar-h:      64px;
            --radius-xl:     20px;
            --radius-lg:     16px;
            --radius-md:     12px;
            --radius-sm:     8px;

            /* Shadows */
            --shadow-xs:  0 1px 3px rgba(15,27,54,.06);
            --shadow-sm:  0 4px 12px rgba(15,27,54,.08);
            --shadow-md:  0 8px 24px rgba(15,27,54,.12);
            --shadow-lg:  0 20px 48px rgba(15,27,54,.16);
            --shadow-xl:  0 32px 72px rgba(15,27,54,.22);
            --shadow-orange: 0 8px 24px -4px rgba(15,118,110,.4);
            --shadow-navy:   0 8px 24px -4px rgba(15,27,54,.4);

            /* Transitions */
            --ease:    cubic-bezier(.4,0,.2,1);
            --ease-out: cubic-bezier(0,0,.2,1);
            --t-fast:  150ms;
            --t-mid:   250ms;
            --t-slow:  400ms;
        }

        /* Dark Mode Tokens */
        [data-theme="dark"] {
            --bg:         #0B1120;
            --surface:    #111827;
            --surface-2:  #1F2937;
            --border:     #2D3748;
            --border-soft: rgba(45,55,72,.6);
            --navy:        #E2E8F0;
            --navy-soft:   #9BA8C4;
            --navy-muted:  #94A3B8;
        }

        /* --navy doubles as the sidebar's fixed brand color (see .sidebar background
           below) — pin it back to the dark value inside the sidebar so the above
           dark-mode override only affects page text, never the sidebar itself. */
        .sidebar { --navy: #0F172A; }

        /* Bootstrap tables/DataTables carry their own color variables that our
           data-theme attribute doesn't touch by default, so tables stayed white
           in dark mode. Neutralize them here. */
        [data-theme="dark"] .table,
        [data-theme="dark"] .dataTables_wrapper {
            --bs-table-bg:            transparent;
            --bs-table-striped-bg:    rgba(255,255,255,.03);
            --bs-table-striped-color: inherit;
            --bs-table-hover-bg:      rgba(255,255,255,.05);
            --bs-table-hover-color:   inherit;
            --bs-border-color:       var(--border);
            color: var(--navy);
        }

        [data-theme="dark"] .breadcrumb-pill {
            background: rgba(20,184,166,.18);
            color: #5EEAD4;
        }

        [data-theme="dark"] .status-menunggu      { background: rgba(148,163,184,.16); color: #CBD5E1; }
        [data-theme="dark"] .status-diproses       { background: rgba(59,130,246,.18); color: #93C5FD; }
        [data-theme="dark"] .status-sedang_disewa,
        [data-theme="dark"] .badge-disewa          { background: rgba(15,118,110,.22); color: #5EEAD4; }
        [data-theme="dark"] .status-selesai,
        [data-theme="dark"] .badge-tersedia        { background: rgba(16,185,129,.18); color: #6EE7B7; }
        [data-theme="dark"] .status-dibatalkan,
        [data-theme="dark"] .badge-maintenance     { background: rgba(239,68,68,.18); color: #FCA5A5; }

        [data-theme="dark"] .dataTables_wrapper .dataTables_filter input,
        [data-theme="dark"] .dataTables_wrapper .dataTables_length select,
        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-color: #3E4C63;
        }
        [data-theme="dark"] .dataTables_wrapper .dataTables_filter input::placeholder {
            color: var(--navy-muted);
        }
        [data-theme="dark"] .dataTables_wrapper .dataTables_filter input:focus,
        [data-theme="dark"] .dataTables_wrapper .dataTables_length select:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px var(--orange-light);
        }
        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            color: #5EEAD4 !important;
        }
        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            color: var(--navy-muted) !important;
            opacity: .6;
        }
        .dataTables_wrapper .dataTables_info {
            color: var(--navy-muted);
            font-size: 13px;
        }

        /* ═══════════════════════════════════════════════
           BOOTSTRAP PAGINATION (Laravel ->links(), separate
           from the DataTables pagination styled above)
        ═══════════════════════════════════════════════ */
        .pagination { gap: 4px; }

        .pagination .page-link {
            border: 1px solid var(--border);
            border-radius: var(--radius-sm) !important;
            margin-left: 0;
            padding: 5px 11px;
            font-size: 13px;
            color: var(--navy);
            background: var(--surface);
            transition: all var(--t-fast) var(--ease);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            border-color: var(--orange-deep);
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: var(--navy-muted);
            background: var(--surface-2);
        }

        .pagination .page-link:hover:not(.disabled) {
            background: var(--orange-light);
            border-color: var(--orange);
            color: var(--orange-deep);
        }

        [data-theme="dark"] .pagination .page-link {
            border-color: #3E4C63;
        }
        [data-theme="dark"] .pagination .page-item.disabled .page-link {
            opacity: .6;
        }
        [data-theme="dark"] .pagination .page-link:hover:not(.disabled) {
            color: #5EEAD4 !important;
        }

        /* ═══════════════════════════════════════════════
           BASE
        ═══════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--navy);
            overflow-x: hidden;
            transition: background var(--t-mid) var(--ease), color var(--t-mid) var(--ease);
        }

        [data-theme="dark"] body { color: #E2E8F0; }

        a { text-decoration: none; }
        img { display: block; }

        /* ═══════════════════════════════════════════════
           LAYOUT SHELL
        ═══════════════════════════════════════════════ */
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: linear-gradient(160deg, var(--navy) 0%, var(--navy-2) 100%);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1040;
            transition: transform var(--t-mid) var(--ease), box-shadow var(--t-mid) var(--ease);
            display: flex;
            flex-direction: column;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.1) transparent;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

        /* Brand */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 20px 20px;
            color: #fff;
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 17px;
            letter-spacing: -.02em;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
            box-shadow: var(--shadow-orange);
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }

        .brand-logo::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.25) 0%, transparent 60%);
        }

        .brand-text span {
            display: block;
            font-size: 10px;
            font-weight: 500;
            color: rgba(255,255,255,.5);
            letter-spacing: .05em;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* Nav Section */
        .sidebar-section {
            padding: 20px 12px 8px;
            flex: 1;
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(255,255,255,.35);
            padding: 0 8px;
            margin-bottom: 8px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-md);
            color: rgba(255,255,255,.6);
            font-size: 13.5px;
            font-weight: 500;
            transition: all var(--t-fast) var(--ease);
            position: relative;
            overflow: hidden;
        }

        .sidebar-nav .nav-link .nav-icon {
            width: 34px;
            height: 34px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            background: rgba(255,255,255,.06);
            transition: all var(--t-fast) var(--ease);
        }

        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
        }

        .sidebar-nav .nav-link:hover .nav-icon {
            background: rgba(255,255,255,.12);
        }

        .sidebar-nav .nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(15,118,110,.25) 0%, rgba(15,118,110,.12) 100%);
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active .nav-icon {
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            box-shadow: 0 4px 12px rgba(15,118,110,.4);
            color: #fff;
        }

        .sidebar-nav .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 3px;
            background: var(--orange);
            border-radius: 0 4px 4px 0;
        }

        /* Badge in nav */
        .nav-badge {
            margin-left: auto;
            background: var(--orange);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1.4;
        }

        /* Bottom section */
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.08);
            margin-top: auto;
        }

        .sidebar-footer .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-md);
            color: rgba(255,255,255,.5);
            font-size: 13px;
            font-weight: 500;
            transition: all var(--t-fast) var(--ease);
        }

        .sidebar-footer .nav-link:hover {
            color: rgba(255,255,255,.85);
            background: rgba(255,255,255,.07);
        }

        /* Separator line */
        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,.08);
            margin: 10px 0;
        }

        /* Mobile off-canvas */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                transform: translateX(-100%);
                box-shadow: var(--shadow-xl);
            }
            .sidebar.is-open {
                transform: translateX(0);
            }
        }

        /* Backdrop */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(11,17,32,.55);
            backdrop-filter: blur(4px);
            z-index: 1035;
            transition: opacity var(--t-mid) var(--ease);
        }
        .sidebar-backdrop.is-open { display: block; }

        /* ═══════════════════════════════════════════════
           MAIN CONTENT
        ═══════════════════════════════════════════════ */
        .admin-main {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* ═══════════════════════════════════════════════
           TOPBAR
        ═══════════════════════════════════════════════ */
        .topbar {
            height: var(--topbar-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: var(--shadow-xs);
            backdrop-filter: blur(12px);
            transition: background var(--t-mid) var(--ease), border-color var(--t-mid) var(--ease);
        }

        .topbar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--surface-2);
            color: var(--navy);
            font-size: 18px;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            flex-shrink: 0;
        }

        .topbar-toggle:hover {
            background: var(--orange-light);
            border-color: var(--orange);
            color: var(--orange);
        }

        @media (max-width: 991.98px) {
            .topbar-toggle { display: flex; }
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            flex: 1;
        }

        .topbar-page-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            color: var(--navy);
            margin: 0;
        }

        [data-theme="dark"] .topbar-page-title { color: #E2E8F0; }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .topbar-btn {
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--surface-2);
            color: var(--navy-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            position: relative;
        }

        .topbar-btn:hover {
            background: var(--orange-light);
            border-color: var(--orange);
            color: var(--orange);
        }

        [data-theme="dark"] .topbar-btn {
            color: #9BA8C4;
            background: #1F2937;
            border-color: #2D3748;
        }

        .topbar-btn .notif-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 7px;
            height: 7px;
            background: var(--orange);
            border-radius: 50%;
            border: 2px solid var(--surface);
        }

        .topbar-avatar {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(15,118,110,.3);
        }

        /* ═══════════════════════════════════════════════
           PAGE CONTENT
        ═══════════════════════════════════════════════ */
        .page-content {
            flex: 1;
            padding: 28px 28px 40px;
        }

        @media (max-width: 768px) {
            .page-content { padding: 20px 16px 32px; }
        }

        /* ═══════════════════════════════════════════════
           CARDS — Global
        ═══════════════════════════════════════════════ */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            transition: all var(--t-mid) var(--ease);
        }

        [data-theme="dark"] .card {
            background: var(--surface);
            border-color: var(--border);
        }

        /* ═══════════════════════════════════════════════
           GLOBAL STAT BADGES
        ═══════════════════════════════════════════════ */
        .status-pill {
            font-weight: 600;
            font-size: .72rem;
            padding: .3rem .75rem;
            border-radius: 999px;
            display: inline-block;
        }
        .status-menunggu     { background: #F1F5F9; color: #64748B; }
        .status-diproses     { background: #EFF6FF; color: #2563EB; }
        .status-sedang_disewa{ background: var(--orange-light); color: var(--orange-deep); }
        .status-selesai      { background: rgba(16,185,129,.12); color: #059669; }
        .status-dibatalkan   { background: var(--danger-light); color: var(--danger); }

        /* ═══════════════════════════════════════════════
           DATATABLES OVERRIDES
        ═══════════════════════════════════════════════ */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 6px 10px;
            font-size: 13px;
            color: var(--navy);
            background: var(--surface);
            outline: none;
            transition: border-color var(--t-fast) var(--ease);
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px var(--orange-light);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: var(--radius-sm) !important;
            border: 1px solid var(--border) !important;
            margin-left: 3px;
            padding: 5px 11px !important;
            font-size: 13px;
            color: var(--navy) !important;
            background: var(--surface) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, var(--orange), var(--orange-deep)) !important;
            border-color: var(--orange-deep) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            background: var(--orange-light) !important;
            border-color: var(--orange) !important;
            color: var(--orange-deep) !important;
        }

        /* ═══════════════════════════════════════════════
           TABLES — Global
        ═══════════════════════════════════════════════ */
        .table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--navy-soft);
            background: var(--surface-2);
            border-bottom: 1px solid var(--border) !important;
            padding: 12px 16px !important;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px 16px !important;
            vertical-align: middle;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border) !important;
            color: var(--navy);
        }

        [data-theme="dark"] .table thead th { background: #1F2937; color: #9BA8C4; }
        [data-theme="dark"] .table tbody td { color: #D1D9EF; }

        .table-hover > tbody > tr:hover > * {
            background: rgba(15,118,110,.04);
        }

        /* ═══════════════════════════════════════════════
           BUTTON GLOBALS
        ═══════════════════════════════════════════════ */
        .btn-orange {
            background: linear-gradient(135deg, var(--orange), var(--orange-deep));
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: var(--radius-md);
            padding: 10px 20px;
            font-size: 13.5px;
            box-shadow: var(--shadow-orange);
            transition: all var(--t-fast) var(--ease);
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-orange:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 12px 28px -4px rgba(15,118,110,.5);
            filter: brightness(1.05);
        }

        .btn-orange:active { transform: translateY(0); }

        /* ═══════════════════════════════════════════════
           LOADING SKELETON
        ═══════════════════════════════════════════════ */
        .skeleton {
            background: linear-gradient(90deg, var(--border) 25%, var(--surface-2) 50%, var(--border) 75%);
            background-size: 200% 100%;
            animation: skeleton-shimmer 1.5s ease-in-out infinite;
            border-radius: var(--radius-sm);
        }

        @keyframes skeleton-shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* ═══════════════════════════════════════════════
           FOCUS ACCESSIBILITY
        ═══════════════════════════════════════════════ */
        a:focus-visible,
        button:focus-visible,
        .btn:focus-visible {
            outline: 2px solid var(--orange);
            outline-offset: 2px;
        }

        /* ═══════════════════════════════════════════════
           FADE-IN ANIMATION
        ═══════════════════════════════════════════════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up { animation: fadeUp var(--t-slow) var(--ease) both; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* ═══════════════════════════════════════════════
           DARK MODE BUTTON
        ═══════════════════════════════════════════════ */
        #darkModeToggle { cursor: pointer; }

        /* ═══════════════════════════════════════════════
           BADGE STATUS GLOBAL
        ═══════════════════════════════════════════════ */
        .badge-tersedia   { background: rgba(16,185,129,.12); color: #059669; }
        .badge-disewa     { background: var(--orange-light); color: var(--orange-deep); }
        .badge-maintenance{ background: var(--danger-light); color: var(--danger); }

        /* ═══════════════════════════════════════════════
           PAGE HEADER UTILITY
        ═══════════════════════════════════════════════ */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .page-header-title {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            letter-spacing: -.02em;
        }

        [data-theme="dark"] .page-header-title { color: #E2E8F0; }

        .page-header-sub {
            font-size: 13.5px;
            color: var(--navy-muted);
            margin: 4px 0 0;
        }

        /* Breadcrumb pill */
        .breadcrumb-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--orange-light);
            color: var(--orange-deep);
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            letter-spacing: .04em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
    </style>

    {{-- Page-level styles go here --}}
    @stack('styles')
</head>

<body>
    <div class="admin-shell">

        <!-- Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- ════════════ SIDEBAR ════════════ -->
        <nav class="sidebar" id="adminSidebar" role="navigation" aria-label="Menu Navigasi Admin">

            <!-- Brand -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand" aria-label="Rental Mobil Admin Dashboard">
                <div class="brand-logo">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <div class="brand-text">
                    Rental Mobil
                    <span>Admin Dashboard</span>
                </div>
            </a>

            <!-- Nav -->
            <div class="sidebar-section">
                <p class="sidebar-section-label">Menu Utama</p>
                <ul class="sidebar-nav">
                    <li>
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                            href="{{ route('admin.dashboard') }}"
                            @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="nav-link {{ request()->routeIs('admin.mobil.*') ? 'active' : '' }}"
                            href="{{ route('admin.mobil.index') }}"
                            @if(request()->routeIs('admin.mobil.*')) aria-current="page" @endif>
                            <span class="nav-icon"><i class="bi bi-car-front"></i></span>
                            Data Mobil
                        </a>
                    </li>
                    <li>
                        <a class="nav-link {{ request()->routeIs('admin.penyewa.*') ? 'active' : '' }}"
                            href="{{ route('admin.penyewa.index') }}"
                            @if(request()->routeIs('admin.penyewa.*')) aria-current="page" @endif>
                            <span class="nav-icon"><i class="bi bi-people"></i></span>
                            Data Penyewa
                        </a>
                    </li>
                    <li>
                        <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}"
                            href="{{ route('admin.transaksi.index') }}"
                            @if(request()->routeIs('admin.transaksi.*')) aria-current="page" @endif>
                            <span class="nav-icon"><i class="bi bi-receipt"></i></span>
                            Transaksi
                        </a>
                    </li>
                    <li>
    <a class="nav-link {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}"
        href="{{ route('admin.pengembalian.index') }}"
        @if(request()->routeIs('admin.pengembalian.*')) aria-current="page" @endif>
        <span class="nav-icon"><i class="bi bi-arrow-return-left"></i></span>
        Pengembalian Mobil
    </a>
</li>
                </ul>
            </div>

            <!-- Footer links -->
            <div class="sidebar-footer">
                <div class="sidebar-divider"></div>
                <a href="{{ route('public.home') }}" class="nav-link">
                    <i class="bi bi-globe" style="font-size:15px;width:20px;text-align:center;"></i>
                    Lihat Situs
                </a>
                <button type="button" class="nav-link border-0 bg-transparent w-100 text-start" id="darkModeToggle" aria-label="Toggle Dark Mode">
                    <i class="bi bi-moon" id="darkModeIcon" style="font-size:15px;width:20px;text-align:center;"></i>
                    <span id="darkModeLabel">Dark Mode</span>
                </button>
            </div>
        </nav>

        <!-- ════════════ MAIN ════════════ -->
        <div class="admin-main">

            <!-- Topbar -->
            <header class="topbar" role="banner">
                <button type="button" class="topbar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar" aria-controls="adminSidebar" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-breadcrumb">
                    <h1 class="topbar-page-title">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    <button class="topbar-btn" title="Notifikasi" aria-label="Notifikasi">
                        <i class="bi bi-bell"></i>
                        <span class="notif-dot"></span>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="topbar-btn" title="Refresh" aria-label="Refresh halaman">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    <div class="topbar-avatar" title="Admin" aria-label="Menu Admin">A</div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="page-content" id="mainContent">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    {{-- Flash Messages --}}
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#0F766E',
            timer: 2800,
            timerProgressBar: true,
            showClass: { popup: 'animate__animated animate__fadeInDown' },
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#EF4444',
        });
    </script>
    @endif

    <script>
    (function () {
        'use strict';

        /* ─── SweetAlert2 konfirmasi hapus ─── */
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.form-delete').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Hapus data ini?',
                        text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#475569',
                        confirmButtonText: '<i class="bi bi-trash"></i> Ya, hapus',
                        cancelButtonText: 'Batal',
                        customClass: { popup: 'rounded-4', confirmButton: 'fw-bold', cancelButton: 'fw-semibold' },
                    }).then(function (result) {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        });

        /* ─── Sidebar toggle (mobile) ─── */
        var sidebar  = document.getElementById('adminSidebar');
        var backdrop = document.getElementById('sidebarBackdrop');
        var toggle   = document.getElementById('sidebarToggle');

        function openSidebar()  {
            sidebar.classList.add('is-open');
            backdrop.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        if (toggle)   toggle.addEventListener('click', function () { sidebar.classList.contains('is-open') ? closeSidebar() : openSidebar(); });
        if (backdrop) backdrop.addEventListener('click', closeSidebar);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSidebar(); });
        sidebar && sidebar.querySelectorAll('.nav-link').forEach(function (link) {
            link.addEventListener('click', function () { if (window.innerWidth < 992) closeSidebar(); });
        });

        /* ─── Dark Mode ─── */
        var html       = document.documentElement;
        var dmToggle   = document.getElementById('darkModeToggle');
        var dmIcon     = document.getElementById('darkModeIcon');
        var dmLabel    = document.getElementById('darkModeLabel');
        var stored     = localStorage.getItem('rm_theme') || 'light';

        function applyTheme(theme) {
            html.setAttribute('data-theme', theme);
            localStorage.setItem('rm_theme', theme);
            if (dmIcon)  { dmIcon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon'; }
            if (dmLabel) { dmLabel.textContent = theme === 'dark' ? 'Light Mode' : 'Dark Mode'; }
        }

        applyTheme(stored);
        if (dmToggle) dmToggle.addEventListener('click', function () {
            applyTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
        });

        /* ─── Animate numbers (counter) ─── */
        function animateCounter(el) {
            var target = parseFloat(el.dataset.target || 0);
            var isCurrency = el.dataset.currency === 'true';
            var duration = 1200;
            var start = null;
            function step(ts) {
                if (!start) start = ts;
                var progress = Math.min((ts - start) / duration, 1);
                var ease = 1 - Math.pow(1 - progress, 3);
                var val = Math.floor(ease * target);
                if (isCurrency) {
                    el.textContent = 'Rp ' + val.toLocaleString('id-ID');
                } else {
                    el.textContent = val.toLocaleString('id-ID');
                }
                if (progress < 1) requestAnimationFrame(step);
                else {
                    if (isCurrency) el.textContent = 'Rp ' + target.toLocaleString('id-ID');
                    else el.textContent = target.toLocaleString('id-ID');
                }
            }
            requestAnimationFrame(step);
        }

        var io = window.IntersectionObserver
            ? new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: .3 })
            : null;

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-counter]').forEach(function (el) {
                if (io) io.observe(el);
                else animateCounter(el);
            });
        });
    })();
    </script>

    @stack('scripts')
</body>
</html>