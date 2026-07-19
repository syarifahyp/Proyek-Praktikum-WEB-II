<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Provinsi;
use App\Models\Kota;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Provinsi
        $provinsi = Provinsi::create(['nama' => 'DKI Jakarta']);
        
        // Buat Kota
        $kota = Kota::create([
            'nama' => 'Jakarta Selatan',
            'provinsi_id' => $provinsi->id
        ]);
        
        // Buat Kecamatan
        $kecamatan = Kecamatan::create([
            'nama' => 'Kebayoran Baru',
            'kota_id' => $kota->id
        ]);
        
        // Buat Kelurahan
        Kelurahan::create([
            'nama' => 'Gandaria Utara',
            'kecamatan_id' => $kecamatan->id
        ]);
        
        Kelurahan::create([
            'nama' => 'Cipete Utara',
            'kecamatan_id' => $kecamatan->id
        ]);
    }
}