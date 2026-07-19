<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function profil()
    {
        $nama = "Syarifah Yusnaini Putri";
        $npm = "238160034";
        
        return view('profil', compact('nama', 'npm'));
    }

    public function pendidikan()
    {
        $kampus = "Universitas Medan Area";
        $prodi = "Teknik Informatika";
        
        return view('pendidikan', compact('kampus', 'prodi'));
    }

    public function keahlian()
    {
        $skill = ["membuat website ini pure dari awal tanpa melihat AI"];
        
        return view('keahlian', compact('skill'));
    }
}