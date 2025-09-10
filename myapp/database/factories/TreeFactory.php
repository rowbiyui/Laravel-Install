<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TreeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'species' => $this->faker->randomElement(['Oak', 'Maple', 'Pine', 'Birch']),
            'age' => $this->faker->numberBetween(1, 200),
            'height' => $this->faker->randomFloat(2, 1, 50), // height in meters
        ];
    }
}
