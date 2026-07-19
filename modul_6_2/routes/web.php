<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;

// Route untuk menampilkan halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Route untuk proses login
Route::post('/login', [AuthController::class, 'cekLogin'])->name('cek-login');

// Route yang dilindungi middleware auth (harus login dulu)
Route::middleware('auth')->group(function () {
    // Route Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route Logout
    Route::get('/logout', function () {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Anda logged out.');
    })->name('logout');
});

// Route default redirect ke login
Route::get('/', function () {
    return redirect('/login');
});