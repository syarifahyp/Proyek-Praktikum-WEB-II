<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WilayahController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/wilayah', [WilayahController::class, 'index']);
