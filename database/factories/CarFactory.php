<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Daftar merek & model mobil yang umum di Indonesia, dipakai bergantian.
     */
    private array $carModels = [
        ['brand' => 'Toyota', 'name' => 'Avanza'],
        ['brand' => 'Toyota', 'name' => 'Innova Reborn'],
        ['brand' => 'Toyota', 'name' => 'Fortuner'],
        ['brand' => 'Toyota', 'name' => 'Calya'],
        ['brand' => 'Honda', 'name' => 'Brio'],
        ['brand' => 'Honda', 'name' => 'HR-V'],
        ['brand' => 'Honda', 'name' => 'CR-V'],
        ['brand' => 'Daihatsu', 'name' => 'Xenia'],
        ['brand' => 'Daihatsu', 'name' => 'Terios'],
        ['brand' => 'Mitsubishi', 'name' => 'Pajero Sport'],
        ['brand' => 'Mitsubishi', 'name' => 'Xpander'],
        ['brand' => 'Suzuki', 'name' => 'Ertiga'],
        ['brand' => 'Suzuki', 'name' => 'XL7'],
        ['brand' => 'Nissan', 'name' => 'Livina'],
        ['brand' => 'BMW', 'name' => 'Seri 3'],
    ];

    /**
     * Definisi default state untuk model Car.
     */
    public function definition(): array
    {
        $car = $this->faker->unique()->randomElement($this->carModels);

        return [
            'name' => $car['name'],
            'brand' => $car['brand'],
            'year' => $this->faker->numberBetween(2018, 2026),
            'license_plate' => strtoupper($this->faker->bothify('B #### ??')),
            'transmission' => $this->faker->randomElement(['manual', 'automatic']),
            'fuel_type' => $this->faker->randomElement(['bensin', 'diesel', 'electric', 'hybrid']),
            'capacity' => $this->faker->randomElement([2, 4, 5, 6, 7, 8]),
            'price_per_day' => $this->faker->numberBetween(250, 1500) * 1000,
            'status' => $this->faker->randomElement(['tersedia', 'tersedia', 'tersedia', 'disewa', 'maintenance']),
            'description' => $this->faker->paragraph(3),
            'photo' => null,
        ];
    }
}
