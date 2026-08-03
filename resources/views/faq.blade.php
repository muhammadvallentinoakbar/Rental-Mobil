@extends('layouts.app')

@section('title', 'FAQ — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   FAQ PAGE — Premium Emerald Design
   (shares design language with terms.blade.php / privacy.blade.php)
═══════════════════════════════════════════════ */
.fq { font-family: var(--font-body); color: var(--navy); }

/* ── Hero ── */
.fq-hero {
    background: linear-gradient(135deg, #0A1628 0%, #0F2240 50%, #0F3A35 100%);
    padding: 80px 0 100px;
    position: relative; overflow: hidden;
}
.fq-hero::before {
    content: '';
    position: absolute; top: -120px; right: -120px;
    width: 500px; height: 500px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.3), transparent 65%);
    pointer-events: none;
}
.fq-hero::after {
    content: '';
    position: absolute; bottom: -80px; left: -80px;
    width: 320px; height: 320px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,158,11,.12), transparent 70%);
    pointer-events: none;
}
.fq-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
    background-size: 56px 56px;
    pointer-events: none;
}

/* NEW: hero inner wrapper — max-width & padding horizontal disamakan
   persis dengan .fq-layout di bawah (1060px, center, 16px gutter)
   supaya tepi kiri hero & tepi kiri body sejajar sempurna, tidak ada
   lagi kesan "judul agak ke tengah" akibat lebar .container Bootstrap
   yang berbeda dari max-width .fq-layout */
.fq-hero-inner {
    width: 100%;
    max-width: 1400px;
margin: 0 auto;
padding: 0 32px;
}

.fq-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em;
    color: var(--em-2); background: rgba(20,184,166,.12);
    border: 1px solid rgba(20,184,166,.28);
    padding: 6px 14px; border-radius: 999px; margin-bottom: 20px;
}
.fq-hero-eyebrow::before {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: var(--em-2); box-shadow: 0 0 0 3px rgba(20,184,166,.25);
}

/* NEW: title/desc/meta dikunci rata kiri secara eksplisit, tidak
   bergantung pada alignment default dari layouts.app / Bootstrap */
.fq-hero-title {
    font-family: var(--font-display); font-weight: 900;
    font-size: clamp(32px, 5.5vw, 60px); color: #fff;
    line-height: 1.12; letter-spacing: -.03em; margin: 0 0 16px;
    text-align: left;
}
.fq-hero-title span { color: var(--em-2); }

.fq-hero-desc {
    font-size: clamp(15px, 1.6vw, 17px); color: rgba(255,255,255,.68);
    max-width: 520px; line-height: 1.8; margin: 0 0 28px;
    text-align: left;
}

.fq-hero-meta { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 28px; justify-content: flex-start; }
.fq-hero-chip { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; color: rgba(255,255,255,.6); }
.fq-hero-chip i { color: var(--em-2); font-size: 14px; }

