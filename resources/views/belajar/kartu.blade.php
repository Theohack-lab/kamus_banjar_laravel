@extends('layouts.app')
@section('judul', $kategori.' - Belajar - Ulun Banjar')

@section('isi')
<div class="kartu">
    <div class="baris-judul">
        <div>
            <h1 class="judul">{{ $kategori }}</h1>
            <p class="sub">Ketuk kartu untuk melihat padanan bahasa Banjar.</p>
        </div>
        <a class="tombol-kecil" href="{{ route('belajar') }}">← Semua topik</a>
    </div>

    <div style="display:flex;flex-direction:column;gap:6px">
        <div class="trek"><span id="trek" style="width:0%"></span></div>
        <span class="kecil" id="posisi"></span>
    </div>

    <div class="kartu-belajar" id="kartu">
        <span class="kecil" id="tag"></span>
        <span class="kata" id="kata"></span>
        <span class="kecil" id="contoh"></span>
    </div>

    <div class="kontrol">
        <button type="button" class="tombol-garis" id="sebelumnya">← Sebelumnya</button>
        <button type="button" class="tombol" id="hafal" style="padding:12px 28px;font-size:15px">Sudah hafal</button>
        <button type="button" class="tombol-garis" id="berikutnya">Berikutnya →</button>
    </div>
</div>
@endsection

@push('skrip')
<script>
    const kartu = @json($kartu);
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const $ = (id) => document.getElementById(id);
    let i = 0, balik = false;

    function tampil() {
        const k = kartu[i];
        $('kartu').classList.toggle('balik', balik);
        $('tag').textContent = balik ? 'Bahasa Banjar' : 'Bahasa Indonesia';
        $('kata').textContent = balik ? k.banjar : k.indonesia;
        $('contoh').textContent = balik && k.contohBanjar ? k.contohBanjar + ' = ' + k.contohIndonesia : '';
        $('posisi').textContent = `Kartu ${i + 1} dari ${kartu.length} · ${kartu.filter((x) => x.hafal).length} dihafal`;
        $('trek').style.width = ((i + 1) / kartu.length) * 100 + '%';
        $('sebelumnya').disabled = i === 0;
        $('berikutnya').disabled = i === kartu.length - 1;
        $('hafal').textContent = k.hafal ? 'Sudah dihafal ✓' : 'Sudah hafal';
    }

    $('kartu').addEventListener('click', () => { balik = !balik; tampil(); });
    $('sebelumnya').addEventListener('click', () => { if (i > 0) { i--; balik = false; tampil(); } });
    $('berikutnya').addEventListener('click', () => { if (i < kartu.length - 1) { i++; balik = false; tampil(); } });

    $('hafal').addEventListener('click', async () => {
        const k = kartu[i];
        if (!k.hafal) {
            k.hafal = true;
            tampil();
            await fetch(@js(route('belajar.tandai')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ word_id: k.id }),
            });
        }
        if (i < kartu.length - 1) { i++; balik = false; tampil(); }
    });

    tampil();
</script>
@endpush
