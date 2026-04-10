<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    // Khai báo các cột được phép thêm dữ liệu
    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_date', // Đã thêm cột ngày đăng ký
    ];

    // Ép kiểu dữ liệu để Laravel hiểu đây là ngày tháng
    protected $casts = [
        'enrollment_date' => 'date',
    ];

    // Quan hệ với bảng Students
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Quan hệ với bảng Courses
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}