/* Search box in hero */
.fq-search {
    position: relative; max-width: 440px;
}
.fq-search input {
    width: 100%; padding: 14px 18px 14px 46px;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16);
    border-radius: var(--r-md); color: #fff; font-size: 14.5px;
    transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
}
.fq-search input::placeholder { color: rgba(255,255,255,.45); }
.fq-search input:focus {
    outline: none; background: rgba(255,255,255,.12);
    border-color: var(--em-2);
    box-shadow: 0 0 0 4px rgba(20,184,166,.18);
}
.fq-search i {
    position: absolute; left: 17px; top: 50%; transform: translateY(-50%);
    color: rgba(255,255,255,.5); font-size: 16px; pointer-events: none;
}
.fq-search-clear {
    position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
    background: none; border: none; color: rgba(255,255,255,.5);
    font-size: 18px; padding: 6px; cursor: pointer; display: none;
    border-radius: 8px;
}
.fq-search-clear:hover { color: #fff; background: rgba(255,255,255,.1); }
.fq-search.has-value .fq-search-clear { display: block; }

.fq-hero-card {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 24px; padding: 36px;
    backdrop-filter: blur(8px);
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; gap: 14px; text-align: center;
}
.fq-hero-icon {
    width: 80px; height: 80px; border-radius: 22px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    display: flex; align-items: center; justify-content: center;
    font-size: 36px; color: #fff;
    box-shadow: 0 16px 40px -8px rgba(15,118,110,.6);
}
.fq-hero-card-title { font-family: var(--font-display); font-weight: 800; font-size: 18px; color: #fff; }
.fq-hero-card-sub { font-size: 13px; color: rgba(255,255,255,.55); }

/* ── Wave separator ── */
.fq-wave { margin-top: -2px; line-height: 0; background: var(--bg); }
.fq-wave svg { display: block; width: 100%; }

/* ── Layout ── */
.fq-layout {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 32px;
    align-items: start;
    width: 100%;
    max-width: 1400px;
margin: 0 auto;
padding: 52px 32px 80px;
}
@media (max-width: 991px) {
    .fq-layout { grid-template-columns: 1fr; padding: 40px 16px 60px; gap: 24px; }
    .fq-sidebar { position: static; order: -1; }
}
@media (max-width: 575px) {
    .fq-hero { padding: 56px 0 72px; }
    .fq-hero-meta { gap: 12px; }
    .fq-cat-head { padding: 16px 18px; gap: 10px; }
    .fq-item-q { padding: 16px 18px; }
    .fq-item-a-inner { padding: 0 18px 18px; }
    .fq-note { flex-direction: column; padding: 22px; }
}

/* ── Category group ── */
.fq-category {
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
.fq-category.is-visible { opacity: 1; transform: translateY(0); }
.fq-category:hover { box-shadow: var(--sh-md); }

.fq-cat-head {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 13px;
}
.fq-cat-icon {
    width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.fq-cat-icon.em      { background: var(--em-3); color: var(--em); }
.fq-cat-icon.amber   { background: rgba(245,158,11,.1); color: #D97706; }
.fq-cat-icon.blue    { background: rgba(59,130,246,.1); color: #2563EB; }
.fq-cat-icon.red     { background: rgba(239,68,68,.1); color: #DC2626; }
.fq-cat-icon.green   { background: rgba(34,197,94,.1); color: #16A34A; }

.fq-cat-title { font-family: var(--font-display); font-weight: 700; font-size: 16px; color: var(--navy); margin: 0; }
.fq-cat-count {
    margin-left: auto; font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .06em; color: var(--muted);
}

/* ── Accordion items ── */
.fq-item { border-bottom: 1px solid var(--border); }
.fq-item:last-child { border-bottom: none; }
.fq-item.is-hidden { display: none; }

.fq-item-q {
    width: 100%; display: flex; align-items: center; gap: 14px;
    padding: 18px 24px; background: none; border: none; text-align: left;
    cursor: pointer; font-family: var(--font-body);
}
.fq-item-q-text { font-size: 15px; font-weight: 600; color: var(--navy); line-height: 1.5; }
.fq-item-q-icon {
    margin-left: auto; flex-shrink: 0;
    width: 30px; height: 30px; border-radius: 9px;
    background: var(--bg); color: var(--muted);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; transition: transform .25s ease, background .2s ease, color .2s ease;
}
.fq-item.is-open .fq-item-q-icon { transform: rotate(45deg); background: var(--em-3); color: var(--em); }
.fq-item-q:hover .fq-item-q-icon { background: var(--em-3); color: var(--em); }

.fq-item-a {
    max-height: 0; overflow: hidden;
    transition: max-height .3s ease;
}
.fq-item.is-open .fq-item-a { max-height: 400px; }
.fq-item-a-inner {
    padding: 0 24px 20px; font-size: 14.5px; color: var(--muted); line-height: 1.75;
}

/* No-results state */
.fq-empty {
    display: none;
    text-align: center; padding: 48px 24px;
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--r-xl); box-shadow: var(--sh-sm);
}
.fq-empty.is-visible { display: block; }
.fq-empty i { font-size: 34px; color: var(--muted); margin-bottom: 12px; display: block; }
.fq-empty p { font-size: 14.5px; color: var(--muted); margin: 0; }

/* ── Closing note ── */
.fq-note {
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    border-radius: var(--r-xl); padding: 28px 28px;
    display: flex; align-items: flex-start; gap: 16px;
    position: relative; overflow: hidden;
    opacity: 0; transform: translateY(18px);
    transition: opacity .5s ease, transform .5s ease;
}
.fq-note.is-visible { opacity: 1; transform: translateY(0); }
.fq-note::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.1), transparent 55%);
    pointer-events: none;
}
.fq-note-icon {
    width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
    background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; color: #fff;
}
.fq-note-title { font-family: var(--font-display); font-weight: 800; font-size: 17px; color: #fff; margin: 0 0 7px; }
.fq-note-desc { font-size: 13.5px; color: rgba(255,255,255,.8); margin: 0; line-height: 1.7; }
.fq-note-link {
    display: inline-flex; align-items: center; gap: 6px;
    margin-top: 14px; font-size: 13.5px; font-weight: 700; color: #fff;
    text-decoration: none; background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.25); padding: 9px 16px; border-radius: 999px;
    transition: background .2s ease, transform .2s ease;
}
.fq-note-link:hover { color: #fff; background: rgba(255,255,255,.24); transform: translateY(-1px); }

/* ── Sidebar ── */
.fq-sidebar { position: sticky; top: 90px; }

.fq-sidebar-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--sh-sm);
    margin-bottom: 16px;
}

.fq-sidebar-header {
    background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
    padding: 18px 20px;
    position: relative; overflow: hidden;
}
.fq-sidebar-header::before {
    content: ''; position: absolute; top: -40px; right: -40px;
    width: 120px; height: 120px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.3), transparent 70%);
    pointer-events: none;
}
.fq-sidebar-header-title { font-family: var(--font-display); font-weight: 800; font-size: 14px; color: #fff; margin: 0; position: relative; z-index: 1; }
.fq-sidebar-header-sub { font-size: 11.5px; color: rgba(255,255,255,.55); margin-top: 3px; position: relative; z-index: 1; }

.fq-sidebar-body { padding: 18px 20px; }

.fq-toc-item {
    display: flex; align-items: center; gap: 9px;
    padding: 8px 11px; border-radius: 10px;
    font-size: 13px; color: var(--muted);
    text-decoration: none; transition: all .18s ease;
    margin-bottom: 2px; background: none; border: none; width: 100%; text-align: left;
    font-family: var(--font-body); cursor: pointer;
}
.fq-toc-item:hover, .fq-toc-item.active { background: var(--em-3); color: var(--em); }
.fq-toc-item i { font-size: 13px; flex-shrink: 0; }
.fq-toc-num {
    margin-left: auto; font-size: 10px; font-weight: 700;
    color: var(--muted); background: var(--bg);
    padding: 2px 7px; border-radius: 999px;
}

.fq-info-list { display: flex; flex-direction: column; gap: 12px; }
.fq-info-item { display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: var(--muted); line-height: 1.6; }
.fq-info-item i { color: var(--em); font-size: 14px; flex-shrink: 0; margin-top: 1px; }

.fq-cta-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 13px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; border: none; border-radius: var(--r-md);
    font-family: var(--font-display); font-weight: 700;
    font-size: 14px; text-decoration: none; cursor: pointer;
    box-shadow: 0 10px 28px -8px var(--em-glow);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease);
    position: relative; overflow: hidden;
}
.fq-cta-btn::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.12), transparent 55%);
    pointer-events: none;
}
.fq-cta-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 16px 36px -10px var(--em-glow); }

