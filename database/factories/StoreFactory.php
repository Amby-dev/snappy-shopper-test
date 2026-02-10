<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class StoreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'description' => fake()->sentence(),
            'location' => DB::raw(sprintf(
                "ST_GeomFromText('POINT(%s %s)', 4326)",
                fake()->longitude(-5.5, 1.8),
                fake()->latitude(50.0, 57.5),
            )),
            'delivery_distance' => fake()->numberBetween(10, 100),
        ];
    }
}
