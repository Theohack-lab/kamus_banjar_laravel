<?php $__env->startSection('judul', 'Masuk - Ulun Banjar'); ?>

<?php $__env->startSection('isi'); ?>
<form class="kartu-form" method="POST" action="<?php echo e(route('masuk')); ?>">
    <?php echo csrf_field(); ?>
    <div>
        <h1>Salamat datang kembali</h1>
        <p class="sub">Masuk untuk melanjutkan belajar bahasa Banjar.</p>
    </div>

    <div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input class="input-besar" id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required autofocus>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-grup">
            <div class="form-baris-label">
                <label for="password">Kata sandi</label>
                <a href="#" onclick="return false">Lupa kata sandi?</a>
            </div>
            <div class="sandi">
                <input class="input-besar" id="password" name="password" type="password" placeholder="Masukkan kata sandi" required>
                <button type="button" id="tampil">Tampilkan</button>
            </div>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:22px">
        <button class="tombol tombol-besar" type="submit">Masuk</button>
        <p class="bawah-form">Belum punya akun? <a href="<?php echo e(route('daftar')); ?>">Daftar</a></p>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    const sandi = document.getElementById('password');
    const tombol = document.getElementById('tampil');
    tombol.addEventListener('click', () => {
        const buka = sandi.type === 'password';
        sandi.type = buka ? 'text' : 'password';
        tombol.textContent = buka ? 'Sembunyikan' : 'Tampilkan';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tamu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/auth/masuk.blade.php ENDPATH**/ ?>