.fq-doc-link {
    display: flex; align-items: center; gap: 8px;
    font-size: 13.5px; color: var(--navy); text-decoration: none;
    padding: 9px 12px; border-radius: 10px;
    transition: background .15s ease;
}
.fq-doc-link:hover, .fq-doc-link:focus-visible { background: var(--bg); color: var(--navy); }

/* ── Accessibility ── */
.fq a:focus-visible,
.fq button:focus-visible,
.fq-cta-btn:focus-visible,
.fq-toc-item:focus-visible,
.fq-item-q:focus-visible,
.fq-search input:focus-visible {
    outline: 2px solid var(--em-2);
    outline-offset: 3px;
    border-radius: 8px;
}

@media (prefers-reduced-motion: reduce) {
    .fq-category, .fq-note {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
    }
    .fq-item-a { transition: none; }
}
</style>
@endpush

@section('content')
<div class="fq">

    {{-- ══ HERO ══ --}}
    <section class="fq-hero" aria-labelledby="fq-hero-title">
        <div class="fq-hero-grid" aria-hidden="true"></div>
        <div class="fq-hero-inner position-relative" style="z-index:1;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="fq-hero-eyebrow">
                        <i class="bi bi-patch-question-fill" aria-hidden="true"></i> Pusat Bantuan
                    </div>
                    <h1 class="fq-hero-title" id="fq-hero-title">
                        Pertanyaan yang<br>Sering <span>Diajukan</span>
                    </h1>
                    <p class="fq-hero-desc">
                        Temukan jawaban cepat seputar proses penyewaan, pembayaran, dokumen, dan kebijakan
                        kami. Tidak menemukan yang Anda cari? Tim kami siap membantu 24/7.
                    </p>
                    <div class="fq-hero-meta">
                        <div class="fq-hero-chip"><i class="bi bi-list-check" aria-hidden="true"></i> 5 Kategori</div>
                        <div class="fq-hero-chip"><i class="bi bi-headset" aria-hidden="true"></i> Support 24/7</div>
                        <div class="fq-hero-chip"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Jawaban Cepat</div>
                    </div>
                    <div class="fq-search" id="fqSearchWrap">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <label for="fqSearchInput" class="visually-hidden">Cari pertanyaan</label>
                        <input type="text" id="fqSearchInput" placeholder="Cari pertanyaan, contoh: 'denda keterlambatan'" autocomplete="off">
                        <button type="button" class="fq-search-clear" id="fqSearchClear" aria-label="Bersihkan pencarian">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="fq-hero-card">
                        <div class="fq-hero-icon" aria-hidden="true"><i class="bi bi-patch-question-fill"></i></div>
                        <div class="fq-hero-card-title">Butuh Bantuan Lain?</div>
                        <div class="fq-hero-card-sub">Hubungi tim support kami kapan saja</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Wave --}}
    <div class="fq-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="var(--bg, #F8FAFC)"/>
        </svg>
    </div>

    {{-- ══ BODY ══ --}}
    <div style="background:var(--bg);">
        <div class="fq-layout">

            {{-- ═════ MAIN CONTENT ═════ --}}
            <main aria-label="Daftar pertanyaan yang sering diajukan">

                {{-- 1. Pemesanan & Persyaratan --}}
                <section class="fq-category" id="pemesanan" data-category="pemesanan" aria-labelledby="pemesanan-title">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon em" aria-hidden="true"><i class="bi bi-calendar-check-fill"></i></div>
                        <h2 class="fq-cat-title" id="pemesanan-title">Pemesanan &amp; Persyaratan</h2>
                        <span class="fq-cat-count">4 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apa saja dokumen yang dibutuhkan untuk menyewa mobil?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Anda perlu menyiapkan KTP yang masih berlaku dan SIM A aktif atas nama sendiri.
                                    Usia minimal penyewa adalah 21 tahun. Dokumen ini akan diverifikasi saat proses
                                    pemesanan.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Berapa lama proses konfirmasi pemesanan?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Setelah bukti pembayaran diunggah, tim admin biasanya memverifikasi dan
                                    mengonfirmasi status booking dalam waktu 1–3 jam pada jam kerja.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Bisakah saya mengubah tanggal sewa setelah booking dikonfirmasi?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Bisa, selama unit tersedia pada tanggal baru. Hubungi admin melalui WhatsApp
                                    minimal 24 jam sebelum tanggal sewa untuk mengajukan perubahan jadwal.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah saya bisa menyewa tanpa SIM (dengan sopir)?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Ya, tersedia opsi sewa dengan sopir untuk penyewa yang tidak memiliki SIM.
                                    Pilih opsi ini pada halaman pemesanan dan biaya tambahan akan otomatis
                                    ditampilkan pada rincian harga.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 2. Pembayaran --}}
                <section class="fq-category" id="pembayaran" data-category="pembayaran" aria-labelledby="pembayaran-title">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon blue" aria-hidden="true"><i class="bi bi-credit-card-fill"></i></div>
                        <h2 class="fq-cat-title" id="pembayaran-title">Pembayaran</h2>
                        <span class="fq-cat-count">3 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Metode pembayaran apa saja yang diterima?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Kami menerima Transfer Bank, QRIS, E-Wallet, dan pembayaran tunai (Cash) di
                                    lokasi kantor kami.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah ada biaya deposit?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Ya, sebagian besar kendaraan memerlukan deposit yang jumlahnya bervariasi
                                    tergantung tipe mobil. Deposit akan dikembalikan penuh setelah kendaraan
                                    dikembalikan dalam kondisi baik.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana kebijakan refund jika saya membatalkan pesanan?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Refund mengikuti kebijakan pembatalan yang berlaku saat pemesanan dibuat.
                                    Silakan hubungi admin untuk memproses pembatalan dan pengembalian dana.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 3. Penggunaan Kendaraan --}}
                <section class="fq-category" id="kendaraan" data-category="kendaraan" aria-labelledby="kendaraan-title">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon amber" aria-hidden="true"><i class="bi bi-car-front-fill"></i></div>
                        <h2 class="fq-cat-title" id="kendaraan-title">Penggunaan Kendaraan</h2>
                        <span class="fq-cat-count">3 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah kendaraan boleh dibawa keluar kota?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Boleh, selama masih dalam wilayah domestik. Perjalanan ke luar negeri atau
                                    penggunaan untuk balap dan off-road ekstrem tidak diperkenankan.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apa yang terjadi jika saya terlambat mengembalikan mobil?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Keterlambatan pengembalian akan dikenakan denda sesuai tarif harian yang
                                    berlaku, dihitung per hari penuh keterlambatan.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana kondisi bahan bakar saat serah terima dan pengembalian?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Kendaraan diserahkan dengan bahan bakar penuh dan wajib dikembalikan dengan
                                    kondisi bahan bakar minimal sama seperti saat pengambilan.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 4. Kerusakan & Asuransi --}}
                <section class="fq-category" id="asuransi" data-category="asuransi" aria-labelledby="asuransi-title">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon red" aria-hidden="true"><i class="bi bi-shield-fill-exclamation"></i></div>
                        <h2 class="fq-cat-title" id="asuransi-title">Kerusakan &amp; Asuransi</h2>
                        <span class="fq-cat-count">2 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apa yang harus dilakukan jika terjadi kecelakaan?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Segera hubungi tim kami melalui WhatsApp dan laporkan kejadian ke pihak
                                    berwajib jika diperlukan. Tim kami akan membantu proses klaim asuransi.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah semua kerusakan ditanggung asuransi?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Tidak. Asuransi mencakup kerusakan akibat kecelakaan di luar kelalaian
                                    penyewa. Kerusakan akibat pelanggaran lalu lintas, parkir sembarangan, atau
                                    kelalaian penyewa menjadi tanggung jawab penyewa.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 5. Akun & Layanan --}}
                <section class="fq-category" id="akun" data-category="akun" aria-labelledby="akun-title">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon green" aria-hidden="true"><i class="bi bi-person-gear"></i></div>
                        <h2 class="fq-cat-title" id="akun-title">Akun &amp; Layanan</h2>
                        <span class="fq-cat-count">2 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana cara menghubungi customer service?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Tim customer service kami tersedia 24/7 melalui WhatsApp yang tercantum di
                                    halaman kontak, atau melalui formulir kontak di website.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-q" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana cara menghapus data akun saya?</span>
                                <span class="fq-item-q-icon" aria-hidden="true"><i class="bi bi-plus"></i></span>
                            </button>
                            <div class="fq-item-a">
                                <div class="fq-item-a-inner">
                                    Anda dapat mengajukan permintaan penghapusan data melalui kontak resmi kami.
                                    Lihat halaman Kebijakan Privasi untuk detail hak Anda atas data pribadi.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- No results state --}}
                <div class="fq-empty" id="fqEmptyState">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <p>Tidak ada pertanyaan yang cocok dengan pencarian Anda.</p>
                </div>

                {{-- Closing note --}}
                <div class="fq-note" role="note" aria-label="Butuh bantuan lebih lanjut">
                    <div class="fq-note-icon" aria-hidden="true"><i class="bi bi-headset"></i></div>
                    <div>
                        <div class="fq-note-title">Masih Ada Pertanyaan?</div>
                        <p class="fq-note-desc">
                            Tim support kami siap membantu Anda kapan saja, 24 jam sehari, 7 hari seminggu.
                            Jangan ragu untuk menghubungi kami langsung.
                        </p>
                        <a href="{{ route('public.contact') ?? '#' }}" class="fq-note-link">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi Kami
                        </a>
                    </div>
                </div>

            </main>

            {{-- ═════ SIDEBAR ═════ --}}
            <aside class="fq-sidebar" aria-label="Navigasi kategori dan informasi tambahan">

                {{-- Category jump nav --}}
                <nav class="fq-sidebar-card" aria-label="Kategori FAQ">
                    <div class="fq-sidebar-header">
                        <div class="fq-sidebar-header-title">Kategori</div>
                        <div class="fq-sidebar-header-sub">5 kategori pertanyaan</div>
                    </div>
                    <div class="fq-sidebar-body">
                        <a href="#pemesanan" class="fq-toc-item">
                            <i class="bi bi-calendar-check-fill" style="color:var(--em);" aria-hidden="true"></i>
                            Pemesanan &amp; Persyaratan
                            <span class="fq-toc-num">4</span>
                        </a>
                        <a href="#pembayaran" class="fq-toc-item">
                            <i class="bi bi-credit-card-fill" style="color:#2563EB;" aria-hidden="true"></i>
                            Pembayaran
                            <span class="fq-toc-num">3</span>
                        </a>
                        <a href="#kendaraan" class="fq-toc-item">
                            <i class="bi bi-car-front-fill" style="color:#D97706;" aria-hidden="true"></i>
                            Penggunaan Kendaraan
                            <span class="fq-toc-num">3</span>
                        </a>
                        <a href="#asuransi" class="fq-toc-item">
                            <i class="bi bi-shield-fill-exclamation" style="color:#DC2626;" aria-hidden="true"></i>
                            Kerusakan &amp; Asuransi
                            <span class="fq-toc-num">2</span>
                        </a>
                        <a href="#akun" class="fq-toc-item">
                            <i class="bi bi-person-gear" style="color:#16A34A;" aria-hidden="true"></i>
                            Akun &amp; Layanan
                            <span class="fq-toc-num">2</span>
                        </a>
                    </div>
                </nav>

                {{-- Info Card --}}
                <div class="fq-sidebar-card">
                    <div class="fq-sidebar-body">
                        <p style="font-family:var(--font-display);font-weight:700;font-size:14px;color:var(--navy);margin-bottom:14px;">
                            <i class="bi bi-info-circle-fill" style="color:var(--em);margin-right:6px;" aria-hidden="true"></i>
                            Tips Cepat
                        </p>
                        <div class="fq-info-list">
                            <div class="fq-info-item">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                Gunakan kolom pencarian untuk menemukan jawaban lebih cepat
                            </div>
                            <div class="fq-info-item">
                                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                                Lihat Syarat &amp; Ketentuan untuk detail kebijakan lengkap
                            </div>
                            <div class="fq-info-item">
                                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                                Lihat Kebijakan Privasi untuk detail perlindungan data
                            </div>
                            <div class="fq-info-item">
                                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                Customer service tersedia 24/7 via WhatsApp
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <a href="{{ route('public.cars.index') }}" class="fq-cta-btn">
                    <i class="bi bi-car-front-fill" aria-hidden="true"></i>
                    Mulai Sewa Sekarang
                </a>

                {{-- Other links --}}
                <div class="fq-sidebar-card" style="margin-top:16px;">
                    <div class="fq-sidebar-body" style="padding-top:16px;padding-bottom:16px;">
                        <p style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:12px;">Dokumen Lainnya</p>
                        <nav style="display:flex;flex-direction:column;gap:6px;" aria-label="Dokumen lainnya">
                            <a href="{{ route('terms') }}" class="fq-doc-link">
                                <i class="bi bi-file-earmark-text" style="color:var(--em);font-size:14px;" aria-hidden="true"></i>
                                Syarat &amp; Ketentuan
                            </a>
                            <a href="{{ route('privacy') }}" class="fq-doc-link">
                                <i class="bi bi-shield-lock" style="color:var(--em);font-size:14px;" aria-hidden="true"></i>
                                Kebijakan Privasi
                            </a>
                            <a href="{{ route('public.about') }}" class="fq-doc-link">
                                <i class="bi bi-building" style="color:var(--em);font-size:14px;" aria-hidden="true"></i>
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
(function () {
    /* ── Accordion toggle (single-open-at-a-time within a category is NOT enforced;
         each item toggles independently, which is the friendlier FAQ pattern) ── */
    var items = document.querySelectorAll('.fq-item');
    items.forEach(function (item) {
        var btn = item.querySelector('.fq-item-q');
        btn.addEventListener('click', function () {
            var isOpen = item.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    /* ── Category jump nav: scroll-spy + smooth active state ── */
    var categories = ['pemesanan','pembayaran','kendaraan','asuransi','akun'];
    var links = {};
    categories.forEach(function (id) {
        links[id] = document.querySelector('.fq-toc-item[href="#' + id + '"]');
    });
    function onScroll() {
        var scrollY = window.scrollY + 120;
        var active = null;
        categories.forEach(function (id) {
            var el = document.getElementById(id);
            if (el && el.offsetTop <= scrollY) active = id;
        });
        categories.forEach(function (id) {
            if (links[id]) links[id].classList.toggle('active', id === active);
        });
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ── Live search: filters questions by text, hides empty categories ── */
    var searchInput = document.getElementById('fqSearchInput');
    var searchWrap = document.getElementById('fqSearchWrap');
    var clearBtn = document.getElementById('fqSearchClear');
    var emptyState = document.getElementById('fqEmptyState');
    var allCategories = document.querySelectorAll('.fq-category');

    function runFilter() {
        var q = searchInput.value.trim().toLowerCase();
        searchWrap.classList.toggle('has-value', q.length > 0);

        var anyVisible = false;
        allCategories.forEach(function (cat) {
            var catItems = cat.querySelectorAll('.fq-item');
            var catHasVisible = false;
            catItems.forEach(function (item) {
                var text = item.querySelector('.fq-item-q-text').textContent.toLowerCase();
                var answer = item.querySelector('.fq-item-a-inner').textContent.toLowerCase();
                var matches = q === '' || text.indexOf(q) !== -1 || answer.indexOf(q) !== -1;
                item.classList.toggle('is-hidden', !matches);
                if (matches) catHasVisible = true;
            });
            cat.style.display = catHasVisible ? '' : 'none';
            if (catHasVisible) anyVisible = true;
        });

        emptyState.classList.toggle('is-visible', !anyVisible);
    }

    searchInput.addEventListener('input', runFilter);
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        runFilter();
        searchInput.focus();
    });

    /* ── Scroll-reveal fade-up ── */
    var revealTargets = document.querySelectorAll('.fq-category, .fq-note');
    if (!('IntersectionObserver' in window)) {
        revealTargets.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry, i) {
                if (entry.isIntersecting) {
                    setTimeout(function () { entry.target.classList.add('is-visible'); }, i * 60);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        revealTargets.forEach(function (el) { observer.observe(el); });
    }
})();
</script>
@endpush
@endsection