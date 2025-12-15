@extends('layouts.app')

@section('title', 'Halaman Utama')

@section('content')
    <div class="hero-section">
        <h1>WELCOME</h1>
        <div class="image-container">
            <img src="{{ asset('image/g1.jpeg') }}" alt="Gambar Halaman Utama">
        </div>
    </div>
@endsection