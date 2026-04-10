<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    // Bắt buộc đổi thành true để cho phép form hoạt động
    public function authorize(): bool
    {
        return true;
    }

    // Các rule kiểm tra dữ liệu theo yêu cầu đề bài
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:1', // Yêu cầu giá > 0
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Upload ảnh
            'status' => 'required|in:draft,published',
        ];
    }

    // Tùy chỉnh câu thông báo lỗi sang tiếng Việt
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên khóa học.',
            'price.required' => 'Vui lòng nhập giá khóa học.',
            'price.min' => 'Giá khóa học phải lớn hơn 0.',
            'image.image' => 'File tải lên phải là hình ảnh.',
        ];
    }
}