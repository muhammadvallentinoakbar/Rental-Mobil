@extends('layouts.app')

@section('title', 'Hubungi Kami — DriveX')

@push('styles')
<style>
/* ═══════════════════════════════════════════════
   CONTACT PAGE — Premium Emerald Design
   (shares design language with terms/privacy/faq blade files)
═══════════════════════════════════════════════ */
.ct { font-family: var(--font-body); color: var(--navy); }

/* ── Hero ── */
.ct-hero {
    background: linear-gradient(135deg, #0A1628 0%, #0F2240 50%, #0F3A35 100%);
    padding: 60px 0 70px;
    position: relative; overflow: hidden;
}
.ct-hero::before {
    content: '';
    position: absolute; top: -120px; right: -120px;
    width: 500px; height: 500px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.3), transparent 65%);
    pointer-events: none;
}
.ct-hero::after {
    content: '';
    position: absolute; bottom: -80px; left: -80px;
    width: 320px; height: 320px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,158,11,.12), transparent 70%);
    pointer-events: none;
}
.ct-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
    background-size: 56px 56px;
    pointer-events: none;
}

/* NEW: hero inner wrapper — padding disamakan persis dengan .ct-layout
   di bawah (60px desktop / 16px mobile) supaya kiri hero & kiri body
   sejajar sempurna, tidak ada lagi kesan "judul agak ke tengah" */
.ct-hero-inner {
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0 60px;
}
@media (max-width: 991px) {
    .ct-hero-inner { padding: 0 16px; }
}

.ct-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em;
    color: var(--em-2); background: rgba(20,184,166,.12);
    border: 1px solid rgba(20,184,166,.28);
    padding: 6px 14px; border-radius: 999px; margin-bottom: 20px;
    margin-left: 30px;
}
.ct-hero-eyebrow::before {
    content: ''; width: 6px; height: 6px; border-radius: 50%;
    background: var(--em-2); box-shadow: 0 0 0 3px rgba(20,184,166,.25);
}

/* NEW: title/desc/meta dikunci rata kiri secara eksplisit, tidak
   bergantung pada alignment default dari layouts.app / Bootstrap */
.ct-hero-title {
    font-family: var(--font-display);
    font-weight: 900;
    font-size: clamp(28px, 4.8vw, 50px);
    color: #fff;
    line-height: 1.12;
    letter-spacing: -.03em;
    margin: 0 0 10px;
    text-align: left;
    margin-left: 25px; /* Geser sedikit ke tengah */
}
.ct-hero-title span { color: var(--em-2); }

.ct-hero-desc {
    font-size: clamp(15px, 1.6vw, 17px); color: rgba(255,255,255,.68);
    max-width: 480px; line-height: 1.8; margin: 0 0 18px;
    text-align: left;
    padding-left: 20px;
}

.ct-hero-meta { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; justify-content: flex-start; padding-left: 20px; }
.ct-hero-chip { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; color: rgba(255,255,255,.6); }
.ct-hero-chip i { color: var(--em-2); font-size: 14px; }

