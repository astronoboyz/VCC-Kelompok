

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-md rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft sm:p-10">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Daftar</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Buat akun baru</h1>

        <?php if($errors->any()): ?>
            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register.submit')); ?>" class="mt-8 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Nama</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none ring-0 focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none ring-0 focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Password</label>
                <input type="password" name="password" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none ring-0 focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none ring-0 focus:border-indigo-400 focus:bg-white" required>
            </div>
            <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-3 font-semibold text-white transition hover:bg-indigo-500">Daftar</button>
        </form>

        <p class="mt-6 text-sm text-slate-500">Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="font-semibold text-indigo-600 hover:text-indigo-500">Login</a></p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/auth/register.blade.php ENDPATH**/ ?>