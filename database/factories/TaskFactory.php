<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(2),
            'deadline' => fake()->dateTimeBetween('-3 days', '+14 days'),
            'status' => fake()->randomElement(['belum_dikerjakan', 'sedang_dikerjakan', 'selesai']),
            'user_id' => User::factory()->guru(),
            'subject_id' => Subject::factory(),
        ];
    }
}