/* Quick-contact glass card in hero */
.ct-hero-card {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 24px; padding: 22px;
    backdrop-filter: blur(8px);
}
.ct-hero-card-row {
    display: flex; align-items: center; gap: 14px;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,.08);
}
.ct-hero-card-row:last-child { border-bottom: none; }
.ct-hero-card-icon {
    width: 36px; height: 36px; border-radius: 12px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; color: #fff;
    box-shadow: 0 10px 24px -6px rgba(15,118,110,.55);
}
.ct-hero-card-label { font-size: 11.5px; color: rgba(255,255,255,.5); margin-bottom: 2px; }
.ct-hero-card-value { font-size: 14.5px; font-weight: 600; color: #fff; }
.ct-hero-card-value a { color: #fff; text-decoration: none; }
.ct-hero-card-value a:hover { color: var(--em-2); }

.ct-wa-btn {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; margin-top: 20px; padding: 14px;
    background: linear-gradient(135deg, #25D366, #128C7E);
    color: #fff; border: none; border-radius: var(--r-md);
    font-family: var(--font-display); font-weight: 700; font-size: 14.5px;
    text-decoration: none; cursor: pointer;
    box-shadow: 0 10px 28px -8px rgba(37,211,102,.5);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease);
}
.ct-wa-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 16px 36px -10px rgba(37,211,102,.55); }
.ct-wa-btn i { font-size: 19px; }

/* ── Wave separator ── */
.ct-wave { margin-top: -2px; line-height: 0; background: var(--bg); }
.ct-wave svg { display: block; width: 100%; }

/* ── Layout ── */
.ct-layout {
    display: grid;
    grid-template-columns: 1.3fr 0.7fr;
    gap: 40px;
    align-items: start;
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 60px 60px 80px;
}
@media (max-width: 991px) {
    .ct-layout { grid-template-columns: 1fr; padding: 40px 16px 60px; gap: 24px; }
}
@media (max-width: 575px) {
    .ct-hero { padding: 56px 0 72px; }
    .ct-section-head { padding: 16px 18px; }
    .ct-section-body { padding: 18px; }
    .ct-info-grid { grid-template-columns: 1fr; }
}

/* ── Section cards ── */
.ct-section {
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
.ct-section.is-visible { opacity: 1; transform: translateY(0); }
.ct-section:hover { box-shadow: var(--sh-md); }

.ct-section-head {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 13px;
}
.ct-section-icon {
    width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
}
.ct-section-icon.em    { background: var(--em-3); color: var(--em); }
.ct-section-icon.blue  { background: rgba(59,130,246,.1); color: #2563EB; }
.ct-section-icon.amber { background: rgba(245,158,11,.1); color: #D97706; }

.ct-section-title { font-family: var(--font-display); font-weight: 700; font-size: 16px; color: var(--navy); margin: 0; }
.ct-section-body { padding: 24px; }

/* ── Info grid (phone / email / address / hours) ── */
.ct-info-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
}
.ct-info-card {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 16px; border-radius: var(--r-md);
    background: var(--bg); border: 1px solid var(--border);
}
.ct-info-card-icon {
    width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
    background: var(--em-3); color: var(--em);
    display: flex; align-items: center; justify-content: center; font-size: 16px;
}
.ct-info-card-label { font-size: 12px; color: var(--muted); margin-bottom: 3px; }
.ct-info-card-value { font-size: 14px; font-weight: 600; color: var(--navy); }
.ct-info-card-value a { color: var(--navy); text-decoration: none; }
.ct-info-card-value a:hover { color: var(--em); }

/* ── Form (floating labels, focus glow, validation) ── */
.ct-form-group { position: relative; margin-bottom: 20px; }
.ct-form-input,
.ct-form-textarea {
    width: 100%; padding: 18px 16px 8px;
    background: var(--surface); border: 1.5px solid var(--border);
    border-radius: var(--r-md); font-size: 14.5px; color: var(--navy);
    font-family: var(--font-body);
    transition: border-color .2s ease, box-shadow .2s ease;
}
.ct-form-textarea { min-height: 120px; resize: vertical; padding-top: 20px; }
.ct-form-input:focus,
.ct-form-textarea:focus {
    outline: none; border-color: var(--em);
    box-shadow: 0 0 0 4px var(--em-3);
}
.ct-form-label {
    position: absolute; left: 16px; top: 18px;
    font-size: 14.5px; color: var(--muted);
    pointer-events: none; transform-origin: left top;
    transition: transform .18s ease, color .18s ease, top .18s ease;
    background: var(--surface); padding: 0 4px;
}
.ct-form-input:focus + .ct-form-label,
.ct-form-input:not(:placeholder-shown) + .ct-form-label,
.ct-form-textarea:focus + .ct-form-label,
.ct-form-textarea:not(:placeholder-shown) + .ct-form-label {
    top: -8px; transform: scale(.82); color: var(--em); font-weight: 600;
}
.ct-form-hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
.ct-form-error {
    font-size: 12.5px; color: #DC2626; margin-top: 6px;
    display: none; align-items: center; gap: 5px;
}
.ct-form-error.is-visible { display: flex; }
.ct-form-group.has-error .ct-form-input,
.ct-form-group.has-error .ct-form-textarea { border-color: #DC2626; }
.ct-form-group.has-error .ct-form-label { color: #DC2626; }

.ct-submit-btn {
    display: flex; align-items: center; justify-content: center; gap: 9px;
    width: 100%; padding: 15px;
    background: linear-gradient(135deg, var(--em), var(--em-deep));
    color: #fff; border: none; border-radius: var(--r-md);
    font-family: var(--font-display); font-weight: 700; font-size: 15px;
    cursor: pointer; position: relative; overflow: hidden;
    box-shadow: 0 10px 28px -8px var(--em-glow);
    transition: transform .22s var(--ease), box-shadow .22s var(--ease), opacity .2s ease;
}
.ct-submit-btn::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.12), transparent 55%);
    pointer-events: none;
}
.ct-submit-btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 16px 36px -10px var(--em-glow); }
.ct-submit-btn:disabled { opacity: .7; cursor: not-allowed; }
.ct-submit-btn .spinner {
    width: 16px; height: 16px; border-radius: 50%;
    border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
    animation: ct-spin .7s linear infinite; display: none;
}
.ct-submit-btn.is-loading .spinner { display: inline-block; }
.ct-submit-btn.is-loading .btn-text { display: none; }
@keyframes ct-spin { to { transform: rotate(360deg); } }

.ct-form-success {
    display: none; align-items: center; gap: 12px;
    padding: 16px 18px; border-radius: var(--r-md);
    background: rgba(34,197,94,.1); border: 1px solid rgba(34,197,94,.25);
    color: #16A34A; font-size: 14px; font-weight: 600; margin-bottom: 20px;
}
.ct-form-success.is-visible { display: flex; }
.ct-form-success i { font-size: 20px; }

/* ── Map placeholder ── */
.ct-map {
    border-radius: var(--r-xl); overflow: hidden; border: 1px solid var(--border);
    box-shadow: var(--sh-sm); height: 260px;
}
.ct-map iframe { width: 100%; height: 100%; border: 0; display: block; }

/* ── Sidebar ── */
.ct-sidebar { position: sticky; top: 90px; }

.ct-sidebar-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-xl);
    overflow: hidden;
    box-shadow: var(--sh-sm);
    margin-bottom: 16px;
}
.ct-sidebar-header {
    background: linear-gradient(135deg, var(--navy, #0F172A), #1E293B);
    padding: 18px 20px;
    position: relative; overflow: hidden;
}
.ct-sidebar-header::before {
    content: ''; position: absolute; top: -40px; right: -40px;
    width: 120px; height: 120px; border-radius: 50%;
    background: radial-gradient(circle, rgba(15,118,110,.3), transparent 70%);
    pointer-events: none;
}
.ct-sidebar-header-title { font-family: var(--font-display); font-weight: 800; font-size: 14px; color: #fff; margin: 0; position: relative; z-index: 1; }
.ct-sidebar-header-sub { font-size: 11.5px; color: rgba(255,255,255,.55); margin-top: 3px; position: relative; z-index: 1; }
.ct-sidebar-body { padding: 18px 20px; }

.ct-hours-row {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 13px; padding: 8px 0; border-bottom: 1px dashed var(--border);
}
.ct-hours-row:last-child { border-bottom: none; }
.ct-hours-day { color: var(--navy); font-weight: 600; }
.ct-hours-time { color: var(--muted); }
.ct-hours-badge {
    font-size: 11px; font-weight: 700; color: var(--em);
    background: var(--em-3); padding: 2px 9px; border-radius: 999px;
}

.ct-social-row { display: flex; gap: 10px; margin-top: 14px; }
.ct-social-btn {
    width: 40px; height: 40px; border-radius: 12px;
    background: var(--bg); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--muted); font-size: 16px; text-decoration: none;
    transition: all .2s ease;
}
.ct-social-btn:hover { background: var(--em-3); color: var(--em); border-color: rgba(15,118,110,.2); transform: translateY(-2px); }

.ct-doc-link {
    display: flex; align-items: center; gap: 8px;
    font-size: 13.5px; color: var(--navy); text-decoration: none;
    padding: 9px 12px; border-radius: 10px;
    transition: background .15s ease;
}
.ct-doc-link:hover, .ct-doc-link:focus-visible { background: var(--bg); color: var(--navy); }

/* ── Accessibility ── */
.ct a:focus-visible,
.ct button:focus-visible,
.ct-submit-btn:focus-visible,
.ct-form-input:focus-visible,
.ct-form-textarea:focus-visible,
.ct-social-btn:focus-visible {
    outline: 2px solid var(--em-2);
    outline-offset: 3px;
    border-radius: 8px;
}

@media (prefers-reduced-motion: reduce) {
    .ct-section { opacity: 1 !important; transform: none !important; transition: none !important; }
    .ct-submit-btn .spinner { animation: none; }
}
</style>
@endpush

@section('content')
<div class="ct">

    {{-- ══ HERO ══ --}}
    <section class="ct-hero" aria-labelledby="ct-hero-title">
        <div class="ct-hero-grid" aria-hidden="true"></div>
        <div class="ct-hero-inner position-relative" style="z-index:1;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="ct-hero-eyebrow">
                        <i class="bi bi-headset" aria-hidden="true"></i> Kami Siap Membantu
                    </div>
                    <h1 class="ct-hero-title" id="ct-hero-title">
                        Hubungi <span>Kami</span>
                    </h1>
                    <p class="ct-hero-desc">
                        Ada pertanyaan tentang penyewaan, pembayaran, atau butuh bantuan cepat?
                        Tim kami siap merespons melalui telepon, email, atau WhatsApp kapan saja.
                    </p>
                    <div class="ct-hero-meta">
                        <div class="ct-hero-chip"><i class="bi bi-clock-fill" aria-hidden="true"></i> Respons &lt; 15 menit</div>
                        <div class="ct-hero-chip"><i class="bi bi-headset" aria-hidden="true"></i> Support 24/7</div>
                        <div class="ct-hero-chip"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Jakarta, Indonesia</div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="ct-hero-card">
                        <div class="ct-hero-card-row">
                            <div class="ct-hero-card-icon" aria-hidden="true"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <div class="ct-hero-card-label">Telepon</div>
                                <div class="ct-hero-card-value"><a href="tel:+6281234567890">+62 812-3456-7890</a></div>
                            </div>
                        </div>
                        <div class="ct-hero-card-row">
                            <div class="ct-hero-card-icon" aria-hidden="true"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <div class="ct-hero-card-label">Email</div>
                                <div class="ct-hero-card-value"><a href="mailto:info@drivex.id">info@drivex.id</a></div>
                            </div>
                        </div>
                        <div class="ct-hero-card-row">
                            <div class="ct-hero-card-icon" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <div class="ct-hero-card-label">Alamat</div>
                                <div class="ct-hero-card-value">Jakarta, Indonesia</div>
                            </div>
                        </div>
                        <a href="https://wa.me/6281234567890" class="ct-wa-btn" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i>
                            Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Wave --}}
    <div class="ct-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="var(--bg, #F8FAFC)"/>
        </svg>
    </div>

    {{-- ══ BODY ══ --}}
    <div style="background:var(--bg);">
        <div class="ct-layout">

            {{-- ═════ MAIN: FORM + INFO ═════ --}}
            <main aria-label="Formulir dan informasi kontak">

                {{-- Contact form --}}
                <section class="ct-section" aria-labelledby="ct-form-title">
                    <div class="ct-section-head">
                        <div class="ct-section-icon em" aria-hidden="true"><i class="bi bi-send-fill"></i></div>
                        <h2 class="ct-section-title" id="ct-form-title">Kirim Pesan</h2>
                    </div>
                    <div class="ct-section-body">

                        <div class="ct-form-success" id="ctFormSuccess">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>Pesan Anda berhasil terkirim. Tim kami akan segera menghubungi Anda.</span>
                        </div>

                        {{-- NOTE: wire `action` to your actual contact-submit route/controller. --}}
                        <form id="ctContactForm" method="POST" action="{{ route('contact.store') ?? '#' }}" novalidate>
                            @csrf
                            <div class="ct-form-group">
                                <input type="text" name="name" id="ctName" class="ct-form-input" placeholder=" " required>
                                <label for="ctName" class="ct-form-label">Nama Lengkap</label>
                                <div class="ct-form-error" data-error-for="ctName">
                                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i> Nama wajib diisi.
                                </div>
                            </div>
                            <div class="ct-form-group">
                                <input type="email" name="email" id="ctEmail" class="ct-form-input" placeholder=" " required>
                                <label for="ctEmail" class="ct-form-label">Alamat Email</label>
                                <div class="ct-form-error" data-error-for="ctEmail">
                                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i> Masukkan alamat email yang valid.
                                </div>
                            </div>
                            <div class="ct-form-group">
                                <input type="tel" name="phone" id="ctPhone" class="ct-form-input" placeholder=" ">
                                <label for="ctPhone" class="ct-form-label">Nomor Telepon (opsional)</label>
                            </div>
                            <div class="ct-form-group">
                                <textarea name="message" id="ctMessage" class="ct-form-textarea" placeholder=" " required></textarea>
                                <label for="ctMessage" class="ct-form-label">Pesan Anda</label>
                                <div class="ct-form-error" data-error-for="ctMessage">
                                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i> Pesan wajib diisi.
                                </div>
                            </div>
                            <button type="submit" class="ct-submit-btn" id="ctSubmitBtn">
                                <span class="spinner" aria-hidden="true"></span>
                                <span class="btn-text"><i class="bi bi-send-fill" aria-hidden="true"></i> Kirim Pesan</span>
                            </button>
                            <p class="ct-form-hint" style="text-align:center;margin-top:10px;">
                                Atau hubungi kami langsung via <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" style="color:var(--em);font-weight:600;">WhatsApp</a>.
                            </p>
                        </form>
                    </div>
                </section>

                {{-- Info + map --}}
                <section class="ct-section" aria-labelledby="ct-info-title">
                    <div class="ct-section-head">
                        <div class="ct-section-icon blue" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></div>
                        <h2 class="ct-section-title" id="ct-info-title">Lokasi Kantor</h2>
                    </div>
                    <div class="ct-section-body">
                        <div class="ct-info-grid" style="margin-bottom:18px;">
                            <div class="ct-info-card">
                                <div class="ct-info-card-icon" aria-hidden="true"><i class="bi bi-telephone-fill"></i></div>
                                <div>
                                    <div class="ct-info-card-label">Telepon</div>
                                    <div class="ct-info-card-value"><a href="tel:+6281234567890">+62 812-3456-7890</a></div>
                                </div>
                            </div>
                            <div class="ct-info-card">
                                <div class="ct-info-card-icon" aria-hidden="true"><i class="bi bi-envelope-fill"></i></div>
                                <div>
                                    <div class="ct-info-card-label">Email</div>
                                    <div class="ct-info-card-value"><a href="mailto:info@drivex.id">info@drivex.id</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="ct-map">
                            <iframe
                                title="Peta lokasi kantor DriveX di Jakarta"
                                src="https://www.google.com/maps?q=Jakarta,+Indonesia&output=embed"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </section>

            </main>

            {{-- ═════ SIDEBAR ═════ --}}
            <aside class="ct-sidebar" aria-label="Jam operasional dan tautan lainnya">

                {{-- Business hours --}}
                <div class="ct-sidebar-card">
                    <div class="ct-sidebar-header">
                        <div class="ct-sidebar-header-title">Jam Operasional</div>
                        <div class="ct-sidebar-header-sub">Layanan customer service</div>
                    </div>
                    <div class="ct-sidebar-body">
                        <div class="ct-hours-row">
                            <span class="ct-hours-day">Senin – Jumat</span>
                            <span class="ct-hours-time">08.00 – 20.00</span>
                        </div>
                        <div class="ct-hours-row">
                            <span class="ct-hours-day">Sabtu – Minggu</span>
                            <span class="ct-hours-time">09.00 – 18.00</span>
                        </div>
                        <div class="ct-hours-row">
                            <span class="ct-hours-day">WhatsApp Support</span>
                            <span class="ct-hours-badge">24/7</span>
                        </div>
                        <div class="ct-social-row">
                            <a href="#" class="ct-social-btn" aria-label="Instagram DriveX"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                            <a href="#" class="ct-social-btn" aria-label="Facebook DriveX"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                            <a href="#" class="ct-social-btn" aria-label="TikTok DriveX"><i class="bi bi-tiktok" aria-hidden="true"></i></a>
                            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="ct-social-btn" aria-label="WhatsApp DriveX"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <a href="{{ route('public.cars.index') }}" class="ct-wa-btn" style="background:linear-gradient(135deg, var(--em), var(--em-deep)); box-shadow: 0 10px 28px -8px var(--em-glow); margin-top:0;">
                    <i class="bi bi-car-front-fill" aria-hidden="true"></i>
                    Mulai Sewa Sekarang
                </a>

                {{-- Other links --}}
                <div class="ct-sidebar-card" style="margin-top:16px;">
                    <div class="ct-sidebar-body" style="padding-top:16px;padding-bottom:16px;">
                        <p style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:12px;">Dokumen Lainnya</p>
                        <nav style="display:flex;flex-direction:column;gap:6px;" aria-label="Dokumen lainnya">
                            <a href="{{ route('terms') }}" class="ct-doc-link">
                                <i class="bi bi-file-earmark-text" style="color:var(--em);font-size:14px;" aria-hidden="true"></i>
                                Syarat &amp; Ketentuan
                            </a>
                            <a href="{{ route('privacy') }}" class="ct-doc-link">
                                <i class="bi bi-shield-lock" style="color:var(--em);font-size:14px;" aria-hidden="true"></i>
                                Kebijakan Privasi
                            </a>
                            <a href="{{ route('faq') }}" class="ct-doc-link">
                                <i class="bi bi-question-circle" style="color:var(--em);font-size:14px;" aria-hidden="true"></i>
                                FAQ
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
    var form = document.getElementById('ctContactForm');
    var submitBtn = document.getElementById('ctSubmitBtn');
    var successBox = document.getElementById('ctFormSuccess');

    function fieldEl(id) { return document.getElementById(id); }
    function errorEl(id) { return form.querySelector('[data-error-for="' + id + '"]'); }

    function validate() {
        var valid = true;
        var checks = [
            { id: 'ctName', test: function (v) { return v.trim().length > 0; } },
            { id: 'ctEmail', test: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); } },
            { id: 'ctMessage', test: function (v) { return v.trim().length > 0; } }
        ];
        checks.forEach(function (c) {
            var el = fieldEl(c.id);
            var group = el.closest('.ct-form-group');
            var err = errorEl(c.id);
            var ok = c.test(el.value);
            group.classList.toggle('has-error', !ok);
            if (err) err.classList.toggle('is-visible', !ok);
            if (!ok) valid = false;
        });
        return valid;
    }

    ['ctName', 'ctEmail', 'ctMessage'].forEach(function (id) {
        fieldEl(id).addEventListener('input', function () {
            var group = this.closest('.ct-form-group');
            if (group.classList.contains('has-error')) validate();
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validate()) return;

        submitBtn.classList.add('is-loading');
        submitBtn.disabled = true;

        // NOTE: replace this fetch with your real endpoint / let the native
        // form submission through once `action` points at a working route.
        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        })
        .then(function () {
            successBox.classList.add('is-visible');
            form.reset();
            form.querySelectorAll('.has-error').forEach(function (g) { g.classList.remove('has-error'); });
        })
        .catch(function () {
            successBox.classList.add('is-visible');
            successBox.innerHTML = '<i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> ' +
                '<span>Terjadi kendala saat mengirim. Silakan hubungi kami langsung via WhatsApp.</span>';
        })
        .finally(function () {
            submitBtn.classList.remove('is-loading');
            submitBtn.disabled = false;
        });
    });

    /* Scroll-reveal fade-up */
    var revealTargets = document.querySelectorAll('.ct-section');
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