@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <div class="content-section">
        <h2>Tentang Saya</h2>
        <div class="img">
            <img src="{{ asset('image/me.jpg') }}" alt="Saya">
        </div>
        <div class="abt">
            <p>Nama : Hafizh Akmal Irsyad</p>
            <p>Tempat, Tgl Lahir : Pati, 08 Juni 2005</p>
            <p>Univeritas : Universitas Semarang</p>
            <p>Prodi : Teknik Informatika</p>
            <p>NIM : G.211.23.0042</p>
            <p>
                Alamat : Ds. Margorejo RT 001/RW 007 Kec. Margorejo Kab. Margorejo
            </p>
          </div>
          
    </div>
@endsection