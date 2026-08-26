@extends('layouts.app')

@section('title', 'FAQ — DriveX | Pertanyaan yang Sering Diajukan')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   FAQ PAGE — Apple.com inspired design language
   Clean white surfaces, SF Pro type stack, blue accent,
   generous whitespace, soft rounded cards, subtle motion.
═══════════════════════════════════════════════════════════ */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root{
    --ap-bg:#fbfbfd;
    --ap-bg-soft:#f5f5f7;
    --ap-text:#1d1d1f;
    --ap-text-secondary:#4b4b50;
    --ap-border:#d2d2d7;
    --ap-blue:#0071e3;
    --ap-blue-dark:#0058b3;
}
[data-theme="dark"]{
    --ap-bg:#000000;
    --ap-bg-soft:#1d1d1f;
    --ap-text:#f5f5f7;
    --ap-text-secondary:#a1a1a6;
    --ap-border:#3a3a3c;
    --ap-blue:#2997ff;
    --ap-blue-dark:#5cb1ff;
}

.fq-reveal {
    opacity: 0; transform: translateY(16px);
    transition: opacity .8s cubic-bezier(.28,.11,.32,1), transform .8s cubic-bezier(.28,.11,.32,1);
}
.fq-reveal.fq-in { opacity: 1; transform: translateY(0); }
.fq-d1 { transition-delay: 90ms; }
.fq-d2 { transition-delay: 180ms; }

* { font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Inter', 'Helvetica Neue', Arial, sans-serif; }

/* ═══════════════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════════════ */
.fq-hero {
    position: relative; overflow: hidden;
    min-height: 460px; display: flex; align-items: center;
}
.fq-hero-bg {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, #000 0%, #0a0a0c 100%);
}
.fq-hero-bg::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(720px 420px at 50% -10%, rgba(41,151,255,.22), transparent 70%);
}

.fq-hero-inner {
    position: relative; z-index: 2;
    width: 100%; padding: 130px 0 60px;
    text-align: center;
}

