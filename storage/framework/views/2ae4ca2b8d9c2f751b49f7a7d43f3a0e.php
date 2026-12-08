<?php $__env->startSection('judul', 'Terjemah - Ulun Banjar'); ?>

<?php $__env->startSection('isi'); ?>
<div class="kartu">
    <div class="baris-judul">
        <div>
            <h1 class="judul">Penerjemah Indonesia – Banjar</h1>
            <p class="sub" id="petunjuk">Ketik kalimat berbahasa Indonesia, lalu lihat padanannya dalam bahasa Banjar.</p>
        </div>
        <div class="segmen">
            <span>Dialek</span>
            <div class="pil" id="dialek">
                <button type="button" data-dialek="kuala" class="aktif">Banjar Kuala</button>
                <button type="button" data-dialek="hulu">Banjar Hulu</button>
            </div>
        </div>
    </div>

    <div class="baris-terjemah">
        <div class="kotak">
            <span class="label" id="labelAsal">Bahasa Indonesia</span>
            <textarea id="masukan" maxlength="500" placeholder="Ketik di sini..."></textarea>
            <div class="kaki">
                <span id="hitung">0 / 500</span>
                <div class="aksi"><button type="button" class="tombol-kecil" id="hapus">Hapus</button></div>
            </div>
        </div>

        <button type="button" class="tukar" id="tukar" title="Tukar bahasa">↔</button>

        <div class="kotak biru">
            <span class="label" id="labelTujuan">Bahasa Banjar</span>
            <div class="keluaran" id="keluaran"></div>
            <div class="kaki">
                <span>Hasil terjemahan</span>
                <div class="aksi">
                    <button type="button" class="tombol-kecil" id="dengarkan">Dengarkan</button>
                    <button type="button" class="tombol-kecil" id="salin">Salin</button>
                </div>
            </div>
        </div>
    </div>

    <div class="baris-aksi">
        <span class="kecil" id="catatan">Hasil terjemahan hanyalah bantuan. Kosakata bisa berbeda antar dialek.</span>
        <button type="button" class="tombol" id="terjemahkan">Terjemahkan</button>
    </div>

    <hr class="pemisah">

    <div>
        <h2 class="bagian">Arti per kata</h2>
        <div class="chip-daftar" id="chip">
            <span class="kecil">Belum ada terjemahan.</span>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    const $ = (id) => document.getElementById(id);
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let arah = 'id-banjar';
    let dialek = 'kuala';

    const masukan = $('masukan'), keluaran = $('keluaran'), chip = $('chip');

    function perbaruiHitung() { $('hitung').textContent = masukan.value.length + ' / 500'; }
    masukan.addEventListener('input', perbaruiHitung);

    // Pilihan dialek
    document.querySelectorAll('#dialek button').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            document.querySelectorAll('#dialek button').forEach((b) => b.classList.remove('aktif'));
            tombol.classList.add('aktif');
            dialek = tombol.dataset.dialek;
            if (masukan.value.trim()) terjemahkan();
        });
    });

    // Tukar arah bahasa
    $('tukar').addEventListener('click', () => {
        const hasil = keluaran.textContent;
        arah = arah === 'id-banjar' ? 'banjar-id' : 'id-banjar';
        const keBanjar = arah === 'id-banjar';
        $('labelAsal').textContent = keBanjar ? 'Bahasa Indonesia' : 'Bahasa Banjar';
        $('labelTujuan').textContent = keBanjar ? 'Bahasa Banjar' : 'Bahasa Indonesia';
        $('petunjuk').textContent = keBanjar
            ? 'Ketik kalimat berbahasa Indonesia, lalu lihat padanannya dalam bahasa Banjar.'
            : 'Ketik kalimat berbahasa Banjar, lalu lihat artinya dalam bahasa Indonesia.';
        masukan.value = hasil;
        keluaran.textContent = '';
        chip.innerHTML = '<span class="kecil">Belum ada terjemahan.</span>';
        perbaruiHitung();
        if (hasil.trim()) terjemahkan();
    });

    $('hapus').addEventListener('click', () => {
        masukan.value = '';
        keluaran.textContent = '';
        chip.innerHTML = '<span class="kecil">Belum ada terjemahan.</span>';
        perbaruiHitung();
        masukan.focus();
    });

    async function terjemahkan() {
        const teks = masukan.value.trim();
        if (!teks) { masukan.focus(); return; }

        const tombol = $('terjemahkan');
        tombol.disabled = true;
        tombol.textContent = 'Memproses...';

        try {
            const res = await fetch(<?php echo \Illuminate\Support\Js::from(route('terjemah.proses'))->toHtml() ?>, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ teks, arah, dialek }),
            });
            if (!res.ok) throw new Error('Gagal menerjemahkan.');
            const data = await res.json();

            keluaran.textContent = data.hasil;
            chip.innerHTML = '';
            if (!data.kata.length) {
                chip.innerHTML = '<span class="kecil">Tidak ada kata yang cocok di kamus.</span>';
            }
            data.kata.forEach((k) => {
                const el = document.createElement('div');
                el.className = 'chip';
                const kecil = document.createElement('small');
                kecil.textContent = k.asal;
                const tebal = document.createElement('b');
                tebal.textContent = k.arti;
                el.append(kecil, tebal);
                chip.appendChild(el);
            });
        } catch (e) {
            keluaran.textContent = 'Terjadi kesalahan. Coba lagi.';
        } finally {
            tombol.disabled = false;
            tombol.textContent = 'Terjemahkan';
        }
    }

    $('terjemahkan').addEventListener('click', terjemahkan);
    masukan.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) terjemahkan();
    });

    $('salin').addEventListener('click', async () => {
        if (!keluaran.textContent) return;
        await navigator.clipboard.writeText(keluaran.textContent);
        $('salin').textContent = 'Tersalin';
        setTimeout(() => ($('salin').textContent = 'Salin'), 1500);
    });

    $('dengarkan').addEventListener('click', () => {
        if (!keluaran.textContent || !('speechSynthesis' in window)) return;
        const u = new SpeechSynthesisUtterance(keluaran.textContent);
        u.lang = 'id-ID';
        speechSynthesis.cancel();
        speechSynthesis.speak(u);
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bahasa-ulun\resources\views/terjemah.blade.php ENDPATH**/ ?>