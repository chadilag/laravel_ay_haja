<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\parking>
 */
class parkingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ville'=>fake()->city(),
            'capacite'=>fake()->numberBetween(100,500),
            'prix_heure'=>fake()->numberBetween(10,20)
        ];
    }
}
