@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>{{ $task->title }}</h2>
            <p>Detail lengkap tugas</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">✏️ Edit</a>
            <a href="{{ route('tasks.status.history', $task) }}" class="btn btn-secondary">📊 Riwayat Status</a>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>
</div>

<div class="grid-2 animate-in">
    <!-- Task Detail -->
    <div class="card">
        <div class="card-title"><span>📋</span> Informasi Tugas</div>
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-item-label">Status</div>
                <div class="detail-item-value">
                    @if($task->status === 'belum_dikerjakan')
                        <span class="badge badge-belum"><span class="badge-dot"></span> Belum Dikerjakan</span>
                    @elseif($task->status === 'sedang_dikerjakan')
                        <span class="badge badge-sedang"><span class="badge-dot"></span> Sedang Dikerjakan</span>
                    @else
                        <span class="badge badge-selesai"><span class="badge-dot"></span> Selesai</span>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Deadline</div>
                <div class="detail-item-value">
                    {{ $task->deadline->format('d M Y, H:i') }}
                    @if($task->isOverdue())
                        <div style="color: var(--accent-rose); font-size: 12px; margin-top: 4px;">⚠️ Sudah melewati deadline</div>
                    @elseif($task->isApproaching())
                        <div style="color: var(--accent-amber); font-size: 12px; margin-top: 4px;">⏰ {{ $task->deadline->diffForHumans() }}</div>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Mata Pelajaran</div>
                <div class="detail-item-value">{{ $task->subject?->subject_name ?? '—' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-item-label">Guru</div>
                <div class="detail-item-value">{{ $task->user?->name ?? '—' }}</div>
            </div>
            <div class="detail-item" style="grid-column: 1 / -1;">
                <div class="detail-item-label">Deskripsi</div>
                <div class="detail-item-value" style="white-space: pre-wrap; line-height: 1.6;">{{ $task->description ?? 'Tidak ada deskripsi.' }}</div>
            </div>
        </div>

        <!-- Quick Status Update -->
        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);">
            <div class="detail-item-label" style="margin-bottom: 12px;">Update Status Cepat</div>
            <form action="{{ route('tasks.status.update', $task) }}" method="POST" style="display: flex; gap: 8px; flex-wrap: wrap;">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select" style="width: auto; min-width: 200px;" id="quick-status-select">
                    <option value="belum_dikerjakan" {{ $task->status === 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                    <option value="sedang_dikerjakan" {{ $task->status === 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="selesai" {{ $task->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="btn btn-success btn-sm">Update Status</button>
            </form>
        </div>
    </div>

    <!-- Reminders -->
    <div class="card">
        <div class="card-title"><span>🔔</span> Reminder Tugas</div>
        @if($task->reminders->isEmpty())
            <div class="empty-state" style="padding: 30px 10px;">
                <div class="empty-state-icon">🔕</div>
                <p>Belum ada reminder untuk tugas ini</p>
                <a href="{{ route('reminders.create') }}?task_id={{ $task->id }}" class="btn btn-primary btn-sm">Tambah Reminder</a>
            </div>
        @else
            @foreach($task->reminders as $reminder)
                <div style="padding: 14px; margin-bottom: 10px; background: var(--bg-primary); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 10px;">
                        <div>
                            <div style="font-size: 14px; color: var(--text-primary); font-weight: 500;">{{ $reminder->message }}</div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                📅 {{ $reminder->reminder_date->format('d M Y, H:i') }}
                                @if($reminder->reminder_date->isFuture())
                                    · <span style="color: var(--accent-emerald);">Aktif</span>
                                @else
                                    · <span style="color: var(--text-muted);">Sudah lewat</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <a href="{{ route('reminders.create') }}?task_id={{ $task->id }}" class="btn btn-secondary btn-sm" style="margin-top: 8px;">+ Tambah Reminder</a>
        @endif
    </div>
</div>

<!-- Status History -->
@if($task->taskStatuses->isNotEmpty())
<div class="card animate-in" style="margin-top: 20px;">
    <div class="card-title"><span>📊</span> Riwayat Perubahan Status</div>
    <div class="timeline">
        @foreach($task->taskStatuses->sortByDesc('created_at') as $status)
            <div class="timeline-item">
                <div class="timeline-item-date">{{ $status->created_at->format('d M Y, H:i') }}</div>
                <div class="timeline-item-content">
                    Status diubah menjadi:
                    @if($status->status === 'belum_dikerjakan')
                        <span class="badge badge-belum badge-sm"><span class="badge-dot"></span> Belum Dikerjakan</span>
                    @elseif($status->status === 'sedang_dikerjakan')
                        <span class="badge badge-sedang badge-sm"><span class="badge-dot"></span> Sedang Dikerjakan</span>
                    @else
                        <span class="badge badge-selesai badge-sm"><span class="badge-dot"></span> Selesai</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
