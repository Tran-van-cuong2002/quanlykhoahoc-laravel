<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Danh sách học viên đăng ký
    public function index(Request $request)
    {
        // Tối ưu N+1 query với with()
        $query = Enrollment::with(['course', 'student'])->latest();

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $enrollments = $query->paginate(10);
        $courses = Course::all();
        
        // Đếm tổng số học viên theo kết quả lọc
        $totalStudents = $enrollments->total();

        return view('enrollments.index', compact('enrollments', 'courses', 'totalStudents'));
    }

    // Form đăng ký học
    public function create()
    {
        // Chỉ lấy các khóa học đang được "Xuất bản"
        $courses = Course::published()->get(); 
        return view('enrollments.create', compact('courses'));
    }

    // Xử lý lưu đăng ký
    public function store(Request $request)
    {
        // 1. Validate dữ liệu đầu vào (Đã thêm ngày đăng ký)
        $request->validate([
            'course_id'       => 'required|exists:courses,id',
            'name'            => 'required|string|max:255',
            'email'           => 'required|email',
            'enrollment_date' => 'required|date' 
        ]);

        // 2. Tìm học viên theo Email, nếu chưa có thì tự động tạo mới
        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name'  => $request->name]
        );

        // 3. Kiểm tra xem học viên này đã đăng ký khóa học này chưa
        $isEnrolled = Enrollment::where('course_id', $request->course_id)
                                ->where('student_id', $student->id)
                                ->exists();

        if ($isEnrolled) {
            return back()->withErrors(['email' => 'Học viên này đã đăng ký khóa học này rồi!'])->withInput();
        }

        // 4. Tạo bản ghi Enrollment mới với đầy đủ thông tin
        Enrollment::create([
            'student_id'      => $student->id,
            'course_id'       => $request->course_id,
            'enrollment_date' => $request->enrollment_date,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Đăng ký khóa học thành công!');
    }

    // Chức năng xóa đăng ký (Hủy khóa học)
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollments.index')->with('success', 'Đã hủy đăng ký!');
    }
}