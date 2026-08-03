<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Renter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rental>
 */
class RentalFactory extends Factory
{
    /**
     * Definisi default state untuk model Rental.
     */
    public function definition(): array
    {
        // Tanggal mulai acak dalam rentang -2 bulan s/d +1 bulan dari sekarang
        $startDate = $this->faker->dateTimeBetween('-2 months', '+1 month');
        $durationDays = $this->faker->numberBetween(1, 14);
        $endDate = (clone $startDate)->modify("+{$durationDays} days");

        // Ambil harga per hari dari salah satu mobil yang sudah ada di database
        $pricePerDay = $this->faker->numberBetween(250, 1500) * 1000;
        $totalPrice = $pricePerDay * $durationDays;

        return [
            'renter_id' => Renter::factory(),
            'car_id' => Car::factory(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration_days' => $durationDays,
            'price_per_day' => $pricePerDay,
            'total_price' => $totalPrice,
            'status' => $this->faker->randomElement([
                'menunggu', 'diproses', 'sedang_disewa', 'selesai', 'selesai', 'dibatalkan',
            ]),
            'notes' => $this->faker->optional(0.4)->sentence(),
        ];
    }
}
