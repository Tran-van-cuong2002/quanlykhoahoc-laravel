@extends('layouts.master')

@section('content')
<div class="mb-4">
    <h2>{{ isset($lesson) ? 'Cập nhật Bài học' : 'Thêm Bài học mới' }}</h2>
</div>

<x-alert />

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ isset($lesson) ? route('lessons.update', $lesson->id) : route('lessons.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($lesson))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label fw-bold">Chọn khóa học <span class="text-danger">*</span></label>
                <select name="course_id" class="form-select">
                    <option value="">-- Chọn khóa học --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" 
                            {{ old('course_id', $lesson->course_id ?? '') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tiêu đề bài học <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Thứ tự bài học (Order) <span class="text-danger">*</span></label>
                <input type="number" name="order" class="form-control" value="{{ old('order', $lesson->order ?? 0) }}">
            </div>

            <div class="mb-3 border p-3 bg-light rounded">
                <label class="form-label fw-bold">Loại bài học <span class="text-danger">*</span></label>
                <select name="type" id="lesson_type" class="form-select mb-3">
                    <option value="video" {{ old('type', $lesson->type ?? '') == 'video' ? 'selected' : '' }}>🎬 Video (Youtube/Vimeo)</option>
                    <option value="slide" {{ old('type', $lesson->type ?? '') == 'slide' ? 'selected' : '' }}>📄 Slide / Tài liệu (PDF, PPT)</option>
                </select>

                <div id="video_input_group">
                    <label class="form-label fw-bold">Đường dẫn Video (URL)</label>
                    <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $lesson->video_url ?? '') }}" placeholder="https://youtube.com/...">
                </div>

                <div id="slide_input_group" style="display: none;">
                    <label class="form-label fw-bold">Tải lên file Slide (PDF, PPT)</label>
                    <input type="file" name="document_file" class="form-control" accept=".pdf,.ppt,.pptx">
                    @if(isset($lesson) && $lesson->document_path)
                        <small class="text-success mt-2 d-block">
                            Đã có file đính kèm: <a href="{{ asset('storage/' . $lesson->document_path) }}" target="_blank" class="fw-bold">Xem file hiện tại</a>
                        </small>
                    @endif
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nội dung bài học</label>
                <textarea name="content" rows="4" class="form-control">{{ old('content', $lesson->content ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">{{ isset($lesson) ? 'Lưu thay đổi' : 'Lưu bài học' }}</button>
            <a href="{{ route('lessons.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const typeSelect = document.getElementById('lesson_type');
        const videoGroup = document.getElementById('video_input_group');
        const slideGroup = document.getElementById('slide_input_group');

        function toggleFields() {
            if (typeSelect.value === 'video') {
                videoGroup.style.display = 'block';
                slideGroup.style.display = 'none';
            } else {
                videoGroup.style.display = 'none';
                slideGroup.style.display = 'block';
            }
        }

        // Chạy hàm này ngay khi tải trang để hiển thị đúng ô input
        toggleFields();

        // Lắng nghe sự thay đổi khi người dùng chọn loại khác
        typeSelect.addEventListener('change', toggleFields);
    });
</script>
@endsection