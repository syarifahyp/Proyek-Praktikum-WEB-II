@extends('layouts.app')

@section('title', 'Nilai Mahasiswa')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Data Nilai Mahasiswa</h3>
        </div>
        <div class="card-body">
            @if($mahasiswa)
                <!-- Info Mahasiswa -->
                <div class="alert alert-info">
                    <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
                    <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
                    <p><strong>Alamat:</strong> {{ $mahasiswa->alamat ?? '-' }}</p>
                </div>

                <!-- Tabel Nilai -->
                @if($mahasiswa->nilai->count() > 0)
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th>Matakuliah</th>
                                <th>SKS</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mahasiswa->nilai as $index => $nilai)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $nilai->matakuliah->kode }}</td>
                                <td>{{ $nilai->matakuliah->nama }}</td>
                                <td>{{ $nilai->matakuliah->sks }}</td>
                                <td>
                                    @php
                                        $nilaiAngka = $nilai->nilai;
                                        if ($nilaiAngka >= 80) {
                                            $grade = 'A';
                                        } elseif ($nilaiAngka >= 70) {
                                            $grade = 'B';
                                        } elseif ($nilaiAngka >= 60) {
                                            $grade = 'C';
                                        } else {
                                            $grade = 'D';
                                        }
                                    @endphp
                                    {{ $nilaiAngka }} ({{ $grade }})
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Total SKS dan Rata-rata -->
                    @php
                        $totalSKS = $mahasiswa->nilai->sum(function($n) {
                            return $n->matakuliah->sks;
                        });
                        $totalNilai = $mahasiswa->nilai->sum(function($n) {
                            return $n->nilai * $n->matakuliah->sks;
                        });
                        $rataRata = $totalSKS > 0 ? round($totalNilai / $totalSKS, 2) : 0;
                    @endphp
                    <div class="alert alert-secondary">
                        <p><strong>Total SKS:</strong> {{ $totalSKS }}</p>
                        <p><strong>Rata-rata Nilai:</strong> {{ $rataRata }}</p>
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        Belum ada data nilai untuk mahasiswa ini.
                    </div>
                @endif

                <!-- Tombol Kembali -->
                <div class="mt-3">
                    <a href="{{ route('nilai.index') }}" class="btn btn-primary">← Kembali ke Daftar Nilai</a>
                    <a href="/mahasiswa" class="btn btn-secondary">← Kembali ke Mahasiswa</a>
                </div>

            @else
                <div class="alert alert-danger text-center">
                    <h4>Data mahasiswa tidak ditemukan</h4>
                    <a href="{{ route('nilai.index') }}" class="btn btn-primary mt-2">Kembali ke Daftar Nilai</a>
                </div>
            @endif
        </div>
    </div>
@endsection