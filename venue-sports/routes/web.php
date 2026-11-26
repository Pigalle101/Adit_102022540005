<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Halaman login & register (bebas diakses)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// GERBANG 1 (Middleware): harus sudah login
Route::middleware('logged')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Semua role yang sudah login: lihat profil sendiri
    Route::get('/', [MemberController::class, 'profile'])->name('profile');

    // GERBANG 2 (Authorization): admin & staff
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/admin/dashboard', [MemberController::class, 'index'])->name('admin.dashboard');
        Route::post('/admin/members', [MemberController::class, 'store'])->name('members.store');
    });

    // GERBANG 2 (Authorization): admin saja
    Route::middleware('role:admin')->group(function () {
        Route::delete('/admin/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');
    });
});