<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController; // <-- Tambahkan ini

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute dari langkah sebelumnya
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Rute Resource untuk Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class); // <-- Tambahkan ini
// // Opsional: Redirect rute root lama ke home
// Route::redirect('/', '/home');