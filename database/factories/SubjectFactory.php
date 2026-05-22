<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject_name' => fake()->randomElement([
                'Matematika', 'Bahasa Indonesia', 'Bahasa Inggris',
                'Fisika', 'Kimia', 'Biologi', 'Sejarah',
                'Geografi', 'Ekonomi', 'Sosiologi',
            ]),
            'teacher_name' => fake()->name(),
        ];
    }
}
