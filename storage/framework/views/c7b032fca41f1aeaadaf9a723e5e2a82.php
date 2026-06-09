

<?php $__env->startSection('content'); ?>
    <section class="py-10 sm:py-12 lg:py-16">
        <div class="mx-auto w-full max-w-4xl px-4 sm:px-6 text-center">
            <h1 class="mt-6 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl md:text-5xl lg:text-5xl">
                Katalog Paket VPS Terbaik untuk Kebutuhan Anda
            </h1>

            <p class="mt-4 max-w-3xl mx-auto text-sm leading-7 text-slate-600 sm:text-base">
                Temukan paket VPS dengan spesifikasi dan harga sesuai kebutuhan deployment, aplikasi, atau development.
            </p>

            <div class="mt-8 flex w-full flex-col items-center gap-3 sm:flex-row sm:justify-center">
                <a href="#packages" class="w-full sm:w-auto rounded-2xl bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-sm transition hover:bg-indigo-500 text-center">Lihat Paket</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="w-full sm:w-auto rounded-2xl border border-slate-200 bg-white px-6 py-3 text-base font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 text-center">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="w-full sm:w-auto rounded-2xl border border-slate-200 bg-white px-6 py-3 text-base font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 text-center">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div id="packages" class="mt-8 mb-6 flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Packages</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">Paket VPS Tersedia</h2>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-soft transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900"><?php echo e($package->name); ?></h2>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600 ring-1 ring-indigo-100">Popular</span>
                </div>
                <p class="mt-3 text-sm leading-6 text-slate-600"><?php echo e($package->description); ?></p>
                <dl class="mt-6 space-y-3 text-sm text-slate-600">
                    <div class="flex justify-between"><dt>CPU</dt><dd class="font-semibold text-slate-900"><?php echo e($package->cpu); ?></dd></div>
                    <div class="flex justify-between"><dt>RAM</dt><dd class="font-semibold text-slate-900"><?php echo e($package->ram); ?></dd></div>
                    <div class="flex justify-between"><dt>Storage</dt><dd class="font-semibold text-slate-900"><?php echo e($package->storage); ?></dd></div>
                    <div class="flex justify-between"><dt>Bandwidth</dt><dd class="font-semibold text-slate-900"><?php echo e($package->bandwidth); ?></dd></div>
                </dl>
                <div class="mt-8 flex items-end justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Mulai dari</p>
                        <p class="text-2xl font-black tracking-tight text-indigo-600">Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?></p>
                    </div>
                    <a href="<?php echo e(route('vps.show', $package)); ?>" class="rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Lihat Detail</a>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-slate-500">
                Belum ada paket VPS yang ditampilkan.
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/vps/index.blade.php ENDPATH**/ ?>