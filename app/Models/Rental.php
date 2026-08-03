<?php

namespace App\Models;
use App\Models\Car;
use App\Models\Renter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
    'car_id',
    'renter_id',
    'start_date',
    'end_date',
    'duration_days',
    'price_per_day',
    'total_price',
    'status',
    'notes',
    'invoice_number',
'payment_method',
'payment_status',
'payment_proof',
'paid_at',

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
    'start_date' => 'date',
    'end_date' => 'date',
    'actual_return_date' => 'date',
    'returned_at' => 'datetime',
    'paid_at' => 'datetime',
    'price_per_day' => 'decimal:2',
    'total_price' => 'decimal:2',
    'fine_per_day' => 'decimal:2',
    'total_fine' => 'decimal:2',
    'damage_fee' => 'decimal:2',
    'grand_total' => 'decimal:2',
];

    public function car()
{
    return $this->belongsTo(Car::class);
}

public function renter()
{
    return $this->belongsTo(Renter::class);
}

    public function scopeBelumDikembalikan(Builder $query): Builder
{
    return $query->where('status', 'sedang_disewa');
}

    public function scopeSudahSelesai(Builder $query): Builder
    {
        return $query->where('status', 'selesai');
    }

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
        });
}

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'berjalan' => '<span class="badge rounded-pill text-bg-warning">Berjalan</span>',
            'selesai'  => '<span class="badge rounded-pill text-bg-success">Selesai</span>',
            default    => '<span class="badge rounded-pill text-bg-secondary">'.ucfirst($this->status).'</span>',
        };
    }

    public function getIsTerlambatAttribute(): bool
    {
        return $this->status === 'berjalan' && now()->startOfDay()->gt($this->end_date);
    }
}
