<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Nilai;

class NilaiController extends Controller
{
    // Menampilkan semua data nilai
    public function index()
    {
        $dataNilai = Nilai::with(['mahasiswa', 'matakuliah'])->get();
        return view('datanilai', compact('dataNilai'));
    }

    // Menampilkan nilai berdasarkan ID mahasiswa (TUGAS)
    public function showNilaiMahasiswa($mahasiswaId)
    {
        $mahasiswa = Mahasiswa::with('nilai.matakuliah')->find($mahasiswaId);
        return view('nilai_mahasiswa', compact('mahasiswa'));
    }
}