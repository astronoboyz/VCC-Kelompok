

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Checkout</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Pesan <?php echo e($package->name); ?></h1>
        <p class="mt-4 text-slate-600">Data pelanggan akan diambil dari akun login Anda.</p>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
            <div class="flex justify-between py-1"><span>CPU</span><span class="font-semibold text-slate-900"><?php echo e($package->cpu); ?></span></div>
            <div class="flex justify-between py-1"><span>RAM</span><span class="font-semibold text-slate-900"><?php echo e($package->ram); ?></span></div>
            <div class="flex justify-between py-1"><span>Storage</span><span class="font-semibold text-slate-900"><?php echo e($package->storage); ?></span></div>
            <div class="flex justify-between py-1"><span>Bandwidth</span><span class="font-semibold text-slate-900"><?php echo e($package->bandwidth); ?></span></div>
            <div class="flex justify-between py-1"><span>Total</span><span class="font-semibold text-indigo-600">Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?></span></div>
        </div>

        <form method="POST" action="<?php echo e(route('orders.store')); ?>" class="mt-8">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="package_id" value="<?php echo e($package->id); ?>">
            <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-500">Buat Invoice</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/order/create.blade.php ENDPATH**/ ?>