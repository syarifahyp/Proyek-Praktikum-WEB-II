@extends('layouts.app')

@section('title', 'Data Nilai Mahasiswa')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Data Nilai Mahasiswa</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Matakuliah</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dataNilai as $index => $nilai)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $nilai->mahasiswa->nim }}</td>
                        <td>{{ $nilai->mahasiswa->nama }}</td>
                        <td>{{ $nilai->matakuliah->nama }}</td>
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
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data nilai</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection