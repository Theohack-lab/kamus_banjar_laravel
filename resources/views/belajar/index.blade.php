@extends('layouts.app')
@section('judul', 'Belajar - Ulun Banjar')

@section('isi')
<div class="kartu">
    <div>
        <h1 class="judul">Belajar per topik</h1>
        <p class="sub">Pilih topik, lalu pelajari kosakata lewat kartu belajar.</p>
    </div>

    <div class="topik-grid">
        @foreach ($topik as $t)
            @php
                $sudah = $hafal[$t->kategori] ?? 0;
                $persen = $t->total > 0 ? round($sudah / $t->total * 100) : 0;
            @endphp
            <a class="topik" href="{{ route('belajar.kartu', $t->kategori) }}">
                <b>{{ $t->kategori }}</b>
                <div class="trek"><span style="width: {{ $persen }}%"></span></div>
                <span class="kecil">{{ $sudah }} / {{ $t->total }} kata dihafal</span>
            </a>
        @endforeach
    </div>
</div>
@endsection
