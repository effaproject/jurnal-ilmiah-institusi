<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $level = fake()->randomElement(['D3', 'D4', 'S1', 'S2']);
        $name = Str::title(fake()->unique()->words(3, true));

        return [
            'name' => $name,
            'slug' => Str::slug("{$level} {$name}").'-'.fake()->unique()->numberBetween(100, 999),
            'level' => $level,
            'description' => fake()->paragraphs(2, true),
            'image_path' => null,
        ];
    }
}
