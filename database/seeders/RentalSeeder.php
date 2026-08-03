<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Renter;
use App\Models\Rental;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    /**
     * Menjalankan seeder - membuat 20 data transaksi dummy.
     * Menggunakan renter & car yang sudah ada (bukan membuat baru)
     * agar relasi foreign key konsisten.
     */
    public function run(): void
    {
        $carIds = Car::pluck('id')->all();
        $renterIds = Renter::pluck('id')->all();

        Rental::factory()
            ->count(20)
            ->make()
            ->each(function (Rental $rental) use ($carIds, $renterIds) {
                $rental->car_id = fake()->randomElement($carIds);
                $rental->renter_id = fake()->randomElement($renterIds);
                $rental->save();
            });
    }
}
