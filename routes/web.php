<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\superadmin\AuthController as SuperAdminAuthController;

// ---------------- Superadmin Routes ----------------
Route::get('/superadmin/login', [SuperAdminAuthController::class, 'showLogin'])->name('superadmin.login');
Route::post('/superadmin/login', [SuperAdminAuthController::class, 'login'])->name('superadmin.login.submit');
Route::get('/superadmin/logout', [SuperAdminAuthController::class, 'logout'])->name('superadmin.logout');

// ---------------- Google Auth Routes ----------------
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// ---------------- Role Selection ----------------
Route::middleware(['auth'])->group(function () {
    Route::get('/select-role', [AuthController::class, 'showRoleSelect'])->name('select.role');
    Route::post('/select-role', [AuthController::class, 'setRole'])->name('update.role');
});

// ---------------- Register & Login ----------------
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// ---------------- Dashboards ----------------
Route::middleware(['auth'])->group(function () {
    Route::get('/student/dashboard', fn() => view('students.pages.dashboard'))->name('student.dashboard');
    Route::get('/teacher/dashboard', fn() => view('teacher.pages.dashboard'))->name('teacher.dashboard');
    Route::get('/admin/dashboard', fn() => view('admin.pages.dashboard'))->name('admin.dashboard');
});
