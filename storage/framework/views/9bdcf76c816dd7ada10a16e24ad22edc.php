<?php $__env->startSection('judul', 'Belajar - Ulun Banjar'); ?>

<?php $__env->startSection('isi'); ?>
<div class="kartu">
    <div>
        <h1 class="judul">Belajar per topik</h1>
        <p class="sub">Pilih topik, lalu pelajari kosakata lewat kartu belajar.</p>
    </div>

    <div class="topik-grid">
        <?php $__currentLoopData = $topik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $sudah = $hafal[$t->kategori] ?? 0;
                $persen = $t->total > 0 ? round($sudah / $t->total * 100) : 0;
            ?>
            <a class="topik" href="<?php echo e(route('belajar.kartu', $t->kategori)); ?>">
                <b><?php echo e($t->kategori); ?></b>
                <div class="trek"><span style="width: <?php echo e($persen); ?>%"></span></div>
                <span class="kecil"><?php echo e($sudah); ?> / <?php echo e($t->total); ?> kata dihafal</span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/belajar/index.blade.php ENDPATH**/ ?>