<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara mass-assignment.
     */
    protected $fillable = [
        'name',
        'brand',
        'year',
        'license_plate',
        'transmission',
        'type',
        'fuel_type',
        'capacity',
        'price_per_day',
        'price_per_hour',   // ← BARU: harga per jam
        'status',
        'description',
        'photo',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected function casts(): array
    {
        return [
            'year'           => 'integer',
            'capacity'       => 'integer',
            'price_per_day'  => 'decimal:2',
        ];
    }

    /**
     * Satu mobil bisa memiliki banyak transaksi rental.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Scope untuk mengambil mobil yang berstatus tersedia.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'tersedia');
    }

    /**
     * Apakah mobil ini mendukung sewa per jam?
     */
    public function supportsHourlyRental(): bool
    {
        return $this->price_per_hour !== null && $this->price_per_hour > 0;
    }
}
