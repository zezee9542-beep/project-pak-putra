@extends('layouts.app')

@section('title', 'Reminder')

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Reminder</h2>
            <p>Kelola pengingat tugas Anda</p>
        </div>
        <a href="{{ route('reminders.create') }}" class="btn btn-primary" id="btn-create-reminder">
            <span>➕</span> Tambah Reminder
        </a>
    </div>
</div>

<div class="table-container animate-in">
    @if($reminders->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🔔</div>
            <h3>Belum ada reminder</h3>
            <p>Buat reminder untuk tidak melewatkan deadline tugas</p>
            <a href="{{ route('reminders.create') }}" class="btn btn-primary">Tambah Reminder</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tugas</th>
                    <th>Pesan</th>
                    <th>Tanggal Reminder</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reminders as $index => $reminder)
                    <tr>
                        <td style="color: var(--text-muted);">{{ $reminders->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('tasks.show', $reminder->task_id) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600;">
                                {{ $reminder->task->title ?? '—' }}
                            </a>
                        </td>
                        <td>{{ Str::limit($reminder->message, 50) }}</td>
                        <td>{{ $reminder->reminder_date->format('d M Y, H:i') }}</td>
                        <td>
                            @if($reminder->reminder_date->isFuture())
                                <span class="badge badge-sedang"><span class="badge-dot"></span> Aktif</span>
                            @else
                                <span class="badge badge-belum"><span class="badge-dot"></span> Sudah Lewat</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('reminders.edit', $reminder) }}" class="btn btn-secondary btn-sm" title="Edit">✏️</a>
                                <form action="{{ route('reminders.destroy', $reminder) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($reminders->hasPages())
            <div class="pagination-wrapper">
                {{ $reminders->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
