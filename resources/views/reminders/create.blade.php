@extends('layouts.app')

@section('title', 'Tambah Reminder')

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Tambah Reminder</h2>
            <p>Buat pengingat untuk tugas yang belum selesai</p>
        </div>
        <a href="{{ route('reminders.index') }}" class="btn btn-secondary">
            <span>←</span> Kembali
        </a>
    </div>
</div>

<div class="card animate-in" style="max-width: 600px;">
    <form action="{{ route('reminders.store') }}" method="POST" id="form-create-reminder">
        @csrf
        <div class="form-group">
            <label class="form-label" for="input-task">Tugas *</label>
            <select name="task_id" id="input-task" class="form-select" required>
                <option value="">— Pilih Tugas —</option>
                @foreach($tasks as $task)
                    <option value="{{ $task->id }}" {{ (old('task_id') ?? request('task_id')) == $task->id ? 'selected' : '' }}>
                        {{ $task->title }} (Deadline: {{ $task->deadline->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            @error('task_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="input-reminder-date">Tanggal Reminder *</label>
            <input type="datetime-local" name="reminder_date" id="input-reminder-date" class="form-input" value="{{ old('reminder_date') }}" required>
            @error('reminder_date') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="input-message">Pesan *</label>
            <textarea name="message" id="input-message" class="form-textarea" placeholder="Contoh: Jangan lupa kerjakan tugas Matematika!" required>{{ old('message') }}</textarea>
            @error('message') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 12px; margin-top: 10px;">
            <button type="submit" class="btn btn-primary">💾 Simpan Reminder</button>
            <a href="{{ route('reminders.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
