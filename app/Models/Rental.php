<?php

namespace App\Models;

use App\Models\Car;
use App\Models\Renter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        // ── Relasi ──────────────────────────────
        'car_id',
        'renter_id',

        // ── Jenis sewa (BARU) ───────────────────
        'rental_type',          // 'hari' (default) | 'jam'

        // ── Sewa per HARI (field lama) ───────────
        'start_date',           // DATE
        'end_date',             // DATE
        'duration_days',        // jumlah hari
        'price_per_day',        // snapshot harga/hari

        // ── Sewa per JAM (field baru) ────────────
        'start_datetime',       // TIMESTAMP waktu mulai
        'end_datetime',         // TIMESTAMP waktu selesai
        'start_time',           // string "HH:MM"
        'duration_hours',       // jumlah jam
        'price_per_hour',       // snapshot harga/jam

        // ── Harga & Status ───────────────────────
        'total_price',
        'status',
        'notes',
        'invoice_number',

        // ── Pembayaran ───────────────────────────
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',

        // ── Pengembalian ─────────────────────────
        'actual_return_date',
        'returned_at',
        'late_days',
        'fine_per_day',
        'total_fine',
        'kondisi_kendaraan',
        'damage_fee',
        'foto_kembali',
        'catatan_admin',
        'grand_total',
    ];

    protected $casts = [
        // Sewa per hari
        'start_date'         => 'date',
        'end_date'           => 'date',
        'actual_return_date' => 'date',
        'price_per_day'      => 'decimal:2',
        
        // Umum
        'total_price'        => 'decimal:2',
        'fine_per_day'       => 'decimal:2',
        'total_fine'         => 'decimal:2',
        'damage_fee'         => 'decimal:2',
        'grand_total'        => 'decimal:2',
        'returned_at'        => 'datetime',
        'paid_at'            => 'datetime',
    ];

    // ═══════════════════════════════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════════════════════════════

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function renter()
    {
        return $this->belongsTo(Renter::class);
    }

    // ═══════════════════════════════════════════════════════════════
    // HELPER METHODS (BARU)
    // ═══════════════════════════════════════════════════════════════

    /**
     * Apakah ini transaksi sewa per jam?
     */
    public function isPerJam(): bool
    {
        return $this->rental_type === 'jam';
    }

    /**
     * Apakah ini transaksi sewa per hari?
     */
    public function isPerHari(): bool
    {
        return $this->rental_type === 'hari' || $this->rental_type === null;
    }

    /**
     * Label durasi yang sesuai jenis sewa.
     * Contoh: "4 Jam" atau "3 Hari"
     */
    public function getDurationLabelAttribute(): string
    {
        if ($this->isPerJam()) {
            return ($this->duration_hours ?? 0) . ' Jam';
        }
        return ($this->duration_days ?? 0) . ' Hari';
    }

    /**
     * Label jenis sewa yang readable.
     */
    public function getRentalTypeLabelAttribute(): string
    {
        return $this->isPerJam() ? 'Per Jam' : 'Per Hari';
    }

    /**
     * Waktu mulai yang bisa diformat, support kedua jenis sewa.
     * Untuk per-jam: return start_datetime
     * Untuk per-hari: return start_date (diubah ke Carbon)
     */
    public function getEffectiveStartAttribute(): Carbon
    {
        if ($this->isPerJam() && $this->start_datetime) {
            return $this->start_datetime;
        }
        return $this->start_date instanceof Carbon
            ? $this->start_date
            : Carbon::parse($this->start_date);
    }

    /**
     * Waktu selesai yang bisa diformat, support kedua jenis sewa.
     */
    public function getEffectiveEndAttribute(): Carbon
    {
        if ($this->isPerJam() && $this->end_datetime) {
            return $this->end_datetime;
        }
        return $this->end_date instanceof Carbon
            ? $this->end_date
            : Carbon::parse($this->end_date);
    }

    // ═══════════════════════════════════════════════════════════════
    // SCOPES
    // ═══════════════════════════════════════════════════════════════

    public function scopeBelumDikembalikan(Builder $query): Builder
    {
        return $query->where('status', 'sedang_disewa');
    }

    public function scopeSudahSelesai(Builder $query): Builder
    {
        return $query->where('status', 'selesai');
    }

    /**
     * Scope untuk filter jenis sewa.
     */
    public function scopePerJam(Builder $query): Builder
    {
        return $query->where('rental_type', 'jam');
    }

    public function scopePerHari(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->where('rental_type', 'hari')->orWhereNull('rental_type');
        });
    }

    /**
     * Scope filter umum (untuk admin).
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['nama'] ?? null, function ($q, $v) {
                $q->whereHas('renter', function ($q2) use ($v) {
                    $q2->where('name', 'like', "%{$v}%");
                });
            })
            ->when($filters['mobil'] ?? null, function ($q, $v) {
                $q->whereHas('car', function ($q2) use ($v) {
                    $q2->where('name', 'like', "%{$v}%");
                });
            })
            ->when($filters['tanggal'] ?? null, function ($q, $v) {
                $q->whereDate('actual_return_date', $v);
            })
            ->when($filters['status'] ?? null, function ($q, $v) {
                $q->where('status', $v);
            })
            ->when($filters['rental_type'] ?? null, function ($q, $v) {
                if ($v === 'jam') {
                    $q->where('rental_type', 'jam');
                } elseif ($v === 'hari') {
                    $q->where(function ($q2) {
                        $q2->where('rental_type', 'hari')->orWhereNull('rental_type');
                    });
                }
            });
    }

    // ═══════════════════════════════════════════════════════════════
    // ATTRIBUTE ACCESSORS (lama, dipertahankan)
    // ═══════════════════════════════════════════════════════════════

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'berjalan' => '<span class="badge rounded-pill text-bg-warning">Berjalan</span>',
            'selesai'  => '<span class="badge rounded-pill text-bg-success">Selesai</span>',
            default    => '<span class="badge rounded-pill text-bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    public function getIsTerlambatAttribute(): bool
    {
        return $this->status === 'berjalan' && now()->startOfDay()->gt($this->end_date);
    }
}
