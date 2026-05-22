<?php

namespace Database\Factories;

use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reminder>
 */
class ReminderFactory extends Factory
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
            'reminder_date' => fake()->dateTimeBetween('now', '+7 days'),
            'message' => fake()->randomElement([
                'Jangan lupa kerjakan tugas ini!',
                'Deadline tugas sudah dekat!',
                'Segera selesaikan tugas ini.',
                'Reminder: tugas harus dikumpulkan besok.',
                'Perhatian: deadline tinggal beberapa hari lagi!',
            ]),
        ];
    }
}
