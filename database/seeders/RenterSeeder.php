<?php

namespace Database\Seeders;

use App\Models\Renter;
use Illuminate\Database\Seeder;

class RenterSeeder extends Seeder
{
    /**
     * Menjalankan seeder - membuat 10 data penyewa dummy.
     */
    public function run(): void
    {
        Renter::factory()->count(10)->create();
    }
}
