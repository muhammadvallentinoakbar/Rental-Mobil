<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FBFBFD">
    <meta name="description" content="Admin Dashboard - DriveX Rental Mobil Premium">
    <title>@yield('title', 'Dashboard') — DriveX Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════
           DESIGN TOKENS — apple.com style
           Flat, whitespace lapang, 1 aksen warna (biru Apple),
           tanpa gradient/shadow berwarna berlebihan.
        ═══════════════════════════════════════════════ */
        :root {
            /* Brand (nama var --orange dipertahankan agar kompatibel
               dengan halaman lain, nilainya biru Apple) */
            --orange:        #0071E3;
            --orange-deep:   #0058B0;
            --orange-light:  rgba(0,113,227,.10);
            --orange-glow:   rgba(0,113,227,.28);
            --navy:          #1D1D1F;
            --navy-2:        #1D1D1F;
            --navy-soft:     #6E6E73;
            --navy-muted:    #86868B;

            /* Surface — netral ala macOS/iOS (putih pucat, hairline border) */
            --bg:            #FBFBFD;
            --surface:       #FFFFFF;
            --surface-2:     #F5F5F7;
            --border:        #E8E8ED;
            --border-soft:   rgba(0,0,0,.06);

            /* Semantic — dipakai soft/pastel */
            --success:       #34C759;
            --success-light: rgba(52,199,89,.12);
            --danger:        #FF3B30;
            --danger-light:  rgba(255,59,48,.10);
            --info:          #0A84FF;
            --info-light:    rgba(10,132,255,.10);
            --warning:       #FF9F0A;
            --warning-light: rgba(255,159,10,.12);

            /* Typography — SF Pro sebagai prioritas utama */
            --font-display:  -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Plus Jakarta Sans', 'Helvetica Neue', sans-serif;
            --font-body:     -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Plus Jakarta Sans', 'Helvetica Neue', sans-serif;

            /* Layout */
            --sidebar-w:     248px;
            --sidebar-w-collapsed: 76px;
            --topbar-h:      64px;
            --radius-xl:     20px;
            --radius-lg:     16px;
            --radius-md:     12px;
            --radius-sm:     9px;

            /* Shadow — nyaris tak kelihatan, flat ala apple.com */
            --shadow-xs:  none;
            --shadow-sm:  0 1px 2px rgba(0,0,0,.04);
            --shadow-md:  0 1px 3px rgba(0,0,0,.05);
            --shadow-lg:  0 8px 24px rgba(0,0,0,.08);
            --shadow-xl:  0 16px 40px rgba(0,0,0,.10);
            --shadow-orange: none;
            --shadow-navy:   none;

            /* Transitions */
            --ease:    cubic-bezier(.4,0,.2,1);
            --ease-out: cubic-bezier(0,0,.2,1);
            --t-fast:  150ms;
            --t-mid:   250ms;
            --t-slow:  400ms;
        }

        /* Dark Mode Tokens */
        [data-theme="dark"] {
            --bg:         #000000;
            --surface:    #1C1C1E;
            --surface-2:  #2C2C2E;
            --border:     #3A3A3C;
            --border-soft: rgba(255,255,255,.08);
            --navy:        #F5F5F7;
            --navy-soft:   #AEAEB2;
            --navy-muted:  #8E8E93;
        }

        .sidebar { --navy: #1D1D1F; }

        [data-theme="dark"] .table,
        [data-theme="dark"] .dataTables_wrapper {
            --bs-table-bg:            transparent;
            --bs-table-striped-bg:    rgba(255,255,255,.03);
            --bs-table-striped-color: inherit;
            --bs-table-hover-bg:      rgba(255,255,255,.04);
            --bs-table-hover-color:   inherit;
            --bs-border-color:       var(--border);
            color: var(--navy);
        }

        [data-theme="dark"] .breadcrumb-pill {
            background: rgba(64,156,255,.16);
            color: #409CFF;
        }

        [data-theme="dark"] .status-menunggu      { background: rgba(174,174,178,.16); color: #D1D1D6; }
        [data-theme="dark"] .status-diproses       { background: rgba(10,132,255,.16); color: #7BB6FF; }
        [data-theme="dark"] .status-sedang_disewa,
        [data-theme="dark"] .badge-disewa          { background: rgba(0,113,227,.22); color: #409CFF; }
        [data-theme="dark"] .status-selesai,
        [data-theme="dark"] .badge-tersedia        { background: rgba(52,199,89,.16); color: #6FE79A; }
        [data-theme="dark"] .status-dibatalkan,
        [data-theme="dark"] .badge-maintenance     { background: rgba(255,59,48,.16); color: #FF8079; }

        [data-theme="dark"] .dataTables_wrapper .dataTables_filter input,
        [data-theme="dark"] .dataTables_wrapper .dataTables_length select,
        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-color: var(--border);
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
            color: #409CFF !important;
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
           BOOTSTRAP PAGINATION — pill flat
        ═══════════════════════════════════════════════ */
        .pagination { gap: 4px; }

        .pagination .page-link {
            border: none;
            border-radius: 999px !important;
            margin-left: 0;
            padding: 6px 13px;
            font-size: 13px;
            color: var(--navy);
            background: var(--surface-2);
            transition: all var(--t-fast) var(--ease);
        }

        .pagination .page-item.active .page-link {
            background: var(--orange);
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: var(--navy-muted);
            background: transparent;
        }

        .pagination .page-link:hover:not(.disabled) {
            background: var(--orange-light);
            color: var(--orange-deep);
        }

        [data-theme="dark"] .pagination .page-item.disabled .page-link {
            opacity: .6;
        }
        [data-theme="dark"] .pagination .page-link:hover:not(.disabled) {
            color: #409CFF !important;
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
            -webkit-font-smoothing: antialiased;
            transition: background var(--t-mid) var(--ease), color var(--t-mid) var(--ease);
        }

        [data-theme="dark"] body { color: #F5F5F7; }

        a { text-decoration: none; }
        img { display: block; }

        /* Skip to content */
        .skip-link {
            position: absolute;
            top: -48px;
            left: 12px;
            background: var(--orange);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            z-index: 2000;
            transition: top var(--t-fast) var(--ease);
        }
        .skip-link:focus { top: 12px; color: #fff; }

        /* Top loading bar — sangat tipis, khas Safari */
        .route-progress {
            position: fixed;
            top: 0; left: 0;
            height: 2px;
            width: 0%;
            background: var(--orange);
            z-index: 2100;
            transition: width .25s var(--ease), opacity .3s var(--ease);
            opacity: 0;
        }
        .route-progress.is-active { opacity: 1; }

        /* ═══════════════════════════════════════════════
           LAYOUT SHELL
        ═══════════════════════════════════════════════ */
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════════════
           SIDEBAR — putih bersih, hairline border, flat
        ═══════════════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: var(--surface);
            border-right: 1px solid var(--border);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1040;
            transition: width var(--t-mid) var(--ease), transform var(--t-mid) var(--ease), box-shadow var(--t-mid) var(--ease);
            display: flex;
            flex-direction: column;
            scrollbar-width: thin;
            scrollbar-color: rgba(0,0,0,.12) transparent;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(0,0,0,.12); border-radius: 4px; }

        [data-theme="dark"] .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.14); }

        /* Brand — logo flat solid, tanpa gradient/shadow berwarna */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 26px 22px 22px;
            color: var(--navy);
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 17px;
            letter-spacing: -.02em;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            background: var(--orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            box-shadow: none;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }

        .brand-logo::after { content: none; }

        .brand-text span {
            display: block;
            font-size: 10px;
            font-weight: 500;
            color: var(--navy-muted);
            letter-spacing: .04em;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* Nav Section */
        .sidebar-section {
            padding: 18px 14px 6px;
        }

        .sidebar-section-label {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--navy-muted);
            padding: 0 10px;
            margin-bottom: 8px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 12px;
            border-radius: 999px;
            color: var(--navy-soft);
            font-size: 13.5px;
            font-weight: 500;
            transition: all var(--t-fast) var(--ease);
            position: relative;
            overflow: hidden;
        }

        .sidebar-nav .nav-link .nav-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            background: transparent;
            color: var(--navy-muted);
            transition: all var(--t-fast) var(--ease);
        }

        .sidebar-nav .nav-link:hover {
            color: var(--navy);
            background: var(--surface-2);
        }

        .sidebar-nav .nav-link.active {
            color: var(--orange-deep);
            background: var(--orange-light);
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active .nav-icon {
            color: var(--orange-deep);
        }

        [data-theme="dark"] .sidebar-nav .nav-link.active { color: #409CFF; }
        [data-theme="dark"] .sidebar-nav .nav-link.active .nav-icon { color: #409CFF; }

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

        /* Sidebar user card — flat, tanpa border tebal */
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            margin: 0 12px 8px;
            border-radius: var(--radius-md);
            background: var(--surface-2);
        }

        .sidebar-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: var(--orange);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.3;
        }

        .sidebar-user-role {
            font-size: 10.5px;
            color: var(--navy-muted);
        }

        /* Bottom section */
        .sidebar-footer {
            padding: 14px;
            margin-top: auto;
        }

        .sidebar-footer .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 12px;
            border-radius: 999px;
            color: var(--navy-soft);
            font-size: 13px;
            font-weight: 500;
            transition: all var(--t-fast) var(--ease);
        }

        .sidebar-footer .nav-link:hover {
            color: var(--navy);
            background: var(--surface-2);
        }

        .sidebar-divider {
            height: 1px;
            background: var(--border);
            margin: 8px 4px;
        }

        /* Dark mode toggle sebagai switch pill khas iOS */
        .ios-switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 999px;
            color: var(--navy-soft);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
        }
        .ios-switch-row:hover { background: var(--surface-2); color: var(--navy); }

        .ios-switch-row .row-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .ios-switch {
            width: 40px;
            height: 24px;
            border-radius: 999px;
            background: var(--border);
            position: relative;
            flex-shrink: 0;
            transition: background var(--t-fast) var(--ease);
        }
        .ios-switch::after {
            content: '';
            position: absolute;
            top: 2px; left: 2px;
            width: 20px; height: 20px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.25);
            transition: transform var(--t-fast) var(--ease);
        }
        [data-theme="dark"] .ios-switch { background: var(--orange); }
        [data-theme="dark"] .ios-switch::after { transform: translateX(16px); }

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

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            backdrop-filter: blur(6px);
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
           TOPBAR — kaca buram, hairline, tanpa shadow tegas
        ═══════════════════════════════════════════════ */
        .topbar {
            height: var(--topbar-h);
            background: rgba(251,251,253,.82);
            border-bottom: 1px solid transparent;
            display: flex;
            align-items: center;
            padding: 0 32px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 1020;
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            transition: border-color var(--t-mid) var(--ease), background var(--t-mid) var(--ease);
        }

        [data-theme="dark"] .topbar { background: rgba(0,0,0,.72); }

        .topbar.is-scrolled { border-bottom-color: var(--border); }

        .topbar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 999px;
            background: var(--surface-2);
            color: var(--navy);
            font-size: 18px;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            flex-shrink: 0;
        }

        .topbar-toggle:hover {
            background: var(--orange-light);
            color: var(--orange-deep);
        }

        @media (max-width: 991.98px) {
            .topbar-toggle { display: flex; }
        }

        .topbar-breadcrumb {
            display: flex;
            flex-direction: column;
            gap: 1px;
            flex: 1;
            min-width: 0;
        }

        .breadcrumb-trail {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: var(--navy-muted);
            font-weight: 500;
        }

        .breadcrumb-trail a { color: var(--navy-muted); }
        .breadcrumb-trail a:hover { color: var(--orange); }

        .topbar-page-title {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 16px;
            color: var(--navy);
            margin: 0;
            letter-spacing: -.01em;
        }

        [data-theme="dark"] .topbar-page-title { color: #F5F5F7; }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }

        .topbar-btn {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 999px;
            background: var(--surface-2);
            color: var(--navy-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            cursor: pointer;
            transition: all var(--t-fast) var(--ease);
            position: relative;
        }

        .topbar-btn:hover {
            background: var(--orange-light);
            color: var(--orange-deep);
        }

        [data-theme="dark"] .topbar-btn {
            color: #AEAEB2;
            background: var(--surface-2);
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

        .topbar-avatar-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 4px 10px 4px 4px;
            border-radius: 999px;
            transition: background var(--t-fast) var(--ease);
        }

        .topbar-avatar-btn:hover { background: var(--surface-2); }

        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: var(--orange);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .topbar-avatar-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            display: none;
        }

        @media (min-width: 576px) {
            .topbar-avatar-label { display: inline-flex; align-items: center; gap: 4px; }
        }

        .dropdown-menu {
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            padding: 6px;
            font-size: 13.5px;
        }

        .dropdown-menu .dropdown-item {
            border-radius: var(--radius-sm);
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--navy);
        }

        .dropdown-menu .dropdown-item:hover,
        .dropdown-menu .dropdown-item:focus {
            background: var(--orange-light);
            color: var(--orange-deep);
        }

        .dropdown-menu .dropdown-item.text-danger:hover { background: var(--danger-light); color: var(--danger); }

        .dropdown-header-custom {
            padding: 8px 10px 4px;
            font-size: 12px;
            font-weight: 700;
            color: var(--navy-muted);
        }

        .notif-empty {
            padding: 20px 14px;
            text-align: center;
            color: var(--navy-muted);
            font-size: 12.5px;
        }

        /* ═══════════════════════════════════════════════
           PAGE CONTENT — whitespace lebih lega
        ═══════════════════════════════════════════════ */
        .page-content {
            flex: 1;
            padding: 44px 44px 56px;
        }

        @media (max-width: 768px) {
            .page-content { padding: 24px 20px 40px; }
        }

        /* ═══════════════════════════════════════════════
           CARDS — Global, hairline border, flat (tanpa shadow)
        ═══════════════════════════════════════════════ */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: none;
            transition: border-color var(--t-mid) var(--ease);
        }

        [data-theme="dark"] .card {
            background: var(--surface);
            border-color: var(--border);
        }

        /* ═══════════════════════════════════════════════
           GLOBAL STAT BADGES — pastel, teks gelap
        ═══════════════════════════════════════════════ */
        .status-pill {
            font-weight: 600;
            font-size: .72rem;
            padding: .32rem .78rem;
            border-radius: 999px;
            display: inline-block;
        }
        .status-menunggu     { background: var(--surface-2); color: var(--navy-soft); }
        .status-diproses     { background: var(--info-light); color: #0A66CC; }
        .status-sedang_disewa{ background: var(--orange-light); color: var(--orange-deep); }
        .status-selesai      { background: var(--success-light); color: #1E9E4E; }
        .status-dibatalkan   { background: var(--danger-light); color: var(--danger); }

        /* ═══════════════════════════════════════════════
           DATATABLES OVERRIDES
        ═══════════════════════════════════════════════ */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 13px;
            color: var(--navy);
            background: var(--surface-2);
            outline: none;
            transition: border-color var(--t-fast) var(--ease), background var(--t-fast) var(--ease);
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--orange);
            background: var(--surface);
            box-shadow: 0 0 0 3px var(--orange-light);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 999px !important;
            border: none !important;
            margin-left: 3px;
            padding: 6px 13px !important;
            font-size: 13px;
            color: var(--navy) !important;
            background: var(--surface-2) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--orange) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            background: var(--orange-light) !important;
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
            color: var(--navy-muted);
            background: transparent;
            border-bottom: 1px solid var(--border) !important;
            padding: 14px 18px !important;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 18px !important;
            vertical-align: middle;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border) !important;
            color: var(--navy);
        }

        [data-theme="dark"] .table thead th { color: var(--navy-muted); }
        [data-theme="dark"] .table tbody td { color: #E5E5E7; }

        .table-hover > tbody > tr:hover > * {
            background: var(--surface-2);
        }

        /* ═══════════════════════════════════════════════
           BUTTON GLOBALS — flat solid, hover opacity
        ═══════════════════════════════════════════════ */
        .btn-orange {
            background: var(--orange);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 10px 22px;
            font-size: 13.5px;
            box-shadow: none;
            transition: opacity var(--t-fast) var(--ease);
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-orange:hover {
            color: #fff;
            background: var(--orange);
            opacity: .85;
        }

        .btn-orange:active { opacity: 1; }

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
            from { opacity: 0; transform: translateY(12px); }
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
           BADGE STATUS GLOBAL
        ═══════════════════════════════════════════════ */
        .badge-tersedia   { background: var(--success-light); color: #1E9E4E; }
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
            margin-bottom: 32px;
        }

        .page-header-title {
            font-family: var(--font-display);
            font-size: 26px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            letter-spacing: -.02em;
        }

        [data-theme="dark"] .page-header-title { color: #F5F5F7; }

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
    <a href="#mainContent" class="skip-link">Lewati ke konten utama</a>
    <div class="route-progress" id="routeProgress"></div>

    <div class="admin-shell">

        <!-- Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- ════════════ SIDEBAR ════════════ -->
        <nav class="sidebar" id="adminSidebar" role="navigation" aria-label="Menu Navigasi Admin">

            <!-- Brand -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand" aria-label="DriveX Admin Dashboard">
                <div class="brand-logo">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <div class="brand-text">
                    DriveX
                    <span>Admin Dashboard</span>
                </div>
            </a>

            <!-- Nav: Utama -->
            <div class="sidebar-section" style="padding-bottom:2px;">
                <p class="sidebar-section-label">Utama</p>
                <ul class="sidebar-nav">
                    <li>
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                            href="{{ route('admin.dashboard') }}"
                            @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                            Dashboard
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Nav: Operasional -->
            <div class="sidebar-section" style="padding-top:10px;flex:1;">
                <p class="sidebar-section-label">Operasional</p>
                <ul class="sidebar-nav">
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

            <!-- Footer -->
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-user-avatar">{{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'A' }}</div>
                    <div>
                        <div class="sidebar-user-name">{{ Auth::check() ? Auth::user()->name : 'Admin' }}</div>
                        <div class="sidebar-user-role">Administrator</div>
                    </div>
                </div>
                <div class="sidebar-divider"></div>
                <a href="{{ route('public.home') }}" class="nav-link">
                    <span class="nav-icon" style="width:28px;height:28px;"><i class="bi bi-globe" style="font-size:14px;"></i></span>
                    Lihat Situs
                </a>
                <div class="ios-switch-row" id="darkModeToggle" role="button" tabindex="0" aria-label="Toggle Dark Mode">
                    <div class="row-left">
                        <span class="nav-icon" style="width:28px;height:28px;"><i class="bi bi-moon" id="darkModeIcon" style="font-size:14px;"></i></span>
                        <span id="darkModeLabel">Dark Mode</span>
                    </div>
                    <div class="ios-switch"></div>
                </div>
            </div>
        </nav>

        <!-- ════════════ MAIN ════════════ -->
        <div class="admin-main">

            <!-- Topbar -->
            <header class="topbar" role="banner" id="adminTopbar">
                <button type="button" class="topbar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar" aria-controls="adminSidebar" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-breadcrumb">
                    @hasSection('breadcrumb')
                        <nav class="breadcrumb-trail" aria-label="Breadcrumb">
                            @yield('breadcrumb')
                        </nav>
                    @endif
                    <h1 class="topbar-page-title">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    <div class="dropdown">
                        <button class="topbar-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi" aria-label="Notifikasi">
                            <i class="bi bi-bell"></i>
                            <span class="notif-dot"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" style="width:260px;">
                            <p class="dropdown-header-custom mb-0">Notifikasi</p>
                            <div class="notif-empty">
                                <i class="bi bi-bell-slash" style="font-size:22px;display:block;margin-bottom:6px;opacity:.4;"></i>
                                Belum ada notifikasi baru
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="topbar-btn" title="Refresh" aria-label="Refresh halaman">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>

                    <div class="dropdown">
                        <button class="topbar-avatar-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu Admin">
                            <div class="topbar-avatar">{{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'A' }}</div>
                            <span class="topbar-avatar-label">
                                {{ Auth::check() ? Str::limit(Auth::user()->name, 12) : 'Admin' }}
                                <i class="bi bi-chevron-down" style="font-size:10px;"></i>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <p class="dropdown-header-custom mb-0">Akun</p>
                            @if (Route::has('admin.profil.index'))
                                <a class="dropdown-item" href="{{ route('admin.profil.index') }}">
                                    <i class="bi bi-person"></i> Profil Saya
                                </a>
                            @endif
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                            @if (Route::has('logout'))
                                <div class="sidebar-divider" style="margin:6px 4px;"></div>
                                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 text-start">
                                        <i class="bi bi-box-arrow-right"></i> Keluar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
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
            confirmButtonColor: '#0071E3',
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
            confirmButtonColor: '#FF3B30',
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
                        confirmButtonColor: '#FF3B30',
                        cancelButtonColor: '#6E6E73',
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
        if (dmToggle) {
            dmToggle.addEventListener('click', function () {
                applyTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
            });
            dmToggle.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    applyTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
                }
            });
        }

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

        /* ─── Topbar hairline saat scroll ─── */
        var topbar = document.getElementById('adminTopbar');
        function onScroll() {
            if (!topbar) return;
            var y = window.scrollY || document.documentElement.scrollTop;
            topbar.classList.toggle('is-scrolled', y > 4);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        /* ─── Top loading bar saat navigasi ke halaman lain ─── */
        var progress = document.getElementById('routeProgress');
        function startProgress() {
            if (!progress) return;
            progress.style.width = '0%';
            progress.classList.add('is-active');
            requestAnimationFrame(function () {
                progress.style.width = '70%';
            });
        }
        document.querySelectorAll('a[href]:not([href^="#"]):not([target="_blank"])').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var sameOrigin = link.hostname === window.location.hostname;
                var modified = e.metaKey || e.ctrlKey || e.shiftKey || e.altKey;
                if (sameOrigin && !modified) startProgress();
            });
        });
        window.addEventListener('pageshow', function () {
            if (progress) {
                progress.style.width = '100%';
                setTimeout(function () {
                    progress.classList.remove('is-active');
                    progress.style.width = '0%';
                }, 200);
            }
        });
    })();
    </script>

    @stack('scripts')
</body>
</html>

{{-- Sudah --}}