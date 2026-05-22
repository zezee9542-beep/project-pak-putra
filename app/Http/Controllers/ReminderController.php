<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth')]
class ReminderController extends Controller
{
    /**
     * Display a listing of reminders.
     */
    public function index(): View
    {
        $reminders = Reminder::with('task')
            ->orderBy('reminder_date')
            ->paginate(10);

        return view('reminders.index', compact('reminders'));
    }

    /**
     * Show the form for creating a new reminder.
     */
    public function create(): View
    {
        $tasks = Task::where('status', '!=', 'selesai')->orderBy('title')->get();

        return view('reminders.create', compact('tasks'));
    }

    /**
     * Store a newly created reminder.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'reminder_date' => 'required|date',
            'message' => 'required|string',
        ]);

        Reminder::create($validated);

        return redirect()->route('reminders.index')
            ->with('success', 'Reminder berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified reminder.
     */
    public function edit(Reminder $reminder): View
    {
        $tasks = Task::where('status', '!=', 'selesai')->orderBy('title')->get();

        return view('reminders.edit', compact('reminder', 'tasks'));
    }

    /**
     * Update the specified reminder.
     */
    public function update(Request $request, Reminder $reminder): RedirectResponse
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'reminder_date' => 'required|date',
            'message' => 'required|string',
        ]);

        $reminder->update($validated);

        return redirect()->route('reminders.index')
            ->with('success', 'Reminder berhasil diperbarui!');
    }

    /**
     * Remove the specified reminder.
     */
    public function destroy(Reminder $reminder): RedirectResponse
    {
        $reminder->delete();

        return redirect()->route('reminders.index')
            ->with('success', 'Reminder berhasil dihapus!');
    }
}
