<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('judul', 'Ulun Banjar'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/ulun.css')); ?>">
</head>
<body>
    <header class="header">
        <a class="logo" href="<?php echo e(route('dashboard')); ?>">
            <span class="lambang">UB</span><span class="nama">Ulun Banjar</span>
        </a>
        <nav class="menu">
            <a href="<?php echo e(route('kamus')); ?>" class="<?php echo e(request()->routeIs('kamus') ? 'aktif' : ''); ?>">Kamus</a>
            <a href="<?php echo e(route('terjemah')); ?>" class="<?php echo e(request()->routeIs('terjemah') ? 'aktif' : ''); ?>">Terjemah</a>
            <a href="<?php echo e(route('kuis')); ?>" class="<?php echo e(request()->routeIs('kuis') ? 'aktif' : ''); ?>">Kuis</a>
            <a href="<?php echo e(route('belajar')); ?>" class="<?php echo e(request()->routeIs('belajar*') ? 'aktif' : ''); ?>">Belajar</a>
        </nav>
        <a class="avatar" href="<?php echo e(route('profil')); ?>" title="Profil"><?php echo e(auth()->user()->inisial()); ?></a>
    </header>

    <main class="isi">
        <?php echo $__env->yieldContent('isi'); ?>
    </main>

    <?php echo $__env->yieldPushContent('skrip'); ?>
</body>
</html>
<?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/layouts/app.blade.php ENDPATH**/ ?>