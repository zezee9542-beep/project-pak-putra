<?php

namespace Database\Factories;

use App\Models\TaskStatus;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TaskStatus>
 */
class TaskStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'status' => fake()->randomElement(['belum_dikerjakan', 'sedang_dikerjakan', 'selesai']),
        ];
    }
}
