@extends('layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Danh sách Học viên Đăng ký</h2>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Đăng ký học</a>
</div>

<x-alert />

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-body bg-light">
                <form action="{{ route('enrollments.index') }}" method="GET" class="d-flex align-items-center">
                    <label class="me-2 fw-bold">Lọc theo khóa học:</label>
                    <select name="course_id" class="form-select w-50 me-2" onchange="this.form.submit()">
                        <option value="">-- Tất cả khóa học --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @if(request('course_id'))
                        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary btn-sm">Xóa lọc</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 bg-info text-white">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <h5 class="card-title">Tổng số lượt đăng ký</h5>
                <h2 class="fw-bold">{{ $totalStudents }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Học viên</th>
                    <th>Email</th>
                    <th>Khóa học đăng ký</th>
                    <th>Ngày đăng ký</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                <tr>
                    <td class="fw-bold">{{ $enrollment->student->name ?? 'N/A' }}</td>
                    <td>{{ $enrollment->student->email ?? 'N/A' }}</td>
                    <td class="text-primary fw-bold">{{ $enrollment->course->name ?? 'N/A' }}</td>
                    
                    <td>{{ $enrollment->created_at?->format('d/m/Y H:i') ?? 'Chưa rõ' }}</td>
                    
                    <td>
                        <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hủy đăng ký của học viên này?')">Hủy</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $enrollments->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection