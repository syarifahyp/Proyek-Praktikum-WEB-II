<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\MahasiswaController;

Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');

Route::get('/nilai/{mahasiswaId}', [NilaiController::class, 'showNilaiMahasiswa'])->name('tampilnilai');

Route::resource('mahasiswa', MahasiswaController::class);

Route::get('/', function () {
    return redirect('/mahasiswa');
});