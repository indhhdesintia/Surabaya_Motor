<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterData\BranchController;
use App\Http\Controllers\MasterData\CategoryController;
use App\Http\Controllers\MasterData\SparepartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::prefix('master-data')
        ->name('master.')
        ->middleware(['role:admin,kepala_teknik,kasir'])
        ->group(function () {
            Route::resource('branches', BranchController::class)
                ->except(['show'])
                ->middleware('permission:master.branches.manage');

            Route::resource('categories', CategoryController::class)
                ->except(['show'])
                ->middleware('permission:master.categories.manage');

            Route::resource('spareparts', SparepartController::class)
                ->except(['show'])
                ->middleware('permission:master.spareparts.manage');

            Route::post('spareparts/{sparepart}/stock', [SparepartController::class, 'adjustStock'])
                ->name('spareparts.stock')
                ->middleware('permission:master.spareparts.stock');
        });
});