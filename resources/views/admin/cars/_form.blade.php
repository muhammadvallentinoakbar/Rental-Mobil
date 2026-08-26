{{-- Partial ini dipakai oleh admin.cars.create dan admin.cars.edit --}}
@php
    $car = $car ?? null;
    $curTransmission = old('transmission', $car->transmission ?? '');
    $curFuel = old('fuel_type', $car->fuel_type ?? '');
    $curStatus = old('status', $car->status ?? '');
    $statusLabelMap = ['tersedia' => 'Tersedia', 'disewa' => 'Disewa', 'maintenance' => 'Maintenance'];
@endphp

<div class="cf">
    <style>
        /* ============================================================
           Apple-inspired redesign — flat, pill controls, SF Pro type,
           whitespace lega, tanpa gradient/shadow berlebih. Semua name,
           id, dan struktur input/label TIDAK diubah — JS di bawah
           (preview live, upload, ripple, loading state) tetap jalan
           persis sama.
           ============================================================ */
        .cf {
            /* Token brand: disambungkan LANGSUNG ke token global layout
               (--navy, --surface, --border, dst) supaya otomatis theme-aware
               (ikut berubah saat [data-theme="dark"]). Jangan pakai pola
               self-reference var(--x, fallback) di sini — itu invalid CSS
               dan diam-diam jatuh ke inherited value, bukan ke fallback-nya,
               yang menyebabkan bug kontras di dark mode. */
            --rm-primary: var(--orange);
            --rm-primary-dark: var(--orange-deep);
            --rm-primary-tint: var(--orange-light);
            --rm-accent: var(--warning);
            --rm-accent-tint: var(--warning-light);
            --rm-dark: var(--navy);
            --rm-text-soft: var(--navy-soft);
            --rm-text-faint: var(--navy-muted);
            --rm-bg: var(--surface-2);
            --rm-surface: var(--surface);
            --rm-border: var(--border);
            --rm-success: var(--success);
            --rm-success-tint: var(--success-light);
            --rm-danger: var(--danger);
            --rm-danger-tint: var(--danger-light);
            /* Warna tetap gelap (bukan theme-aware) khusus untuk elemen yang
               memang harus selalu gelap, misalnya badge plat nomor. */
            --rm-fixed-dark: #101014;

            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", var(--font-body), sans-serif;
            letter-spacing: -0.011em;
            -webkit-font-smoothing: antialiased;
            color: var(--rm-dark);
        }

        @keyframes cfFadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---- Hero: flat, tanpa gradient/blob ---- */
        .cf-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            padding: 24px 28px;
            border-radius: 22px;
            background: var(--rm-fixed-dark);
            box-shadow: none;
            animation: cfFadeUp .4s ease both;
        }

        .cf-hero-watermark { display: none; }

        .cf-hero-left {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cf-hero-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--rm-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: none;
        }

        .cf-hero-badge svg {
            width: 20px;
            height: 20px;
            color: #fff;
        }

        .cf-hero h2 {
            font-weight: 650;
            font-size: 18px;
            margin: 0;
            color: #fff;
            letter-spacing: -.01em;
        }

        .cf-hero p {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: rgba(255, 255, 255, .55);
        }

        .cf-hero-pill {
            position: relative;
            z-index: 1;
            font-size: 11px;
            font-weight: 590;
            letter-spacing: .01em;
            color: rgba(255,255,255,.85);
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .14);
            padding: 6px 14px;
            border-radius: 980px;
            white-space: nowrap;
        }

        /* ---- Split layout ---- */
        .cf-split {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .cf-col-form {
            min-width: 0;
        }

        .cf-col-preview {
            position: sticky;
            top: 20px;
        }

        @media (max-width: 900px) {
            .cf-split {
                grid-template-columns: 1fr;
            }

            .cf-col-preview {
                position: static;
                order: -1;
            }
        }

        .cf-section {
            background: var(--rm-surface);
            border: 1px solid var(--rm-border);
            border-radius: 20px;
            padding: 24px 26px;
            margin-bottom: 18px;
            box-shadow: none;
            animation: cfFadeUp .45s ease both;
        }

        .cf-section:nth-of-type(2) { animation-delay: .05s; }
        .cf-section:nth-of-type(3) { animation-delay: .1s; }
        .cf-section:nth-of-type(4) { animation-delay: .15s; }

        .cf-section-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .cf-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            flex-shrink: 0;
            background: var(--rm-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--rm-dark);
        }

        .cf-icon svg {
            width: 16px;
            height: 16px;
        }

        .cf-section-title {
            font-weight: 600;
            font-size: 14.5px;
            margin: 0;
            color: var(--rm-dark);
            letter-spacing: -.005em;
        }

        .cf-section-sub {
            font-size: 12.5px;
            color: var(--rm-text-faint);
            margin: 1px 0 0;
            font-weight: 450;
        }

        .cf-field {
            margin-bottom: 18px;
        }

        .cf-label {
            display: block;
            font-size: 12.5px;
            font-weight: 590;
            color: var(--rm-text-soft);
            margin-bottom: 7px;
        }

        .cf .form-control,
        .cf .form-select {
            background: var(--rm-bg);
            border: 1px solid var(--rm-border);
            color: var(--rm-dark);
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 14px;
            font-weight: 450;
            width: 100%;
            box-sizing: border-box;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .cf .form-control::placeholder {
            color: var(--rm-text-faint);
        }

        .cf .form-control:focus,
        .cf .form-select:focus {
            background: var(--rm-surface);
            color: var(--rm-dark);
            border-color: var(--rm-primary);
            box-shadow: 0 0 0 4px var(--rm-primary-tint);
            outline: none;
        }

        /* ---- Validasi per-field ---- */
        .cf .form-control.is-invalid,
        .cf .form-select.is-invalid {
            border-color: var(--rm-danger);
            background: var(--rm-danger-tint);
        }

        .cf .invalid-feedback {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--rm-danger);
            margin-top: 6px;
            font-weight: 500;
        }

        .cf-pills.is-invalid .cf-pill-label {
            border-color: var(--rm-danger);
        }

        .cf select.form-select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238A8A8E' stroke-width='1.6' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 38px;
        }

        /* ---- Segmented pill control ---- */
        .cf-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .cf-pill-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .cf-pill-label {
            font-family: inherit;
            font-size: 13px;
            font-weight: 590;
            color: var(--rm-text-soft);
            background: var(--rm-bg);
            border: 1px solid var(--rm-border);
            border-radius: 980px;
            padding: 9px 16px;
            cursor: pointer;
            transition: all .18s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 38px;
        }

        .cf-pill-label:hover {
            border-color: var(--rm-text-soft);
            color: var(--rm-dark);
        }

        .cf-pill-input:checked+.cf-pill-label {
            color: #fff;
            background: var(--rm-primary);
            border-color: var(--rm-primary);
            box-shadow: none;
        }

        .cf-pill-input:focus-visible+.cf-pill-label {
            box-shadow: 0 0 0 4px var(--rm-primary-tint);
        }

        .cf-pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .cf-pill-input:checked+.cf-pill-label .cf-pill-dot {
            background: #fff;
        }

        .cf-status-tersedia .cf-pill-dot { color: var(--rm-success); }
        .cf-status-disewa .cf-pill-dot { color: var(--rm-accent); }
        .cf-status-maintenance .cf-pill-dot { color: var(--rm-danger); }

        /* ---- Plat nomor ---- */
        .cf-plate {
            display: flex;
            align-items: stretch;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--rm-border);
            transition: box-shadow .18s ease;
        }

        .cf-plate.is-invalid { border-color: var(--rm-danger); }

        .cf-plate-tag {
            /* Sengaja pakai --rm-fixed-dark (bukan --rm-dark) — badge plat
               nomor harus selalu gelap seperti plat asli, tidak boleh ikut
               berubah terang saat dark mode. */
            background: var(--rm-fixed-dark);
            color: #fff;
            font-size: 11px;
            font-weight: 650;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            flex-shrink: 0;
        }

        .cf-plate input {
            border: none;
            border-radius: 0;
            background: var(--rm-bg);
            color: var(--rm-dark);
            font-family: inherit;
            font-size: 16px;
            font-weight: 650;
            letter-spacing: 3px;
            text-align: center;
            text-transform: uppercase;
            padding: 12px 10px;
            width: 100%;
            box-shadow: none;
        }

        .cf-plate:has(input:focus) {
            box-shadow: 0 0 0 4px var(--rm-primary-tint);
        }

        .cf-plate input:focus {
            outline: none;
            background: var(--rm-surface);
        }

        .cf-plate input::placeholder {
            color: var(--rm-text-faint);
            letter-spacing: 2px;
        }

        /* ---- Harga ---- */
        .cf-price-wrap {
            position: relative;
        }

        .cf-price-prefix {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 650;
            color: var(--rm-text-soft);
            font-size: 13px;
            pointer-events: none;
        }

        .cf-price-wrap input {
            padding-left: 40px !important;
            font-weight: 600;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }

        /* ---- Upload foto ---- */
        .cf-upload {
            border: 1px dashed var(--rm-border);
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            background: var(--rm-bg);
            cursor: pointer;
            transition: border-color .18s ease, background .18s ease;
            margin: 0;
        }

        .cf-upload:hover {
            border-color: var(--rm-primary);
            background: var(--rm-primary-tint);
        }

        .cf-upload input[type=file] {
            display: none;
        }

        .cf-upload-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            flex-shrink: 0;
            background: var(--rm-surface);
            border: 1px solid var(--rm-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--rm-text-soft);
        }

        .cf-upload-icon svg {
            width: 18px;
            height: 18px;
        }

        .cf-upload-text strong {
            display: block;
            font-size: 13.5px;
            font-weight: 590;
            color: var(--rm-dark);
        }

        .cf-upload-text span {
            font-size: 12px;
            color: var(--rm-text-faint);
        }

        .cf-upload-filename {
            display: none;
            font-size: 12px;
            color: var(--rm-primary);
            font-weight: 600;
            margin-top: 4px;
        }

        /* ---- Preview card (kanan) ---- */
        .cf-preview-card {
            background: var(--rm-surface);
            border: 1px solid var(--rm-border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: none;
            animation: cfFadeUp .5s ease .1s both;
        }

        .cf-preview-photo {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background: var(--rm-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .cf-preview-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .cf-preview-photo-placeholder {
            color: var(--rm-text-faint);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            font-size: 12px;
        }
        
        .cf-preview-photo-placeholder svg {
            width: 32px;
            height: 32px;
        }

        .cf-preview-price {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0,0,0,.55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #fff;
            font-weight: 650;
            font-size: 12.5px;
            padding: 7px 13px;
            border-radius: 980px;
            box-shadow: none;
        }

        .cf-preview-price span {
            font-weight: 500;
            font-size: 10.5px;
            opacity: .85;
        }

        .cf-preview-body {
            padding: 20px 20px 22px;
        }

        .cf-preview-name {
            font-weight: 650;
            font-size: 16.5px;
            color: var(--rm-dark);
            margin: 0 0 3px;
            word-break: break-word;
            letter-spacing: -.01em;
        }

        .cf-preview-brand {
            font-size: 13px;
            color: var(--rm-text-soft);
            margin: 0 0 16px;
            font-weight: 450;
        }

        .cf-preview-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
        }

        .cf-preview-tag {
            font-size: 11px;
            font-weight: 590;
            color: var(--rm-text-soft);
            background: var(--rm-bg);
            border: 1px solid var(--rm-border);
            padding: 5px 11px;
            border-radius: 980px;
        }

        .cf-preview-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 590;
            padding: 6px 12px;
            border-radius: 980px;
            background: var(--rm-bg);
            color: var(--rm-dark);
            margin-bottom: 18px;
        }

        .cf-preview-status .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--rm-text-faint);
        }

        .cf-preview-status.st-tersedia .dot { background: var(--rm-success); }
        .cf-preview-status.st-disewa .dot { background: var(--rm-accent); }
        .cf-preview-status.st-maintenance .dot { background: var(--rm-danger); }

        /* ---- Tombol aksi ---- */
        .cf-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cf-btn-primary {
            position: relative;
            overflow: hidden;
            font-weight: 590;
            font-size: 14px;
            color: #fff;
            background: var(--rm-primary);
            border: none;
            border-radius: 980px;
            padding: 13px 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            box-shadow: none;
            transition: background .18s ease;
            cursor: pointer;
        }

        .cf-btn-primary:hover {
            color: #fff;
            background: var(--rm-primary-dark);
        }

        .cf-btn-primary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px var(--rm-primary-tint);
        }

        .cf-btn-primary:disabled {
            opacity: .75;
            cursor: not-allowed;
        }

        .cf-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: cfRipple .6s ease-out;
            pointer-events: none;
        }

        @keyframes cfRipple {
            to { transform: scale(2.6); opacity: 0; }
        }

        .cf-spinner {
            display: none;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: cfSpin 700ms linear infinite;
        }
        .cf-btn-primary.is-loading .cf-spinner { display: inline-block; }
        .cf-btn-primary.is-loading .cf-btn-label { opacity: .85; }

        @keyframes cfSpin { to { transform: rotate(360deg); } }

        .cf-btn-secondary {
            font-weight: 590;
            font-size: 14px;
            color: var(--rm-text-soft);
            background: var(--rm-surface);
            border: 1px solid var(--rm-border);
            border-radius: 980px;
            padding: 12px 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            transition: border-color .18s ease, color .18s ease;
            text-decoration: none;
        }

        .cf-btn-secondary:hover {
            color: var(--rm-dark);
            border-color: var(--rm-text-soft);
            background: var(--rm-surface);
        }

        .cf-btn-secondary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px var(--rm-primary-tint);
        }

        @media (max-width: 767px) {
            .cf-section {
                padding: 18px;
            }

            .cf-hero {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                padding: 20px;
            }
        }
    </style>

    <div class="cf-hero">
        <svg class="cf-hero-watermark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 0 4 0 2 2 0 0 0-4 0zM5 17V9l2-4h10l2 4v8" />
        </svg>
        <div class="cf-hero-left">
            <div class="cf-hero-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path
                        d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 0 4 0 2 2 0 0 0-4 0zM5 17V9l2-4h10l2 4v8" />
                </svg>
            </div>
            <div>
                <h2>Formulir Data Kendaraan</h2>
                <p>Lengkapi identitas, spesifikasi, dan harga sewa</p>
            </div>
        </div>
        <span class="cf-hero-pill">{{ !empty($car) ? 'Mode Edit' : 'Unit Baru' }}</span>
    </div>

    <div class="cf-split">
        {{-- ===== KIRI: FORM ===== --}}
        <div class="cf-col-form">

            {{-- ===== Informasi Dasar ===== --}}
            <div class="cf-section">
                <div class="cf-section-head">
                    <div class="cf-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <path d="M9 3v18M15 3v18M3 9h18M3 15h18" />
                        </svg>
                    </div>
                    <div>
                        <p class="cf-section-title">Informasi Dasar</p>
                        <p class="cf-section-sub">Identitas utama kendaraan</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 cf-field">
                        <label class="cf-label">Nama Mobil</label>
                        <input type="text" name="name" id="cfName" class="form-control @error('name') is-invalid @enderror"
                            placeholder="cth. Avanza Veloz" value="{{ old('name', $car->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 cf-field">
                        <label class="cf-label">Merek</label>
                        <input type="text" name="brand" id="cfBrand" class="form-control @error('brand') is-invalid @enderror"
                            placeholder="cth. Toyota" value="{{ old('brand', $car->brand ?? '') }}" required>
                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 cf-field">
                        <label class="cf-label">Tahun</label>
                        <input type="number" name="year" id="cfYear" class="form-control @error('year') is-invalid @enderror"
                            placeholder="2024" value="{{ old('year', $car->year ?? '') }}" required>
                        @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 cf-field">
                        <label class="cf-label">Plat Nomor</label>
                        <div class="cf-plate @error('license_plate') is-invalid @enderror">
                            <span class="cf-plate-tag">ID</span>
                            <input type="text" name="license_plate" placeholder="B 1234 ABC"
                                value="{{ old('license_plate', $car->license_plate ?? '') }}" required>
                        </div>
                        @error('license_plate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 cf-field">
                        <label class="cf-label">Kapasitas</label>
                        <input type="number" name="capacity" id="cfCapacity" class="form-control @error('capacity') is-invalid @enderror"
                            placeholder="Jumlah kursi" value="{{ old('capacity', $car->capacity ?? '') }}" required>
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ===== Spesifikasi Teknis ===== --}}
            <div class="cf-section">
                <div class="cf-section-head">
                    <div class="cf-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>
                    </div>
                    <div>
                        <p class="cf-section-title">Spesifikasi Teknis</p>
                        <p class="cf-section-sub">Transmisi dan bahan bakar</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 cf-field">
                        <label class="cf-label">Transmisi</label>
                        <div class="cf-pills @error('transmission') is-invalid @enderror" id="cfTransPills">
                            @foreach (['manual' => 'Manual', 'automatic' => 'Automatic'] as $value => $label)
                                <input class="cf-pill-input" type="radio" name="transmission"
                                    id="trans_{{ $value }}" value="{{ $value }}"
                                    {{ $curTransmission == $value ? 'checked' : '' }} required>
                                <label class="cf-pill-label" for="trans_{{ $value }}">{{ $label }}</label>
                            @endforeach
                        </div>
                        @error('transmission')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 cf-field">
                        <label class="cf-label">Bahan Bakar</label>
                        <div class="cf-pills @error('fuel_type') is-invalid @enderror" id="cfFuelPills">
                            @foreach (['bensin' => 'Bensin', 'diesel' => 'Diesel', 'electric' => 'Electric', 'hybrid' => 'Hybrid'] as $value => $label)
                                <input class="cf-pill-input" type="radio" name="fuel_type" id="fuel_{{ $value }}"
                                    value="{{ $value }}" {{ $curFuel == $value ? 'checked' : '' }} required>
                                <label class="cf-pill-label" for="fuel_{{ $value }}">{{ $label }}</label>
                            @endforeach
                        </div>
                        @error('fuel_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ===== Harga & Ketersediaan ===== --}}
            <div class="cf-section">
                <div class="cf-section-head">
                    <div class="cf-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                    <div>
                        <p class="cf-section-title">Harga &amp; Ketersediaan</p>
                        <p class="cf-section-sub">Tarif sewa dan status unit</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 cf-field">
                        <label class="cf-label">Harga per Hari</label>
                        <div class="cf-price-wrap">
                            <span class="cf-price-prefix">Rp</span>
                            <input type="number" step="1000" name="price_per_day" id="cfPrice" class="form-control @error('price_per_day') is-invalid @enderror"
                                placeholder="350000" value="{{ old('price_per_day', $car->price_per_day ?? '') }}"
                                required>
                        </div>
                        @error('price_per_day')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 cf-field">
                        <label class="cf-label">Status</label>
                        <div class="cf-pills @error('status') is-invalid @enderror" id="cfStatusPills">
                            @foreach ($statusLabelMap as $value => $label)
                                <input class="cf-pill-input" type="radio" name="status" id="status_{{ $value }}"
                                    value="{{ $value }}" {{ $curStatus == $value ? 'checked' : '' }} required>
                                <label class="cf-pill-label cf-status-{{ $value }}"
                                    for="status_{{ $value }}">
                                    <span class="cf-pill-dot"></span>{{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ===== Deskripsi & Foto ===== --}}
            <div class="cf-section">
                <div class="cf-section-head">
                    <div class="cf-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="M21 15l-5-5L5 21" />
                        </svg>
                    </div>
                    <div>
                        <p class="cf-section-title">Deskripsi &amp; Foto</p>
                        <p class="cf-section-sub">Detail tambahan dan tampilan visual</p>
                    </div>
                </div>

                <div class="cf-field">
                    <label class="cf-label">Deskripsi</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3"
                        placeholder="Tuliskan keunggulan atau catatan penting mengenai mobil ini...">{{ old('description', $car->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="cf-field mb-0">
                    <label class="cf-label">Foto Mobil</label>
                    <label for="cfPhotoInput" class="cf-upload">
                        <span class="cf-upload-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                        </span>
                        <span>
                            <span class="cf-upload-text">
                                <strong>Klik untuk unggah foto</strong>
                                <span>PNG atau JPG, disarankan rasio 4:3</span>
                            </span>
                            <span class="cf-upload-filename" id="cfUploadFilename"></span>
                        </span>
                        <input id="cfPhotoInput" type="file" name="photo" accept="image/*">
                    </label>
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- ===== KANAN: PREVIEW + TOMBOL ===== --}}
        <div class="cf-col-preview">
            <div class="cf-preview-card">
                <div class="cf-preview-photo">
                    <img id="cfPreviewImg"
                        @if (!empty($car) && $car->photo) src="{{ asset('storage/' . $car->photo) }}"
                            style="display:block;" @endif>
                    <span class="cf-preview-photo-placeholder" id="cfPreviewPlaceholder"
                        @if (!empty($car) && $car->photo) style="display:none;" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="M21 15l-5-5L5 21" />
                        </svg>
                        Belum ada foto
                    </span>
                    <span class="cf-preview-price" id="cfPreviewPrice">Rp 0<span>/hari</span></span>
                </div>
                <div class="cf-preview-body">
                    <p class="cf-preview-name" id="cfPreviewName">Nama Mobil</p>
                    <p class="cf-preview-brand" id="cfPreviewBrand">Merek &middot; Tahun</p>

                    <div class="cf-preview-tags">
                        <span class="cf-preview-tag" id="cfPreviewTrans">Transmisi</span>
                        <span class="cf-preview-tag" id="cfPreviewFuel">Bahan bakar</span>
                        <span class="cf-preview-tag" id="cfPreviewCapacity">Kapasitas</span>
                    </div>

                    <span class="cf-preview-status" id="cfPreviewStatus">
                        <span class="dot"></span><span id="cfPreviewStatusText">Status</span>
                    </span>

                    <div class="cf-actions">
                        <button type="submit" class="cf-btn-primary" id="cfSubmitBtn">
                            <span class="cf-spinner"></span>
                            <span class="cf-btn-label" style="display:inline-flex; align-items:center; gap:8px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                    <polyline points="17 21 17 13 7 13 7 21" />
                                    <polyline points="7 3 7 8 15 8" />
                                </svg>
                                {{ !empty($car) ? 'Simpan Pembaruan' : 'Simpan Mobil' }}
                            </span>
                        </button>
                        <a href="{{ route('admin.mobil.index') }}" class="cf-btn-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var $ = function (id) { return document.getElementById(id); };

        var photoInput = $('cfPhotoInput');
        var previewImg = $('cfPreviewImg');
        var previewPlaceholder = $('cfPreviewPlaceholder');
        var uploadFilename = $('cfUploadFilename');
        if (photoInput) {
            photoInput.addEventListener('change', function (e) {
                var file = e.target.files[0];
                if (file) {
                    previewImg.src = URL.createObjectURL(file);
                    previewImg.style.display = 'block';
                    previewPlaceholder.style.display = 'none';
                    if (uploadFilename) {
                        uploadFilename.textContent = file.name;
                        uploadFilename.style.display = 'block';
                    }
                }
            });
        }

        var plateInput = document.querySelector('.cf-plate input');
        if (plateInput) {
            plateInput.addEventListener('input', function (e) {
                e.target.value = e.target.value.toUpperCase();
            });
        }

        function fmtRupiah(n) {
            n = parseInt(n || 0, 10);
            if (isNaN(n)) n = 0;
            return 'Rp ' + n.toLocaleString('id-ID');
        }

        function updatePreview() {
            var name = $('cfName').value.trim();
            var brand = $('cfBrand').value.trim();
            var year = $('cfYear').value.trim();
            var capacity = $('cfCapacity').value.trim();
            var price = $('cfPrice').value.trim();
            var trans = document.querySelector('input[name=transmission]:checked');
            var fuel = document.querySelector('input[name=fuel_type]:checked');
            var status = document.querySelector('input[name=status]:checked');

            $('cfPreviewName').textContent = name || 'Nama Mobil';
            $('cfPreviewBrand').textContent = (brand || 'Merek') + (year ? ' \u00B7 ' + year : '');
            $('cfPreviewPrice').innerHTML = fmtRupiah(price) + '<span>/hari</span>';
            $('cfPreviewTrans').textContent = trans ? trans.nextElementSibling.textContent : 'Transmisi';
            $('cfPreviewFuel').textContent = fuel ? fuel.nextElementSibling.textContent : 'Bahan bakar';
            $('cfPreviewCapacity').textContent = capacity ? capacity + ' Kursi' : 'Kapasitas';

            var statusBadge = $('cfPreviewStatus');
            statusBadge.className = 'cf-preview-status';
            if (status) {
                statusBadge.classList.add('st-' + status.value);
                $('cfPreviewStatusText').textContent = status.nextElementSibling.textContent.trim();
            } else {
                $('cfPreviewStatusText').textContent = 'Status';
            }
        }

        ['cfName', 'cfBrand', 'cfYear', 'cfCapacity', 'cfPrice'].forEach(function (id) {
            var el = $(id);
            if (el) el.addEventListener('input', updatePreview);
        });
        ['cfTransPills', 'cfFuelPills', 'cfStatusPills'].forEach(function (id) {
            var el = $(id);
            if (el) el.addEventListener('change', updatePreview);
        });

        updatePreview();

        // Loading state saat submit — mencegah double-submit.
        var submitBtn = $('cfSubmitBtn');
        var form = submitBtn ? submitBtn.closest('form') : null;
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.classList.add('is-loading');
                submitBtn.disabled = true;
            });

            // Ripple effect micro-interaction, tidak memengaruhi proses submit.
            submitBtn.addEventListener('click', function (e) {
                var rect = submitBtn.getBoundingClientRect();
                var ripple = document.createElement('span');
                var size = Math.max(rect.width, rect.height);
                ripple.className = 'cf-ripple';
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                submitBtn.appendChild(ripple);
                setTimeout(function () { ripple.remove(); }, 650);
            });
        }
    })();
</script>