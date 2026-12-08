<?php $__env->startSection('judul', 'Daftar - Ulun Banjar'); ?>

<?php $__env->startSection('isi'); ?>
<form class="kartu-form" method="POST" action="<?php echo e(route('daftar.simpan')); ?>">
    <?php echo csrf_field(); ?>
    <div>
        <h1>Buat akun baru</h1>
        <p class="sub">Daftar untuk mulai belajar bahasa Banjar.</p>
    </div>

    <div>
        <div class="form-grup">
            <label for="name">Nama lengkap</label>
            <input class="input-besar" id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required autofocus>
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input class="input-besar" id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required>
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
            <label for="password">Kata sandi</label>
            <input class="input-besar" id="password" name="password" type="password" placeholder="Minimal 8 karakter" required>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-grup">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input class="input-besar" id="password_confirmation" name="password_confirmation" type="password" required>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:22px">
        <button class="tombol tombol-besar" type="submit">Daftar</button>
        <p class="bawah-form">Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a></p>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tamu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bahasa-ulun\resources\views/auth/daftar.blade.php ENDPATH**/ ?>