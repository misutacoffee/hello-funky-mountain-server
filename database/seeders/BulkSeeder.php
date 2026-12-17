<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Manufacturer;

class BulkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i = 0; $i < 500; $i++){
            Manufacturer::create([
                'name' => fake()->word(), 
                'description' => fake()->realText($maxNbChars = 200, $indexSize = 2), 
                'website' => fake()->url(), 
                'is_active' => true, 
                'uuid' => fake()->uuid(),
            ]);
        }
    }
}
