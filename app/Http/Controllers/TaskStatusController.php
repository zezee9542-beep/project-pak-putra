<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth')]
class TaskStatusController extends Controller
{
    /**
     * Update the status of a task and log the change.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:belum_dikerjakan,sedang_dikerjakan,selesai',
        ]);

        $task->update(['status' => $validated['status']]);

        TaskStatus::create([
            'task_id' => $task->id,
            'status' => $validated['status'],
        ]);

        return redirect()->back()
            ->with('success', 'Status tugas berhasil diperbarui!');
    }

    /**
     * Show status change history for a task.
     */
    public function history(Task $task): View
    {
        $statuses = $task->taskStatuses()->orderBy('created_at', 'desc')->get();

        return view('tasks.status-history', compact('task', 'statuses'));
    }
}
