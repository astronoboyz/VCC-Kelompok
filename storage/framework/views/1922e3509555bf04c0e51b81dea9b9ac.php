

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Invoice</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900"><?php echo e($order->invoice_number); ?></h1>
        <p class="mt-4 text-slate-600">Pesanan berhasil dibuat dengan status <span class="font-semibold text-amber-600"><?php echo e($order->status); ?></span>.</p>

        <dl class="mt-8 space-y-3 text-sm text-slate-600">
            <div class="flex justify-between gap-4"><dt>Pelanggan</dt><dd><?php echo e($order->customer_name); ?></dd></div>
            <div class="flex justify-between gap-4"><dt>Email</dt><dd><?php echo e($order->customer_email); ?></dd></div>
            <div class="flex justify-between gap-4"><dt>Total</dt><dd class="font-semibold text-indigo-600">Rp<?php echo e(number_format($order->amount, 0, ',', '.')); ?></dd></div>
        </dl>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/order/invoice.blade.php ENDPATH**/ ?>