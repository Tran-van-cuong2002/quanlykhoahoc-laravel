@extends('layouts.master')

@section('content')
<div class="mb-4">
    <h2>Đăng ký Khóa học</h2>
</div>

<x-alert />

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Chọn khóa học <span class="text-danger">*</span></label>
                <select name="course_id" class="form-select">
                    <option value="">-- Chọn khóa học --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-1">Chỉ hiển thị các khóa học đang có trạng thái "Xuất bản".</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tên học viên <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nhập họ và tên...">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email học viên <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Ví dụ: hocvien@gmail.com">
                <small class="text-muted d-block mt-1">Hệ thống sẽ tự động tạo tài khoản mới nếu Email này chưa tồn tại.</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Ngày đăng ký <span class="text-danger">*</span></label>
                <input type="date" name="enrollment_date" class="form-control" value="{{ old('enrollment_date', date('Y-m-d')) }}">
            </div>

            <button type="submit" class="btn btn-success">Hoàn tất đăng ký</button>
            <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>
@endsection