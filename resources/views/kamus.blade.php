@extends('layouts.app')
@section('judul', 'Kamus - Ulun Banjar')

@section('isi')
<div class="kartu">
    <div>
        <h1 class="judul">Kamus Indonesia – Banjar</h1>
        <p class="sub">Cari kata dalam bahasa Indonesia atau bahasa Banjar.</p>
    </div>

    <form class="cari" method="GET" action="{{ route('kamus') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari kata, contoh: handak atau mau">
        <select name="kategori" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $k)
                <option value="{{ $k }}" @selected($k === $kategori)>{{ $k }}</option>
            @endforeach
        </select>
        <button class="tombol" style="padding:0 28px;height:46px;font-size:15px" type="submit">Cari</button>
    </form>

    <div class="tabel-bungkus">
        <table>
            <thead>
                <tr><th>Indonesia</th><th>Banjar</th><th>Kategori</th><th>Contoh</th></tr>
            </thead>
            <tbody>
                @forelse ($kata as $w)
                    <tr>
                        <td>{{ $w->indonesia }}</td>
                        <td class="banjar">
                            {{ $w->banjar_kuala }}
                            @if ($w->banjar_hulu && $w->banjar_hulu !== $w->banjar_kuala)
                                <span class="kecil">(Hulu: {{ $w->banjar_hulu }})</span>
                            @endif
                        </td>
                        <td><span class="label-kategori">{{ $w->kategori }}</span></td>
                        <td class="kecil" style="font-size:13px">
                            @if ($w->contoh_banjar) {{ $w->contoh_banjar }}<br>{{ $w->contoh_indonesia }} @else – @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="kecil" style="padding:28px;text-align:center">Kata tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="halaman">
        @if ($kata->onFirstPage()) <span class="mati">← Sebelumnya</span>
        @else <a href="{{ $kata->previousPageUrl() }}">← Sebelumnya</a> @endif

        <span class="kecil">Halaman {{ $kata->currentPage() }} dari {{ $kata->lastPage() }} · {{ $kata->total() }} kata</span>

        @if ($kata->hasMorePages()) <a href="{{ $kata->nextPageUrl() }}">Berikutnya →</a>
        @else <span class="mati">Berikutnya →</span> @endif
    </div>
</div>
@endsection
