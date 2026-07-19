<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GreetingsController;

Route::get('/', function () {
    return 'Selamat datang di aplikasi Laravel!';
});

Route::get('/greet/{name}/{npm}', function ($name, $npm) {
    return 'Halo, ' . $name . ' ' . $npm . '!';
});

Route::get('/welcome', [GreetingsController::class, 'welcome']);
Route::get('/hello/{name}/{npm}', [GreetingsController::class, 'greet']);