<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class ApiTaskController extends Controller
{
    /**
     * GET /api/tasks — Daftar semua tugas
     */
    public function index(Request $request): JsonResponse
    {
        $query = Task::with(['subject', 'user', 'reminders']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->input('subject_id'));
        }

        $tasks = $query->orderBy('deadline')->get()->map(fn (Task $task) => [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'deadline' => $task->deadline->toIso8601String(),
            'status' => $task->status,
            'is_overdue' => $task->isOverdue(),
            'is_approaching' => $task->isApproaching(),
            'guru' => $task->user ? [
                'id' => $task->user->id,
                'name' => $task->user->name,
            ] : null,
            'subject' => $task->subject ? [
                'id' => $task->subject->id,
                'subject_name' => $task->subject->subject_name,
            ] : null,
            'reminders_count' => $task->reminders->count(),
            'created_at' => $task->created_at->toIso8601String(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data tugas berhasil diambil',
            'data' => $tasks,
        ]);
    }

    /**
     * GET /api/tasks/{id} — Detail tugas
     */
    public function show(Task $task): JsonResponse
    {
        $task->load(['subject', 'user', 'reminders', 'taskStatuses']);

        return response()->json([
            'success' => true,
            'message' => 'Detail tugas berhasil diambil',
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'deadline' => $task->deadline->toIso8601String(),
                'status' => $task->status,
                'is_overdue' => $task->isOverdue(),
                'is_approaching' => $task->isApproaching(),
                'guru' => $task->user ? [
                    'id' => $task->user->id,
                    'name' => $task->user->name,
                    'email' => $task->user->email,
                ] : null,
                'subject' => $task->subject ? [
                    'id' => $task->subject->id,
                    'subject_name' => $task->subject->subject_name,
                    'teacher_name' => $task->subject->teacher_name,
                ] : null,
                'reminders' => $task->reminders->map(fn (Reminder $r) => [
                    'id' => $r->id,
                    'reminder_date' => $r->reminder_date->toIso8601String(),
                    'message' => $r->message,
                ]),
                'status_history' => $task->taskStatuses->sortByDesc('created_at')->values()->map(fn (TaskStatus $s) => [
                    'id' => $s->id,
                    'status' => $s->status,
                    'changed_at' => $s->created_at->toIso8601String(),
                ]),
                'created_at' => $task->created_at->toIso8601String(),
                'updated_at' => $task->updated_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * POST /api/tasks — Buat tugas baru
     */
    #[Middleware('auth:sanctum')]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'sometimes|in:belum_dikerjakan,sedang_dikerjakan,selesai',
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $validated['status'] = $validated['status'] ?? 'belum_dikerjakan';
        $task = Task::create($validated);

        TaskStatus::create([
            'task_id' => $task->id,
            'status' => $task->status,
        ]);

        $task->load(['subject', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil ditambahkan',
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'deadline' => $task->deadline->toIso8601String(),
                'status' => $task->status,
                'guru' => $task->user ? [
                    'id' => $task->user->id,
                    'name' => $task->user->name,
                ] : null,
                'subject' => $task->subject ? [
                    'id' => $task->subject->id,
                    'subject_name' => $task->subject->subject_name,
                ] : null,
                'created_at' => $task->created_at->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * PUT /api/tasks/{id} — Update tugas
     */
    #[Middleware('auth:sanctum')]
    public function update(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'sometimes|required|date',
            'status' => 'sometimes|in:belum_dikerjakan,sedang_dikerjakan,selesai',
            'user_id' => 'sometimes|required|exists:users,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $oldStatus = $task->status;
        $task->update($validated);

        if (isset($validated['status']) && $oldStatus !== $validated['status']) {
            TaskStatus::create([
                'task_id' => $task->id,
                'status' => $validated['status'],
            ]);
        }

        $task->load(['subject', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diperbarui',
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'deadline' => $task->deadline->toIso8601String(),
                'status' => $task->status,
                'guru' => $task->user ? [
                    'id' => $task->user->id,
                    'name' => $task->user->name,
                ] : null,
                'subject' => $task->subject ? [
                    'id' => $task->subject->id,
                    'subject_name' => $task->subject->subject_name,
                ] : null,
                'updated_at' => $task->updated_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * DELETE /api/tasks/{id} — Hapus tugas
     */
    #[Middleware('auth:sanctum')]
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil dihapus',
            'data' => null,
        ]);
    }

    /**
     * GET /api/subjects — Daftar semua mata pelajaran
     */
    public function subjects(): JsonResponse
    {
        $subjects = Subject::withCount('tasks')->orderBy('subject_name')->get()->map(fn (Subject $s) => [
            'id' => $s->id,
            'subject_name' => $s->subject_name,
            'teacher_name' => $s->teacher_name,
            'tasks_count' => $s->tasks_count,
            'created_at' => $s->created_at->toIso8601String(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data mata pelajaran berhasil diambil',
            'data' => $subjects,
        ]);
    }

    /**
     * GET /api/reminders — Daftar semua reminder
     */
    public function reminders(): JsonResponse
    {
        $reminders = Reminder::with('task')->orderBy('reminder_date')->get()->map(fn (Reminder $r) => [
            'id' => $r->id,
            'task' => $r->task ? [
                'id' => $r->task->id,
                'title' => $r->task->title,
            ] : null,
            'reminder_date' => $r->reminder_date->toIso8601String(),
            'message' => $r->message,
            'is_active' => $r->reminder_date->isFuture(),
            'created_at' => $r->created_at->toIso8601String(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data reminder berhasil diambil',
            'data' => $reminders,
        ]);
    }

    /**
     * GET /api/dashboard — Statistik dashboard
     */
    public function dashboard(): JsonResponse
    {
        $totalTasks = Task::count();
        $belumDikerjakan = Task::where('status', 'belum_dikerjakan')->count();
        $sedangDikerjakan = Task::where('status', 'sedang_dikerjakan')->count();
        $selesai = Task::where('status', 'selesai')->count();
        $overdue = Task::where('status', '!=', 'selesai')->where('deadline', '<', now())->count();
        $activeReminders = Reminder::where('reminder_date', '>=', now())->count();

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil',
            'data' => [
                'total_tasks' => $totalTasks,
                'belum_dikerjakan' => $belumDikerjakan,
                'sedang_dikerjakan' => $sedangDikerjakan,
                'selesai' => $selesai,
                'overdue' => $overdue,
                'active_reminders' => $activeReminders,
            ],
        ]);
    }
}
