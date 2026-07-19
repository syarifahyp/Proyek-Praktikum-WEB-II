<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileUploadController;

Route::get('/upload', [FileUploadController::class, 'showUploadForm'])->name('upload.form');
Route::post('/upload', [FileUploadController::class, 'storeFile'])->name('upload.store');
Route::get('/files', [FileUploadController::class, 'listFiles'])->name('files.list');
Route::delete('/files/{id}', [FileUploadController::class, 'deleteFile'])->name('files.delete');