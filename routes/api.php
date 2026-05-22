<?php

use App\Http\Controllers\Api\ApiTaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Sistem Manajemen Tugas Sekolah
|--------------------------------------------------------------------------
|
| Base URL: http://localhost/rossa34/public/api
|
| Semua response menggunakan format:
| { "success": true/false, "message": "...", "data": ... }
|
*/

// GET /api/dashboard — Statistik dashboard
Route::get('dashboard', [ApiTaskController::class, 'dashboard']);

// GET /api/subjects — Daftar mata pelajaran
Route::get('subjects', [ApiTaskController::class, 'subjects']);

// GET /api/reminders — Daftar reminder
Route::get('reminders', [ApiTaskController::class, 'reminders']);

// CRUD Tasks
Route::apiResource('tasks', ApiTaskController::class)->names('api.tasks');
