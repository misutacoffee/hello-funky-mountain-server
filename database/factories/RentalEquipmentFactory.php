<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Rental;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class RentalEquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rental_uuid' => Rental::inRandomOrder()->first()->uuid,
            'equipment_uuid' => Equipment::inRandomOrder()->first()->uuid,
            'quantity' => $this->faker->randomNumber(2),
            'unit' => 'hour', 
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'total' => $this->faker->randomFloat(2, 100, 10000),
            'uuid' => \Illuminate\Support\Str::uuid(),
        ];
    }
}
