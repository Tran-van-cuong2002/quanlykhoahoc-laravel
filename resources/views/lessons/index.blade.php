@extends('layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Quản lý Bài học</h2>
    <a href="{{ route('lessons.create') }}" class="btn btn-primary">+ Thêm bài học</a>
</div>

<x-alert />

<div class="card mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('lessons.index') }}" method="GET" class="d-flex align-items-center">
            <label class="me-2 fw-bold">Lọc theo khóa học:</label>
            <select name="course_id" class="form-select w-25 me-2" onchange="this.form.submit()">
                <option value="">-- Tất cả khóa học --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @if(request('course_id'))
                <a href="{{ route('lessons.index') }}" class="btn btn-outline-secondary btn-sm">Xóa lọc</a>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Thứ tự</th>
                    <th>Tên bài học</th>
                    <th>Thuộc khóa học</th>
                    <th>Học liệu</th> <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lessons as $lesson)
                <tr>
                    <td><span class="badge bg-secondary">Bài {{ $lesson->order }}</span></td>
                    <td class="fw-bold">{{ $lesson->title }}</td>
                    <td class="text-primary">{{ $lesson->course->name ?? 'N/A' }}</td>
                    
                    <td>
                        @if($lesson->type == 'video' && $lesson->video_url)
                            <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-sm btn-outline-danger">🎬 Xem Video</a>
                        @elseif($lesson->type == 'slide' && $lesson->document_path)
                            <a href="{{ asset('storage/' . $lesson->document_path) }}" target="_blank" class="btn btn-sm btn-outline-success">📄 Xem Slide</a>
                        @else
                            <span class="text-muted">Chưa cập nhật</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa bài học này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $lessons->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection