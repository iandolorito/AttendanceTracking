<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\Auth\AuthenticationController;

Route::get('/login', [AuthenticationController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthenticationController::class, 'login']);
Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');
Route::post('/attendance/store', [AttendanceController::class, 'store'])
        ->name('attendance.store');
Route::middleware('auth')->group(function() {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('students.attendance');
    Route::get('/summary', [MainController::class, 'summary'])->name('students.summary');
    Route::get('/gradeandsection', [SectionController::class, 'index'])->name('students.gradeandsection');
    Route::get('/', [StudentsController::class, 'index'])->name('students.studentlist');
    Route::post('/attendance/no-class', [AttendanceController::class, 'noclass'])
        ->name('attendance.noclass');
    Route::resource('/students', StudentsController::class);
    Route::resource('/sections', SectionController::class);
});




