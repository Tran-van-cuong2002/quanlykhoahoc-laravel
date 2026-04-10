<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Thêm dòng này để xử lý xóa file cũ (tùy chọn)

class LessonController extends Controller
{
    // Yêu cầu: Hiển thị danh sách bài học theo từng khóa học, sắp xếp theo order
    public function index(Request $request)
    {
        // Dùng Eager Loading (with) để tối ưu truy vấn (Tránh N+1 Query)
        $query = Lesson::with('course')->orderBy('order', 'asc');
        
        // Nếu có chọn lọc theo khóa học
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $lessons = $query->paginate(10);
        $courses = Course::all(); // Lấy danh sách khóa học để làm bộ lọc

        return view('lessons.index', compact('lessons', 'courses'));
    }

    public function create()
    {
        $courses = Course::all(); // Lấy tất cả khóa học để hiển thị vào thẻ <select>
        return view('lessons.create', compact('courses'));
    }

    public function store(Request $request)
    {
        // Validation có điều kiện: chọn type nào thì bắt buộc nhập trường đó
        $validated = $request->validate([
            'course_id'     => 'required|exists:courses,id',
            'title'         => 'required|string|max:255',
            'content'       => 'nullable|string',
            'order'         => 'required|integer|min:0',
            'type'          => 'required|in:video,slide',
            'video_url'     => 'nullable|url|required_if:type,video',
            'document_file' => 'nullable|file|mimes:pdf,ppt,pptx|max:10240|required_if:type,slide', // Max 10MB
        ]);

        // Xử lý upload file slide nếu có
        if ($request->hasFile('document_file')) {
            $validated['document_path'] = $request->file('document_file')->store('lessons/documents', 'public');
        }

        Lesson::create($validated);
        return redirect()->route('lessons.index')->with('success', 'Thêm bài học thành công!');
    }

    public function edit(Lesson $lesson)
    {
        $courses = Course::all();
        return view('lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        // Copy y chang validation của hàm store sang
        $validated = $request->validate([
            'course_id'     => 'required|exists:courses,id',
            'title'         => 'required|string|max:255',
            'content'       => 'nullable|string',
            'order'         => 'required|integer|min:0',
            'type'          => 'required|in:video,slide',
            'video_url'     => 'nullable|url|required_if:type,video',
            'document_file' => 'nullable|file|mimes:pdf,ppt,pptx|max:10240', // Bỏ required_if ở update để người dùng ko bắt buộc chọn lại file
        ]);

        // Xử lý upload file slide nếu có thay đổi file mới
        if ($request->hasFile('document_file')) {
            // (Tùy chọn) Xóa file cũ đi cho nhẹ máy chủ
            if ($lesson->document_path) {
                Storage::disk('public')->delete($lesson->document_path);
            }
            $validated['document_path'] = $request->file('document_file')->store('lessons/documents', 'public');
        }

        // Nếu chuyển từ slide sang video, thì xóa bỏ đường dẫn file cũ trong DB
        if ($request->type == 'video') {
            $validated['document_path'] = null;
        } 
        // Ngược lại nếu từ video sang slide, thì xóa video url
        elseif ($request->type == 'slide') {
            $validated['video_url'] = null;
        }

        $lesson->update($validated);
        return redirect()->route('lessons.index')->with('success', 'Cập nhật bài học thành công!');
    }

    public function destroy(Lesson $lesson)
    {
        // Nên xóa luôn file đính kèm trước khi xóa dữ liệu trong DB
        if ($lesson->document_path) {
            Storage::disk('public')->delete($lesson->document_path);
        }

        $lesson->delete();
        return redirect()->route('lessons.index')->with('success', 'Đã xóa bài học!');
    }
}