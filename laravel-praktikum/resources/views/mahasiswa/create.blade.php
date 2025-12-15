@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="page-card">
    <h1>Tambah Data Mahasiswa</h1>
    <p class="lead">Isi form di bawah ini untuk menambah data mahasiswa baru.</p>

    <hr class="my-3">

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="contact-form">
        @csrf {{-- Token CSRF --}}
        
        {{-- Menampilkan Error Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" 
                   placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required>
        </div>
        
        <div class="form-group">
            <label for="nim">NIM (Nomor Induk Mahasiswa)</label>
            <input type="text" id="nim" name="nim" class="form-control" 
                   placeholder="Masukkan NIM" value="{{ old('nim') }}" required>
        </div>
        
        <div class="form-group">
            <label for="fakultas">Fakultas</label>
            <input type="text" id="fakultas" name="fakultas" class="form-control" 
                   placeholder="Masukkan nama fakultas" value="{{ old('fakultas') }}" required>
        </div>
        
        <div class="mt-3">
            <button type="submit" class="btn">Simpan Data</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection