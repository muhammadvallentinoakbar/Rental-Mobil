<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Renter>
 */
class RenterFactory extends Factory
{
    /**
     * Definisi default state untuk model Renter.
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => '08' . $this->faker->numerify('##########'),
            'address' => $this->faker->address(),
            'registered_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
