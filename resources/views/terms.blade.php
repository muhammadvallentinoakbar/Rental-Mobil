@extends('layouts.app')

@section('title', 'Syarat & Ketentuan — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   DOC PAGE (Terms / Privacy / similar) — Apple-Inspired
   Shared design language with about · faq · contact
═══════════════════════════════════════════════════════════ */

:root {
    --apl-blue: #0071e3;
    --apl-blue-dark: #0059b3;
    --apl-blue-bright: #2997ff;
    --apl-ink: #1d1d1f;
    --apl-gray: #6e6e73;
    --apl-gray-light: #86868b;
    --apl-line: #d2d2d7;
    --apl-black: #000000;
}

.doc-hero, .doc-body {
    font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text",
                 "Helvetica Neue", Helvetica, Arial, sans-serif;
}

/* Override Bootstrap main padding so hero is edge-to-edge */
#main-content { padding-top: 0 !important; padding-bottom: 0 !important; }

.doc-reveal {
    opacity: 0; transform: translateY(16px);
    transition: opacity .8s cubic-bezier(.28,.11,.32,1), transform .8s cubic-bezier(.28,.11,.32,1);
}
.doc-reveal.doc-in { opacity: 1; transform: translateY(0); }
.doc-d1 { transition-delay: 90ms; }
.doc-d2 { transition-delay: 180ms; }

/* ── HERO ── */
.doc-hero {
    position: relative; overflow: hidden;
    min-height: 380px; display: flex; align-items: center;
}
.doc-hero-bg {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, #000 0%, #0a0a0c 100%);
}
.doc-hero-bg::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(720px 420px at 50% -10%, rgba(41,151,255,.22), transparent 70%);
}

.doc-hero-inner {
    position: relative; z-index: 2;
    width: 100%; padding: 130px 0 60px; text-align: center;
}

.doc-hero-content { max-width: 680px; margin: 0 auto; }

