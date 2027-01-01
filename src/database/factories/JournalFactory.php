<?php

namespace Database\Factories;

use App\Models\Journal;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Journal>
 */
class JournalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Jurnal '.fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'issn' => sprintf('%04d-%04d', fake()->numberBetween(1000, 9999), fake()->numberBetween(1000, 9999)),
            'e_issn' => sprintf('%04d-%03dX', fake()->numberBetween(1000, 9999), fake()->numberBetween(100, 999)),
            'description' => fake()->paragraphs(2, true),
            'editor_in_chief' => fake()->name(),
            'frequency' => fake()->randomElement(['2 kali setahun', '3 kali setahun', '4 kali setahun']),
            'cover_path' => null,
            'website_url' => fake()->url(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
