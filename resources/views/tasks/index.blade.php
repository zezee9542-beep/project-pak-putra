@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Daftar Tugas</h2>
            <p>Kelola semua tugas sekolah di sini</p>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary" id="btn-create-task">
            <span>➕</span> Tambah Tugas
        </a>
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('tasks.index') }}" class="filter-bar animate-in" id="filter-form">
    <input type="text" name="search" class="form-input" placeholder="🔍 Cari tugas..." value="{{ request('search') }}" id="filter-search">
    <select name="status" class="form-select" id="filter-status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="belum_dikerjakan" {{ request('status') === 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
        <option value="sedang_dikerjakan" {{ request('status') === 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
    </select>
    <select name="subject_id" class="form-select" id="filter-subject" onchange="this.form.submit()">
        <option value="">Semua Mapel</option>
        @foreach($subjects as $subject)
            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                {{ $subject->subject_name }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
    @if(request()->hasAny(['search', 'status', 'subject_id']))
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">Reset</a>
    @endif
</form>

<!-- Tasks Table -->
<div class="table-container animate-in">
    @if($tasks->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <h3>Belum ada tugas</h3>
            <p>Mulai dengan menambahkan tugas pertama Anda</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Tambah Tugas</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Tugas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $index => $task)
                    <tr>
                        <td style="color: var(--text-muted);">{{ $tasks->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('tasks.show', $task) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600;">
                                {{ $task->title }}
                            </a>
                        </td>
                        <td>{{ $task->subject?->subject_name ?? '—' }}</td>
                        <td>{{ $task->user?->name ?? '—' }}</td>
                        <td>
                            @if($task->isOverdue())
                                <span style="color: var(--accent-rose); font-weight: 600;">
                                    {{ $task->deadline->format('d M Y') }}
                                    <br><small>⚠️ Terlambat</small>
                                </span>
                            @elseif($task->isApproaching())
                                <span style="color: var(--accent-amber); font-weight: 600;">
                                    {{ $task->deadline->format('d M Y') }}
                                    <br><small>⏰ {{ $task->deadline->diffForHumans() }}</small>
                                </span>
                            @else
                                <span>{{ $task->deadline->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($task->status === 'belum_dikerjakan')
                                <span class="badge badge-belum"><span class="badge-dot"></span> Belum Dikerjakan</span>
                            @elseif($task->status === 'sedang_dikerjakan')
                                <span class="badge badge-sedang"><span class="badge-dot"></span> Sedang Dikerjakan</span>
                            @else
                                <span class="badge badge-selesai"><span class="badge-dot"></span> Selesai</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary btn-sm" title="Lihat">👁️</a>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm" title="Edit">✏️</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="delete-form">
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

        @if($tasks->hasPages())
            <div class="pagination-wrapper">
                {{ $tasks->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
