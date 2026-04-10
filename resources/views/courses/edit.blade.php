@extends('layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Cập nhật Khóa học</h2>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<x-alert />

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="mb-3">
                <label class="form-label fw-bold">Tên khóa học <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $course->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Giá (VNĐ) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $course->price) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Mô tả chi tiết</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Ảnh đại diện</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if($course->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $course->image) }}" width="150" class="rounded img-thumbnail">
                        <p class="text-muted mt-1 small">Ảnh hiện tại</p>
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Bản nháp (Draft)</option>
                    <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Xuất bản (Published)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">Lưu thay đổi</button>
        </form>
    </div>
</div>
@endsection