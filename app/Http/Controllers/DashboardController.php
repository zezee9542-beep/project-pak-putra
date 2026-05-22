<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth')]
class DashboardController extends Controller
{
    /**
     * Display the dashboard with task statistics.
     */
    public function index(): View
    {
        $totalTasks = Task::count();
        $belumDikerjakan = Task::where('status', 'belum_dikerjakan')->count();
        $sedangDikerjakan = Task::where('status', 'sedang_dikerjakan')->count();
        $selesai = Task::where('status', 'selesai')->count();

        $overdueTasks = Task::where('status', '!=', 'selesai')
            ->where('deadline', '<', now())
            ->with(['subject', 'user'])
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        $approachingTasks = Task::where('status', '!=', 'selesai')
            ->where('deadline', '>', now())
            ->where('deadline', '<=', now()->addDays(3))
            ->with(['subject', 'user'])
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        $upcomingReminders = Reminder::where('reminder_date', '>=', now())
            ->with('task')
            ->orderBy('reminder_date')
            ->limit(5)
            ->get();

        $recentTasks = Task::with(['subject', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalTasks',
            'belumDikerjakan',
            'sedangDikerjakan',
            'selesai',
            'overdueTasks',
            'approachingTasks',
            'upcomingReminders',
            'recentTasks',
        ));
    }
}
