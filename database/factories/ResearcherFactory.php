<?php

namespace Database\Factories;

use App\Models\Researcher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Researcher>
 */
class ResearcherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'nidn' => fake()->unique()->numerify('##########'),
            'expertise' => fake()->randomElement(['Kecerdasan Buatan', 'Internet of Things', 'Energi Terbarukan', 'Sains Data', 'Keamanan Siber']),
            'email' => fake()->unique()->safeEmail(),
            'photo' => null,
            'bio' => fake()->paragraph(),
        ];
    }
}
