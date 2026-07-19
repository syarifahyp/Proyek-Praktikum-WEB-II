<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\UsiaMiddleware;

// Route Login
Route::get('login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('login', [UserController::class, 'login'])->name('login');

// Route Logout
Route::get('logout', [UserController::class, 'logout'])->name('logout');

// Route dengan middleware auth
Route::middleware([AuthMiddleware::class])->group(function () {
    Route::get('home', [UserController::class, 'showHome'])->name('home');

    // Admin - hanya role admin
    Route::get('admin', [UserController::class, 'showAdmin'])
        ->middleware(RoleMiddleware::class . ':admin')
        ->name('admin');

    // Owner - hanya role owner
    Route::get('owner', [UserController::class, 'showOwner'])
        ->middleware(RoleMiddleware::class . ':owner')
        ->name('owner');

    // TUGAS: Halaman Usia 18+ - hanya usia >= 18 tahun
    Route::get('usia', [UserController::class, 'showUsia'])
        ->middleware(UsiaMiddleware::class)
        ->name('usia');
});

// Route default
Route::get('/', function () {
    return redirect('login');
});