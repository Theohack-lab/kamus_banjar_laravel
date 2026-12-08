@extends('layouts.app')
@section('judul', 'Profil - Ulun Banjar')

@section('isi')
<div class="kartu kartu-profil">
    <div>
        <h1 class="judul" style="font-size:34px">Profil saya</h1>
        <p class="sub" style="font-size:16px">Informasi akun yang kamu gunakan di Ulun Banjar.</p>
    </div>

    @if (session('status'))
        <div class="pesan-sukses">{{ session('status') }}</div>
    @endif

    <div class="identitas">
        <div class="ikon-akun">{{ $user->inisial() }}</div>
        <div class="nama">{{ $user->name }}</div>
    </div>

    <hr class="pemisah">

    <div class="info">
        <div><div class="label">Nama lengkap</div><div class="nilai">{{ $user->name }}</div></div>
        <div><div class="label">Email</div><div class="nilai">{{ $user->email }}</div></div>
        <div><div class="label">Nomor telepon</div><div class="nilai">{{ $user->phone ?: '–' }}</div></div>
    </div>

    <div class="aksi-profil">
        <a class="tombol" href="{{ route('profil.edit') }}">Edit profil</a>
        <form method="POST" action="{{ route('keluar') }}">
            @csrf
            <button type="submit" class="tombol-keluar">Keluar</button>
        </form>
    </div>
</div>
@endsection
