@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <h1>Halaman Profil</h1>
    
    <p><strong>Nama:</strong> {{ $nama }}</p>
    <p><strong>NPM:</strong> {{ $npm }}</p>
@endsection