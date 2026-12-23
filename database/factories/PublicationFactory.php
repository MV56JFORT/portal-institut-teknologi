<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(8);

        return [
            'researcher_id' => Researcher::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'type' => fake()->randomElement(['jurnal', 'prosiding', 'buku', 'hki']),
            'journal_name' => fake()->company(),
            'year' => (int) fake()->numberBetween(2022, 2026),
            'doi_url' => fake()->optional()->url(),
            'abstract' => fake()->paragraph(4),
        ];
    }
}
