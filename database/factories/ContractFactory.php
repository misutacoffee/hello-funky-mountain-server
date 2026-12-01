<?php

namespace Database\Factories;

use App\Models\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'display_name' => $this->faker->companySuffix(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'primary_address' => $this->faker->streetAddress(),
            'secondary_address' => $this->faker->optional(0.25)->secondaryAddress(),
            'tertiary_address' => $this->faker->optional(0.05)->buildingNumber(),
            'city' => $this->faker->city(),
            'state' => $this->faker->stateAbbr(),
            'zip' => $this->faker->postcode(),
            'description' => $this->faker->optional(0.16)->paragraph(),
            'note' => $this->faker->optional(0.08)->paragraph(),
            'is_active' => true,
            'user_uuid' => User::inRandomOrder()->first()->uuid,
            'uuid' => \Illuminate\Support\Str::uuid(),
        ];
    }
}
