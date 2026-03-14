<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;

Route::post('/login', [AuthController::class, 'login']);

// Public routes for testing
Route::get('/dashboard/stats',             [DashboardController::class, 'stats']);
Route::get('/dashboard/attendance',        [DashboardController::class, 'attendance']);
Route::get('/students/monthly-enrollment', [StudentController::class, 'monthlyEnrollment']);
Route::get('/courses/distribution',        [CourseController::class, 'distribution']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',        [AuthController::class, 'logout']);
    Route::get('/me',             [AuthController::class, 'me']);
    Route::get('/students',       [StudentController::class, 'index']);
    Route::get('/students/stats', [StudentController::class, 'stats']);
    Route::get('/courses',        [CourseController::class, 'index']);
});