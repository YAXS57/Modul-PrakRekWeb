<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman Welcome
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Tampilkan halaman Home
     */
    public function index()
    {
        // Data sederhana yang bisa dikirim ke view
        $data = [
            'title' => 'Selamat Datang di Portal Kami',
            'content' => 'Ini adalah halaman utama dari website sederhana yang dibuat dengan Laravel Blade.'
        ];
        return view('home', $data);
    }

    /**
     * Tampilkan halaman About
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Tampilkan halaman Contact
     */
    public function contact()
    {
        return view('contact');
    }
}