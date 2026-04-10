<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
    'course_id', 'title', 'content', 'video_url', 'order',
    'type', 'document_path' // <-- Thêm 2 trường này
];

    // Yêu cầu: belongsTo (Bài học thuộc về 1 Khóa học)
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}