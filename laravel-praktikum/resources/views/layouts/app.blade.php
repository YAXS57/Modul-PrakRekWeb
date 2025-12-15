<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REKAYASA WEB - @yield('title', 'Default Page')</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> 
    
    </head>
<body>
    <header>
        <nav class="navbar">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('mahasiswa.index') }}" class="nav-link">Mahasiswa</a>
        </nav>
    </header>

    <main class="container">
        @yield('content') 
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} HAFIZH AKMAL IRSYAD</p>
    </footer>

    <script>
        console.log("Halaman berhasil dimuat.");
    </script>
    
</body>
</html>