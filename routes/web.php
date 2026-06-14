<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/super-admin/dashboard', [SuperAdminController::class, 'dashboard'])->middleware(['auth', 'role:Super Admin']);
Route::post('/super-admin/users', [SuperAdminController::class, 'storeUser'])->middleware(['auth', 'role:Super Admin']);
Route::put('/super-admin/users/{id}', [SuperAdminController::class, 'updateUser'])->middleware(['auth', 'role:Super Admin']);
Route::delete('/super-admin/users/{id}', [SuperAdminController::class, 'destroyUser'])->middleware(['auth', 'role:Super Admin']);

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/teachers', [AdminController::class, 'storeTeacher'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/teachers/{id}', [AdminController::class, 'updateTeacher'])->middleware(['auth', 'role:Admin']);

Route::get('/teacher/dashboard', [TeacherController::class, 'dashboard'])->middleware(['auth', 'role:Teacher']);
Route::put('/teacher/profile', [TeacherController::class, 'updateProfile'])->middleware(['auth', 'role:Teacher']);