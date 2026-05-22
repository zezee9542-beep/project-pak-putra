@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Mata Pelajaran</h2>
            <p>Kelola data mata pelajaran dan guru pengampu</p>
        </div>
        <a href="{{ route('subjects.create') }}" class="btn btn-primary" id="btn-create-subject">
            <span>➕</span> Tambah Mapel
        </a>
    </div>
</div>

<div class="table-container animate-in">
    @if($subjects->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📖</div>
            <h3>Belum ada mata pelajaran</h3>
            <p>Tambahkan mata pelajaran untuk mengorganisir tugas</p>
            <a href="{{ route('subjects.create') }}" class="btn btn-primary">Tambah Mapel</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th>Jumlah Tugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $index => $subject)
                    <tr>
                        <td style="color: var(--text-muted);">{{ $index + 1 }}</td>
                        <td style="font-weight: 600; color: var(--text-primary);">{{ $subject->subject_name }}</td>
                        <td>{{ $subject->teacher_name }}</td>
                        <td>
                            <span class="badge badge-sedang">
                                {{ $subject->tasks_count }} tugas
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary btn-sm" title="Edit">✏️</a>
                                <form action="{{ route('subjects.destroy', $subject) }}" method="POST" class="delete-form">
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
    @endif
</div>
@endsection
