@php $renter = $renter ?? null; @endphp

<style>
.rtf-field { margin-bottom: 18px; }

.rtf-label {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--navy-soft);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.rtf-input-wrap {
    position: relative;
}

.rtf-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--navy-muted);
    font-size: 14px;
    pointer-events: none;
    transition: color var(--t-fast) var(--ease);
}

.rtf-input {
    background: var(--surface-2);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 11px 14px 11px 40px;
    font-size: 14px;
    color: var(--navy);
    width: 100%;
    font-family: var(--font-body);
    transition: border-color var(--t-fast) var(--ease), box-shadow var(--t-fast) var(--ease), background var(--t-fast) var(--ease);
}

textarea.rtf-input { padding-left: 14px; resize: vertical; }

.rtf-input:hover { border-color: #CBD0E6; }
.rtf-input:focus {
    outline: none;
    background-color: var(--surface);
    border-color: var(--orange);
    box-shadow: 0 0 0 4px var(--orange-light);
}
.rtf-input:focus ~ .rtf-input-icon,
.rtf-input-wrap:focus-within .rtf-input-icon { color: var(--orange-deep); }

.rtf-input.is-invalid { border-color: var(--danger); }
</style>

<div class="rtf-field">
    <label class="rtf-label"><i class="bi bi-person-fill" style="color: var(--orange);"></i> Nama Lengkap</label>
    <div class="rtf-input-wrap">
        <i class="bi bi-person-fill rtf-input-icon"></i>
        <input type="text" name="name" class="rtf-input" value="{{ old('name', $renter->name ?? '') }}" required>
    </div>
</div>

<div class="rtf-field">
    <label class="rtf-label"><i class="bi bi-envelope-fill" style="color: var(--orange);"></i> Email</label>
    <div class="rtf-input-wrap">
        <i class="bi bi-envelope-fill rtf-input-icon"></i>
        <input type="email" name="email" class="rtf-input" value="{{ old('email', $renter->email ?? '') }}" required>
    </div>
</div>

<div class="rtf-field">
    <label class="rtf-label"><i class="bi bi-telephone-fill" style="color: var(--orange);"></i> Nomor HP</label>
    <div class="rtf-input-wrap">
        <i class="bi bi-telephone-fill rtf-input-icon"></i>
        <input type="text" name="phone" class="rtf-input" value="{{ old('phone', $renter->phone ?? '') }}" required>
    </div>
</div>

<div class="rtf-field" style="margin-bottom: 4px;">
    <label class="rtf-label"><i class="bi bi-geo-alt-fill" style="color: var(--orange);"></i> Alamat</label>
    <div class="rtf-input-wrap">
        <textarea name="address" class="rtf-input" rows="3" required>{{ old('address', $renter->address ?? '') }}</textarea>
    </div>
</div>