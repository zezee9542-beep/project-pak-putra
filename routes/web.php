<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('tasks', TaskController::class);
Route::resource('subjects', SubjectController::class)->except(['show']);
Route::resource('reminders', ReminderController::class)->except(['show']);

Route::patch('tasks/{task}/status', [TaskStatusController::class, 'update'])->name('tasks.status.update');
Route::get('tasks/{task}/status-history', [TaskStatusController::class, 'history'])->name('tasks.status.history');
