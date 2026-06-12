<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class VoitureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicule_name'=>fake()->company(),
            'matricule'=>fake()->numberBetween(1000,2000),
            'km'=>fake()->numberBetween(1000,2000),
            'parking_id'=>fake()->numberBetween(1,10)
        ];
    }
}