<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

class PostcodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'postcode' => $this->faker->postcode(),
            'location' => DB::raw(sprintf(
                "ST_GeomFromText('POINT(%s %s)', 4326)",
                fake()->longitude(-5.5, 1.8),
                fake()->latitude(50.0, 57.5),
            )),
        ];
    }
}