.fq-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 12px; font-weight: 590; text-transform: uppercase; letter-spacing: .08em;
    color: rgba(255,255,255,.92);
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
    padding: 6px 15px; border-radius: 980px; backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px); margin-bottom: 22px;
}
.fq-eyebrow i { color: #2997ff; font-size: 11px; }

.fq-hero h1 {
    font-weight: 700;
    font-size: clamp(30px, 4.6vw, 54px);
    line-height: 1.07; letter-spacing: -.03em; color: #f5f5f7; margin: 0 0 18px;
}
.fq-hero h1 span { 
    background: linear-gradient(135deg, #2997ff, #5ac8fa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: #2997ff;
}
.fq-hero p {
    font-size: clamp(16px, 1.3vw, 19px); color: rgba(255,255,255,.62);
    line-height: 1.55; max-width: 480px; margin: 0 auto 26px; font-weight: 400;
}
.fq-hero-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; justify-content: center; }
.fq-chip {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 12.5px; color: rgba(255,255,255,.72); font-weight: 500;
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
    padding: 7px 14px; border-radius: 980px;
}
.fq-chip i { color: #2997ff; font-size: 12px; }

/* Search bar */
.fq-search {
    position: relative; max-width: 460px; margin: 0 auto;
}
.fq-search i.bi-search {
    position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
    color: rgba(255,255,255,.5); font-size: 16px; pointer-events: none;
}
.fq-search input {
    width: 100%; padding: 14px 44px 14px 46px;
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
    border-radius: 14px; color: #fff; font-size: 14.5px;
    transition: border-color .2s, box-shadow .2s;
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
}
.fq-search input::placeholder { color: rgba(255,255,255,.5); }
.fq-search input:focus {
    outline: none; border-color: #2997ff; box-shadow: 0 0 0 4px rgba(41,151,255,.15);
    background: rgba(255,255,255,.1);
}
.fq-search-clear {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.1); color: #fff;
    width: 28px; height: 28px; border-radius: 8px; display: none;
    align-items: center; justify-content: center; cursor: pointer; font-size: 14px;
    transition: all .15s;
}
.fq-search-clear:hover { background: rgba(255,255,255,.2); }
.fq-search.has-value .fq-search-clear { display: flex; }
/* (Hero stat card removed) */


/* ═══════════════════════════════════════════════════════════
   BODY
═══════════════════════════════════════════════════════════ */
.fq-body { background: var(--ap-bg); padding: 72px 0 100px; }

.fq-grid {
    display: grid; grid-template-columns: 1fr 300px; gap: 32px; align-items: start;
}
@media (max-width: 991px) { .fq-grid { grid-template-columns: 1fr; } }

/* ── Category card ── */
.fq-cat {
    background: var(--ap-bg); border: 1px solid var(--ap-border);
    border-radius: 18px; overflow: hidden; margin-bottom: 20px;
    transition: box-shadow .3s ease, border-color .3s ease;
}
.fq-cat:hover { box-shadow: 0 4px 24px rgba(0,0,0,.06); border-color: rgba(0,113,227,.25); }
[data-theme="dark"] .fq-cat:hover { box-shadow: 0 4px 24px rgba(0,0,0,.4); }

.fq-cat-head {
    padding: 22px 26px; display: flex; align-items: center; gap: 14px;
    border-bottom: 1px solid var(--ap-border);
}

.fq-cat-icon {
    width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 17px;
    background: rgba(0,113,227,.12); color: var(--ap-blue);
}

.fq-cat-title {
    font-weight: 600; font-size: 18px; letter-spacing: -.01em; color: var(--ap-text); margin: 0;
}
.fq-cat-count {
    margin-left: auto; font-size: 11px; font-weight: 600; letter-spacing: .02em;
    color: var(--ap-text-secondary);
    background: var(--ap-bg-soft); border: 1px solid var(--ap-border);
    padding: 4px 11px; border-radius: 999px;
}

/* ── Accordion items ── */
.fq-item { border-bottom: 1px solid var(--ap-border); }
.fq-item:last-child { border-bottom: none; }
.fq-item.is-hidden { display: none; }

.fq-item-btn {
    width: 100%; display: flex; align-items: center; gap: 14px;
    padding: 18px 26px; background: none; border: none; text-align: left;
    cursor: pointer;
    transition: background .15s;
}
.fq-item-btn:hover { background: var(--ap-bg-soft); }

.fq-item-q-text {
    font-size: 15px; font-weight: 500; color: var(--ap-text); line-height: 1.5; flex: 1;
}

.fq-item-icon {
    width: 26px; height: 26px; border-radius: 8px; flex-shrink: 0;
    background: rgba(0,113,227,.1); color: var(--ap-blue);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    transition: transform .3s cubic-bezier(.16,1,.3,1), background .2s, color .2s;
}
.fq-item.is-open .fq-item-icon { transform: rotate(45deg); background: var(--ap-blue); color: #fff; }
.fq-item-btn:hover .fq-item-icon { background: rgba(0,113,227,.12); color: var(--ap-blue); }

.fq-item-body {
    max-height: 0; overflow: hidden;
    transition: max-height .35s cubic-bezier(.16,1,.3,1);
}
.fq-item.is-open .fq-item-body { max-height: 500px; }

.fq-item-ans {
    padding: 0 26px 20px 26px;
    font-size: 14.5px; color: var(--ap-text-secondary); line-height: 1.7;
    border-left: 2px solid rgba(0,113,227,.25); margin-left: 26px;
}

/* ── No-results state ── */
.fq-empty {
    display: none; text-align: center; padding: 56px 24px;
    background: var(--ap-bg); border: 1px solid var(--ap-border);
    border-radius: 18px;
}
.fq-empty.is-visible { display: block; }
.fq-empty i { font-size: 36px; color: var(--ap-text-secondary); margin-bottom: 14px; display: block; }
.fq-empty p { font-size: 15px; color: var(--ap-text-secondary); margin: 0; }

/* ── CTA Note ── */
.fq-note {
    background: linear-gradient(180deg, #000, #101014);
    border-radius: 18px; padding: 36px;
    display: flex; align-items: flex-start; gap: 18px;
    position: relative; overflow: hidden;
}
.fq-note::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(480px 260px at 90% 0%, rgba(41,151,255,.16), transparent 70%);
    pointer-events: none;
}
.fq-note-icon {
    width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #2997ff; position: relative; z-index: 1;
}
.fq-note-body { position: relative; z-index: 1; }
.fq-note-title {
    font-weight: 600; letter-spacing: -.01em;
    font-size: 19px; color: #f5f5f7; margin-bottom: 8px;
}
.fq-note-desc { font-size: 15px; color: rgba(255,255,255,.6); line-height: 1.65; margin: 0 0 18px; }
.fq-note-link {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 14px; font-weight: 600; color: #fff;
    background: var(--ap-blue);
    padding: 11px 22px; border-radius: 999px; text-decoration: none;
    transition: background .2s ease;
}
.fq-note-link:hover { color: #fff; background: var(--ap-blue-dark); }

/* ═══════════════════════════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════════════════════════ */
.fq-sidebar { position: sticky; top: 92px; }

.fq-sidebar-card {
    background: var(--ap-bg); border: 1px solid var(--ap-border);
    border-radius: 18px; overflow: hidden; margin-bottom: 14px;
}

.fq-sidebar-head {
    background: linear-gradient(180deg, #000, #101014);
    padding: 18px 22px; position: relative; overflow: hidden;
}
.fq-sidebar-head::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(220px 140px at 100% 0%, rgba(41,151,255,.2), transparent 70%);
    pointer-events: none;
}
.fq-sidebar-head-title { font-weight: 600; font-size: 13.5px; color: #f5f5f7; margin: 0; position: relative; z-index: 1; }
.fq-sidebar-head-sub { font-size: 11.5px; color: rgba(255,255,255,.5); margin-top: 3px; position: relative; z-index: 1; }
.fq-sidebar-body { padding: 16px 18px; }

.fq-toc-item {
    display: flex; align-items: center; gap: 9px;
    padding: 10px 12px; border-radius: 10px;
    font-size: 13px; color: var(--ap-text-secondary);
    text-decoration: none; transition: all .15s ease;
    margin-bottom: 2px; background: none; border: none;
    width: 100%; text-align: left; cursor: pointer; font-weight: 500;
}
.fq-toc-item i { font-size: 13px; flex-shrink: 0; }
.fq-toc-item:hover, .fq-toc-item.active {
    background: var(--ap-bg-soft); color: var(--ap-text);
}
.fq-toc-item.active { color: var(--ap-blue); }
.fq-toc-badge {
    margin-left: auto; font-size: 10px; font-weight: 700; color: var(--ap-text-secondary);
    background: var(--ap-bg); border: 1px solid var(--ap-border); padding: 1px 7px; border-radius: 999px;
}

.fq-cta-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px;
    background: var(--ap-blue);
    color: #fff; border: none; border-radius: 999px;
    font-weight: 600; font-size: 14px; letter-spacing: -.01em;
    text-decoration: none; cursor: pointer;
    transition: background .2s ease; margin-bottom: 14px;
}
.fq-cta-btn:hover { color: #fff; background: var(--ap-blue-dark); }

.fq-link-item {
    display: flex; align-items: center; gap: 10px;
    font-size: 13.5px; color: var(--ap-text); text-decoration: none;
    padding: 13px 18px; border-bottom: 1px solid var(--ap-border);
    transition: all .15s; font-weight: 500;
}
.fq-link-item:last-child { border-bottom: none; }
.fq-link-item i { color: var(--ap-blue); font-size: 14px; width: 18px; flex-shrink: 0; }
.fq-link-item:hover { background: var(--ap-bg-soft); color: var(--ap-blue); }
.fq-link-item .arr { margin-left: auto; color: var(--ap-text-secondary); font-size: 12px; transition: transform .15s; }
.fq-link-item:hover .arr { transform: translateX(3px); color: var(--ap-blue); }

@media (max-width: 991px) { .fq-sidebar { position: static; } }
@media (max-width: 767px) { .fq-body { padding: 48px 0 64px; } .fq-hero-inner { padding: 100px 0 56px; } }

@media (prefers-reduced-motion: reduce) {
    .fq-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
    .fq-item-body { transition: none; }
}
</style>
@endpush

@section('content')

{{-- ═══ HERO ═══ --}}
<section class="fq-hero" aria-labelledby="fq-page-title">
    <div class="fq-hero-bg"></div>
    <div class="fq-hero-inner">
        <div class="container">
            <div class="fq-eyebrow"><i class="bi bi-patch-question-fill"></i> Pusat Bantuan</div>
            <h1 id="fq-page-title">
                Pertanyaan yang<br>Sering <span>Diajukan</span>
            </h1>
            <p>
                Temukan jawaban cepat seputar proses penyewaan, pembayaran, dokumen, dan kebijakan kami.
                Tidak menemukan yang Anda cari? Tim kami siap 24/7.
            </p>
            <div class="fq-hero-chips">
                <div class="fq-chip"><i class="bi bi-list-check"></i> 5 Kategori</div>
                <div class="fq-chip"><i class="bi bi-headset"></i> Support 24/7</div>
                <div class="fq-chip"><i class="bi bi-lightning-charge-fill"></i> Jawaban Cepat</div>
            </div>
            <div class="fq-search" id="fqSearchWrap">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label for="fqSearchInput" class="visually-hidden">Cari pertanyaan</label>
                <input type="text" id="fqSearchInput"
                    placeholder="Cari pertanyaan, contoh: 'deposit' atau 'bahan bakar'..."
                    autocomplete="off">
                <button type="button" class="fq-search-clear" id="fqSearchClear" aria-label="Bersihkan pencarian">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- ═══ BODY ═══ --}}
<div class="fq-body">
    <div class="container">
        <div class="fq-grid">

            {{-- ════ MAIN COLUMN ════ --}}
            <main aria-label="Daftar pertanyaan">

                {{-- 1. Pemesanan & Persyaratan --}}
                <section class="fq-cat fq-reveal" id="pemesanan" data-cat="pemesanan">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon"><i class="bi bi-calendar-check-fill"></i></div>
                        <h2 class="fq-cat-title">Pemesanan & Persyaratan</h2>
                        <span class="fq-cat-count">4 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apa saja dokumen yang dibutuhkan untuk menyewa mobil?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Anda perlu menyiapkan KTP yang masih berlaku dan SIM A aktif atas nama sendiri.
                                    Usia minimal penyewa adalah 21 tahun. Dokumen ini akan diverifikasi saat proses pemesanan.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Berapa lama proses konfirmasi pemesanan?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Setelah bukti pembayaran diunggah, tim admin biasanya memverifikasi dan mengonfirmasi
                                    status booking dalam waktu 1–3 jam pada jam kerja.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Bisakah saya mengubah tanggal sewa setelah booking dikonfirmasi?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Bisa, selama unit tersedia pada tanggal baru. Hubungi admin melalui WhatsApp
                                    minimal 24 jam sebelum tanggal sewa untuk mengajukan perubahan jadwal.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah saya bisa menyewa tanpa SIM (dengan sopir)?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Ya, tersedia opsi sewa dengan sopir untuk penyewa yang tidak memiliki SIM.
                                    Pilih opsi ini pada halaman pemesanan dan biaya tambahan akan otomatis ditampilkan.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 2. Pembayaran --}}
                <section class="fq-cat fq-reveal fq-d1" id="pembayaran" data-cat="pembayaran">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon"><i class="bi bi-credit-card-fill"></i></div>
                        <h2 class="fq-cat-title">Pembayaran</h2>
                        <span class="fq-cat-count">3 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Metode pembayaran apa saja yang diterima?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Kami menerima Transfer Bank, QRIS, E-Wallet (OVO, GoPay, Dana), dan pembayaran tunai (Cash)
                                    di lokasi kantor kami.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah ada biaya deposit?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Ya, sebagian besar kendaraan memerlukan deposit yang jumlahnya bervariasi tergantung tipe mobil.
                                    Deposit akan dikembalikan penuh setelah kendaraan dikembalikan dalam kondisi baik.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana kebijakan refund jika saya membatalkan pesanan?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Refund mengikuti kebijakan pembatalan yang berlaku saat pemesanan dibuat.
                                    Silakan hubungi admin untuk memproses pembatalan dan pengembalian dana.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 3. Penggunaan Kendaraan --}}
                <section class="fq-cat fq-reveal" id="kendaraan" data-cat="kendaraan">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon"><i class="bi bi-car-front-fill"></i></div>
                        <h2 class="fq-cat-title">Penggunaan Kendaraan</h2>
                        <span class="fq-cat-count">3 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah kendaraan boleh dibawa keluar kota?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Boleh, selama masih dalam wilayah domestik Indonesia. Perjalanan ke luar negeri
                                    atau penggunaan untuk balap dan off-road ekstrem tidak diperkenankan.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apa yang terjadi jika saya terlambat mengembalikan mobil?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Keterlambatan pengembalian akan dikenakan denda sesuai tarif harian yang berlaku,
                                    dihitung per hari penuh keterlambatan.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana kondisi bahan bakar saat serah terima dan pengembalian?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Kendaraan diserahkan dengan bahan bakar penuh dan wajib dikembalikan dengan
                                    kondisi bahan bakar minimal sama seperti saat pengambilan.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 4. Kerusakan & Asuransi --}}
                <section class="fq-cat fq-reveal fq-d1" id="asuransi" data-cat="asuransi">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon"><i class="bi bi-shield-fill-exclamation"></i></div>
                        <h2 class="fq-cat-title">Kerusakan & Asuransi</h2>
                        <span class="fq-cat-count">2 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apa yang harus dilakukan jika terjadi kecelakaan?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Segera hubungi tim kami melalui WhatsApp dan laporkan kejadian ke pihak
                                    berwajib jika diperlukan. Tim kami akan membantu proses klaim asuransi.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Apakah semua kerusakan ditanggung asuransi?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Tidak. Asuransi mencakup kerusakan akibat kecelakaan di luar kelalaian penyewa.
                                    Kerusakan akibat pelanggaran lalu lintas atau kelalaian penyewa menjadi tanggung jawab penyewa.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 5. Akun & Layanan --}}
                <section class="fq-cat fq-reveal" id="akun" data-cat="akun">
                    <div class="fq-cat-head">
                        <div class="fq-cat-icon"><i class="bi bi-person-gear"></i></div>
                        <h2 class="fq-cat-title">Akun & Layanan</h2>
                        <span class="fq-cat-count">2 Pertanyaan</span>
                    </div>
                    <div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana cara menghubungi customer service?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Tim customer service kami tersedia 24/7 melalui WhatsApp yang tercantum di
                                    halaman kontak, atau melalui formulir kontak di website.
                                </div>
                            </div>
                        </div>
                        <div class="fq-item">
                            <button class="fq-item-btn" aria-expanded="false">
                                <span class="fq-item-q-text">Bagaimana cara menghapus data akun saya?</span>
                                <span class="fq-item-icon"><i class="bi bi-plus" aria-hidden="true"></i></span>
                            </button>
                            <div class="fq-item-body">
                                <div class="fq-item-ans">
                                    Anda dapat mengajukan permintaan penghapusan data melalui kontak resmi kami.
                                    Lihat halaman Kebijakan Privasi untuk detail hak Anda atas data pribadi.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- No results --}}
                <div class="fq-empty" id="fqEmpty">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <p>Tidak ada pertanyaan yang cocok dengan pencarian Anda.</p>
                </div>

                {{-- CTA Note --}}
                <div class="fq-note fq-reveal fq-d2">
                    <div class="fq-note-icon"><i class="bi bi-headset"></i></div>
                    <div class="fq-note-body">
                        <div class="fq-note-title">Masih Ada Pertanyaan?</div>
                        <p class="fq-note-desc">
                            Tim support kami siap membantu Anda kapan saja — 24 jam sehari, 7 hari seminggu.
                            Jangan ragu untuk menghubungi kami langsung.
                        </p>
                        <a href="{{ route('public.contact') }}" class="fq-note-link">
                            <i class="bi bi-chat-dots-fill"></i> Hubungi Kami Sekarang
                        </a>
                    </div>
                </div>
            </main>

            {{-- ════ SIDEBAR ════ --}}
            <aside class="fq-sidebar fq-reveal fq-d1" aria-label="Navigasi kategori">

                {{-- Category nav --}}
                <nav class="fq-sidebar-card" aria-label="Kategori FAQ">
                    <div class="fq-sidebar-head">
                        <div class="fq-sidebar-head-title">Kategori</div>
                        <div class="fq-sidebar-head-sub">5 kategori pertanyaan</div>
                    </div>
                    <div class="fq-sidebar-body" style="padding:10px;">
                        <button class="fq-toc-item" data-target="pemesanan">
                            <i class="bi bi-calendar-check-fill" style="color:var(--ap-blue);"></i>
                            Pemesanan & Persyaratan
                            <span class="fq-toc-badge">4</span>
                        </button>
                        <button class="fq-toc-item" data-target="pembayaran">
                            <i class="bi bi-credit-card-fill" style="color:var(--ap-blue);"></i>
                            Pembayaran
                            <span class="fq-toc-badge">3</span>
                        </button>
                        <button class="fq-toc-item" data-target="kendaraan">
                            <i class="bi bi-car-front-fill" style="color:var(--ap-blue);"></i>
                            Penggunaan Kendaraan
                            <span class="fq-toc-badge">3</span>
                        </button>
                        <button class="fq-toc-item" data-target="asuransi">
                            <i class="bi bi-shield-fill-exclamation" style="color:var(--ap-blue);"></i>
                            Kerusakan & Asuransi
                            <span class="fq-toc-badge">2</span>
                        </button>
                        <button class="fq-toc-item" data-target="akun">
                            <i class="bi bi-person-gear" style="color:var(--ap-blue);"></i>
                            Akun & Layanan
                            <span class="fq-toc-badge">2</span>
                        </button>
                    </div>
                </nav>

                {{-- CTA --}}
                <a href="{{ route('public.cars.index') }}" class="fq-cta-btn">
                    <i class="bi bi-car-front-fill"></i> Mulai Sewa Kendaraan
                </a>

                {{-- Quick links --}}
                <div class="fq-sidebar-card">
                    <div style="padding:13px 18px;font-size:11px;font-weight:600;letter-spacing:.02em;color:var(--ap-text-secondary);border-bottom:1px solid var(--ap-border);">
                        Dokumen & Info
                    </div>
                    <a href="{{ route('terms') }}" class="fq-link-item">
                        <i class="bi bi-file-earmark-text"></i> Syarat & Ketentuan
                        <i class="bi bi-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('privacy') }}" class="fq-link-item">
                        <i class="bi bi-shield-lock"></i> Kebijakan Privasi
                        <i class="bi bi-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('public.contact') }}" class="fq-link-item">
                        <i class="bi bi-envelope-fill"></i> Hubungi Kami
                        <i class="bi bi-arrow-right arr"></i>
                    </a>
                    <a href="{{ route('public.about') }}" class="fq-link-item">
                        <i class="bi bi-building"></i> Tentang DriveX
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

    /* ── Scroll reveal ── */
    var els = document.querySelectorAll('.fq-reveal');
    if ('IntersectionObserver' in window) {
        var ro = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('fq-in'); ro.unobserve(e.target); }
            });
        }, { threshold: 0.1 });
        els.forEach(function (el) { ro.observe(el); });
    } else {
        els.forEach(function (el) { el.classList.add('fq-in'); });
    }

    /* ── Accordion ── */
    document.querySelectorAll('.fq-item-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = this.closest('.fq-item');
            var isOpen = item.classList.toggle('is-open');
            this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    /* ── Sidebar category scroll ── */
    document.querySelectorAll('.fq-toc-item[data-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.dataset.target;
            var el = document.getElementById(id);
            if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            document.querySelectorAll('.fq-toc-item').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
        });
    });

    /* ── Scroll spy ── */
    var cats = ['pemesanan','pembayaran','kendaraan','asuransi','akun'];
    function onScroll() {
        var sy = window.scrollY + 130;
        var active = null;
        cats.forEach(function (id) {
            var el = document.getElementById(id);
            if (el && el.offsetTop <= sy) active = id;
        });
        if (active) {
            document.querySelectorAll('.fq-toc-item').forEach(function (b) {
                b.classList.toggle('active', b.dataset.target === active);
            });
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });

    /* ── Live search ── */
    var searchInput = document.getElementById('fqSearchInput');
    var searchWrap  = document.getElementById('fqSearchWrap');
    var clearBtn    = document.getElementById('fqSearchClear');
    var emptyState  = document.getElementById('fqEmpty');

    function doSearch() {
        var q = searchInput.value.trim().toLowerCase();
        searchWrap.classList.toggle('has-value', q.length > 0);

        var anyVisible = false;
        document.querySelectorAll('.fq-item').forEach(function (item) {
            var text = (item.querySelector('.fq-item-q-text').textContent +
                        item.querySelector('.fq-item-ans').textContent).toLowerCase();
            var show = !q || text.includes(q);
            item.classList.toggle('is-hidden', !show);
            if (show) anyVisible = true;
        });

        document.querySelectorAll('.fq-cat').forEach(function (cat) {
            var hasVisible = Array.from(cat.querySelectorAll('.fq-item')).some(function (it) {
                return !it.classList.contains('is-hidden');
            });
            cat.style.display = hasVisible ? '' : 'none';
        });

        emptyState.classList.toggle('is-visible', !anyVisible);
    }

    searchInput.addEventListener('input', doSearch);
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        doSearch();
        searchInput.focus();
    });
})();
</script>
@endpush
@endsection