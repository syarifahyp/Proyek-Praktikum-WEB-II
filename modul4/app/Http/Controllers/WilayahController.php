<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provinsi;
use App\Models\Kota;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class WilayahController extends Controller
{
    public function index()
    {
        // Ambil semua provinsi dengan relasi kota, kecamatan, kelurahan
        $provinsi = Provinsi::with('kota.kecamatan.kelurahan')->get();
        
        return view('wilayah', compact('provinsi'));
    }
}