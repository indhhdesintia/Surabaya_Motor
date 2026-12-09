<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Beranda Company Profile
Route::get('/', function () {
    return view('frontend.index');
})->name('home');

// Halaman Form Login Admin (selalu tampilkan form login & bersihkan sesi lama jika ada)
Route::get('/login', function (Request $request) {
    if (Auth::check()) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return view('auth.login');
})->name('login');

// Proses Submit Login (Username & Password)
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->onlyInput('username');
})->name('login.post');

// Halaman Dashboard Kasir & Operasional (wajib login)
Route::get('/dashboard', function () {
    if (view()->exists('admin.dashboard')) {
        return view('admin.dashboard');
    }

    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Proses Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');