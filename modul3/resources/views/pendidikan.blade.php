@extends('layouts.app')

@section('title', 'Pendidikan')

@section('content')
    <h1>Halaman Pendidikan</h1>
    
    <p><strong>Kampus:</strong> {{ $kampus }}</p>
    <p><strong>Program Studi:</strong> {{ $prodi }}</p>
@endsection