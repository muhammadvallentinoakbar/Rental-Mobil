<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Menjalankan seeder - membuat 15 data mobil dummy.
     */
    public function run(): void
    {
        Car::factory()->count(15)->create();
    }
}
