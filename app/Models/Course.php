<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes; // Yêu cầu: Soft Delete

    protected $fillable = ['name', 'slug', 'description', 'price', 'image', 'status'];

    // Yêu cầu: Relationship hasMany
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Yêu cầu: Relationship belongsToMany
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    // Yêu cầu 3.5: scopePublished
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Yêu cầu 3.5: scopePriceBetween
    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }
}