

<?php $__env->startSection('content'); ?>
    <div class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-soft lg:grid-cols-2">
        <div class="hidden bg-[linear-gradient(180deg,_#4f46e5_0%,_#6366f1_100%)] p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div>
                <div class="inline-flex rounded-full bg-white/15 px-4 py-2 text-sm font-semibold">TailAdmin-inspired Login</div>
                <h1 class="mt-8 text-5xl font-black tracking-tight">Welcome back</h1>
                <p class="mt-4 max-w-md text-white/80">Masuk untuk mengelola paket VPS, order, dan dashboard dengan tampilan modern seperti referensi.</p>
            </div>
            <div class="grid grid-cols-3 gap-4 text-center text-sm">
                <div class="rounded-2xl bg-white/10 p-4">Responsive</div>
                <div class="rounded-2xl bg-white/10 p-4">Clean UI</div>
                <div class="rounded-2xl bg-white/10 p-4">Fast Access</div>
            </div>
        </div>

        <div class="p-8 sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Masuk</p>
            <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Login ke VPS Rent Server</h1>

        <?php if($errors->any()): ?>
            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="mt-8 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none ring-0 focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Password</label>
                <input type="password" name="password" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none ring-0 focus:border-indigo-400 focus:bg-white" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                Ingat saya
            </label>
            <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-3 font-semibold text-white transition hover:bg-indigo-500">Masuk</button>
        </form>

        <p class="mt-6 text-sm text-slate-500">Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="font-semibold text-indigo-600 hover:text-indigo-500">Daftar di sini</a></p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/auth/login.blade.php ENDPATH**/ ?>