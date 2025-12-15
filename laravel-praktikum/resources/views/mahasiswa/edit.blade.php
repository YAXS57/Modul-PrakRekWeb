@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="page-card">
    <h1>Edit Data Mahasiswa</h1>
    <p class="lead">Ubah data pada form di bawah ini.</p>

    <hr class="my-3">

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="contact-form">
        @csrf        {{-- Token CSRF --}}
        @method('PUT') {{-- Method Spoofing untuk UPDATE --}}
        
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
                   value="{{ old('nama', $mahasiswa->nama) }}" required>
        </div>
        
        <div class="form-group">
            <label for="nim">NIM (Nomor Induk Mahasiswa)</label>
            <input type="text" id="nim" name="nim" class="form-control" 
                   value="{{ old('nim', $mahasiswa->nim) }}" required>
        </div>
        
        <div class="form-group">
            <label for="fakultas">Fakultas</label>
            <input type="text" id="fakultas" name="fakultas" class="form-control" 
                   value="{{ old('fakultas', $mahasiswa->fakultas) }}" required>
        </div>
        
        <div class="mt-3">
            <button type="submit" class="btn">Update Data</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection