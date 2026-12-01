<?php

namespace Database\Factories;

use App\Models\Model;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ContractUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'description' => $this->faker->paragraph(),
            'note' => $this->faker->paragraph(),
            'is_active' => true,
            'contract_uuid' => Contract::inRandomOrder()->first()->uuid,
            'uuid' => \Illuminate\Support\Str::uuid(),
        ];
    }
}
