@extends('layouts.admin')

@section('title', 'Edit Penyewa — ' . $renter->name)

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

.rp-title-row { display: flex; align-items: center; gap: 12px; }

.rp-renter-avatar {
    width: 42px; height: 42px;
    border-radius: var(--radius-md);
    background: linear-gradient(135deg, var(--orange), var(--orange-deep));
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    font-weight: 800;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(255,138,0,.3);
}

.rp-title {
    font-family: var(--font-display);
    font-size: 21px;
    font-weight: 700;
    color: var(--navy);
    letter-spacing: -.02em;
    margin: 0;
}

.rp-subtitle { font-size: 13px; color: var(--navy-muted); margin: 3px 0 0; }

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
    padding: clamp(22px, 4vw, 36px);
    animation: fadeUp var(--t-slow) 80ms var(--ease) both;
}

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
                <span>Edit</span>
            </div>
            <div class="rp-title-row">
                <div class="rp-renter-avatar">{{ strtoupper(substr($renter->name, 0, 1)) }}</div>
                <div>
                    <h1 class="rp-title">Edit Penyewa</h1>
                    <p class="rp-subtitle">{{ $renter->name }}</p>
                </div>
            </div>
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
        <form method="POST" action="{{ route('admin.penyewa.update', $renter) }}">
            @csrf
            @method('PUT')

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                <input type="text" name="name" class="rp-input @error('name') is-invalid @enderror"
                       value="{{ old('name', $renter->name) }}" placeholder="Masukkan nama lengkap" required>
                @error('name')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-envelope-fill"></i> Alamat Email</label>
                <input type="email" name="email" class="rp-input @error('email') is-invalid @enderror"
                       value="{{ old('email', $renter->email) }}" placeholder="contoh@email.com" required>
                @error('email')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-telephone-fill"></i> Nomor HP</label>
                <input type="text" name="phone" class="rp-input @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $renter->phone) }}" placeholder="08xxxxxxxxxx" required>
                @error('phone')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-field">
                <label class="rp-label"><i class="bi bi-geo-alt-fill"></i> Alamat Lengkap</label>
                <textarea name="address" class="rp-input @error('address') is-invalid @enderror"
                          rows="3" placeholder="Masukkan alamat lengkap" style="resize:vertical;" required>{{ old('address', $renter->address) }}</textarea>
                @error('address')<div class="rp-error">{{ $message }}</div>@enderror
            </div>

            <div class="rp-actions">
                <a href="{{ route('admin.penyewa.index') }}" class="rp-btn rp-btn-secondary">Batal</a>
                <button type="submit" class="rp-btn rp-btn-primary">
                    <i class="bi bi-floppy"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection