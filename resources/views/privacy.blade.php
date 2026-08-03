@extends('layouts.app')

@section('title', 'Kebijakan Privasi — DriveX')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════
       PRIVACY PAGE — Premium Emerald Design
       (shares design language with terms.blade.php)
    ═══════════════════════════════════════════════ */
        .pv {
            font-family: var(--font-body);
            color: var(--navy);
        }

        /* ── Hero ── */
        .pv-hero {
            background: linear-gradient(135deg, #0A1628 0%, #0F2240 50%, #0F3A35 100%);
            padding: 80px 0 100px;
            position: relative;
            overflow: hidden;
        }

        .pv-hero-inner {
            width: 100%;
            max-width: 1400px;
            margin: 0;
            padding: 0 40px;
        }

        @media (min-width: 992px) {

            .pv-hero .col-lg-5 {
                display: flex;
                justify-content: flex-end;
                align-items: flex-start;
            }

            .pv-hero-card {
                margin-top: -20px;
                /* naik sedikit */
                margin-right: 50px;
                /* geser ke kanan */
            }

        }

        @media (max-width:991px) {
            .pv-hero-inner {
                padding: 0 20px;
            }
        }

        .pv-hero::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(15, 118, 110, .3), transparent 65%);
            pointer-events: none;
        }

        .pv-hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, .12), transparent 70%);
            pointer-events: none;
        }

        .pv-hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
            background-size: 56px 56px;
            pointer-events: none;
        }

        .pv-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--em-2);
            background: rgba(20, 184, 166, .12);
            border: 1px solid rgba(20, 184, 166, .28);
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 20px;
            margin-left: 30px;
        }

        .pv-hero-eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--em-2);
            box-shadow: 0 0 0 3px rgba(20, 184, 166, .25);
        }

        .pv-hero-title {
            font-family: var(--font-display);
            font-weight: 900;
            font-size: clamp(38px, 5vw, 64px);
            color: #fff;
            line-height: 1.1;
            letter-spacing: -.03em;
            margin: 0 0 16px;
            text-align: left;
            padding-left: 30px;
        }

        .pv-hero-title span {
            color: var(--em-2);
        }

        .pv-hero-desc {
            font-size: clamp(15px, 1.6vw, 17px);
            color: rgba(255, 255, 255, .68);
            line-height: 1.8;
            margin: 0 0 32px;
            padding-left: 30px;
            max-width: 620px;
        }

        .pv-hero-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: flex-start;
            padding-left: 30px;
        }

        .pv-hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            color: rgba(255, 255, 255, .6);
        }

        .pv-hero-chip i {
            color: var(--em-2);
            font-size: 14px;
        }

        .pv-hero-card {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 28px;
            padding: 36px;
            backdrop-filter: blur(8px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            text-align: center;
            max-width: 430px;
            min-height: 280px;
            margin-top: 30px;
        }

        .pv-hero-icon {
            width: 80px;
            height: 80px;
            border-radius: 22px;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: #fff;
            box-shadow: 0 16px 40px -8px rgba(15, 118, 110, .6);
        }

        .pv-hero-card-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 18px;
            color: #fff;
        }

        .pv-hero-card-sub {
            font-size: 13px;
            color: rgba(255, 255, 255, .55);
        }

        /* ── Wave separator ── */
        .pv-wave {
            margin-top: -2px;
            line-height: 0;
            background: var(--bg);
        }

        .pv-wave svg {
            display: block;
            width: 100%;
        }

        /* ── Layout ── */
        .pv-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 48px;
            max-width: 1600px;
            width: 100%;
            margin: 0 auto;
            padding: 80px 60px;
        }

        @media (max-width: 991px) {
            .pv-layout {
                grid-template-columns: 1fr;
                padding: 40px 16px 60px;
                gap: 24px;
            }

            .pv-sidebar {
                position: static;
                order: -1;
            }
        }

        @media (max-width: 575px) {
            .pv-hero {
                padding: 90px 0 110px;
            }

            .pv-hero-meta {
                gap: 12px;
            }

            .pv-section-head {
                padding: 16px 18px;
                gap: 10px;
            }

            .pv-section-body {
                padding: 18px;
            }

            .pv-note {
                flex-direction: column;
                padding: 22px;
            }
        }

        /* ── Section cards ── */
        .pv-section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-xl);
            overflow: hidden;
            box-shadow: var(--sh-sm);
            margin-bottom: 20px;
            transition: box-shadow .2s ease, transform .2s ease;
            opacity: 0;
            transform: translateY(18px);
        }

        .pv-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .pv-section:hover {
            box-shadow: var(--sh-md);
        }

        .pv-section-head {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .pv-section-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .pv-section-icon.em {
            background: var(--em-3);
            color: var(--em);
        }

        .pv-section-icon.amber {
            background: rgba(245, 158, 11, .1);
            color: #D97706;
        }

        .pv-section-icon.blue {
            background: rgba(59, 130, 246, .1);
            color: #2563EB;
        }

        .pv-section-icon.red {
            background: rgba(239, 68, 68, .1);
            color: #DC2626;
        }

        .pv-section-icon.green {
            background: rgba(34, 197, 94, .1);
            color: #16A34A;
        }

        .pv-section-icon.purple {
            background: rgba(147, 51, 234, .1);
            color: #9333EA;
        }

        .pv-section-icon.slate {
            background: rgba(100, 116, 139, .12);
            color: #475569;
        }

        .pv-section-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            color: var(--navy);
            margin: 0;
        }

        .pv-section-num {
            margin-left: auto;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
        }

        .pv-section-body {
            padding: 22px 24px;
        }

        .pv-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .pv-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14.5px;
            color: var(--navy);
            line-height: 1.7;
        }

        .pv-list li::before {
            content: '';
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--em);
            flex-shrink: 0;
            margin-top: 8px;
        }

        /* Data-type badges (used in "Data yang Kami Kumpulkan") */
        .pv-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .pv-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--em);
            background: var(--em-3);
            border: 1px solid rgba(15, 118, 110, .18);
            padding: 6px 12px;
            border-radius: 999px;
        }

        .pv-badge i {
            font-size: 13px;
        }

        /* ── Note / closing banner ── */
        .pv-note {
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            border-radius: var(--r-xl);
            padding: 28px 28px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .5s ease, transform .5s ease;
        }

        .pv-note.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .pv-note::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .1), transparent 55%);
            pointer-events: none;
        }

        .pv-note-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
        }

        .pv-note-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 17px;
            color: #fff;
            margin: 0 0 7px;
        }

        .pv-note-desc {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .8);
            margin: 0;
            line-height: 1.7;
        }

        /* ── Sidebar ── */
        .pv-sidebar {
            position: sticky;
            top: 90px;
        }

        .pv-sidebar-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-xl);
            overflow: hidden;
            box-shadow: var(--sh-sm);
            margin-bottom: 16px;
        }

        .pv-sidebar-header {
            background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
        }

        .pv-sidebar-header::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(15, 118, 110, .3), transparent 70%);
            pointer-events: none;
        }

        .pv-sidebar-header-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 14px;
            color: #fff;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .pv-sidebar-header-sub {
            font-size: 11.5px;
            color: rgba(255, 255, 255, .55);
            margin-top: 3px;
            position: relative;
            z-index: 1;
        }

        .pv-sidebar-body {
            padding: 18px 20px;
        }

        .pv-toc-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 11px;
            border-radius: 10px;
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            transition: all .18s ease;
            margin-bottom: 2px;
        }

        .pv-toc-item:hover,
        .pv-toc-item.active {
            background: var(--em-3);
            color: var(--em);
        }

        .pv-toc-item i {
            font-size: 13px;
            flex-shrink: 0;
        }

        .pv-toc-num {
            margin-left: auto;
            font-size: 10px;
            font-weight: 700;
            color: var(--muted);
            background: var(--bg);
            padding: 2px 7px;
            border-radius: 999px;
        }

        .pv-info-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pv-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }

        .pv-info-item i {
            color: var(--em);
            font-size: 14px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .pv-cta-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--em), var(--em-deep));
            color: #fff;
            border: none;
            border-radius: var(--r-md);
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 10px 28px -8px var(--em-glow);
            transition: transform .22s var(--ease), box-shadow .22s var(--ease);
            position: relative;
            overflow: hidden;
        }

        .pv-cta-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .12), transparent 55%);
            pointer-events: none;
        }

        .pv-cta-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 16px 36px -10px var(--em-glow);
        }

        .pv-doc-link {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--navy);
            text-decoration: none;
            padding: 9px 12px;
            border-radius: 10px;
            transition: background .15s ease;
        }

        .pv-doc-link:hover,
        .pv-doc-link:focus-visible {
            background: var(--bg);
            color: var(--navy);
        }

        /* ── Accessibility ── */
        .pv a:focus-visible,
        .pv button:focus-visible,
        .pv-cta-btn:focus-visible,
        .pv-toc-item:focus-visible {
            outline: 2px solid var(--em-2);
            outline-offset: 3px;
            border-radius: 8px;
        }

        @media (prefers-reduced-motion: reduce) {

            .pv-section,
            .pv-note {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="pv">

        {{-- ══ HERO ══ --}}
        <section class="pv-hero" aria-labelledby="pv-hero-title">
            <div class="pv-hero-grid" aria-hidden="true"></div>
            <div class="pv-hero-inner position-relative" style="z-index:1;">
                <div class="row align-items-start g-5">
                    <div class="col-lg-7">
                        <div class="pv-hero-eyebrow">
                            <i class="bi bi-shield-lock-fill" aria-hidden="true"></i> Perlindungan Data
                        </div>
                        <h1 class="pv-hero-title" id="pv-hero-title">
                            Kebijakan <span>Privasi</span><br>&amp; Perlindungan Data
                        </h1>
                        <p class="pv-hero-desc">
                            Kami menghargai kepercayaan Anda. Halaman ini menjelaskan data apa saja yang kami
                            kumpulkan, bagaimana kami menggunakannya, dan hak yang Anda miliki sebagai pengguna
                            layanan DriveX.
                        </p>
                        <div class="pv-hero-meta">
                            <div class="pv-hero-chip"><i class="bi bi-calendar3" aria-hidden="true"></i> Berlaku sejak Jan
                                2024</div>
                            <div class="pv-hero-chip"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> 6 Bagian
                                Kebijakan</div>
                            <div class="pv-hero-chip"><i class="bi bi-lock-fill" aria-hidden="true"></i> Data Terenkripsi
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="pv-hero-card">
                            <div class="pv-hero-icon" aria-hidden="true"><i class="bi bi-shield-lock-fill"></i></div>
                            <div class="pv-hero-card-title">Privasi Anda, Prioritas Kami</div>
                            <div class="pv-hero-card-sub">Sesuai dengan UU Perlindungan Data Pribadi</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Wave --}}
        <div class="pv-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="var(--bg, #F8FAFC)" />
            </svg>
        </div>

        {{-- ══ BODY ══ --}}
        <div style="background:var(--bg);">
            <div class="pv-layout">

                {{-- ═════ MAIN CONTENT ═════ --}}
                <main aria-label="Isi kebijakan privasi">

                    {{-- 1. Data yang Kami Kumpulkan --}}
                    <section class="pv-section" id="data-dikumpulkan" aria-labelledby="data-dikumpulkan-title">
                        <div class="pv-section-head">
                            <div class="pv-section-icon em" aria-hidden="true"><i class="bi bi-collection-fill"></i></div>
                            <h2 class="pv-section-title" id="data-dikumpulkan-title">Data yang Kami Kumpulkan</h2>
                            <span class="pv-section-num">Bagian 1</span>
                        </div>
                        <div class="pv-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Untuk memproses pemesanan dan menjaga keamanan transaksi, kami mengumpulkan
                                beberapa jenis data berikut:
                            </p>
                            <ul class="pv-list">
                                <li>Data identitas: nama lengkap, nomor KTP, dan nomor SIM sesuai dokumen yang diunggah.
                                </li>
                                <li>Data kontak: nomor telepon, alamat email, dan alamat domisili.</li>
                                <li>Data transaksi: riwayat pemesanan, metode pembayaran, dan bukti transfer.</li>
                                <li>Data teknis: alamat IP, jenis perangkat, dan browser saat mengakses website.</li>
                                <li>Data lokasi: lokasi pengambilan dan pengembalian kendaraan yang dipilih.</li>
                            </ul>
                            <div class="pv-badges">
                                <span class="pv-badge"><i class="bi bi-person-vcard"></i> Identitas</span>
                                <span class="pv-badge"><i class="bi bi-telephone"></i> Kontak</span>
                                <span class="pv-badge"><i class="bi bi-credit-card"></i> Transaksi</span>
                                <span class="pv-badge"><i class="bi bi-cpu"></i> Teknis</span>
                                <span class="pv-badge"><i class="bi bi-geo-alt"></i> Lokasi</span>
                            </div>
                        </div>
                    </section>

                    {{-- 2. Penggunaan Data --}}
                    <section class="pv-section" id="penggunaan-data" aria-labelledby="penggunaan-data-title">
                        <div class="pv-section-head">
                            <div class="pv-section-icon blue" aria-hidden="true"><i class="bi bi-gear-fill"></i></div>
                            <h2 class="pv-section-title" id="penggunaan-data-title">Bagaimana Kami Menggunakan Data</h2>
                            <span class="pv-section-num">Bagian 2</span>
                        </div>
                        <div class="pv-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Data yang kami kumpulkan digunakan semata-mata untuk mendukung operasional
                                layanan penyewaan kendaraan:
                            </p>
                            <ul class="pv-list">
                                <li>Memverifikasi identitas dan kelayakan penyewa sebelum proses penyewaan disetujui.</li>
                                <li>Memproses pembayaran dan mengonfirmasi status pemesanan kendaraan.</li>
                                <li>Menghubungi penyewa terkait konfirmasi, pengingat, atau perubahan jadwal sewa.</li>
                                <li>Meningkatkan kualitas layanan berdasarkan analisis penggunaan website secara agregat.
                                </li>
                                <li>Mencegah kecurangan, penyalahgunaan akun, atau aktivitas transaksi yang mencurigakan.
                                </li>
                            </ul>
                        </div>
                    </section>

                    {{-- 3. Berbagi Data dengan Pihak Ketiga --}}
                    <section class="pv-section" id="berbagi-data" aria-labelledby="berbagi-data-title">
                        <div class="pv-section-head">
                            <div class="pv-section-icon amber" aria-hidden="true"><i class="bi bi-share-fill"></i></div>
                            <h2 class="pv-section-title" id="berbagi-data-title">Berbagi Data dengan Pihak Ketiga</h2>
                            <span class="pv-section-num">Bagian 3</span>
                        </div>
                        <div class="pv-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Kami tidak menjual data pribadi Anda. Data hanya dibagikan dalam situasi terbatas berikut:
                            </p>
                            <ul class="pv-list">
                                <li>Kepada penyedia layanan pembayaran untuk memverifikasi transaksi yang sah.</li>
                                <li>Kepada pihak asuransi apabila terjadi klaim kerusakan atau kecelakaan kendaraan.</li>
                                <li>Kepada pihak berwenang apabila diwajibkan oleh proses hukum yang berlaku.</li>
                                <li>Tidak pernah dibagikan kepada pihak ketiga untuk kepentingan pemasaran tanpa
                                    persetujuan.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- 4. Keamanan Data --}}
                    <section class="pv-section" id="keamanan-data" aria-labelledby="keamanan-data-title">
                        <div class="pv-section-head">
                            <div class="pv-section-icon green" aria-hidden="true"><i class="bi bi-shield-fill-check"></i>
                            </div>
                            <h2 class="pv-section-title" id="keamanan-data-title">Keamanan Data</h2>
                            <span class="pv-section-num">Bagian 4</span>
                        </div>
                        <div class="pv-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Kami menerapkan langkah-langkah teknis dan organisasi untuk melindungi data Anda:
                            </p>
                            <ul class="pv-list">
                                <li>Enkripsi data sensitif saat penyimpanan maupun transmisi melalui koneksi HTTPS.</li>
                                <li>Pembatasan akses internal — hanya staf yang berwenang dapat mengakses data penyewa.</li>
                                <li>Pemantauan sistem secara berkala untuk mendeteksi aktivitas yang tidak sah.</li>
                                <li>Dokumen identitas disimpan dengan akses terbatas dan dihapus sesuai kebijakan retensi
                                    data.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- 5. Cookie & Teknologi Pelacakan --}}
                    <section class="pv-section" id="cookie" aria-labelledby="cookie-title">
                        <div class="pv-section-head">
                            <div class="pv-section-icon purple" aria-hidden="true"><i class="bi bi-cookie"></i></div>
                            <h2 class="pv-section-title" id="cookie-title">Cookie &amp; Teknologi Pelacakan</h2>
                            <span class="pv-section-num">Bagian 5</span>
                        </div>
                        <div class="pv-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Website kami menggunakan cookie untuk meningkatkan pengalaman pengguna:
                            </p>
                            <ul class="pv-list">
                                <li>Cookie sesi untuk menjaga status login dan keranjang pemesanan tetap aktif.</li>
                                <li>Cookie preferensi untuk mengingat pilihan bahasa dan filter pencarian kendaraan.</li>
                                <li>Cookie analitik untuk memahami pola penggunaan website secara anonim dan agregat.</li>
                                <li>Anda dapat menonaktifkan cookie melalui pengaturan browser, meski beberapa fitur mungkin
                                    terbatas.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- 6. Hak Anda sebagai Pengguna --}}
                    <section class="pv-section" id="hak-pengguna" aria-labelledby="hak-pengguna-title">
                        <div class="pv-section-head">
                            <div class="pv-section-icon slate" aria-hidden="true"><i class="bi bi-person-badge-fill"></i>
                            </div>
                            <h2 class="pv-section-title" id="hak-pengguna-title">Hak Anda sebagai Pengguna</h2>
                            <span class="pv-section-num">Bagian 6</span>
                        </div>
                        <div class="pv-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Sesuai dengan prinsip perlindungan data pribadi, Anda berhak untuk:
                            </p>
                            <ul class="pv-list">
                                <li>Meminta akses dan salinan data pribadi yang kami simpan tentang Anda.</li>
                                <li>Meminta koreksi apabila terdapat data yang tidak akurat atau sudah tidak berlaku.</li>
                                <li>Meminta penghapusan data pribadi, kecuali data yang wajib disimpan untuk kepatuhan
                                    hukum.</li>
                                <li>Menarik persetujuan penggunaan data untuk keperluan komunikasi pemasaran kapan saja.
                                </li>
                                <li>Mengajukan keluhan terkait pengelolaan data melalui kontak resmi yang tercantum di
                                    website.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- Closing note --}}
                    <div class="pv-note" role="note" aria-label="Perubahan kebijakan privasi">
                        <div class="pv-note-icon" aria-hidden="true"><i class="bi bi-info-circle-fill"></i></div>
                        <div>
                            <div class="pv-note-title">Perubahan Kebijakan</div>
                            <p class="pv-note-desc">
                                Kebijakan privasi ini dapat diperbarui sewaktu-waktu mengikuti perubahan regulasi
                                atau layanan kami. Perubahan signifikan akan diinformasikan melalui website atau
                                email terdaftar. Dengan terus menggunakan layanan kami, Anda dianggap menyetujui
                                kebijakan privasi versi terbaru.
                            </p>
                        </div>
                    </div>

                </main>

                {{-- ═════ SIDEBAR ═════ --}}
                <aside class="pv-sidebar" aria-label="Navigasi dan informasi tambahan">

                    {{-- Table of Contents --}}
                    <nav class="pv-sidebar-card" aria-label="Daftar isi">
                        <div class="pv-sidebar-header">
                            <div class="pv-sidebar-header-title">Daftar Isi</div>
                            <div class="pv-sidebar-header-sub">6 bagian dalam dokumen ini</div>
                        </div>
                        <div class="pv-sidebar-body">
                            <a href="#data-dikumpulkan" class="pv-toc-item">
                                <i class="bi bi-collection-fill" style="color:var(--em);" aria-hidden="true"></i>
                                Data yang Dikumpulkan
                                <span class="pv-toc-num">1</span>
                            </a>
                            <a href="#penggunaan-data" class="pv-toc-item">
                                <i class="bi bi-gear-fill" style="color:#2563EB;" aria-hidden="true"></i>
                                Penggunaan Data
                                <span class="pv-toc-num">2</span>
                            </a>
                            <a href="#berbagi-data" class="pv-toc-item">
                                <i class="bi bi-share-fill" style="color:#D97706;" aria-hidden="true"></i>
                                Berbagi Data
                                <span class="pv-toc-num">3</span>
                            </a>
                            <a href="#keamanan-data" class="pv-toc-item">
                                <i class="bi bi-shield-fill-check" style="color:#16A34A;" aria-hidden="true"></i>
                                Keamanan Data
                                <span class="pv-toc-num">4</span>
                            </a>
                            <a href="#cookie" class="pv-toc-item">
                                <i class="bi bi-cookie" style="color:#9333EA;" aria-hidden="true"></i>
                                Cookie & Pelacakan
                                <span class="pv-toc-num">5</span>
                            </a>
                            <a href="#hak-pengguna" class="pv-toc-item">
                                <i class="bi bi-person-badge-fill" style="color:#475569;" aria-hidden="true"></i>
                                Hak Pengguna
                                <span class="pv-toc-num">6</span>
                            </a>
                        </div>
                    </nav>

                    {{-- Info Card --}}
                    <div class="pv-sidebar-card">
                        <div class="pv-sidebar-body">
                            <p
                                style="font-family:var(--font-display);font-weight:700;font-size:14px;color:var(--navy);margin-bottom:14px;">
                                <i class="bi bi-info-circle-fill" style="color:var(--em);margin-right:6px;"
                                    aria-hidden="true"></i>
                                Informasi Penting
                            </p>
                            <div class="pv-info-list">
                                <div class="pv-info-item">
                                    <i class="bi bi-lock-fill" aria-hidden="true"></i>
                                    Data Anda dienkripsi dan tidak pernah dijual ke pihak ketiga
                                </div>
                                <div class="pv-info-item">
                                    <i class="bi bi-eye-slash-fill" aria-hidden="true"></i>
                                    Anda dapat meminta penghapusan data kapan saja
                                </div>
                                <div class="pv-info-item">
                                    <i class="bi bi-envelope-check-fill" aria-hidden="true"></i>
                                    Ajukan permintaan data melalui email resmi kami
                                </div>
                                <div class="pv-info-item">
                                    <i class="bi bi-headset" aria-hidden="true"></i>
                                    Hubungi admin jika ada pertanyaan seputar privasi
                                </div>
                                <div class="pv-info-item">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                    Customer service tersedia 24/7 via WhatsApp
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <a href="{{ route('public.cars.index') }}" class="pv-cta-btn">
                        <i class="bi bi-car-front-fill" aria-hidden="true"></i>
                        Mulai Sewa Sekarang
                    </a>

                    {{-- Other links --}}
                    <div class="pv-sidebar-card" style="margin-top:16px;">
                        <div class="pv-sidebar-body" style="padding-top:16px;padding-bottom:16px;">
                            <p
                                style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:12px;">
                                Dokumen Lainnya</p>
                            <nav style="display:flex;flex-direction:column;gap:6px;" aria-label="Dokumen lainnya">
                                <a href="{{ route('terms') }}" class="pv-doc-link">
                                    <i class="bi bi-file-earmark-text" style="color:var(--em);font-size:14px;"
                                        aria-hidden="true"></i>
                                    Syarat &amp; Ketentuan
                                </a>
                                <a href="{{ route('faq') }}" class="pv-doc-link">
                                    <i class="bi bi-question-circle" style="color:var(--em);font-size:14px;"
                                        aria-hidden="true"></i>
                                    FAQ
                                </a>
                                <a href="{{ route('public.about') }}" class="pv-doc-link">
                                    <i class="bi bi-building" style="color:var(--em);font-size:14px;"
                                        aria-hidden="true"></i>
                                    Tentang Kami
                                </a>
                            </nav>
                        </div>
                    </div>

                </aside>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            /* Table of Contents active highlighting on scroll */
            (function () {
                var sections = ['data-dikumpulkan', 'penggunaan-data', 'berbagi-data', 'keamanan-data', 'cookie', 'hak-pengguna'];
                var links = {};
                sections.forEach(function (id) {
                    links[id] = document.querySelector('a[href="#' + id + '"]');
                });

                function onScroll() {
                    var scrollY = window.scrollY + 120;
                    var active = null;
                    sections.forEach(function (id) {
                        var el = document.getElementById(id);
                        if (el && el.offsetTop <= scrollY) active = id;
                    });
                    sections.forEach(function (id) {
                        if (links[id]) {
                            links[id].classList.toggle('active', id === active);
                        }
                    });
                }

                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            })();

            /* Scroll-reveal fade-up for section cards and the closing note */
            (function () {
                var targets = document.querySelectorAll('.pv-section, .pv-note');
                if (!('IntersectionObserver' in window)) {
                    targets.forEach(function (el) { el.classList.add('is-visible'); });
                    return;
                }
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry, i) {
                        if (entry.isIntersecting) {
                            setTimeout(function () {
                                entry.target.classList.add('is-visible');
                            }, i * 60);
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

                targets.forEach(function (el) { observer.observe(el); });
            })();
        </script>
    @endpush
@endsection