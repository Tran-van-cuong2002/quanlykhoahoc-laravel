<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email'];

    // Yêu cầu: belongsToMany (Học viên có nhiều Khóa học)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}