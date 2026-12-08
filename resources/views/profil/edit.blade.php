@extends('layouts.app')
@section('judul', 'Edit Profil - Ulun Banjar')

@section('isi')
<form class="kartu kartu-profil" method="POST" action="{{ route('profil.update') }}">
    @csrf
    @method('PUT')

    <div>
        <h1 class="judul" style="font-size:34px">Edit profil</h1>
        <p class="sub" style="font-size:16px">Perbarui nama dan nomor telepon kamu.</p>
    </div>

    <div>
        <div class="form-grup">
            <label for="name">Nama lengkap</label>
            <input class="input-besar" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
            @error('name') <span class="galat">{{ $message }}</span> @enderror
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input class="input-besar" id="email" type="email" value="{{ $user->email }}" disabled>
        </div>
        <div class="form-grup">
            <label for="phone">Nomor telepon</label>
            <input class="input-besar" id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}">
            @error('phone') <span class="galat">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="aksi-profil">
        <button class="tombol" type="submit">Simpan</button>
        <a class="tombol-keluar" style="text-align:center;text-decoration:none;color:var(--muted)" href="{{ route('profil') }}">Batal</a>
    </div>
</form>
@endsection
