@extends('layouts.app')

@section('title', 'Kebijakan Privasi — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   PRIVACY PAGE — Apple.com inspired design language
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

.doc-reveal {
    opacity: 0; transform: translateY(16px);
    transition: opacity .8s cubic-bezier(.28,.11,.32,1), transform .8s cubic-bezier(.28,.11,.32,1);
}
.doc-reveal.doc-in { opacity: 1; transform: translateY(0); }
.doc-d1 { transition-delay: 90ms; }
.doc-d2 { transition-delay: 180ms; }

* { font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Inter', 'Helvetica Neue', Arial, sans-serif; }

/* ── HERO ── */
.doc-hero {
    position: relative; overflow: hidden;
    min-height: 420px; display: flex; align-items: center;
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
    width: 100%; padding: 130px 0 60px;
    text-align: center;
}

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
    font-weight: 700;
    font-size: clamp(32px, 5.2vw, 56px); line-height: 1.08; letter-spacing: -.03em;
    color: #f5f5f7; margin: 0 0 20px;
}
.doc-hero h1 span {
    background: linear-gradient(135deg, #2997ff, #5ac8fa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: #2997ff;
}
.doc-hero p {
    font-size: clamp(16px, 1.4vw, 19px); color: rgba(255,255,255,.62);
    line-height: 1.6; max-width: 640px; margin: 0 auto 32px; font-weight: 400;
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
.doc-body { background: var(--ap-bg); padding: 72px 0 100px; }

.doc-grid {
    display: grid; grid-template-columns: 1fr 280px; gap: 32px; align-items: start;
}
@media (max-width: 991px) { .doc-grid { grid-template-columns: 1fr; } }

.doc-section {
    background: var(--ap-bg); border: 1px solid var(--ap-border);
    border-radius: 18px; overflow: hidden; margin-bottom: 20px;
    transition: box-shadow .3s ease, border-color .3s ease;
}
.doc-section:hover { box-shadow: 0 4px 24px rgba(0,0,0,.06); border-color: rgba(0,113,227,.25); }
[data-theme="dark"] .doc-section:hover { box-shadow: 0 4px 24px rgba(0,0,0,.4); }

.doc-section-head {
    padding: 24px 28px; display: flex; align-items: center; gap: 14px;
    border-bottom: 1px solid var(--ap-border);
}

.doc-section-icon {
    width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 17px;
    background: rgba(0,113,227,.12); color: var(--ap-blue);
}

.doc-section-title {
    font-weight: 600;
    font-size: 19px; letter-spacing: -.01em; color: var(--ap-text); margin: 0;
}
.doc-section-num {
    margin-left: auto; font-size: 11px; font-weight: 600; letter-spacing: .02em;
    color: var(--ap-text-secondary);
    background: var(--ap-bg-soft); border: 1px solid var(--ap-border);
    padding: 4px 11px; border-radius: 999px;
}

.doc-section-body { padding: 26px 28px; }
.doc-lead { font-size: 15px; color: var(--ap-text-secondary); line-height: 1.6; margin-bottom: 18px; }

.doc-list {
    list-style: none; padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: 13px;
}
.doc-list li {
    display: flex; align-items: flex-start; gap: 12px;
    font-size: 15px; color: var(--ap-text); line-height: 1.6;
}
.doc-list li::before {
    content: '';
    display: inline-block; width: 6px; height: 6px; border-radius: 50%;
    background: var(--ap-blue); flex-shrink: 0; margin-top: 8px;
}

/* Data type badges */
.doc-badges {
    display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px;
}
.doc-badge {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12.5px; font-weight: 600; color: var(--ap-blue);
    background: rgba(0,113,227,.08); border: 1px solid rgba(0,113,227,.18);
    padding: 6px 13px; border-radius: 999px;
}
.doc-badge i { font-size: 13px; }

/* Rights cards */
.doc-rights-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px;
}
@media (max-width: 575px) { .doc-rights-grid { grid-template-columns: 1fr; } }

.doc-right-card {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 16px 18px; border-radius: 14px;
    background: var(--ap-bg-soft); border: 1px solid transparent;
    transition: all .2s;
}
.doc-right-card:hover { border-color: rgba(0,113,227,.25); }
.doc-right-icon {
    width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
    background: rgba(0,113,227,.12); color: var(--ap-blue);
    display: flex; align-items: center; justify-content: center; font-size: 14px;
    transition: all .2s;
}
.doc-right-card:hover .doc-right-icon { background: var(--ap-blue); color: #fff; }
.doc-right-title { font-size: 13.5px; font-weight: 600; color: var(--ap-text); margin-bottom: 2px; }
.doc-right-desc { font-size: 12.5px; color: var(--ap-text-secondary); line-height: 1.5; }

/* Commitment banner */
.doc-agree {
    background: linear-gradient(180deg, #000, #101014);
    border-radius: 18px; padding: 36px;
    display: flex; align-items: flex-start; gap: 18px;
    position: relative; overflow: hidden;
}
.doc-agree::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(480px 260px at 90% 0%, rgba(41,151,255,.16), transparent 70%);
    pointer-events: none;
}
.doc-agree-icon {
    width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #2997ff; position: relative; z-index: 1;
}
.doc-agree-body { position: relative; z-index: 1; }
.doc-agree-title {
    font-weight: 600; letter-spacing: -.01em;
    font-size: 19px; color: #f5f5f7; margin-bottom: 10px;
}
.doc-agree-desc { font-size: 15px; color: rgba(255,255,255,.6); line-height: 1.65; margin: 0; }

/* ── SIDEBAR ── */
.doc-sidebar { position: sticky; top: 92px; }
@media (max-width: 991px) { .doc-sidebar { position: static; } }

.doc-sidebar-card {
    background: var(--ap-bg); border: 1px solid var(--ap-border);
    border-radius: 18px; overflow: hidden; margin-bottom: 14px;
}

.doc-sidebar-head {
    background: linear-gradient(180deg, #000, #101014);
    padding: 18px 22px; position: relative; overflow: hidden;
}
.doc-sidebar-head::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(220px 140px at 100% 0%, rgba(41,151,255,.2), transparent 70%);
    pointer-events: none;
}
.doc-sidebar-head-title { font-weight: 600; font-size: 13.5px; color: #f5f5f7; margin: 0; position: relative; z-index: 1; }
.doc-sidebar-head-sub { font-size: 11.5px; color: rgba(255,255,255,.5); margin-top: 3px; position: relative; z-index: 1; }
.doc-sidebar-body { padding: 10px; }

.doc-toc-item {
    display: flex; align-items: center; gap: 9px;
    padding: 10px 12px; border-radius: 10px;
    font-size: 13px; color: var(--ap-text-secondary); text-decoration: none;
    transition: all .15s ease; margin-bottom: 1px; font-weight: 500;
}
.doc-toc-item i { font-size: 12px; flex-shrink: 0; color: var(--ap-blue); }
.doc-toc-item:hover, .doc-toc-item.active { background: var(--ap-bg-soft); color: var(--ap-text); }
.doc-toc-item.active { color: var(--ap-blue); }
.doc-toc-item .num { margin-left: auto; font-size: 10px; font-weight: 700; color: var(--ap-text-secondary); background: var(--ap-bg); border: 1px solid var(--ap-border); padding: 1px 7px; border-radius: 999px; }

.doc-cta-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px;
    background: var(--ap-blue);
    color: #fff; border: none; border-radius: 999px;
    font-weight: 600; font-size: 14px; letter-spacing: -.01em;
    text-decoration: none; cursor: pointer;
    transition: background .2s ease; margin-bottom: 14px;
}
.doc-cta-btn:hover { color: #fff; background: var(--ap-blue-dark); }

.doc-link-item {
    display: flex; align-items: center; gap: 10px;
    font-size: 13.5px; color: var(--ap-text); text-decoration: none;
    padding: 13px 18px; border-bottom: 1px solid var(--ap-border);
    transition: all .15s; font-weight: 500;
}
.doc-link-item:last-child { border-bottom: none; }
.doc-link-item i { color: var(--ap-blue); font-size: 14px; width: 18px; flex-shrink: 0; }
.doc-link-item:hover { background: var(--ap-bg-soft); color: var(--ap-blue); }
.doc-link-item .arr { margin-left: auto; color: var(--ap-text-secondary); font-size: 12px; transition: transform .15s; }
.doc-link-item:hover .arr { transform: translateX(3px); color: var(--ap-blue); }

@media (max-width: 767px) { .doc-body { padding: 48px 0 64px; } .doc-hero-inner { padding: 100px 0 56px; } }
@media (prefers-reduced-motion: reduce) {
    .doc-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
}
</style>
@endpush

@section('content')

{{-- ═══ HERO ═══ --}}
<section class="doc-hero" aria-labelledby="pv-page-title">
    <div class="doc-hero-bg"></div>
    <div class="doc-hero-inner">
        <div class="container">
            <div class="doc-eyebrow"><i class="bi bi-shield-lock-fill"></i> Perlindungan Data</div>
            <h1 id="pv-page-title">
                Kebijakan <span>Privasi</span><br>& Perlindungan Data
            </h1>
            <p>
                Kami menghargai kepercayaan Anda. Halaman ini menjelaskan data apa saja yang kami kumpulkan,
                bagaimana kami menggunakannya, dan hak yang Anda miliki sebagai pengguna layanan DriveX.
            </p>
            <div class="doc-hero-chips">
                <div class="doc-chip"><i class="bi bi-calendar3"></i> Berlaku sejak Jan 2024</div>
                <div class="doc-chip"><i class="bi bi-file-earmark-text"></i> 6 Bagian Kebijakan</div>
                <div class="doc-chip"><i class="bi bi-lock-fill"></i> Data Terenkripsi</div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ BODY ═══ --}}
<div class="doc-body">
    <div class="container">
        <div class="doc-grid">

            {{-- ════ MAIN ════ --}}
            <main aria-label="Isi kebijakan privasi">

                {{-- 1. Data yang Dikumpulkan --}}
                <section class="doc-section doc-reveal" id="data-dikumpulkan">
                    <div class="doc-section-head">
                        <div class="doc-section-icon"><i class="bi bi-collection-fill"></i></div>
                        <h2 class="doc-section-title">Data yang Kami Kumpulkan</h2>
                        <span class="doc-section-num">Bagian 1</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Untuk memproses pemesanan dan menjaga keamanan transaksi, kami mengumpulkan beberapa jenis data berikut:</p>
                        <ul class="doc-list">
                            <li>Data identitas: nama lengkap, nomor KTP, dan nomor SIM sesuai dokumen yang diunggah.</li>
                            <li>Data kontak: nomor telepon, alamat email, dan alamat domisili.</li>
                            <li>Data transaksi: riwayat pemesanan, metode pembayaran, dan bukti transfer.</li>
                            <li>Data teknis: alamat IP, jenis perangkat, dan browser saat mengakses website.</li>
                            <li>Data lokasi: lokasi pengambilan dan pengembalian kendaraan yang dipilih.</li>
                        </ul>
                        <div class="doc-badges">
                            <span class="doc-badge"><i class="bi bi-person-vcard"></i> Identitas</span>
                            <span class="doc-badge"><i class="bi bi-telephone"></i> Kontak</span>
                            <span class="doc-badge"><i class="bi bi-credit-card"></i> Transaksi</span>
                            <span class="doc-badge"><i class="bi bi-cpu"></i> Teknis</span>
                            <span class="doc-badge"><i class="bi bi-geo-alt"></i> Lokasi</span>
                        </div>
                    </div>
                </section>

                {{-- 2. Penggunaan Data --}}
                <section class="doc-section doc-reveal doc-d1" id="penggunaan-data">
                    <div class="doc-section-head">
                        <div class="doc-section-icon"><i class="bi bi-gear-fill"></i></div>
                        <h2 class="doc-section-title">Bagaimana Kami Menggunakan Data</h2>
                        <span class="doc-section-num">Bagian 2</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Data yang kami kumpulkan digunakan semata-mata untuk mendukung operasional layanan penyewaan kendaraan:</p>
                        <ul class="doc-list">
                            <li>Memverifikasi identitas dan kelayakan penyewa sebelum proses penyewaan disetujui.</li>
                            <li>Memproses pembayaran dan mengonfirmasi status pemesanan kendaraan.</li>
                            <li>Menghubungi penyewa terkait konfirmasi, pengingat, atau perubahan jadwal sewa.</li>
                            <li>Meningkatkan kualitas layanan berdasarkan analisis penggunaan website secara agregat.</li>
                            <li>Mencegah kecurangan, penyalahgunaan akun, atau aktivitas transaksi yang mencurigakan.</li>
                        </ul>
                    </div>
                </section>

                {{-- 3. Berbagi Data --}}
                <section class="doc-section doc-reveal" id="berbagi-data">
                    <div class="doc-section-head">
                        <div class="doc-section-icon"><i class="bi bi-share-fill"></i></div>
                        <h2 class="doc-section-title">Berbagi Data dengan Pihak Ketiga</h2>
                        <span class="doc-section-num">Bagian 3</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Kami tidak menjual data pribadi Anda. Data hanya dibagikan dalam situasi terbatas berikut:</p>
                        <ul class="doc-list">
                            <li>Kepada penyedia layanan pembayaran untuk memverifikasi transaksi yang sah.</li>
                            <li>Kepada pihak asuransi apabila terjadi klaim kerusakan atau kecelakaan kendaraan.</li>
                            <li>Kepada pihak berwenang apabila diwajibkan oleh proses hukum yang berlaku.</li>
                            <li>Tidak pernah dibagikan kepada pihak ketiga untuk kepentingan pemasaran tanpa persetujuan.</li>
                        </ul>
                    </div>
                </section>

                {{-- 4. Keamanan Data --}}
                <section class="doc-section doc-reveal doc-d1" id="keamanan-data">
                    <div class="doc-section-head">
                        <div class="doc-section-icon"><i class="bi bi-shield-fill-check"></i></div>
                        <h2 class="doc-section-title">Keamanan Data</h2>
                        <span class="doc-section-num">Bagian 4</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Kami menerapkan langkah-langkah teknis dan organisasi untuk melindungi data Anda:</p>
                        <ul class="doc-list">
                            <li>Enkripsi SSL/TLS untuk semua transmisi data antara browser Anda dan server kami.</li>
                            <li>Akses ke data pelanggan dibatasi hanya pada personel yang berwenang dan membutuhkan.</li>
                            <li>Pemantauan sistem secara berkala untuk mendeteksi dan mencegah akses tidak sah.</li>
                            <li>Tidak menyimpan detail kartu kredit — pembayaran diproses melalui gateway aman.</li>
                            <li>Prosedur tanggap insiden yang ditetapkan jika terjadi pelanggaran keamanan data.</li>
                        </ul>
                    </div>
                </section>

                {{-- 5. Retensi Data --}}
                <section class="doc-section doc-reveal" id="retensi-data">
                    <div class="doc-section-head">
                        <div class="doc-section-icon"><i class="bi bi-clock-history"></i></div>
                        <h2 class="doc-section-title">Retensi & Penghapusan Data</h2>
                        <span class="doc-section-num">Bagian 5</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Kami hanya menyimpan data selama diperlukan untuk tujuan yang telah dijelaskan:</p>
                        <ul class="doc-list">
                            <li>Data transaksi disimpan selama 5 tahun sesuai kewajiban perpajakan dan hukum yang berlaku.</li>
                            <li>Data akun yang tidak aktif selama 3 tahun akan dihapus secara otomatis dari sistem kami.</li>
                            <li>Anda dapat meminta penghapusan data kapan saja dengan menghubungi kami secara langsung.</li>
                            <li>Setelah permintaan penghapusan diproses, data akan dihapus dalam waktu maksimal 30 hari kerja.</li>
                        </ul>
                    </div>
                </section>

                {{-- 6. Hak Anda --}}
                <section class="doc-section doc-reveal doc-d1" id="hak-anda">
                    <div class="doc-section-head">
                        <div class="doc-section-icon"><i class="bi bi-person-fill-gear"></i></div>
                        <h2 class="doc-section-title">Hak Anda atas Data Pribadi</h2>
                        <span class="doc-section-num">Bagian 6</span>
                    </div>
                    <div class="doc-section-body">
                        <p class="doc-lead">Sesuai dengan regulasi perlindungan data yang berlaku, Anda memiliki hak-hak berikut:</p>
                        <div class="doc-rights-grid">
                            <div class="doc-right-card">
                                <div class="doc-right-icon"><i class="bi bi-eye"></i></div>
                                <div>
                                    <div class="doc-right-title">Akses Data</div>
                                    <div class="doc-right-desc">Meminta salinan data pribadi yang kami simpan tentang Anda</div>
                                </div>
                            </div>
                            <div class="doc-right-card">
                                <div class="doc-right-icon"><i class="bi bi-pencil"></i></div>
                                <div>
                                    <div class="doc-right-title">Koreksi Data</div>
                                    <div class="doc-right-desc">Meminta koreksi data yang tidak akurat atau tidak lengkap</div>
                                </div>
                            </div>
                            <div class="doc-right-card">
                                <div class="doc-right-icon"><i class="bi bi-trash3"></i></div>
                                <div>
                                    <div class="doc-right-title">Penghapusan Data</div>
                                    <div class="doc-right-desc">Meminta penghapusan data pribadi Anda dari sistem kami</div>
                                </div>
                            </div>
                            <div class="doc-right-card">
                                <div class="doc-right-icon"><i class="bi bi-slash-circle"></i></div>
                                <div>
                                    <div class="doc-right-title">Pembatasan Penggunaan</div>
                                    <div class="doc-right-desc">Membatasi cara kami memproses data Anda dalam situasi tertentu</div>
                                </div>
                            </div>
                        </div>
                        <p style="font-size:13.5px;color:var(--ap-text-secondary);margin-top:20px;margin-bottom:0;line-height:1.7;">
                            Untuk menggunakan hak-hak di atas, hubungi kami melalui
                            <a href="{{ route('public.contact') }}" style="color:var(--ap-blue);font-weight:600;text-decoration:none;">halaman kontak</a>
                            atau email ke <a href="mailto:info@drivex.id" style="color:var(--ap-blue);font-weight:600;text-decoration:none;">info@drivex.id</a>.
                        </p>
                    </div>
                </section>

                {{-- Commitment Banner --}}
                <div class="doc-agree doc-reveal doc-d2">
                    <div class="doc-agree-icon"><i class="bi bi-shield-fill-check"></i></div>
                    <div class="doc-agree-body">
                        <div class="doc-agree-title">Komitmen Kami kepada Anda</div>
                        <p class="doc-agree-desc">
                            DriveX berkomitmen untuk selalu melindungi dan menghormati privasi Anda.
                            Kebijakan ini dapat diperbarui sewaktu-waktu dan kami akan memberitahu Anda melalui
                            email atau notifikasi di website jika ada perubahan yang signifikan.
                        </p>
                    </div>
                </div>
            </main>

            {{-- ════ SIDEBAR ════ --}}
            <aside class="doc-sidebar doc-reveal doc-d1" aria-label="Navigasi kebijakan privasi">

                <nav class="doc-sidebar-card" aria-label="Daftar isi">
                    <div class="doc-sidebar-head">
                        <div class="doc-sidebar-head-title">Daftar Isi</div>
                        <div class="doc-sidebar-head-sub">6 bagian kebijakan</div>
                    </div>
                    <div class="doc-sidebar-body">
                        <a href="#data-dikumpulkan" class="doc-toc-item">
                            <i class="bi bi-collection-fill"></i> Data yang Dikumpulkan
                            <span class="num">01</span>
                        </a>
                        <a href="#penggunaan-data" class="doc-toc-item">
                            <i class="bi bi-gear-fill"></i> Penggunaan Data
                            <span class="num">02</span>
                        </a>
                        <a href="#berbagi-data" class="doc-toc-item">
                            <i class="bi bi-share-fill"></i> Berbagi Data
                            <span class="num">03</span>
                        </a>
                        <a href="#keamanan-data" class="doc-toc-item">
                            <i class="bi bi-shield-fill-check"></i> Keamanan Data
                            <span class="num">04</span>
                        </a>
                        <a href="#retensi-data" class="doc-toc-item">
                            <i class="bi bi-clock-history"></i> Retensi & Penghapusan
                            <span class="num">05</span>
                        </a>
                        <a href="#hak-anda" class="doc-toc-item">
                            <i class="bi bi-person-fill-gear"></i> Hak Anda
                            <span class="num">06</span>
                        </a>
                    </div>
                </nav>

                <a href="{{ route('public.cars.index') }}" class="doc-cta-btn">
                    <i class="bi bi-car-front-fill"></i> Mulai Sewa Kendaraan
                </a>

                <div class="doc-sidebar-card">
                    <div style="padding:13px 18px;font-size:11px;font-weight:600;letter-spacing:.02em;color:var(--ap-text-secondary);border-bottom:1px solid var(--ap-border);">
                        Dokumen Lainnya
                    </div>
                    <a href="{{ route('terms') }}" class="doc-link-item">
                        <i class="bi bi-file-earmark-text"></i> Syarat & Ketentuan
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
    var els = document.querySelectorAll('.doc-reveal');
    if ('IntersectionObserver' in window) {
        var ro = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('doc-in'); ro.unobserve(e.target); }
            });
        }, { threshold: 0.1 });
        els.forEach(function (el) { ro.observe(el); });
    } else { els.forEach(function (el) { el.classList.add('doc-in'); }); }

    var sections = ['data-dikumpulkan','penggunaan-data','berbagi-data','keamanan-data','retensi-data','hak-anda'];
    window.addEventListener('scroll', function () {
        var sy = window.scrollY + 140; var active = null;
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