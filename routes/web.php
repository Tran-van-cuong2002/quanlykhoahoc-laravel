<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Tạo toàn bộ route CRUD cho Course
Route::resource('courses', CourseController::class);
// Route cho Lesson
Route::resource('lessons', LessonController::class);
Route::resource('enrollments', EnrollmentController::class);
