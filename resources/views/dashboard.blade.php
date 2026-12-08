@extends('layouts.app')
@section('judul', 'Dashboard - Ulun Banjar')

@php
    $ikon = [
        'kamus' => '<path d="M4 5a2 2 0 0 1 2-2h12v16H6a2 2 0 0 0-2 2V5z"/><path d="M8 7h6"/>',
        'terjemah' => '<path d="M4 8h14l-3-3"/><path d="M20 16H6l3 3"/>',
        'kuis' => '<path d="M4 20l1-5L16 4l4 4L9 19l-5 1z"/>',
        'belajar' => '<rect x="4" y="7" width="13" height="13" rx="2"/><path d="M8 4h12v13"/>',
    ];
    $menu = [
        ['kamus', 'Kamus', 'Cari arti kata Banjar'],
        ['terjemah', 'Terjemah', 'Indonesia ↔ Banjar'],
        ['kuis', 'Kuis', 'Uji kemampuanmu'],
        ['belajar', 'Belajar', 'Kartu belajar per topik'],
    ];
@endphp

@section('isi')
<div class="kartu">
    {{-- Sambutan --}}
    <div class="baris-judul">
        <div>
            <h1 class="judul">Salamat datang, {{ $user->namaDepan() }}!</h1>
            <p class="sub">Lanjutkan belajar bahasa Banjar hari ini.</p>
        </div>
        <a class="tombol" href="{{ route('belajar') }}">Lanjut belajar</a>
    </div>

    {{-- Progres --}}
    <div class="panel panel-biru" style="display:flex;flex-direction:column;gap:10px">
        <div style="display:flex;justify-content:space-between;font-size:14px;font-weight:600">
            <span>Progres belajar</span><span style="color:var(--biru)">{{ $progres }}%</span>
        </div>
        <div class="trek"><span style="width: {{ $progres }}%"></span></div>
        <span class="kecil">{{ $dipelajari }} dari {{ $totalKata }} kata sudah dipelajari</span>
    </div>

    {{-- Statistik --}}
    <div class="statistik">
        @foreach ($statistik as $s)
            <div class="panel">
                <div class="kecil" style="font-size:13px">{{ $s['label'] }}</div>
                <div class="nilai">{{ $s['nilai'] }}</div>
                <div class="kecil">{{ $s['ket'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Menu cepat & kata hari ini --}}
    <div class="dua-kolom">
        <div>
            <h2 class="bagian">Menu cepat</h2>
            <div class="ubin-grid">
                @foreach ($menu as [$rute, $judul, $deskripsi])
                    <a class="ubin" href="{{ route($rute) }}">
                        <span class="ikon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2e6da4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $ikon[$rute] !!}</svg>
                        </span>
                        <span><b>{{ $judul }}</b><span class="kecil">{{ $deskripsi }}</span></span>
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <h2 class="bagian">Kata hari ini</h2>
            @if ($kataHariIni)
                <div class="panel panel-biru" style="display:flex;flex-direction:column;gap:6px;padding:20px">
                    <span class="kecil">Bahasa Banjar</span>
                    <span class="kata-besar">{{ $kataHariIni->banjar_kuala }}</span>
                    <span style="font-size:15px">{{ ucfirst($kataHariIni->indonesia) }}</span>
                    @if ($kataHariIni->contoh_banjar)
                        <hr class="pemisah" style="background:var(--garis-biru);margin:8px 0">
                        <span class="kecil" style="font-size:13px">Contoh: {{ $kataHariIni->contoh_banjar }}</span>
                    @endif
                    <div style="margin-top:8px">
                        <button type="button" class="tombol-kecil" onclick="dengarkan(@js($kataHariIni->banjar_kuala))">Dengarkan</button>
                    </div>
                </div>
            @else
                <div class="panel kecil">Belum ada kata. Jalankan <code>php artisan db:seed</code>.</div>
            @endif
        </div>
    </div>

    {{-- Aktivitas terakhir --}}
    <div>
        <h2 class="bagian">Aktivitas terakhir</h2>
        <div class="daftar">
            @forelse ($aktivitas as $a)
                <div class="aktivitas">
                    <div><b>{{ $a->judul }}</b><span class="kecil">{{ $a->info }}</span></div>
                    <span class="kecil">{{ $a->waktuLabel() }}</span>
                </div>
            @empty
                <div class="panel kecil">Belum ada aktivitas. Coba terjemahkan kalimat atau kerjakan kuis.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('skrip')
<script>
    function dengarkan(teks) {
        if (!('speechSynthesis' in window)) return alert('Peramban tidak mendukung suara.');
        const u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        speechSynthesis.cancel();
        speechSynthesis.speak(u);
    }
</script>
@endpush
