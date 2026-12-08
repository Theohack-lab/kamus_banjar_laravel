<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Ulun Banjar')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/ulun.css') }}">
</head>
<body>
    <header class="header">
        <a class="logo" href="{{ route('dashboard') }}">
            <span class="lambang">UB</span><span class="nama">Ulun Banjar</span>
        </a>
        <nav class="menu">
            <a href="{{ route('kamus') }}" class="{{ request()->routeIs('kamus') ? 'aktif' : '' }}">Kamus</a>
            <a href="{{ route('terjemah') }}" class="{{ request()->routeIs('terjemah') ? 'aktif' : '' }}">Terjemah</a>
            <a href="{{ route('kuis') }}" class="{{ request()->routeIs('kuis') ? 'aktif' : '' }}">Kuis</a>
            <a href="{{ route('belajar') }}" class="{{ request()->routeIs('belajar*') ? 'aktif' : '' }}">Belajar</a>
        </nav>
        <a class="avatar" href="{{ route('profil') }}" title="Profil">{{ auth()->user()->inisial() }}</a>
    </header>

    <main class="isi">
        @yield('isi')
    </main>

    @stack('skrip')
</body>
</html>
