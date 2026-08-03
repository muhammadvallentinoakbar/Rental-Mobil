<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Renter extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara mass-assignment.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'registered_at',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected function casts(): array
    {
        return [
            'registered_at' => 'date',
        ];
    }

    /**
     * Satu penyewa bisa memiliki banyak transaksi rental.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
