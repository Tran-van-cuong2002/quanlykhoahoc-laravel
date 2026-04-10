@extends('layouts.master')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h2>📊 Thống kê Nâng cao (ADVANCED)</h2>
    <div class="bg-success text-white px-4 py-2 rounded shadow-sm">
        <h5 class="mb-0">Tổng Doanh Thu: <strong>{{ number_format($totalRevenue) }} VNĐ</strong></h5>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">
        Thống kê Doanh thu & Học viên theo từng Khóa học
    </div>
    <div class="card-body">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tên khóa học</th>
                    <th>Đơn giá</th>
                    <th>Tổng số học viên</th>
                    <th>Tổng doanh thu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($coursesStats as $stat)
                <tr>
                    <td class="fw-bold text-primary">{{ $stat->name }}</td>
                    <td>{{ number_format($stat->price) }} VNĐ</td>
                    <td><span class="badge bg-info text-dark">{{ $stat->students_count }} học viên</span></td>
                    <td class="text-danger fw-bold">{{ number_format($stat->revenue) }} VNĐ</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection