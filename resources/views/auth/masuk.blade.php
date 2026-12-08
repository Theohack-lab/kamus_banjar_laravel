@extends('layouts.tamu')
@section('judul', 'Masuk - Ulun Banjar')

@section('isi')
<form class="kartu-form" method="POST" action="{{ route('masuk') }}">
    @csrf
    <div>
        <h1>Salamat datang kembali</h1>
        <p class="sub">Masuk untuk melanjutkan belajar bahasa Banjar.</p>
    </div>

    <div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input class="input-besar" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            @error('email') <span class="galat">{{ $message }}</span> @enderror
        </div>

        <div class="form-grup">
            <div class="form-baris-label">
                <label for="password">Kata sandi</label>
                <a href="#" onclick="return false">Lupa kata sandi?</a>
            </div>
            <div class="sandi">
                <input class="input-besar" id="password" name="password" type="password" placeholder="Masukkan kata sandi" required>
                <button type="button" id="tampil">Tampilkan</button>
            </div>
            @error('password') <span class="galat">{{ $message }}</span> @enderror
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:22px">
        <button class="tombol tombol-besar" type="submit">Masuk</button>
        <p class="bawah-form">Belum punya akun? <a href="{{ route('daftar') }}">Daftar</a></p>
    </div>
</form>
@endsection

@push('skrip')
<script>
    const sandi = document.getElementById('password');
    const tombol = document.getElementById('tampil');
    tombol.addEventListener('click', () => {
        const buka = sandi.type === 'password';
        sandi.type = buka ? 'text' : 'password';
        tombol.textContent = buka ? 'Sembunyikan' : 'Tampilkan';
    });
</script>
@endpush
