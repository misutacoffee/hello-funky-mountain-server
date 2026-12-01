<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\User;
use App\Models\ManufacturerModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->paragraph(),
            'note' => $this->faker->paragraph(),
            'serial_number' => Str::random(10),
            'type' => $this->faker->words(2, true), 
            'is_active' => true,
            'user_uuid' => User::inRandomOrder()->first()->uuid,
            'manufacturer_model_uuid' => ManufacturerModel::inRandomOrder()->first()->uuid,
            'uuid' => Str::uuid(),
        ];
    }
}
