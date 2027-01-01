<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\Journal;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Issue>
 */
class IssueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $volume = fake()->numberBetween(1, 15);
        $number = fake()->numberBetween(1, 4);
        $year = fake()->numberBetween(2020, 2027);
        $title = "Vol. {$volume} No. {$number} ({$year}): ".Str::title(fake()->words(4, true));

        return [
            'journal_id' => Journal::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'volume' => $volume,
            'number' => $number,
            'year' => $year,
            'published_date' => fake()->dateTimeBetween("{$year}-01-01", "{$year}-12-31")->format('Y-m-d'),
            'description' => fake()->paragraph(),
            'cover_path' => null,
            'pdf_url' => fake()->url().'.pdf',
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_date' => null,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_date' => $attributes['published_date'] ?? now()->toDateString(),
        ]);
    }
}
