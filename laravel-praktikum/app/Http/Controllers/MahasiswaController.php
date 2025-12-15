<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa; // <-- Pastikan Model di-import
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar semua mahasiswa. (READ)
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->paginate(10); // Ambil semua data, urutkan terbaru
        return view('mahasiswa.index', compact('mahasiswas')); // Kirim data ke view
    }

    /**
     * Menampilkan form untuk membuat mahasiswa baru. (CREATE)
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Menyimpan data mahasiswa baru ke database. (CREATE)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas',
            'fakultas' => 'required|string|max:100',
        ]);

        // Buat data baru
        Mahasiswa::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data mahasiswa. (UPDATE)
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Mengupdate data mahasiswa di database. (UPDATE)
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'fakultas' => 'required|string|max:100',
        ]);

        // Update data
        $mahasiswa->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Menghapus data mahasiswa dari database. (DELETE)
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // Hapus data
        $mahasiswa->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    /**
     * (Opsional) Menampilkan detail satu mahasiswa.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        // Anda bisa membuat view 'mahasiswa.show' jika diperlukan
        return view('mahasiswa.show', compact('mahasiswa'));
    }
}