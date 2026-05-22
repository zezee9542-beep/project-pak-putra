@extends('layouts.app')

@section('title', 'Riwayat Status - ' . $task->title)

@section('content')
<div class="page-header animate-in">
    <div class="page-header-actions">
        <div>
            <h2>Riwayat Status</h2>
            <p>{{ $task->title }}</p>
        </div>
        <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">← Kembali ke Detail</a>
    </div>
</div>

<div class="card animate-in">
    @if($statuses->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <h3>Belum ada riwayat status</h3>
            <p>Perubahan status tugas akan tercatat di sini</p>
        </div>
    @else
        <div class="timeline">
            @foreach($statuses as $status)
                <div class="timeline-item">
                    <div class="timeline-item-date">{{ $status->created_at->format('d M Y, H:i:s') }}</div>
                    <div class="timeline-item-content">
                        Status diubah menjadi:
                        @if($status->status === 'belum_dikerjakan')
                            <span class="badge badge-belum"><span class="badge-dot"></span> Belum Dikerjakan</span>
                        @elseif($status->status === 'sedang_dikerjakan')
                            <span class="badge badge-sedang"><span class="badge-dot"></span> Sedang Dikerjakan</span>
                        @else
                            <span class="badge badge-selesai"><span class="badge-dot"></span> Selesai</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
