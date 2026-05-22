<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'deadline', 'status', 'user_id', 'subject_id'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
        ];
    }

    /**
     * Get the user (guru) who created this task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subject for this task.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the status history for this task.
     */
    public function taskStatuses(): HasMany
    {
        return $this->hasMany(TaskStatus::class);
    }

    /**
     * Get the reminders for this task.
     */
    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    /**
     * Check if the task is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status !== 'selesai' && $this->deadline->isPast();
    }

    /**
     * Check if the task deadline is approaching (within 3 days).
     */
    public function isApproaching(): bool
    {
        return $this->status !== 'selesai'
            && $this->deadline->isFuture()
            && $this->deadline->diffInDays(now()) <= 3;
    }
}
