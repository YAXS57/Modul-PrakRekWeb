@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="page-card">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Data Mahasiswa</h1>
        <a href="{{ route('mahasiswa.create') }}" class="btn">
            + Tambah Mahasiswa
        </a>
    </div>

    <hr class="my-3">

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Fakultas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $index => $mahasiswa)
                <tr>
                    <td>{{ $mahasiswas->firstItem() + $index }}</td> {{-- Nomor urut untuk paginasi --}}
                    <td>{{ $mahasiswa->nama }}</td>
                    <td>{{ $mahasiswa->nim }}</td>
                    <td>{{ $mahasiswa->fakultas }}</td>
                    <td class="action-buttons">
                        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        
                        <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Tidak ada data mahasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Link Paginasi --}}
    <div class="mt-3">
        {{ $mahasiswas->links() }}
    </div>

</div>
@endsection