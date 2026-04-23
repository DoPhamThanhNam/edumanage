<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ScheduleController;

// Auth routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('departments', DepartmentController::class)->except('show');
        Route::get('departments-export', [DepartmentController::class, 'export'])->name('departments.export');

        Route::resource('classes', ClassController::class)->except('show');
        Route::get('classes-export', [ClassController::class, 'export'])->name('classes.export');

        Route::resource('subjects', SubjectController::class)->except('show');
        Route::get('subjects-export', [SubjectController::class, 'export'])->name('subjects.export');

        Route::resource('students', StudentController::class)->except(['show', 'index']);
        Route::get('students-export', [StudentController::class, 'export'])->name('students.export');

        Route::resource('schedules', ScheduleController::class)->except(['show', 'index']);
    });

    // Admin + Teacher: xem danh sách sinh viên
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('students', [StudentController::class, 'index'])->name('students.index');
    });

    // Admin + Teacher: quản lý điểm
    Route::middleware('role:admin,teacher')->group(function () {
        Route::resource('grades', GradeController::class)->except('show');
        Route::get('grades-export', [GradeController::class, 'export'])->name('grades.export');
    });

    // Admin + Teacher + Student: xem lịch học, xem bảng đi���m cá nhân
    Route::middleware('role:admin,teacher,student')->group(function () {
        Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::get('schedules-export', [ScheduleController::class, 'export'])->name('schedules.export');
        Route::get('transcript/{student}', [GradeController::class, 'studentTranscript'])->name('grades.transcript');
    });
});
