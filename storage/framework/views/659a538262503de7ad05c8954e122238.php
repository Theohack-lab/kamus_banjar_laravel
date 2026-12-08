<?php $__env->startSection('judul', 'Kuis - Ulun Banjar'); ?>

<?php $__env->startSection('isi'); ?>
<div class="kartu">
    <div class="kuis-kartu" id="area">
        <div>
            <h1 class="judul">Kuis Bahasa Banjar</h1>
            <p class="sub">Jawab 10 pertanyaan pilihan ganda dari kosakata yang ada di kamus.</p>
        </div>
        <button type="button" class="tombol" id="mulai" style="align-self:flex-start">Mulai kuis</button>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const area = document.getElementById('area');
    let soal = [], indeks = 0, skor = 0;

    document.getElementById('mulai').addEventListener('click', mulai);

    async function mulai() {
        area.innerHTML = '<p class="sub">Memuat soal...</p>';
        const res = await fetch(<?php echo \Illuminate\Support\Js::from(route('kuis.soal'))->toHtml() ?>, { headers: { 'Accept': 'application/json' } });
        soal = await res.json();
        if (!soal.length) {
            area.innerHTML = '<p class="sub">Belum cukup kata untuk membuat kuis. Jalankan <code>php artisan db:seed</code>.</p>';
            return;
        }
        indeks = 0; skor = 0;
        tampil();
    }

    function tampil() {
        const s = soal[indeks];
        area.innerHTML = '';

        const info = document.createElement('div');
        info.style.cssText = 'display:flex;justify-content:space-between;font-size:14px;color:var(--muted)';
        info.innerHTML = `<span>Soal ${indeks + 1} dari ${soal.length}</span><span>Skor: ${skor}</span>`;

        const trek = document.createElement('div');
        trek.className = 'trek';
        trek.innerHTML = `<span style="width:${(indeks / soal.length) * 100}%"></span>`;

        const tanya = document.createElement('h2');
        tanya.className = 'pertanyaan';
        tanya.textContent = s.pertanyaan;

        const pilihan = document.createElement('div');
        pilihan.className = 'pilihan';

        const umpan = document.createElement('p');
        umpan.className = 'sub';

        const lanjut = document.createElement('button');
        lanjut.className = 'tombol';
        lanjut.style.cssText = 'align-self:flex-start;display:none';
        lanjut.textContent = indeks + 1 === soal.length ? 'Lihat hasil' : 'Lanjut';
        lanjut.addEventListener('click', () => {
            indeks++;
            indeks < soal.length ? tampil() : selesai();
        });

        s.opsi.forEach((teks, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = teks;
            b.addEventListener('click', () => {
                pilihan.querySelectorAll('button').forEach((x) => (x.disabled = true));
                const benar = i === s.jawaban;
                if (benar) skor++;
                b.classList.add(benar ? 'benar' : 'salah');
                pilihan.children[s.jawaban].classList.add('benar');
                umpan.textContent = benar ? 'Bujur! Jawabanmu benar.' : 'Belum tepat. Jawaban yang benar: ' + s.opsi[s.jawaban] + '.';
                if (s.contoh) umpan.textContent += ' Contoh: ' + s.contoh;
                lanjut.style.display = 'inline-block';
            });
            pilihan.appendChild(b);
        });

        area.append(info, trek, tanya, pilihan, umpan, lanjut);
    }

    async function selesai() {
        const persen = Math.round((skor / soal.length) * 100);
        area.innerHTML = `
            <h1 class="judul" style="text-align:center">Kuis selesai</h1>
            <div class="skor-besar">${persen}%</div>
            <p class="sub" style="text-align:center">Kamu menjawab benar ${skor} dari ${soal.length} soal.</p>
            <div class="kontrol">
                <button class="tombol" id="ulang">Main lagi</button>
                <a class="tombol-garis" style="text-decoration:none" href="<?php echo e(route('dashboard')); ?>">Ke dashboard</a>
            </div>`;
        document.getElementById('ulang').addEventListener('click', mulai);

        await fetch(<?php echo \Illuminate\Support\Js::from(route('kuis.hasil'))->toHtml() ?>, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ skor, total: soal.length }),
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/kuis.blade.php ENDPATH**/ ?>