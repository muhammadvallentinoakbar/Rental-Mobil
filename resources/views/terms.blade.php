@extends('layouts.app')

@section('title', 'Syarat & Ketentuan — DriveX')

@push('styles')
    <style>
        /* ═══════════════════════════════════════════════
               TERMS PAGE — Premium Emerald Design
            ═══════════════════════════════════════════════ */
        .tc {
            font-family: var(--font-body);
            color: var(--navy);
        }

        /* ── Hero ── */
        .tc-hero {
            background: linear-gradient(135deg, #0A1628 0%, #0F2240 50%, #0F3A35 100%);
            padding: 80px 0 100px;
            position: relative;
            overflow: hidden;
        }

        .tc-hero::before {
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

        .tc-hero::after {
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

        .tc-hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .03) 1px, transparent 1px);
            background-size: 56px 56px;
            pointer-events: none;
        }

        .tc-hero-eyebrow {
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
        }

        .tc-hero-eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--em-2);
            box-shadow: 0 0 0 3px rgba(20, 184, 166, .25);
        }

        .tc-hero-title {
            font-family: var(--font-display);
            font-weight: 900;
            font-size: clamp(32px, 5.5vw, 60px);
            color: #fff;
            line-height: 1.12;
            letter-spacing: -.03em;
            margin: 0 0 16px;
        }

        .tc-hero-title span {
            color: var(--em-2);
        }

        .tc-hero-desc {
            font-size: clamp(15px, 1.6vw, 17px);
            color: rgba(255, 255, 255, .68);
            max-width: 520px;
            line-height: 1.8;
            margin: 0 0 32px;
        }

        .tc-hero-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .tc-hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            color: rgba(255, 255, 255, .6);
        }

        .tc-hero-chip i {
            color: var(--em-2);
            font-size: 14px;
        }

        /* Hero icon card */
        .tc-hero-card {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 24px;
            padding: 36px;
            backdrop-filter: blur(8px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            text-align: center;
        }

        .tc-hero-icon {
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

        .tc-hero-card-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 18px;
            color: #fff;
        }

        .tc-hero-card-sub {
            font-size: 13px;
            color: rgba(255, 255, 255, .55);
        }

        /* ── Wave separator ── */
        .tc-wave {
            margin-top: -2px;
            line-height: 0;
            background: var(--bg);
        }

        .tc-wave svg {
            display: block;
            width: 100%;
        }

        /* ── Layout ── */
        .tc-layout {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 32px;
            align-items: start;
            max-width: 1060px;
            margin: 0 auto;
            padding: 52px 16px 80px;
        }

        @media (max-width: 991px) {
            .tc-layout {
                grid-template-columns: 1fr;
                padding: 40px 16px 60px;
                gap: 24px;
            }

            .tc-sidebar {
                position: static;
                order: -1;
            }
        }

        @media (max-width: 575px) {
            .tc-hero {
                padding: 56px 0 72px;
            }

            .tc-hero-meta {
                gap: 12px;
            }

            .tc-section-head {
                padding: 16px 18px;
                gap: 10px;
            }

            .tc-section-body {
                padding: 18px;
            }

            .tc-agree {
                flex-direction: column;
                padding: 22px;
            }
        }

        /* ── Section cards ── */
        .tc-section {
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

        .tc-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .tc-section:hover {
            box-shadow: var(--sh-md);
        }

        .tc-section-head {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .tc-section-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .tc-section-icon.em {
            background: var(--em-3);
            color: var(--em);
        }

        .tc-section-icon.amber {
            background: rgba(245, 158, 11, .1);
            color: #D97706;
        }

        .tc-section-icon.blue {
            background: rgba(59, 130, 246, .1);
            color: #2563EB;
        }

        .tc-section-icon.red {
            background: rgba(239, 68, 68, .1);
            color: #DC2626;
        }

        .tc-section-icon.green {
            background: rgba(34, 197, 94, .1);
            color: #16A34A;
        }

        .tc-section-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            color: var(--navy);
            margin: 0;
        }

        .tc-section-num {
            margin-left: auto;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
        }

        .tc-section-body {
            padding: 22px 24px;
        }

        /* List items */
        .tc-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tc-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14.5px;
            color: var(--navy);
            line-height: 1.7;
        }

        .tc-list li::before {
            content: '';
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--em);
            flex-shrink: 0;
            margin-top: 8px;
        }

        /* ── Agreement banner ── */
        .tc-agree {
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

        .tc-agree.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .tc-agree::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .1), transparent 55%);
            pointer-events: none;
        }

        .tc-agree-icon {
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

        .tc-agree-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 17px;
            color: #fff;
            margin: 0 0 7px;
        }

        .tc-agree-desc {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .8);
            margin: 0;
            line-height: 1.7;
        }

        /* ── Sidebar ── */
        .tc-sidebar {
            position: sticky;
            top: 90px;
        }

        .tc-sidebar-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-xl);
            overflow: hidden;
            box-shadow: var(--sh-sm);
            margin-bottom: 16px;
        }

        .tc-sidebar-header {
            background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
        }

        .tc-sidebar-header::before {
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

        .tc-sidebar-header-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 14px;
            color: #fff;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .tc-sidebar-header-sub {
            font-size: 11.5px;
            color: rgba(255, 255, 255, .55);
            margin-top: 3px;
            position: relative;
            z-index: 1;
        }

        .tc-sidebar-body {
            padding: 18px 20px;
        }

        .tc-toc-item {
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

        .tc-toc-item:hover,
        .tc-toc-item.active {
            background: var(--em-3);
            color: var(--em);
        }

        .tc-toc-item i {
            font-size: 13px;
            flex-shrink: 0;
        }

        .tc-toc-num {
            margin-left: auto;
            font-size: 10px;
            font-weight: 700;
            color: var(--muted);
            background: var(--bg);
            padding: 2px 7px;
            border-radius: 999px;
        }

        .tc-info-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .tc-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }

        .tc-info-item i {
            color: var(--em);
            font-size: 14px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .tc-cta-btn {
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

        .tc-cta-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .12), transparent 55%);
            pointer-events: none;
        }

        .tc-cta-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 16px 36px -10px var(--em-glow);
        }

        /* ── Footer quick-link rows (replaces inline onmouseover/onmouseout) ── */
        .tc-doc-link {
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

        .tc-doc-link:hover,
        .tc-doc-link:focus-visible {
            background: var(--bg);
            color: var(--navy);
        }

        /* ── Accessibility: visible focus states everywhere ── */
        .tc a:focus-visible,
        .tc button:focus-visible,
        .tc-cta-btn:focus-visible,
        .tc-toc-item:focus-visible {
            outline: 2px solid var(--em-2);
            outline-offset: 3px;
            border-radius: 8px;
        }

        /* ── Reduced motion support ── */
        @media (prefers-reduced-motion: reduce) {

            .tc-section,
            .tc-agree {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="tc">

        {{-- ══ HERO ══ --}}
        <section class="tc-hero" aria-labelledby="tc-hero-title">
            <div class="tc-hero-grid" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index:1;">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <div class="tc-hero-eyebrow">
                            <i class="bi bi-shield-fill-check" aria-hidden="true"></i> Dokumen Resmi
                        </div>
                        <h1 class="tc-hero-title" id="tc-hero-title">
                            Syarat &amp; <span>Ketentuan</span><br>Penyewaan Mobil
                        </h1>
                        <p class="tc-hero-desc">
                            Mohon baca seluruh syarat dan ketentuan sebelum melakukan penyewaan.
                            Dokumen ini memastikan proses transaksi berjalan aman, nyaman, dan transparan
                            antara kedua belah pihak.
                        </p>
                        <div class="tc-hero-meta">
                            <div class="tc-hero-chip"><i class="bi bi-calendar3" aria-hidden="true"></i> Berlaku sejak Jan
                                2024</div>
                            <div class="tc-hero-chip"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> 5 Pasal
                                Perjanjian</div>
                            <div class="tc-hero-chip"><i class="bi bi-shield-check" aria-hidden="true"></i> Terverifikasi
                                Legal</div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tc-hero-card">
                            <div class="tc-hero-icon" aria-hidden="true"><i class="bi bi-file-earmark-text-fill"></i></div>
                            <div class="tc-hero-card-title">Perjanjian Sewa Resmi</div>
                            <div class="tc-hero-card-sub">Dilindungi hukum yang berlaku di Indonesia</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Wave --}}
        <div class="tc-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="var(--bg, #F8FAFC)" />
            </svg>
        </div>

        {{-- ══ BODY ══ --}}
        <div style="background:var(--bg);">
            <div class="tc-layout">

                {{-- ═════ MAIN CONTENT ═════ --}}
                <main aria-label="Isi syarat dan ketentuan">

                    {{-- 1. Persyaratan Penyewa --}}
                    <section class="tc-section" id="persyaratan" aria-labelledby="persyaratan-title">
                        <div class="tc-section-head">
                            <div class="tc-section-icon em" aria-hidden="true"><i class="bi bi-person-check-fill"></i></div>
                            <h2 class="tc-section-title" id="persyaratan-title">Persyaratan Penyewa</h2>
                            <span class="tc-section-num">Pasal 1</span>
                        </div>
                        <div class="tc-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Setiap calon penyewa wajib memenuhi persyaratan berikut sebelum dapat menyewa kendaraan:
                            </p>
                            <ul class="tc-list">
                                <li>Memiliki Kartu Tanda Penduduk (KTP) yang masih berlaku dan atas nama sendiri.</li>
                                <li>Memiliki Surat Izin Mengemudi (SIM A) yang masih aktif dan sah secara hukum.</li>
                                <li>Berusia minimal 21 (dua puluh satu) tahun pada saat penyewaan dilakukan.</li>
                                <li>Mengisi formulir data penyewaan dengan lengkap, benar, dan dapat dipertanggungjawabkan.
                                </li>
                                <li>Bersedia mematuhi seluruh aturan dan ketentuan yang berlaku di perusahaan kami.</li>
                                <li>Tidak sedang dalam kondisi mengonsumsi alkohol atau zat adiktif lainnya.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- 2. Ketentuan Pembayaran --}}
                    <section class="tc-section" id="pembayaran" aria-labelledby="pembayaran-title">
                        <div class="tc-section-head">
                            <div class="tc-section-icon blue" aria-hidden="true"><i class="bi bi-credit-card-fill"></i>
                            </div>
                            <h2 class="tc-section-title" id="pembayaran-title">Ketentuan Pembayaran</h2>
                            <span class="tc-section-num">Pasal 2</span>
                        </div>
                        <div class="tc-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Sistem pembayaran kami menggunakan mekanisme transfer dan verifikasi manual oleh tim admin:
                            </p>
                            <ul class="tc-list">
                                <li>Pembayaran dilakukan sesuai dengan total tagihan yang tertera di sistem, tanpa
                                    pengurangan apapun.</li>
                                <li>Status booking aktif hanya setelah bukti pembayaran diverifikasi dan disetujui oleh
                                    admin.</li>
                                <li>Bukti pembayaran (screenshot/foto transfer) wajib diunggah melalui halaman konfirmasi
                                    pembayaran.</li>
                                <li>Pembayaran palsu, rekayasa, atau tidak valid akan menyebabkan pemesanan langsung
                                    dibatalkan.</li>
                                <li>Metode pembayaran yang diterima: Transfer Bank, QRIS, E-Wallet, dan Cash.</li>
                                <li>Refund/pengembalian dana hanya berlaku sesuai kebijakan pembatalan yang tertera.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- 3. Ketentuan Penyewaan --}}
                    <section class="tc-section" id="penyewaan" aria-labelledby="penyewaan-title">
                        <div class="tc-section-head">
                            <div class="tc-section-icon amber" aria-hidden="true"><i class="bi bi-car-front-fill"></i></div>
                            <h2 class="tc-section-title" id="penyewaan-title">Ketentuan Penyewaan Kendaraan</h2>
                            <span class="tc-section-num">Pasal 3</span>
                        </div>
                        <div class="tc-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Penyewa bertanggung jawab penuh atas kendaraan selama masa sewa berlangsung:
                            </p>
                            <ul class="tc-list">
                                <li>Kendaraan hanya boleh digunakan untuk keperluan yang sah dan tidak melanggar hukum.</li>
                                <li>Dilarang keras memindahtangankan atau meminjamkan kendaraan kepada pihak lain tanpa izin
                                    tertulis.</li>
                                <li>Dilarang menggunakan kendaraan untuk keperluan balap, off-road ekstrem, atau perjalanan
                                    luar negeri.</li>
                                <li>Dilarang membawa, menyimpan, atau mengangkut barang terlarang (narkoba, senjata, dll.)
                                    menggunakan kendaraan.</li>
                                <li>Dilarang melakukan modifikasi, penambahan aksesori, atau perubahan fisik pada kendaraan
                                    dalam bentuk apapun.</li>
                                <li>Penyewa wajib merawat dan menjaga kendaraan selayaknya milik sendiri selama masa sewa.
                                </li>
                            </ul>
                        </div>
                    </section>

                    {{-- 4. Pengembalian Kendaraan --}}
                    <section class="tc-section" id="pengembalian" aria-labelledby="pengembalian-title">
                        <div class="tc-section-head">
                            <div class="tc-section-icon red" aria-hidden="true"><i class="bi bi-clock-history"></i></div>
                            <h2 class="tc-section-title" id="pengembalian-title">Pengembalian Kendaraan</h2>
                            <span class="tc-section-num">Pasal 4</span>
                        </div>
                        <div class="tc-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Kewajiban penyewa pada saat pengembalian kendaraan setelah masa sewa berakhir:
                            </p>
                            <ul class="tc-list">
                                <li>Kendaraan wajib dikembalikan tepat pada tanggal dan waktu yang telah disepakati dalam
                                    perjanjian sewa.</li>
                                <li>Keterlambatan pengembalian akan dikenakan denda sesuai tarif harian yang berlaku,
                                    dihitung per hari penuh.</li>
                                <li>Segala bentuk kerusakan pada kendaraan — baik minor maupun mayor — menjadi tanggung
                                    jawab sepenuhnya penyewa.</li>
                                <li>Kehilangan kendaraan karena kelalaian penyewa wajib diganti dengan nilai pasar kendaraan
                                    yang berlaku.</li>
                                <li>Kendaraan dikembalikan dalam kondisi bersih, bahan bakar terisi minimal sama dengan
                                    kondisi saat pengambilan.</li>
                                <li>Pengembalian dilakukan ke lokasi yang telah disepakati atau dapat dijadwalkan untuk
                                    antar ke lokasi penyewa.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- 5. Tanggung Jawab & Asuransi --}}
                    <section class="tc-section" id="asuransi" aria-labelledby="asuransi-title">
                        <div class="tc-section-head">
                            <div class="tc-section-icon green" aria-hidden="true"><i class="bi bi-shield-fill-check"></i>
                            </div>
                            <h2 class="tc-section-title" id="asuransi-title">Tanggung Jawab &amp; Asuransi</h2>
                            <span class="tc-section-num">Pasal 5</span>
                        </div>
                        <div class="tc-section-body">
                            <p style="font-size:14px;color:var(--muted);margin-bottom:16px;">
                                Perlindungan dan tanggung jawab selama masa sewa kendaraan:
                            </p>
                            <ul class="tc-list">
                                <li>Kendaraan dilengkapi dengan asuransi dasar yang mencakup kerusakan akibat kecelakaan di
                                    luar kelalaian penyewa.</li>
                                <li>Asuransi tidak berlaku untuk kerusakan akibat pelanggaran lalu lintas, parkir
                                    sembarangan, atau kelalaian penyewa.</li>
                                <li>Penyewa wajib segera melaporkan kepada kami apabila terjadi kecelakaan, kehilangan, atau
                                    kerusakan kendaraan.</li>
                                <li>Perusahaan tidak bertanggung jawab atas kehilangan barang bawaan penyewa di dalam
                                    kendaraan.</li>
                                <li>Sengketa yang timbul akan diselesaikan secara musyawarah, dan jika tidak tercapai,
                                    melalui jalur hukum yang berlaku.</li>
                            </ul>
                        </div>
                    </section>

                    {{-- Agreement Banner --}}
                    <div class="tc-agree" role="note" aria-label="Persetujuan penyewa">
                        <div class="tc-agree-icon" aria-hidden="true"><i class="bi bi-check-circle-fill"></i></div>
                        <div>
                            <div class="tc-agree-title">Persetujuan Penyewa</div>
                            <p class="tc-agree-desc">
                                Dengan melakukan pemesanan melalui website ini, pelanggan dianggap telah membaca,
                                memahami, dan menyetujui seluruh syarat dan ketentuan penyewaan kendaraan yang
                                tertera di atas. Ketentuan ini bersifat mengikat secara hukum bagi kedua belah pihak.
                            </p>
                        </div>
                    </div>

                </main>

                {{-- ═════ SIDEBAR ═════ --}}
                <aside class="tc-sidebar" aria-label="Navigasi dan informasi tambahan">

                    {{-- Table of Contents --}}
                    <nav class="tc-sidebar-card" aria-label="Daftar isi">
                        <div class="tc-sidebar-header">
                            <div class="tc-sidebar-header-title">Daftar Isi</div>
                            <div class="tc-sidebar-header-sub">5 pasal dalam dokumen ini</div>
                        </div>
                        <div class="tc-sidebar-body">
                            <a href="#persyaratan" class="tc-toc-item">
                                <i class="bi bi-person-check-fill" style="color:var(--em);" aria-hidden="true"></i>
                                Persyaratan Penyewa
                                <span class="tc-toc-num">P.1</span>
                            </a>
                            <a href="#pembayaran" class="tc-toc-item">
                                <i class="bi bi-credit-card-fill" style="color:#2563EB;" aria-hidden="true"></i>
                                Ketentuan Pembayaran
                                <span class="tc-toc-num">P.2</span>
                            </a>
                            <a href="#penyewaan" class="tc-toc-item">
                                <i class="bi bi-car-front-fill" style="color:#D97706;" aria-hidden="true"></i>
                                Ketentuan Penyewaan
                                <span class="tc-toc-num">P.3</span>
                            </a>
                            <a href="#pengembalian" class="tc-toc-item">
                                <i class="bi bi-clock-history" style="color:#DC2626;" aria-hidden="true"></i>
                                Pengembalian
                                <span class="tc-toc-num">P.4</span>
                            </a>
                            <a href="#asuransi" class="tc-toc-item">
                                <i class="bi bi-shield-fill-check" style="color:#16A34A;" aria-hidden="true"></i>
                                Asuransi & Tanggung Jawab
                                <span class="tc-toc-num">P.5</span>
                            </a>
                        </div>
                    </nav>

                    {{-- Info Card --}}
                    <div class="tc-sidebar-card">
                        <div class="tc-sidebar-body">
                            <p
                                style="font-family:var(--font-display);font-weight:700;font-size:14px;color:var(--navy);margin-bottom:14px;">
                                <i class="bi bi-info-circle-fill" style="color:var(--em);margin-right:6px;"
                                    aria-hidden="true"></i>
                                Informasi Penting
                            </p>
                            <div class="tc-info-list">
                                <div class="tc-info-item">
                                    <i class="bi bi-clock-fill" aria-hidden="true"></i>
                                    Kembalikan tepat waktu untuk menghindari denda keterlambatan
                                </div>
                                <div class="tc-info-item">
                                    <i class="bi bi-shield-fill-check" aria-hidden="true"></i>
                                    Jaga kondisi kendaraan selayaknya milik sendiri
                                </div>
                                <div class="tc-info-item">
                                    <i class="bi bi-image-fill" aria-hidden="true"></i>
                                    Upload bukti pembayaran sesegera mungkin setelah transfer
                                </div>
                                <div class="tc-info-item">
                                    <i class="bi bi-headset" aria-hidden="true"></i>
                                    Hubungi admin jika ada kendala atau pertanyaan
                                </div>
                                <div class="tc-info-item">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                    Customer service tersedia 24/7 via WhatsApp
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <a href="{{ route('public.cars.index') }}" class="tc-cta-btn">
                        <i class="bi bi-car-front-fill" aria-hidden="true"></i>
                        Mulai Sewa Sekarang
                    </a>

                    {{-- Other links --}}
                    <div class="tc-sidebar-card" style="margin-top:16px;">
                        <div class="tc-sidebar-body" style="padding-top:16px;padding-bottom:16px;">
                            <p
                                style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:12px;">
                                Dokumen Lainnya</p>
                            <nav style="display:flex;flex-direction:column;gap:6px;" aria-label="Dokumen lainnya">
                                <a href="{{ route('privacy') }}" class="tc-doc-link">
                                    <i class="bi bi-shield-lock" style="color:var(--em);font-size:14px;"
                                        aria-hidden="true"></i>
                                    Kebijakan Privasi
                                </a>
                                <a href="{{ route('faq') }}" class="tc-doc-link">
                                    <i class="bi bi-question-circle" style="color:var(--em);font-size:14px;"
                                        aria-hidden="true"></i>
                                    FAQ
                                </a>
                                <a href="{{ route('public.about') }}" class="tc-doc-link">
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
                var sections = ['persyaratan', 'pembayaran', 'penyewaan', 'pengembalian', 'asuransi'];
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

            /* Scroll-reveal fade-up for section cards and agreement banner */
            (function () {
                var targets = document.querySelectorAll('.tc-section, .tc-agree');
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