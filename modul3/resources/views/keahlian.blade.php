@extends('layouts.app')

@section('title', 'Keahlian')

@section('content')
    <h1>Halaman Keahlian</h1>
    
    <p><strong>Skill / Keahlian:</strong></p>
    <ul>
        @foreach($skill as $s)
            <li>{{ $s }}</li>
        @endforeach
    </ul>
@endsection