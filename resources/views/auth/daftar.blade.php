@extends('layouts.tamu')
@section('judul', 'Daftar - Ulun Banjar')

@section('isi')
<form class="kartu-form" method="POST" action="{{ route('daftar.simpan') }}">
    @csrf
    <div>
        <h1>Buat akun baru</h1>
        <p class="sub">Daftar untuk mulai belajar bahasa Banjar.</p>
    </div>

    <div>
        <div class="form-grup">
            <label for="name">Nama lengkap</label>
            <input class="input-besar" id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
            @error('name') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input class="input-besar" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
            @error('email') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="form-grup">
            <label for="password">Kata sandi</label>
            <input class="input-besar" id="password" name="password" type="password" placeholder="Minimal 8 karakter" required>
            @error('password') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="form-grup">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input class="input-besar" id="password_confirmation" name="password_confirmation" type="password" required>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:22px">
        <button class="tombol tombol-besar" type="submit">Daftar</button>
        <p class="bawah-form">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</form>
@endsection
