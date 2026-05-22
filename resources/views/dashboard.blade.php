@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header animate-in">
    <h2>Dashboard</h2>
    <p>Selamat datang di Sistem Manajemen Tugas Sekolah</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid animate-in">
    <div class="stat-card indigo">
        <div class="stat-card-icon">📋</div>
        <div class="stat-card-value">{{ $totalTasks }}</div>
        <div class="stat-card-label">Total Tugas</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-card-icon">⏳</div>
        <div class="stat-card-value">{{ $belumDikerjakan }}</div>
        <div class="stat-card-label">Belum Dikerjakan</div>
    </div>
    <div class="stat-card cyan">
        <div class="stat-card-icon">🔄</div>
        <div class="stat-card-value">{{ $sedangDikerjakan }}</div>
        <div class="stat-card-label">Sedang Dikerjakan</div>
    </div>
    <div class="stat-card rose">
        <div class="stat-card-icon">✅</div>
        <div class="stat-card-value">{{ $selesai }}</div>
        <div class="stat-card-label">Selesai</div>
    </div>
</div>

<div class="grid-2 animate-in">
    <!-- Overdue Tasks -->
    <div class="card">
        <div class="card-title">
            <span>🚨</span> Tugas Terlambat
        </div>
        @if($overdueTasks->isEmpty())
            <div class="empty-state" style="padding: 30px 10px;">
                <div class="empty-state-icon">🎉</div>
                <p>Tidak ada tugas yang terlambat!</p>
            </div>
        @else
            @foreach($overdueTasks as $task)
                <div style="padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 10px;">
                        <div>
                            <a href="{{ route('tasks.show', $task) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600; font-size: 14px;">
                                {{ $task->title }}
                            </a>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                {{ $task->subject?->subject_name ?? 'Tanpa Mapel' }}
                            </div>
                        </div>
                        <span class="badge badge-overdue">
                            <span class="badge-dot"></span>
                            {{ $task->deadline->diffForHumans() }}
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Approaching Deadline -->
    <div class="card">
        <div class="card-title">
            <span>⚡</span> Deadline Mendekat (3 Hari)
        </div>
        @if($approachingTasks->isEmpty())
            <div class="empty-state" style="padding: 30px 10px;">
                <div class="empty-state-icon">😌</div>
                <p>Tidak ada deadline yang mendekat</p>
            </div>
        @else
            @foreach($approachingTasks as $task)
                <div style="padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 10px;">
                        <div>
                            <a href="{{ route('tasks.show', $task) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600; font-size: 14px;">
                                {{ $task->title }}
                            </a>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                {{ $task->subject?->subject_name ?? 'Tanpa Mapel' }}
                            </div>
                        </div>
                        <span class="badge badge-sedang">
                            <span class="badge-dot"></span>
                            {{ $task->deadline->format('d M Y') }}
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Upcoming Reminders -->
    <div class="card">
        <div class="card-title">
            <span>🔔</span> Reminder Mendatang
        </div>
        @if($upcomingReminders->isEmpty())
            <div class="empty-state" style="padding: 30px 10px;">
                <div class="empty-state-icon">🔕</div>
                <p>Tidak ada reminder aktif</p>
            </div>
        @else
            @foreach($upcomingReminders as $reminder)
                <div style="padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 10px;">
                        <div>
                            <div style="font-weight: 600; font-size: 14px; color: var(--text-primary);">
                                {{ Str::limit($reminder->message, 40) }}
                            </div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                Tugas: {{ $reminder->task->title ?? '-' }}
                            </div>
                        </div>
                        <span style="font-size: 12px; color: var(--accent-amber); white-space: nowrap;">
                            {{ $reminder->reminder_date->format('d M Y H:i') }}
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Recent Tasks -->
    <div class="card">
        <div class="card-title">
            <span>📝</span> Tugas Terbaru
        </div>
        @if($recentTasks->isEmpty())
            <div class="empty-state" style="padding: 30px 10px;">
                <div class="empty-state-icon">📭</div>
                <p>Belum ada tugas dibuat</p>
            </div>
        @else
            @foreach($recentTasks as $task)
                <div style="padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 10px;">
                        <div>
                            <a href="{{ route('tasks.show', $task) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600; font-size: 14px;">
                                {{ $task->title }}
                            </a>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                {{ $task->user?->name ?? '-' }} · {{ $task->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if($task->status === 'belum_dikerjakan')
                            <span class="badge badge-belum"><span class="badge-dot"></span> Belum</span>
                        @elseif($task->status === 'sedang_dikerjakan')
                            <span class="badge badge-sedang"><span class="badge-dot"></span> Sedang</span>
                        @else
                            <span class="badge badge-selesai"><span class="badge-dot"></span> Selesai</span>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
