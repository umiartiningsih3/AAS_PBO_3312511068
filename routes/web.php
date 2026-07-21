<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\RekapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ---------- AUTH (Admin & Karyawan login) ----------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- KHUSUS ADMIN HR ----------
Route::middleware('auth.admin')->group(function () {
    Route::resource('divisi', DivisiController::class);
    Route::resource('karyawan', KaryawanController::class);
    Route::resource('kehadiran', KehadiranController::class);
    Route::post('kehadiran/{kehadiran}/checkout', [KehadiranController::class, 'checkOut'])->name('kehadiran.checkout');
    Route::resource('rekap', RekapController::class);
});

// ---------- KHUSUS KARYAWAN ----------
Route::middleware('auth.karyawan')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/checkin', [DashboardController::class, 'checkIn'])->name('dashboard.checkin');
    Route::post('/dashboard/checkout', [DashboardController::class, 'checkOut'])->name('dashboard.checkout');
});
