<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScanController;

Route::get('/scankode', [ScanController::class, 'scanKode']);
Route::post('/scan', [ScanController::class, 'processScan']);
Route::get('/scan-data-produk', fn() => view('scandataproduk'));
Route::post('/scan-produk', [ScanController::class, 'processScanProduk']);