@extends('layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách Khóa học</h2>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Thêm khóa học</a>
</div>

<x-alert />

<div class="card mb-4 shadow-sm">
    <div class="card-body bg-light">
        <form action="{{ route('courses.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Tên khóa học</label>
                <input type="text" name="search_name" class="form-control" value="{{ request('search_name') }}" placeholder="Nhập tên...">
            </div>
            
            <div class="col-md-2">
                <label class="form-label fw-bold">Giá từ (VNĐ)</label>
                <input type="number" name="min_price" class="form-control" value="{{ request('min_price') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Đến giá (VNĐ)</label>
                <input type="number" name="max_price" class="form-control" value="{{ request('max_price') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">Sắp xếp theo</label>
                <select name="sort_by" class="form-select">
                    <option value="">-- Mặc định --</option>
                    <option value="price_asc" {{ request('sort_by') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                    <option value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}>Giá: Cao xuống Thấp</option>
                    <option value="students_desc" {{ request('sort_by') == 'students_desc' ? 'selected' : '' }}>Số học viên: Nhiều nhất</option>
                    <option value="created_desc" {{ request('sort_by') == 'created_desc' ? 'selected' : '' }}>Mới nhất</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">🔍 Lọc</button>
                @if(request()->anyFilled(['search_name', 'min_price', 'max_price', 'sort_by']))
                    <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-secondary w-100 mt-2">Xóa lọc</a>
                @endif
            </div>
        </form>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên khóa học</th>
                    <th>Giá</th>
                    <th>Số bài học</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td>
                        @if($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" class="rounded" width="60" alt="Ảnh">
                        @else
                            <span class="text-muted">Không có ảnh</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $course->name }}</td>
                    <td class="text-danger fw-bold">{{ number_format($course->price) }} VNĐ</td>
                    <td><span class="badge bg-info text-dark">{{ $course->lessons_count }} bài</span></td>
                    <td>
                        <span class="badge bg-{{ $course->status == 'published' ? 'success' : 'secondary' }}">
                            {{ strtoupper($course->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa vào thùng rác?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $courses->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection