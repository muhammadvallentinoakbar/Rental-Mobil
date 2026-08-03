<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data untuk keperluan pengembangan aplikasi Rental Mobil.
     * Urutan penting: Car & Renter dibuat dulu sebelum Rental,
     * karena Rental bergantung pada foreign key keduanya.
     */
    public function run(): void
    {
        $this->call([
            CarSeeder::class,
            RenterSeeder::class,
            RentalSeeder::class,
        ]);
    }
}
