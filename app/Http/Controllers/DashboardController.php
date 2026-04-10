<?php

namespace App\Http\Controllers;

use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        // Lấy danh sách khóa học, đếm số học viên và tính toán doanh thu
        // Sử dụng withCount('students') để tối ưu
        $coursesStats = Course::withCount('students')->get()->map(function ($course) {
            // Doanh thu = Giá khóa học * Số lượng học viên đăng ký
            $course->revenue = $course->price * $course->students_count;
            return $course;
        });

        // Tính tổng doanh thu toàn hệ thống
        $totalRevenue = $coursesStats->sum('revenue');

        return view('dashboard', compact('coursesStats', 'totalRevenue'));
    }
}