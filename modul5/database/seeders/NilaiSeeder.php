<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\Nilai;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        // Data Mahasiswa
        $mhs1 = Mahasiswa::create([
            'nama' => 'Andi Pratama',
            'nim' => '210123456',
            'alamat' => 'Jl. Merdeka No. 1'
        ]);

        $mhs2 = Mahasiswa::create([
            'nama' => 'Budi Santoso',
            'nim' => '210123457',
            'alamat' => 'Jl. Sudirman No. 2'
        ]);

        // Data Matakuliah
        $mk1 = Matakuliah::create([
            'kode' => 'MK001',
            'nama' => 'Pemrograman Web',
            'sks' => 3
        ]);

        $mk2 = Matakuliah::create([
            'kode' => 'MK002',
            'nama' => 'Basis Data',
            'sks' => 3
        ]);

        // Data Nilai
        Nilai::create([
            'mahasiswa_id' => $mhs1->id,
            'matakuliah_id' => $mk1->id,
            'nilai' => 85
        ]);

        Nilai::create([
            'mahasiswa_id' => $mhs1->id,
            'matakuliah_id' => $mk2->id,
            'nilai' => 90
        ]);

        Nilai::create([
            'mahasiswa_id' => $mhs2->id,
            'matakuliah_id' => $mk1->id,
            'nilai' => 78
        ]);

        Nilai::create([
            'mahasiswa_id' => $mhs2->id,
            'matakuliah_id' => $mk2->id,
            'nilai' => 82
        ]);
    }
}