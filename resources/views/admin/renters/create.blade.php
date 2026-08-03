@extends('layouts.admin')

@section('title', 'Tambah Penyewa')

@push('styles')
<style>
.rp-page { max-width: 720px; margin: 0 auto; }

.rp-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    animation: fadeUp var(--t-slow) var(--ease) both;
}

.rp-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: var(--navy-muted);
    margin-bottom: 10px;
}

.rp-breadcrumb a { color: var(--navy-soft); text-decoration: none; transition: color var(--t-fast) var(--ease); }
.rp-breadcrumb a:hover { color: var(--orange-deep); }

.rp-title-row { display: flex; align-items: center; gap: 10px; }

.rp-title-icon {
    width: 36px; height: 36px;
    border-radius: var(--radius-md);
    background: var(--info-light);
    color: var(--info);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.rp-title {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 700;
    color: var(--navy);
    letter-spacing: -.02em;
    margin: 0;
}

.rp-subtitle { font-size: 13.5px; color: var(--navy-muted); margin: 4px 0 0 46px; }

.rp-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: var(--radius-md);
    background: var(--surface);
    border: 1.5px solid var(--border);
    color: var(--navy-soft);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all var(--t-fast) var(--ease);
    white-space: nowrap;
}

.rp-btn-back:hover { border-color: var(--orange); color: var(--orange-deep); transform: translateY(-1px); }

/* Alert */
.rp-alert {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: var(--danger-light);
    border: 1px solid rgba(239,68,68,.2);
    border-radius: var(--radius-lg);
    padding: 16px 20px;
    margin-bottom: 22px;
}
.rp-alert-icon { font-size: 18px; color: var(--danger); flex-shrink: 0; }
.rp-alert-title { font-size: 14px; font-weight: 700; color: var(--danger); margin: 0 0 6px; }
.rp-alert ul { margin: 0; padding-left: 18px; font-size: 13.5px; color: #A5333A; line-height: 1.7; }

/* Card */
.rp-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

.rp-card-header {
    background: linear-gradient(135deg, #0A1628, #0F1F3D);
    padding: 22px 28px;
    position: relative; overflow: hidden;
}
.rp-card-header::before {
    content: ''; position: absolute; top: -60px; right: -60px;
    width: 200px; height: 200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(59,130,246,.2), transparent 70%);
    pointer-events: none;
}
.rp-card-header-eyebrow {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: #60A5FA; background: rgba(59,130,246,.12);
    border: 1px solid rgba(59,130,246,.25);
    padding: 4px 11px; border-radius: 999px; margin-bottom: 10px;
}
.rp-card-header-title {
    font-family: var(--font-display); font-weight: 800;
    font-size: 17px; color: #fff; margin: 0; position: relative; z-index: 1;
}
.rp-card-header-sub { font-size: 12.5px; color: rgba(255,255,255,.55); margin-top: 4px; position: relative; z-index: 1; }
.rp-card-body { padding: clamp(20px, 4vw, 32px); }

/* Form Fields */
.rp-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--navy-soft);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 7px;
}

.rp-label i { color: var(--orange); font-size: 13px; }

.rp-input {
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 11px 14px;
    font-size: 14px;
    color: var(--navy);
    width: 100%;
    font-family: var(--font-body);
    transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease);
}

.rp-input:hover { border-color: #CBD0E6; }
.rp-input:focus {
    outline: none;
    background: var(--surface);
    border-color: var(--orange);
    box-shadow: 0 0 0 4px var(--orange-light);
}

.rp-input.is-invalid { border-color: var(--danger); background: var(--danger-light); }
.rp-error { font-size: 12px; color: var(--danger); margin-top: 5px; }

/* Field group */
.rp-field { margin-bottom: 20px; }

/* Actions */
.rp-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
}

.rp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: var(--radius-md);
    font-size: 13.5px;
    font-weight: 700;
    font-family: var(--font-display);
    border: none;
    cursor: pointer;
    transition: all var(--t-fast) var(--ease);
    min-width: 130px;
    text-decoration: none;
}

.rp-btn-secondary {
    background: var(--surface);
    border: 1.5px solid var(--border);
    color: var(--navy-soft);
}
.rp-btn-secondary:hover { border-color: var(--navy-soft); color: var(--navy); transform: translateY(-1px); }

.rp-btn-primary {
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    color: #fff;
    box-shadow: 0 8px 20px -6px rgba(255,138,0,.5);
}
.rp-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -6px rgba(255,138,0,.65); color: #fff; }
.rp-btn-primary:active { transform: translateY(0); }

@media (max-width: 768px) {
    .rp-header { flex-direction: column; align-items: stretch; }
    .rp-btn-back { align-self: flex-start; }
    .rp-actions { flex-direction: column-reverse; }
    .rp-btn { width: 100%; }
    .rp-subtitle { margin-left: 0; }
}
</style>
@endpush

@section('content')
<div class="rp-page">
    {{-- Header --}}
    <div class="rp-header">
        <div>
            <div class="rp-breadcrumb">
                <a href="{{ route('admin.penyewa.index') }}">Data Penyewa</a>
                <i class="bi bi-chevron-right" style="font-size:11px;"></i>
                <span>Tambah</span>
            </div>
            <div class="rp-title-row">
                <div class="rp-title-icon"><i class="bi bi-person-plus-fill"></i></div>
                <h1 class="rp-title">Tambah Penyewa Baru</h1>
            </div>
            <p class="rp-subtitle">Daftarkan penyewa baru ke dalam sistem</p>
        </div>
        <a href="{{ route('admin.penyewa.index') }}" class="rp-btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
    <div class="rp-alert">
        <i class="bi bi-exclamation-circle-fill rp-alert-icon"></i>
        <div>
            <p class="rp-alert-title">Periksa isian berikut</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Form Card --}}
    <div class="rp-card">
        <div class="rp-card-header">
            <div class="rp-card-header-eyebrow"><i class="bi bi-person-plus-fill"></i> Data Penyewa</div>
            <div class="rp-card-header-title">Tambah Penyewa Baru</div>
            <div class="rp-card-header-sub">Lengkapi data diri penyewa untuk mendaftarkan ke sistem</div>
        </div>
        <div class="rp-card-body">
        <form method="POST" action="{{ route('admin.penyewa.store') }}">
            @csrf

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                <input type="text" name="name" class="rp-input @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                @error('name')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-envelope-fill"></i> Alamat Email</label>
                <input type="email" name="email" class="rp-input @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="contoh@email.com" required>
                @error('email')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-telephone-fill"></i> Nomor HP</label>
                <input type="text" name="phone" class="rp-input @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                @error('phone')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-geo-alt-fill"></i> Alamat Lengkap</label>
                <textarea name="address" class="rp-input @error('address') is-invalid @enderror"
                          rows="3" placeholder="Masukkan alamat lengkap" style="resize:vertical;" required>{{ old('address') }}</textarea>
                @error('address')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-actions">
                <a href="{{ route('admin.penyewa.index') }}" class="rp-btn rp-btn-secondary">Batal</a>
                <button type="submit" class="rp-btn rp-btn-primary">
                    <i class="bi bi-floppy"></i> Simpan Penyewa
                </button>
            </div>
        </form>
        </div>{{-- rp-card-body --}}
    </div>
</div>
@endsection