@extends('layouts.admin')

@section('title', 'Detail Pengembalian')

@push('styles')
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        .detail-wrap {
            --ink: #0F172A;
            --muted: #64748B;
            --border: #E2E8F0;
            --bg-soft: #F8FAFC;

            --primary: #0F766E;
            --primary-deep: #0B5C56;
            --primary-soft: #E3F2F0;
            --secondary: #14B8A6;

            --success: #22C55E;
            --success-soft: #E7F9EE;
            --success-deep: #15803D;

            --warning: #F59E0B;
            --warning-soft: #FEF3E2;
            --warning-deep: #B45309;

            --danger: #EF4444;
            --danger-soft: #FDECEC;

            /* teks 'card' hardcoded (halaman ini punya card putih sendiri terlepas
               dari .card bootstrap), dipakai untuk override dark mode di bawah */
            --card-bg: #ffffff;

            font-family: 'Inter', -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            color: var(--ink);
        }

        /* ═══════════════════════════════════════════════
           DARK MODE — halaman ini punya token sendiri yang
           tidak ikut token global layout, jadi harus di-
           override manual di sini agar responsif terhadap
           data-theme="dark".
        ═══════════════════════════════════════════════ */
        [data-theme="dark"] .detail-wrap {
            --ink: #E2E8F0;
            --muted: #94A3B8;
            --border: #2D3748;
            --bg-soft: #1F2937;
            --card-bg: #111827;

            --primary-soft: rgba(15, 118, 110, .18);
            --success-soft: rgba(34, 197, 94, .16);
            --warning-soft: rgba(245, 158, 11, .16);
            --danger-soft: rgba(239, 68, 68, .16);
        }

        /* Warna "-deep" sengaja gelap untuk kontras di atas soft-bg terang;
           di dark mode soft-bg jadi gelap juga, jadi warna teks perlu
           versi terang supaya tetap terbaca (bukan gelap-di-atas-gelap). */
        [data-theme="dark"] .detail-wrap {
            --primary-deep: #5EEAD4;
        }

        [data-theme="dark"] .kondisi-pill {
            color: #6EE7B7;
        }

        [data-theme="dark"] .kondisi-pill.is-lecet {
            color: #FCD34D;
        }

        [data-theme="dark"] .kondisi-pill.is-rusak_ringan {
            color: #FCD34D;
        }

        [data-theme="dark"] .kondisi-pill.is-rusak_berat {
            color: #FCA5A5;
        }

        [data-theme="dark"] .late-badge {
            color: #6EE7B7;
        }

        [data-theme="dark"] .late-badge.is-late {
            color: #FCD34D;
        }

        [data-theme="dark"] .late-badge.is-very-late {
            color: #FCA5A5;
        }

        .detail-wrap h5,
        .detail-wrap h6,
        .detail-wrap .fw-bold {
            font-family: 'Poppins', -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .detail-wrap a:focus-visible,
        .detail-wrap button:focus-visible,
        .detail-wrap select:focus-visible,
        .detail-wrap .upload-box:focus-within {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
            border-radius: 8px;
        }

        .detail-wrap .text-muted {
            color: var(--muted) !important;
        }

        .detail-wrap h5.fw-bold {
            color: var(--ink);
            letter-spacing: -.01em;
        }

        .detail-wrap .form-control,
        .detail-wrap .form-select,
        .detail-wrap textarea {
            color: var(--ink);
        }

        .detail-wrap .form-control::placeholder,
        .detail-wrap textarea::placeholder {
            color: #94A3B8;
        }

        /* Input Bootstrap defaultnya selalu putih — di dark mode ikutkan gelap
           supaya tidak jadi "bocor terang" di tengah halaman gelap. */
        [data-theme="dark"] .detail-wrap .form-control,
        [data-theme="dark"] .detail-wrap .form-select,
        [data-theme="dark"] .detail-wrap textarea {
            background-color: #0B1120;
            border-color: var(--border);
        }

        [data-theme="dark"] .detail-wrap .form-control::placeholder,
        [data-theme="dark"] .detail-wrap textarea::placeholder {
            color: #64748B;
        }

        .min-w-0 {
            min-width: 0;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeUp .5s ease both;
        }

        .fade-up.d1 {
            animation-delay: .05s;
        }

        .fade-up.d2 {
            animation-delay: .12s;
        }

        @media (prefers-reduced-motion: reduce) {
            .fade-up {
                animation: none;
            }
        }

        /* ===== BREADCRUMB ===== */
        .crumb {
            display: flex;
            align-items: center;
            gap: .4rem;
            font-size: .78rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: .35rem;
        }

        .crumb .crumb-current {
            color: var(--primary-deep);
        }

        .crumb i {
            font-size: .65rem;
        }

        /* ===== HEADER ===== */
        .page-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .75rem;
            background: var(--card-bg);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 1.15rem 1.5rem;
            box-shadow: 0 .6rem 1.6rem rgba(15, 23, 42, .06);
        }

        [data-theme="dark"] .page-header-row {
            box-shadow: 0 .6rem 1.6rem rgba(0, 0, 0, .25);
        }

        .page-header-row h5.fw-bold {
            color: var(--ink);
        }

        .page-header-row .text-muted {
            color: var(--muted) !important;
        }

        .icon-badge {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            box-shadow: 0 .4rem 1rem rgba(15, 118, 110, .30);
        }

        .status-pill {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: #ffffff;
            font-size: .8rem;
            font-weight: 800;
            padding: .55rem 1.15rem;
            border-radius: 999px;
            border: none;
            white-space: nowrap;
            box-shadow: 0 .4rem 1rem rgba(15, 118, 110, .30);
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 0 0 0 rgba(255, 255, 255, .7);
            animation: pulse-dot 1.8s ease-out infinite;
        }

        @keyframes pulse-dot {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, .55);
            }

            70% {
                box-shadow: 0 0 0 7px rgba(255, 255, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .status-dot {
                animation: none;
            }
        }

        .detail-wrap .card {
            border: 1px solid var(--border) !important;
            border-radius: 22px !important;
            background: var(--card-bg);
            transition: box-shadow .2s ease, background .2s ease;
        }

        .detail-wrap .card:hover {
            box-shadow: 0 1.1rem 2.5rem rgba(15, 23, 42, .08) !important;
        }

        [data-theme="dark"] .detail-wrap .card:hover {
            box-shadow: 0 1.1rem 2.5rem rgba(0, 0, 0, .3) !important;
        }

        .info-strip {
            display: flex;
            align-items: center;
            gap: .85rem;
            background: var(--bg-soft);
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 14px;
            padding: 1rem 1.2rem 1rem 1.05rem;
        }

        .info-strip .fw-bold {
            color: var(--ink);
        }

        .renter-sub {
            color: var(--muted);
            font-size: .85rem;
        }

        .renter-sub i {
            color: var(--primary-deep);
        }

        .info-strip-label {
            color: var(--muted);
            font-size: .75rem;
        }

        .info-strip-value {
            color: var(--primary-deep);
            font-size: 1.02rem;
        }

        .avatar-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px var(--card-bg), 0 0 0 4.5px var(--border);
        }

        .mini-info {
            display: flex;
            align-items: center;
            gap: .7rem;
            background: var(--bg-soft);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: .65rem .85rem;
            height: 100%;
            transition: border-color .15s ease, background .15s ease, transform .15s ease;
        }

        .mini-info:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            transform: translateY(-1px);
        }

        .mini-info i {
            font-size: 1rem;
            flex-shrink: 0;
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mini-label {
            font-size: .68rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .04em;
            font-weight: 700;
        }

        .mini-value {
            font-size: .88rem;
            font-weight: 800;
            color: var(--ink);
        }

        .soft-divider {
            border-color: var(--border);
            margin: 1.25rem 0;
        }

        .section-eyebrow {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .72rem;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: .9rem;
        }

        .section-eyebrow i {
            color: var(--primary-deep);
            font-size: .8rem;
        }

        .detail-wrap .form-label {
            font-size: .84rem;
            color: var(--ink);
            font-weight: 700;
            margin-bottom: .4rem;
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        .detail-wrap .form-label .help-tip {
            color: var(--muted);
            font-size: .8rem;
            cursor: help;
        }

        .detail-wrap .form-control,
        .detail-wrap .form-select {
            border: 1.5px solid var(--border);
            font-size: .9rem;
            padding: .6rem .85rem;
            border-radius: 12px !important;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .detail-wrap .form-control:focus,
        .detail-wrap .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(15, 118, 110, .15);
        }

        /* ===== CURRENCY INPUT ===== */
        .input-currency {
            position: relative;
        }

        .input-currency::before {
            content: "Rp";
            position: absolute;
            left: .85rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: .82rem;
            font-weight: 700;
            color: var(--muted);
            pointer-events: none;
        }

        .input-currency input {
            padding-left: 2.35rem !important;
        }

        /* ===== KONDISI PILL ===== */
        .kondisi-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .74rem;
            font-weight: 800;
            padding: .3rem .65rem;
            border-radius: 999px;
            margin-top: .5rem;
            background: var(--success-soft);
            color: var(--success-deep);
            transition: background .15s ease, color .15s ease;
        }

        .kondisi-pill i {
            font-size: .7rem;
        }

        .kondisi-pill.is-lecet {
            background: var(--warning-soft);
            color: var(--warning-deep);
        }

        .kondisi-pill.is-rusak_ringan {
            background: var(--warning-soft);
            color: #92400E;
        }

        .kondisi-pill.is-rusak_berat {
            background: var(--danger-soft);
            color: var(--danger);
        }

        /* ===== UPLOAD BOX ===== */
        .upload-box {
            position: relative;
            border: 2px dashed #CBD5E1;
            border-radius: 16px;
            background: var(--bg-soft);
            min-height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: border-color .15s ease, background .15s ease;
        }

        .upload-box:hover,
        .upload-box.dragover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        [data-theme="dark"] .upload-box {
            border-color: #3E4C63;
        }

        .upload-input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .upload-placeholder {
            text-align: center;
            pointer-events: none;
            color: var(--ink);
        }

        .upload-placeholder i {
            color: var(--primary-deep);
        }

        .upload-hint {
            font-size: .72rem;
            color: var(--muted);
            margin-top: .1rem;
        }

        .upload-error {
            font-size: .72rem;
            color: var(--danger);
            margin-top: .1rem;
            font-weight: 600;
            display: none;
        }

        .upload-preview-wrap {
            position: relative;
            width: 100%;
            display: none;
        }

        .upload-preview {
            width: 100%;
            max-height: 240px;
            object-fit: cover;
            display: block;
        }

        .upload-remove {
            position: absolute;
            top: .55rem;
            right: .55rem;
            z-index: 3;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(15, 23, 42, .72);
            color: #fff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            backdrop-filter: blur(4px);
        }

        .upload-filename {
            position: absolute;
            left: .6rem;
            bottom: .6rem;
            z-index: 3;
            background: rgba(15, 23, 42, .72);
            color: #fff;
            font-size: .7rem;
            font-weight: 600;
            padding: .3rem .6rem;
            border-radius: 999px;
            max-width: calc(100% - 1.2rem);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            backdrop-filter: blur(4px);
        }

        /* ===== SUMMARY CARD ===== */
        .summary-card {
            background: var(--card-bg);
            color: var(--ink);
            border-radius: 22px;
            padding: 1.85rem;
            position: sticky;
            top: 1.5rem;
            border: 1px solid var(--border);
            border-top: 5px solid var(--primary);
            box-shadow: 0 .9rem 2.4rem rgba(15, 23, 42, .10);
            transition: box-shadow .2s ease, background .2s ease;
        }

        .summary-card:hover {
            box-shadow: 0 1.1rem 2.8rem rgba(15, 23, 42, .13);
        }

        [data-theme="dark"] .summary-card {
            box-shadow: 0 .9rem 2.4rem rgba(0, 0, 0, .3);
        }

        [data-theme="dark"] .summary-card:hover {
            box-shadow: 0 1.1rem 2.8rem rgba(0, 0, 0, .4);
        }

        .summary-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(145deg, var(--primary), var(--secondary));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            flex-shrink: 0;
            box-shadow: 0 .3rem .8rem rgba(15, 118, 110, .30);
        }

        .summary-card h6 {
            color: var(--ink);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .55rem 0;
            font-size: .92rem;
            color: var(--ink);
            font-weight: 500;
            border-bottom: 1px dashed var(--border);
        }

        .summary-row:last-of-type {
            border-bottom: none;
        }

        .summary-row span:first-child {
            color: var(--muted);
        }

        .summary-divider {
            border-color: var(--border);
            margin: .9rem 0;
        }

        .late-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .78rem;
            font-weight: 800;
            padding: .18rem .55rem;
            border-radius: 999px;
            background: var(--success-soft);
            color: var(--success-deep);
        }

        .late-badge.is-late {
            background: var(--warning-soft);
            color: var(--warning-deep);
        }

        .late-badge.is-very-late {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .late-badge i {
            font-size: .7rem;
        }

        .summary-total {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary-deep);
            padding: .7rem .85rem;
            background: var(--primary-soft);
            border-radius: 12px;
            margin-top: .2rem;
        }

        .summary-total span:first-child {
            color: var(--ink);
            font-size: .98rem;
            font-weight: 700;
        }

        .detail-wrap .btn-confirm,
        #btnKonfirmasi.btn-confirm {
            background: #0F766E !important;
            background-image: linear-gradient(120deg, #14B8A6, #0B5C56) !important;
            color: #ffffff !important;
            font-weight: 800;
            font-size: .95rem;
            min-height: 48px;
            border: none !important;
            border-radius: 14px !important;
            letter-spacing: .01em;
            position: relative;
            overflow: hidden;
            transition: filter .15s ease, transform .15s ease, box-shadow .15s ease;
            box-shadow: 0 .6rem 1.4rem rgba(15, 118, 110, .35);
        }

        .detail-wrap .btn-confirm:hover,
        #btnKonfirmasi.btn-confirm:hover {
            filter: brightness(1.04);
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 .8rem 1.8rem rgba(15, 118, 110, .45);
        }

        .detail-wrap .btn-confirm:active,
        #btnKonfirmasi.btn-confirm:active {
            transform: translateY(0);
        }

        .detail-wrap .btn-confirm:disabled {
            background: #0B5C56 !important;
            color: #ffffff !important;
            opacity: 1 !important;
        }

        .summary-note {
            color: var(--muted) !important;
            font-size: .78rem;
        }

        .summary-note i {
            color: var(--success);
        }

        @media (max-width: 991px) {
            .summary-card {
                position: static;
                margin-top: .5rem;
            }
        }

        @media (max-width: 767px) {
            .page-header-row {
                align-items: flex-start;
            }

            .status-pill {
                flex: 1 1 100%;
                justify-content: center;
            }

            .info-strip {
                flex-wrap: wrap;
            }

            .info-strip .text-end {
                text-align: left !important;
                margin-top: .35rem;
            }

            .summary-card {
                padding: 1.4rem;
                border-radius: 18px;
            }

            .upload-box {
                min-height: 140px;
            }
        }

        @media (max-width: 575px) {
            .icon-badge {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .avatar-circle {
                width: 38px;
                height: 38px;
                font-size: .9rem;
            }

            .summary-total {
                font-size: 1.05rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="detail-wrap">

        {{-- ===== BREADCRUMB ===== --}}
        <div class="crumb fade-up">
            <span>Pengembalian Mobil</span>
            <i class="bi bi-chevron-right"></i>
            <span class="crumb-current">#{{ $rental->id }}</span>
        </div>

        {{-- ===== HEADER ===== --}}
        <div class="page-header-row mb-4 fade-up">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-badge">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Detail Pengembalian</h5>
                    <small class="text-muted">Lengkapi kondisi kendaraan &amp; konfirmasi pengembalian</small>
                </div>
            </div>
            <span class="status-pill">
                <span class="status-dot"></span> Menunggu Pengembalian
            </span>
        </div>

        <form id="formPengembalian" action="{{ route('admin.pengembalian.proses', $rental->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                {{-- ===== LEFT: FORM ===== --}}
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 mb-3 fade-up d1">
                        <div class="card-body p-4 p-md-4 p-3">

                            {{-- info penyewa --}}
                            <div class="info-strip mb-4">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($rental->renter->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-bold text-truncate">{{ $rental->renter->name }}</div>
                                    <div class="renter-sub text-truncate">
                                        <i class="bi bi-car-front me-1"></i>{{ $rental->car->name }}
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="info-strip-label">Harga Rental</div>
                                    <div class="fw-bold info-strip-value">Rp
                                        {{ number_format($rental->harga_rental, 0, ',', '.') }}</div>
                                </div>
                            </div>

                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <div class="mini-info">
                                        <i class="bi bi-calendar-check"></i>
                                        <div class="min-w-0">
                                            <div class="mini-label">Tanggal Rental</div>
                                            <div class="mini-value">{{ optional($rental->start_date)->format('d M Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mini-info">
                                        <i class="bi bi-calendar-x"></i>
                                        <div class="min-w-0">
                                            <div class="mini-label">Harus Kembali</div>
                                            <div class="mini-value">{{ optional($rental->end_date)->format('d M Y') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="soft-divider">

                            <div class="section-eyebrow"><i class="bi bi-sliders"></i> Detail Pengembalian</div>

                            {{-- form fields --}}
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Kembali</label>
                                    <input type="date" id="actual_return_date" name="actual_return_date"
                                        class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Denda per Hari
                                        <i class="bi bi-info-circle help-tip"
                                            title="Nominal ini dikalikan jumlah hari keterlambatan"></i>
                                    </label>
                                    <div class="input-currency">
                                        <input type="number" id="fine_per_day" name="fine_per_day" class="form-control"
                                            value="100000" min="0" inputmode="numeric" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kondisi Kendaraan</label>
                                    <select name="kondisi_kendaraan" id="kondisi_kendaraan" class="form-select" required>
                                        <option value="baik">Baik</option>
                                        <option value="lecet">Lecet</option>
                                        <option value="rusak_ringan">Rusak Ringan</option>
                                        <option value="rusak_berat">Rusak Berat</option>
                                    </select>
                                    <span class="kondisi-pill" id="kondisiPill">
                                        <i class="bi bi-check-circle-fill"></i> <span id="kondisiPillText">Kondisi
                                            Baik</span>
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Biaya Kerusakan</label>
                                    <div class="input-currency">
                                        <input type="number" id="damage_fee" name="damage_fee" class="form-control"
                                            value="0" min="0" inputmode="numeric">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Foto Kondisi Mobil</label>
                                    <div class="upload-box" id="uploadBox">
                                        <input type="file" name="foto_kembali" id="fotoInput" accept="image/*"
                                            class="upload-input">
                                        <div class="upload-placeholder" id="uploadPlaceholder">
                                            <i class="bi bi-camera fs-3"></i>
                                            <div class="fw-semibold small mt-1">Klik atau seret foto ke sini</div>
                                            <div class="upload-hint">PNG / JPG, maks 5MB</div>
                                        </div>
                                        <div class="upload-preview-wrap" id="uploadPreviewWrap">
                                            <img id="uploadPreview" class="upload-preview" alt="Preview foto">
                                            <button type="button" class="upload-remove" id="uploadRemove"
                                                aria-label="Hapus foto">
                                                <i class="bi bi-x"></i>
                                            </button>
                                            <span class="upload-filename" id="uploadFilename"></span>
                                        </div>
                                    </div>
                                    <div class="upload-error" id="uploadError">Ukuran file melebihi 5MB, silakan pilih foto
                                        lain.</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Catatan Admin</label>
                                    <textarea name="catatan_admin" class="form-control" rows="2"
                                        placeholder="Opsional — catatan tambahan mengenai kondisi kendaraan"></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ===== RIGHT: SUMMARY ===== --}}
                <div class="col-lg-5">
                    <div class="summary-card fade-up d2">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="summary-icon">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Ringkasan Pembayaran</h6>
                        </div>

                        <div class="summary-row">
                            <span>Harga Rental</span>
                            <span>Rp {{ number_format($rental->harga_rental, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Hari Terlambat</span>
                            <span class="late-badge" id="lateBadge">
                                <i class="bi bi-check-circle-fill" id="lateBadgeIcon"></i>
                                <span id="out_late_days">{{ $simulasi['lateDays'] }} hari</span>
                            </span>
                        </div>
                        <div class="summary-row">
                            <span>Total Denda</span>
                            <span id="out_total_fine">Rp {{ number_format($simulasi['totalFine'], 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Biaya Kerusakan</span>
                            <span id="out_damage_fee">Rp 0</span>
                        </div>

                        <hr class="summary-divider">

                        <div class="summary-row summary-total">
                            <span>Grand Total</span>
                            <span id="out_grand_total">Rp {{ number_format($simulasi['grandTotal'], 0, ',', '.') }}</span>
                        </div>

                        <button type="button" id="btnKonfirmasi" class="btn w-100 mt-4 py-2 btn-confirm">
                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi Pengembalian
                        </button>

                        <div class="text-center mt-3">
                            <small class="summary-note"><i class="bi bi-shield-check me-1"></i>Data akan tersimpan otomatis
                                ke riwayat</small>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection
@push('scripts')
    {{-- Tidak load SweetAlert2 lagi di sini — layouts.admin sudah memuatnya secara global. --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const hargaRental = {{ $rental->harga_rental ?? 0 }};
            const dueDate = "{{ optional($rental->end_date)->format('Y-m-d') }}";

            const elReturnDate = document.getElementById('actual_return_date');
            const elFinePerDay = document.getElementById('fine_per_day');
            const elDamageFee = document.getElementById('damage_fee');
            const elOutLateDays = document.getElementById('out_late_days');
            const elOutTotalFine = document.getElementById('out_total_fine');
            const elOutDamageFee = document.getElementById('out_damage_fee');
            const elOutGrandTotal = document.getElementById('out_grand_total');
            const lateBadge = document.getElementById('lateBadge');
            const lateBadgeIcon = document.getElementById('lateBadgeIcon');

            const fotoInput = document.getElementById('fotoInput');
            const uploadBox = document.getElementById('uploadBox');
            const uploadPlaceholder = document.getElementById('uploadPlaceholder');
            const uploadPreviewWrap = document.getElementById('uploadPreviewWrap');
            const uploadPreview = document.getElementById('uploadPreview');
            const uploadFilename = document.getElementById('uploadFilename');
            const uploadRemove = document.getElementById('uploadRemove');
            const uploadError = document.getElementById('uploadError');

            const kondisiSelect = document.getElementById('kondisi_kendaraan');
            const kondisiPill = document.getElementById('kondisiPill');
            const kondisiPillText = document.getElementById('kondisiPillText');

            const form = document.getElementById('formPengembalian');
            const btnKonfirmasi = document.getElementById('btnKonfirmasi');

            const MAX_SIZE = 5 * 1024 * 1024; // 5MB

            function hitungDenda() {
                if (!elReturnDate || !elFinePerDay) return;

                const returnDate = new Date(elReturnDate.value);
                const due = new Date(dueDate);
                const finePerDay = parseFloat(elFinePerDay.value) || 0;
                const damageFee = parseFloat(elDamageFee?.value) || 0;

                let diffDays = Math.floor((returnDate - due) / (1000 * 60 * 60 * 24));
                if (isNaN(diffDays) || diffDays < 0) diffDays = 0;

                const totalFine = diffDays * finePerDay;
                const grandTotal = hargaRental + totalFine + damageFee;

                if (elOutLateDays) elOutLateDays.innerText = diffDays + ' hari';
                if (elOutTotalFine) elOutTotalFine.innerText = 'Rp ' + totalFine.toLocaleString('id-ID');
                if (elOutDamageFee) elOutDamageFee.innerText = 'Rp ' + damageFee.toLocaleString('id-ID');
                if (elOutGrandTotal) elOutGrandTotal.innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');

                if (lateBadge && lateBadgeIcon) {
                    lateBadge.classList.remove('is-late', 'is-very-late');
                    if (diffDays === 0) {
                        lateBadgeIcon.className = 'bi bi-check-circle-fill';
                    } else if (diffDays <= 7) {
                        lateBadge.classList.add('is-late');
                        lateBadgeIcon.className = 'bi bi-exclamation-circle-fill';
                    } else {
                        lateBadge.classList.add('is-very-late');
                        lateBadgeIcon.className = 'bi bi-exclamation-triangle-fill';
                    }
                }
            }

            [elReturnDate, elFinePerDay, elDamageFee].forEach(el => {
                if (el) el.addEventListener('input', hitungDenda);
            });

            // live pill kondisi kendaraan
            const kondisiMap = {
                baik: { text: 'Kondisi Baik', icon: 'bi-check-circle-fill' },
                lecet: { text: 'Ada Lecet', icon: 'bi-exclamation-circle-fill' },
                rusak_ringan: { text: 'Rusak Ringan', icon: 'bi-exclamation-triangle-fill' },
                rusak_berat: { text: 'Rusak Berat', icon: 'bi-x-octagon-fill' },
            };
            function updateKondisiPill() {
                if (!kondisiSelect || !kondisiPill) return;
                const val = kondisiSelect.value;
                const meta = kondisiMap[val] || kondisiMap.baik;
                kondisiPill.classList.remove('is-lecet', 'is-rusak_ringan', 'is-rusak_berat');
                if (val !== 'baik') kondisiPill.classList.add('is-' + val);
                kondisiPillText.innerText = meta.text;
                kondisiPill.querySelector('i').className = 'bi ' + meta.icon;
            }
            if (kondisiSelect) {
                kondisiSelect.addEventListener('change', updateKondisiPill);
                updateKondisiPill();
            }

            // ==== upload foto: preview, hapus, drag & drop, validasi ukuran ====
            function showPreview(file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    uploadPreview.src = e.target.result;
                    uploadPreviewWrap.style.display = 'block';
                    uploadPlaceholder.classList.add('d-none');
                    uploadFilename.innerText = file.name;
                };
                reader.readAsDataURL(file);
            }

            function handleFile(file) {
                if (!file) return;
                uploadError.style.display = 'none';
                if (file.size > MAX_SIZE) {
                    uploadError.style.display = 'block';
                    fotoInput.value = '';
                    return;
                }
                showPreview(file);
            }

            if (fotoInput) {
                fotoInput.addEventListener('change', function () {
                    handleFile(this.files[0]);
                });
            }

            if (uploadRemove) {
                uploadRemove.addEventListener('click', function (e) {
                    e.stopPropagation();
                    fotoInput.value = '';
                    uploadPreviewWrap.style.display = 'none';
                    uploadPlaceholder.classList.remove('d-none');
                    uploadError.style.display = 'none';
                });
            }

            if (uploadBox) {
                ['dragover', 'dragenter'].forEach(evt => {
                    uploadBox.addEventListener(evt, function (e) {
                        e.preventDefault();
                        uploadBox.classList.add('dragover');
                    });
                });
                ['dragleave', 'dragend'].forEach(evt => {
                    uploadBox.addEventListener(evt, function () {
                        uploadBox.classList.remove('dragover');
                    });
                });
                uploadBox.addEventListener('drop', function (e) {
                    e.preventDefault();
                    uploadBox.classList.remove('dragover');
                    const file = e.dataTransfer.files[0];
                    if (file) {
                        fotoInput.files = e.dataTransfer.files;
                        handleFile(file);
                    }
                });
            }

            // tombol konfirmasi
            if (btnKonfirmasi && form) {
                btnKonfirmasi.addEventListener('click', function () {
                    const btn = this;

                    // pastikan field wajib terisi sebelum lanjut (button type="button" tidak trigger validasi native)
                    if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                        return;
                    }

                    function doSubmit() {
                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memproses...';
                        form.submit();
                    }

                    // fallback: kalau SweetAlert2 belum siap, tetap bisa konfirmasi
                    if (typeof Swal === 'undefined') {
                        if (window.confirm('Apakah Anda yakin ingin mengembalikan mobil ini?')) {
                            doSubmit();
                        }
                        return;
                    }

                    Swal.fire({
                        title: 'Konfirmasi Pengembalian',
                        text: 'Apakah Anda yakin ingin mengembalikan mobil ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0B5C56',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Kembalikan',
                        cancelButtonText: 'Batal',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            doSubmit();
                        }
                    });
                });
            } else {
                console.warn('btnKonfirmasi atau formPengembalian tidak ditemukan di DOM.');
            }

            // hitung sekali di awal biar summary sinkron dengan value default
            hitungDenda();
        });
    </script>
@endpush