.doc-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 12px; font-weight: 590; text-transform: uppercase; letter-spacing: .08em;
    color: rgba(255,255,255,.92);
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
    padding: 6px 15px; border-radius: 980px; backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px); margin-bottom: 22px;
}
.doc-eyebrow i { color: #2997ff; font-size: 11px; }

.doc-hero h1 {
    font-weight: 700; letter-spacing: -.03em;
    font-size: clamp(32px, 5.2vw, 56px); line-height: 1.08;
    color: #f5f5f7; margin: 0 0 20px;
}
.doc-hero h1 span {
    background: linear-gradient(135deg, #2997ff, #5ac8fa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: #2997ff; /* Fallback if clip fails */
}
.doc-hero p {
    font-size: clamp(15px, 1.3vw, 19px); color: rgba(255,255,255,.62);
    line-height: 1.6; margin: 0 auto 30px; font-weight: 400;
}
.doc-hero-chips { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
.doc-chip {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 12.5px; color: rgba(255,255,255,.72); font-weight: 500;
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
    padding: 7px 14px; border-radius: 980px;
}
.doc-chip i { color: #2997ff; font-size: 12px; }

/* ── BODY ── */
.doc-body { background: var(--bg, #fbfbfd); padding: 48px 0 80px; }
[data-theme="dark"] .doc-body { background: var(--bg); }

.doc-grid {
    display: grid; grid-template-columns: 1fr 290px; gap: 24px; align-items: start;
}
@media (max-width: 991px) { .doc-grid { grid-template-columns: 1fr; } }

/* ── Section cards ── */
.doc-section {
    background: var(--surface, #fff); border: 1px solid var(--border, #d2d2d7);
    border-radius: 18px; overflow: hidden; margin-bottom: 16px;
    transition: box-shadow .3s ease, border-color .3s ease;
}
.doc-section:hover { box-shadow: 0 10px 30px -18px rgba(0,0,0,.18); }
[data-theme="dark"] .doc-section { background: rgba(255,255,255,.03); border-color: rgba(255,255,255,.1); }

.doc-section-head {
    padding: 22px 26px; display: flex; align-items: center; gap: 14px;
    border-bottom: 1px solid var(--border, #d2d2d7);
}
[data-theme="dark"] .doc-section-head { border-color: rgba(255,255,255,.08); }

.doc-section-icon {
    width: 40px; height: 40px; border-radius: 11px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 17px;
}
.doc-section-icon.em     { background: rgba(0,113,227,.1); color: #0071e3; }
.doc-section-icon.blue   { background: rgba(90,200,250,.12); color: #32ade6; }
.doc-section-icon.amber  { background: rgba(255,149,0,.1); color: #ff9500; }
.doc-section-icon.red    { background: rgba(255,59,48,.1); color: #ff3b30; }
.doc-section-icon.green  { background: rgba(52,199,89,.1); color: #34c759; }
[data-theme="dark"] .doc-section-icon.em { background: rgba(0,113,227,.22); }

.doc-section-title {
    font-weight: 600; letter-spacing: -.01em;
    font-size: 16.5px; color: var(--navy, #1d1d1f); margin: 0;
}
[data-theme="dark"] .doc-section-title { color: rgba(255,255,255,.9); }
.doc-section-num {
    margin-left: auto; font-size: 11px; font-weight: 600;
    letter-spacing: .02em; color: var(--muted, #6e6e73);
    background: var(--bg, #f5f5f7); border: 1px solid var(--border, #d2d2d7);
    padding: 4px 11px; border-radius: 980px;
}
[data-theme="dark"] .doc-section-num { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.1); }

.doc-section-body { padding: 24px 26px; }
.doc-lead {
    font-size: 14.5px; color: var(--muted, #6e6e73); line-height: 1.65; margin-bottom: 18px;
}

/* List */
.doc-list {
    list-style: none; padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: 12px;
}
.doc-list li {
    display: flex; align-items: flex-start; gap: 12px;
    font-size: 14.5px; color: var(--navy, #1d1d1f); line-height: 1.65;
}
[data-theme="dark"] .doc-list li { color: rgba(255,255,255,.82); }
.doc-list li::before {
    content: '';
    display: inline-block; width: 5px; height: 5px; border-radius: 50%;
    background: #0071e3; flex-shrink: 0; margin-top: 9px;
}

/* ── Agreement Banner (bottom of Terms) ── */
.doc-agree {
    background: linear-gradient(180deg, #000, #101014);
    border-radius: 18px; padding: 36px 32px;
    display: flex; align-items: flex-start; gap: 18px;
    position: relative; overflow: hidden;
}
.doc-agree::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(480px 260px at 90% 0%, rgba(41,151,255,.16), transparent 70%);
    pointer-events: none;
}
.doc-agree-icon {
    width: 48px; height: 48px; border-radius: 13px; flex-shrink: 0;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #2997ff; position: relative; z-index: 1;
}
.doc-agree-body { position: relative; z-index: 1; }
.doc-agree-title {
    font-weight: 600; letter-spacing: -.01em;
    font-size: 18px; color: #f5f5f7; margin-bottom: 10px;
}
.doc-agree-desc { font-size: 14px; color: rgba(255,255,255,.6); line-height: 1.75; margin: 0; }

/* ── SIDEBAR ── */
.doc-sidebar { position: sticky; top: 92px; }
@media (max-width: 991px) { .doc-sidebar { position: static; } }

.doc-sidebar-card {
    background: var(--surface, #fff); border: 1px solid var(--border, #d2d2d7);
    border-radius: 18px; overflow: hidden; margin-bottom: 14px;
}
[data-theme="dark"] .doc-sidebar-card { background: rgba(255,255,255,.03); border-color: rgba(255,255,255,.1); }

.doc-sidebar-head {
    background: linear-gradient(180deg, #000, #101014);
    padding: 18px 22px; position: relative; overflow: hidden;
}
.doc-sidebar-head::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(220px 140px at 100% 0%, rgba(41,151,255,.2), transparent 70%);
    pointer-events: none;
}
.doc-sidebar-head-title {
    font-weight: 600; font-size: 13.5px; color: #f5f5f7; margin: 0;
    position: relative; z-index: 1;
}
.doc-sidebar-head-sub { font-size: 11.5px; color: rgba(255,255,255,.5); margin-top: 3px; position: relative; z-index: 1; }
.doc-sidebar-body { padding: 10px 12px; }

.doc-toc-item {
    display: flex; align-items: center; gap: 9px;
    padding: 9px 12px; border-radius: 10px;
    font-size: 12.5px; font-weight: 500; color: var(--muted, #6e6e73); text-decoration: none;
    transition: background .15s ease, color .15s ease; margin-bottom: 1px;
}
.doc-toc-item i { font-size: 12px; flex-shrink: 0; color: #0071e3; }
.doc-toc-item:hover, .doc-toc-item.active {
    background: rgba(0,113,227,.08); color: #0071e3;
}
[data-theme="dark"] .doc-toc-item:hover,
[data-theme="dark"] .doc-toc-item.active { background: rgba(0,113,227,.18); }
.doc-toc-item .num {
    margin-left: auto; font-size: 10px; font-weight: 600;
    background: var(--bg, #f5f5f7); border: 1px solid var(--border, #d2d2d7);
    color: var(--muted); padding: 1px 7px; border-radius: 980px;
}
[data-theme="dark"] .doc-toc-item .num { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.1); }

.doc-cta-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 13px;
    background: #0071e3; color: #fff; border: none; border-radius: 980px;
    font-weight: 600; font-size: 14px;
    text-decoration: none; cursor: pointer;
    transition: background .18s ease, transform .18s ease; margin-bottom: 14px;
}
.doc-cta-btn:hover { color: #fff; background: #0059b3; transform: translateY(-1px); }

.doc-link-item {
    display: flex; align-items: center; gap: 10px;
    font-size: 13.5px; color: var(--navy, #1d1d1f); text-decoration: none;
    padding: 12px 18px; border-bottom: 1px solid var(--border, #d2d2d7);
    transition: background .15s, color .15s; font-weight: 500;
}
[data-theme="dark"] .doc-link-item { border-color: rgba(255,255,255,.07); color: rgba(255,255,255,.82); }
.doc-link-item:last-child { border-bottom: none; }
.doc-link-item i { color: #0071e3; font-size: 14px; width: 18px; flex-shrink: 0; }
.doc-link-item:hover { background: var(--bg, #f5f5f7); color: #0071e3; }
[data-theme="dark"] .doc-link-item:hover { background: rgba(255,255,255,.05); }
.doc-link-item .arr { margin-left: auto; color: var(--muted); font-size: 12px; transition: transform .15s; }
.doc-link-item:hover .arr { transform: translateX(3px); color: #0071e3; }

@media (max-width: 767px) { .doc-body { padding: 48px 0 64px; } .doc-hero-inner { padding: 68px 0 60px; } }
@media (prefers-reduced-motion: reduce) {
    .doc-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
}
</style>
@endpush

@section('content')

{{-- ═══ HERO ═══ --}}
<section class="doc-hero" aria-labelledby="doc-page-title">
    <div class="doc-hero-bg"></div>
    <div class="doc-hero-inner">
        <div class="container">
            <div class="doc-hero-content">
                <div class="doc-eyebrow"><i class="bi bi-shield-fill-check"></i> Dokumen Resmi</div>
                <h1 id="doc-page-title">
                    Syarat & <span>Ketentuan</span><br>Penyewaan Mobil
                </h1>
                <p>
                    Mohon baca seluruh syarat dan ketentuan sebelum melakukan penyewaan.
                    Dokumen ini memastikan proses transaksi berjalan aman, nyaman, dan transparan
                    antara kedua belah pihak.
                </p>
                <div class="doc-hero-chips">
                    <div class="doc-chip"><i class="bi bi-calendar3"></i> Berlaku sejak Jan 2024</div>
                    <div class="doc-chip"><i class="bi bi-file-earmark-text"></i> 5 Pasal Perjanjian</div>
                    <div class="doc-chip"><i class="bi bi-shield-check"></i> Terverifikasi Legal</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ BODY ═══ --}}
<div class="doc-body">
    <div class="container">
        <div class="doc-grid">

            {{-- ════ MAIN ════ --}}
            <main aria-label="Isi syarat dan ketentuan">

                {{-- 1. Persyaratan Penyewa --}}
                <section class="doc-section doc-reveal" id="persyaratan">
                    <div class="doc-section-head">
                        <div class="doc-section-icon em"><i class="bi bi-person-check-fill"></i></div>
                        <h2 class="doc-section-title">Persyaratan Penyewa</h2>
                        <span class="doc-section-num">Pasal 1</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Setiap calon penyewa wajib memenuhi persyaratan berikut sebelum dapat menyewa kendaraan:</p>
                        <ul class="doc-list">
                            <li>Memiliki Kartu Tanda Penduduk (KTP) yang masih berlaku dan atas nama sendiri.</li>
                            <li>Memiliki Surat Izin Mengemudi (SIM A) yang masih aktif dan sah secara hukum.</li>
                            <li>Berusia minimal 21 (dua puluh satu) tahun pada saat penyewaan dilakukan.</li>
                            <li>Mengisi formulir data penyewaan dengan lengkap, benar, dan dapat dipertanggungjawabkan.</li>
                            <li>Bersedia mematuhi seluruh aturan dan ketentuan yang berlaku di perusahaan kami.</li>
                            <li>Tidak sedang dalam kondisi mengonsumsi alkohol atau zat adiktif lainnya.</li>
                        </ul>
                    </div>
                </section>

                {{-- 2. Ketentuan Pembayaran --}}
                <section class="doc-section doc-reveal doc-d1" id="pembayaran">
                    <div class="doc-section-head">
                        <div class="doc-section-icon blue"><i class="bi bi-credit-card-fill"></i></div>
                        <h2 class="doc-section-title">Ketentuan Pembayaran</h2>
                        <span class="doc-section-num">Pasal 2</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Sistem pembayaran kami menggunakan mekanisme transfer dan verifikasi manual oleh tim admin:</p>
                        <ul class="doc-list">
                            <li>Pembayaran dilakukan sesuai dengan total tagihan yang tertera di sistem, tanpa pengurangan apapun.</li>
                            <li>Status booking aktif hanya setelah bukti pembayaran diverifikasi dan disetujui oleh admin.</li>
                            <li>Bukti pembayaran wajib diunggah melalui halaman konfirmasi pembayaran dalam sistem.</li>
                            <li>Pembayaran palsu, rekayasa, atau tidak valid akan menyebabkan pemesanan langsung dibatalkan.</li>
                            <li>Metode pembayaran yang diterima: Transfer Bank, QRIS, E-Wallet, dan Cash.</li>
                            <li>Refund/pengembalian dana hanya berlaku sesuai kebijakan pembatalan yang tertera.</li>
                        </ul>
                    </div>
                </section>

                {{-- 3. Ketentuan Penyewaan --}}
                <section class="doc-section doc-reveal" id="penyewaan">
                    <div class="doc-section-head">
                        <div class="doc-section-icon amber"><i class="bi bi-car-front-fill"></i></div>
                        <h2 class="doc-section-title">Ketentuan Penyewaan Kendaraan</h2>
                        <span class="doc-section-num">Pasal 3</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Penyewa bertanggung jawab penuh atas kendaraan selama masa sewa berlangsung:</p>
                        <ul class="doc-list">
                            <li>Kendaraan hanya boleh digunakan untuk keperluan yang sah dan tidak melanggar hukum.</li>
                            <li>Dilarang keras memindahtangankan atau meminjamkan kendaraan kepada pihak lain tanpa izin tertulis.</li>
                            <li>Dilarang menggunakan kendaraan untuk keperluan balap, off-road ekstrem, atau perjalanan luar negeri.</li>
                            <li>Dilarang membawa, menyimpan, atau mengangkut barang terlarang menggunakan kendaraan.</li>
                            <li>Dilarang melakukan modifikasi, penambahan aksesori, atau perubahan fisik pada kendaraan.</li>
                            <li>Penyewa wajib merawat dan menjaga kendaraan selayaknya milik sendiri selama masa sewa.</li>
                        </ul>
                    </div>
                </section>

                {{-- 4. Pengembalian Kendaraan --}}
                <section class="doc-section doc-reveal doc-d1" id="pengembalian">
                    <div class="doc-section-head">
                        <div class="doc-section-icon red"><i class="bi bi-clock-history"></i></div>
                        <h2 class="doc-section-title">Pengembalian Kendaraan</h2>
                        <span class="doc-section-num">Pasal 4</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Kewajiban penyewa pada saat pengembalian kendaraan setelah masa sewa berakhir:</p>
                        <ul class="doc-list">
                            <li>Kendaraan wajib dikembalikan tepat pada tanggal dan waktu yang telah disepakati dalam perjanjian sewa.</li>
                            <li>Keterlambatan pengembalian akan dikenakan denda sesuai tarif harian yang berlaku, dihitung per hari penuh.</li>
                            <li>Segala bentuk kerusakan pada kendaraan — baik minor maupun mayor — menjadi tanggung jawab sepenuhnya penyewa.</li>
                            <li>Kehilangan kendaraan karena kelalaian penyewa wajib diganti dengan nilai pasar kendaraan yang berlaku.</li>
                            <li>Kendaraan dikembalikan dalam kondisi bersih, bahan bakar terisi minimal sama dengan kondisi saat pengambilan.</li>
                            <li>Pengembalian dilakukan ke lokasi yang disepakati atau dapat dijadwalkan untuk antar ke lokasi penyewa.</li>
                        </ul>
                    </div>
                </section>

                {{-- 5. Tanggung Jawab & Asuransi --}}
                <section class="doc-section doc-reveal" id="asuransi">
                    <div class="doc-section-head">
                        <div class="doc-section-icon green"><i class="bi bi-shield-fill-check"></i></div>
                        <h2 class="doc-section-title">Tanggung Jawab & Asuransi</h2>
                        <span class="doc-section-num">Pasal 5</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Perlindungan dan tanggung jawab selama masa sewa kendaraan:</p>
                        <ul class="doc-list">
                            <li>Kendaraan dilengkapi dengan asuransi dasar yang mencakup kerusakan akibat kecelakaan di luar kelalaian penyewa.</li>
                            <li>Asuransi tidak berlaku untuk kerusakan akibat pelanggaran lalu lintas, parkir sembarangan, atau kelalaian penyewa.</li>
                            <li>Penyewa wajib segera melaporkan kepada kami apabila terjadi kecelakaan, kehilangan, atau kerusakan kendaraan.</li>
                            <li>Perusahaan tidak bertanggung jawab atas kehilangan barang bawaan penyewa di dalam kendaraan.</li>
                            <li>Sengketa yang timbul akan diselesaikan secara musyawarah, dan jika tidak tercapai, melalui jalur hukum yang berlaku.</li>
                        </ul>
                    </div>
                </section>

                {{-- Agreement Banner --}}
                <div class="doc-agree doc-reveal doc-d1">
                    <div class="doc-agree-icon"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="doc-agree-body">
                        <div class="doc-agree-title">Persetujuan Penyewa</div>
                        <p class="doc-agree-desc">
                            Dengan melakukan pemesanan melalui website ini, pelanggan dianggap telah membaca,
                            memahami, dan menyetujui seluruh syarat dan ketentuan penyewaan kendaraan yang tertera di atas.
                            Ketentuan ini bersifat mengikat secara hukum bagi kedua belah pihak.
                        </p>
                    </div>
                </div>
            </main>

            {{-- ════ SIDEBAR ════ --}}
            <aside class="doc-sidebar doc-reveal doc-d1" aria-label="Navigasi dan informasi tambahan">

                <nav class="doc-sidebar-card" aria-label="Daftar isi">
                    <div class="doc-sidebar-head">
                        <div class="doc-sidebar-head-title">Daftar Isi</div>
                        <div class="doc-sidebar-head-sub">5 pasal dalam dokumen ini</div>
                    </div>
                    <div class="doc-sidebar-body">
                        <a href="#persyaratan" class="doc-toc-item">
                            <i class="bi bi-person-check-fill"></i> Persyaratan Penyewa
                            <span class="num">01</span>
                        </a>
                        <a href="#pembayaran" class="doc-toc-item">
                            <i class="bi bi-credit-card-fill"></i> Ketentuan Pembayaran
                            <span class="num">02</span>
                        </a>
                        <a href="#penyewaan" class="doc-toc-item">
                            <i class="bi bi-car-front-fill"></i> Ketentuan Penyewaan
                            <span class="num">03</span>
                        </a>
                        <a href="#pengembalian" class="doc-toc-item">
                            <i class="bi bi-clock-history"></i> Pengembalian
                            <span class="num">04</span>
                        </a>
                        <a href="#asuransi" class="doc-toc-item">
                            <i class="bi bi-shield-fill-check"></i> Tanggung Jawab & Asuransi
                            <span class="num">05</span>
                        </a>
                    </div>
                </nav>

                <a href="{{ route('public.cars.index') }}" class="doc-cta-btn">
                    <i class="bi bi-car-front-fill"></i> Mulai Sewa Sekarang
                </a>

                <div class="doc-sidebar-card">
                    <div style="padding:12px 18px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);border-bottom:1px solid var(--border);">
                        Dokumen Lainnya
                    </div>
                    <a href="{{ route('privacy') }}" class="doc-link-item">
                        <i class="bi bi-shield-lock"></i> Kebijakan Privasi
                        <i class="bi bi-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('faq') }}" class="doc-link-item">
                        <i class="bi bi-question-circle"></i> FAQ
                        <i class="bi bi-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="doc-link-item">
                        <i class="bi bi-envelope-fill"></i> Hubungi Kami
                        <i class="bi bi-arrow-right arr"></i>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    'use strict';
    /* Scroll reveal */
    var els = document.querySelectorAll('.doc-reveal');
    if ('IntersectionObserver' in window) {
        var ro = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('doc-in'); ro.unobserve(e.target); }
            });
        }, { threshold: 0.1 });
        els.forEach(function (el) { ro.observe(el); });
    } else { els.forEach(function (el) { el.classList.add('doc-in'); }); }

    /* Scroll spy */
    var sections = ['persyaratan','pembayaran','penyewaan','pengembalian','asuransi'];
    window.addEventListener('scroll', function () {
        var sy = window.scrollY + 140;
        var active = null;
        sections.forEach(function (id) {
            var el = document.getElementById(id);
            if (el && el.offsetTop <= sy) active = id;
        });
        document.querySelectorAll('.doc-toc-item').forEach(function (a) {
            a.classList.toggle('active', a.getAttribute('href') === '#' + active);
        });
    }, { passive: true });
})();
</script>
@endpush
@endsection