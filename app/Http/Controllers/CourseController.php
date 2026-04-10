<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Danh sách khóa học (Yêu cầu: Phân trang + Đếm bài học)
    public function index(\Illuminate\Http\Request $request)
    {
        // 3.4. Tối ưu truy vấn: Dùng withCount để đếm thay vì load toàn bộ data
        $query = Course::withCount(['lessons', 'students']);

        // 3.1. Tìm kiếm nâng cao
        if ($request->filled('search_name')) {
            $query->where('name', 'like', '%' . $request->search_name . '%');
        }
        if ($request->filled('search_status')) {
            $query->where('status', $request->search_status);
        }

        // Dùng scopePriceBetween (Yêu cầu 3.5)
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->priceBetween($request->min_price, $request->max_price);
        }

        // 3.2. Lọc & sắp xếp
        if ($request->filled('sort_by')) {
            switch ($request->sort_by) {
                case 'price_asc': $query->orderBy('price', 'asc'); break;
                case 'price_desc': $query->orderBy('price', 'desc'); break;
                case 'students_desc': $query->orderByDesc('students_count'); break; // Lọc theo số học viên
                case 'created_desc': $query->latest(); break; // Ngày tạo
            }
        } else {
            $query->latest();
        }

        $courses = $query->paginate(5)->withQueryString(); // Giữ params khi chuyển trang
        return view('courses.index', compact('courses'));
    }

    // Form thêm mới
    public function create()
    {
        return view('courses.create');
    }

    // Lưu dữ liệu thêm mới
    public function store(CourseRequest $request)
    {
        $data = $request->validated(); // Lấy dữ liệu đã qua kiểm duyệt an toàn
        $data['slug'] = Str::slug($data['name']); // Tự động sinh Slug từ Tên khóa học

        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);
        return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công!');
    }

    // Form sửa khóa học
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Lưu dữ liệu cập nhật
    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        // Xử lý upload ảnh mới và xóa ảnh cũ
        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);
        return redirect()->route('courses.index')->with('success', 'Cập nhật khóa học thành công!');
    }

    // Xóa khóa học (Do trong Model đã khai báo SoftDeletes nên lệnh delete() sẽ tự động là Xóa Mềm)
    public function destroy(Course $course)
    {
        $course->delete(); 
        return redirect()->route('courses.index')->with('success', 'Đã chuyển khóa học vào thùng rác!');
    }
}