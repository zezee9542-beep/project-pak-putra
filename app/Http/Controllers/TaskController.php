<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth')]
class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request): View
    {
        $query = Task::with(['subject', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->input('subject_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tasks = $query->orderBy('deadline')->paginate(10);
        $subjects = Subject::all();

        return view('tasks.index', compact('tasks', 'subjects'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): View
    {
        $subjects = Subject::all();
        $users = User::where('role', 'guru')->get();

        return view('tasks.create', compact('subjects', 'users'));
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|in:belum_dikerjakan,sedang_dikerjakan,selesai',
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $task = Task::create($validated);

        // Log initial status
        TaskStatus::create([
            'task_id' => $task->id,
            'status' => $task->status,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): View
    {
        $task->load(['subject', 'user', 'taskStatuses', 'reminders']);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task): View
    {
        $subjects = Subject::all();
        $users = User::where('role', 'guru')->get();

        return view('tasks.edit', compact('task', 'subjects', 'users'));
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|in:belum_dikerjakan,sedang_dikerjakan,selesai',
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $oldStatus = $task->status;
        $task->update($validated);

        // Log status change if changed
        if ($oldStatus !== $validated['status']) {
            TaskStatus::create([
                'task_id' => $task->id,
                'status' => $validated['status'],
            ]);
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
