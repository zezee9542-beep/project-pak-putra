@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Tambah Mata Pelajaran</h2>
            <p>Buat data mata pelajaran baru</p>
        </div>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
            <span>←</span> Kembali
        </a>
    </div>
</div>

<div class="card animate-in" style="max-width: 600px;">
    <form action="{{ route('subjects.store') }}" method="POST" id="form-create-subject">
        @csrf
        <div class="form-group">
            <label class="form-label" for="input-subject-name">Nama Mata Pelajaran *</label>
            <input type="text" name="subject_name" id="input-subject-name" class="form-input" value="{{ old('subject_name') }}" placeholder="Contoh: Matematika" required>
            @error('subject_name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="input-teacher-name">Guru Pengampu *</label>
            <input type="text" name="teacher_name" id="input-teacher-name" class="form-input" value="{{ old('teacher_name') }}" placeholder="Contoh: Pak Budi" required>
            @error('teacher_name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 12px; margin-top: 10px;">
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
