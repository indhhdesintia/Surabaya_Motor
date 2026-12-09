<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// 1. Halaman Web Profil Publik
Route::get('/', function () {
    return view('frontend.index');
})->name('home');

// Fitur Autentikasi Login - Surabaya Motor

// 2. Halaman Login Admin (Menampilkan Form)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// 3. Proses Login (DIUBAH dari 'authenticate' menjadi 'login' sesuai AuthController Anda)
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// 4. Halaman Dashboard Sistem Operasional & Kasir Admin
// Tambahkan middleware 'auth' jika ingin halamannya diproteksi
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard'); // Sesuaikan path view dashboard Anda
})->name('dashboard')->middleware('auth');

// 5. Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');