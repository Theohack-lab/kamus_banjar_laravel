<?php $__env->startSection('judul', 'Dashboard - Ulun Banjar'); ?>

<?php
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
?>

<?php $__env->startSection('isi'); ?>
<div class="kartu">
    
    <div class="baris-judul">
        <div>
            <h1 class="judul">Salamat datang, <?php echo e($user->namaDepan()); ?>!</h1>
            <p class="sub">Lanjutkan belajar bahasa Banjar hari ini.</p>
        </div>
        <a class="tombol" href="<?php echo e(route('belajar')); ?>">Lanjut belajar</a>
    </div>

    
    <div class="panel panel-biru" style="display:flex;flex-direction:column;gap:10px">
        <div style="display:flex;justify-content:space-between;font-size:14px;font-weight:600">
            <span>Progres belajar</span><span style="color:var(--biru)"><?php echo e($progres); ?>%</span>
        </div>
        <div class="trek"><span style="width: <?php echo e($progres); ?>%"></span></div>
        <span class="kecil"><?php echo e($dipelajari); ?> dari <?php echo e($totalKata); ?> kata sudah dipelajari</span>
    </div>

    
    <div class="statistik">
        <?php $__currentLoopData = $statistik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="panel">
                <div class="kecil" style="font-size:13px"><?php echo e($s['label']); ?></div>
                <div class="nilai"><?php echo e($s['nilai']); ?></div>
                <div class="kecil"><?php echo e($s['ket']); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="dua-kolom">
        <div>
            <h2 class="bagian">Menu cepat</h2>
            <div class="ubin-grid">
                <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$rute, $judul, $deskripsi]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="ubin" href="<?php echo e(route($rute)); ?>">
                        <span class="ikon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2e6da4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $ikon[$rute]; ?></svg>
                        </span>
                        <span><b><?php echo e($judul); ?></b><span class="kecil"><?php echo e($deskripsi); ?></span></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div>
            <h2 class="bagian">Kata hari ini</h2>
            <?php if($kataHariIni): ?>
                <div class="panel panel-biru" style="display:flex;flex-direction:column;gap:6px;padding:20px">
                    <span class="kecil">Bahasa Banjar</span>
                    <span class="kata-besar"><?php echo e($kataHariIni->banjar_kuala); ?></span>
                    <span style="font-size:15px"><?php echo e(ucfirst($kataHariIni->indonesia)); ?></span>
                    <?php if($kataHariIni->contoh_banjar): ?>
                        <hr class="pemisah" style="background:var(--garis-biru);margin:8px 0">
                        <span class="kecil" style="font-size:13px">Contoh: <?php echo e($kataHariIni->contoh_banjar); ?></span>
                    <?php endif; ?>
                    <div style="margin-top:8px">
                        <button type="button" class="tombol-kecil" onclick="dengarkan(<?php echo \Illuminate\Support\Js::from($kataHariIni->banjar_kuala)->toHtml() ?>)">Dengarkan</button>
                    </div>
                </div>
            <?php else: ?>
                <div class="panel kecil">Belum ada kata. Jalankan <code>php artisan db:seed</code>.</div>
            <?php endif; ?>
        </div>
    </div>

    
    <div>
        <h2 class="bagian">Aktivitas terakhir</h2>
        <div class="daftar">
            <?php $__empty_1 = true; $__currentLoopData = $aktivitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="aktivitas">
                    <div><b><?php echo e($a->judul); ?></b><span class="kecil"><?php echo e($a->info); ?></span></div>
                    <span class="kecil"><?php echo e($a->waktuLabel()); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="panel kecil">Belum ada aktivitas. Coba terjemahkan kalimat atau kerjakan kuis.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    function dengarkan(teks) {
        if (!('speechSynthesis' in window)) return alert('Peramban tidak mendukung suara.');
        const u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        speechSynthesis.cancel();
        speechSynthesis.speak(u);
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/dashboard.blade.php ENDPATH**/ ?>