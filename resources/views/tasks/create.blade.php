@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Tambah Tugas Baru</h2>
            <p>Buat tugas baru untuk siswa</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <span>←</span> Kembali
        </a>
    </div>
</div>

<div class="card animate-in">
    <form action="{{ route('tasks.store') }}" method="POST" id="form-create-task">
        @csrf
        <div class="form-grid">
            <div class="form-group full-width">
                <label class="form-label" for="input-title">Judul Tugas *</label>
                <input type="text" name="title" id="input-title" class="form-input" value="{{ old('title') }}" placeholder="Masukkan judul tugas..." required>
                @error('title') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="input-subject">Mata Pelajaran</label>
                <select name="subject_id" id="input-subject" class="form-select">
                    <option value="">— Pilih Mata Pelajaran —</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>
                @error('subject_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="input-user">Guru Pembuat *</label>
                <select name="user_id" id="input-user" class="form-select" required>
                    <option value="">— Pilih Guru —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="input-deadline">Deadline *</label>
                <input type="datetime-local" name="deadline" id="input-deadline" class="form-input" value="{{ old('deadline') }}" required>
                @error('deadline') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="input-status">Status</label>
                <select name="status" id="input-status" class="form-select">
                    <option value="belum_dikerjakan" {{ old('status') === 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                    <option value="sedang_dikerjakan" {{ old('status') === 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group full-width">
                <label class="form-label" for="input-description">Deskripsi</label>
                <textarea name="description" id="input-description" class="form-textarea" placeholder="Tulis deskripsi tugas...">{{ old('description') }}</textarea>
                @error('description') <div class="form-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 10px;">
            <button type="submit" class="btn btn-primary">💾 Simpan Tugas</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
