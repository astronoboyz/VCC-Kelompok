

<?php $__env->startSection('content'); ?>
    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Admin</p>
                <h1 class="mt-3 text-4xl font-black tracking-tight text-slate-900">Manajemen Paket VPS</h1>
            </div>
            <a href="<?php echo e(route('admin.packages.create')); ?>" class="rounded-2xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-indigo-500">Tambah Paket</a>
        </div>

        <?php if(session('status')): ?>
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <div class="mt-8 overflow-x-auto rounded-lg border border-slate-200 bg-white">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Spesifikasi</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-4 font-semibold text-slate-900"><?php echo e($package->name); ?></td>
                            <td class="px-4 py-4 text-slate-600"><?php echo e($package->cpu); ?> | <?php echo e($package->ram); ?> | <?php echo e($package->storage); ?> | <?php echo e($package->bandwidth); ?></td>
                            <td class="px-4 py-4 font-semibold text-indigo-600">Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?></td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($package->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600'); ?>">
                                    <?php echo e($package->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="<?php echo e(route('admin.packages.edit', $package)); ?>" class="rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:border-slate-300">Edit</a>
                                    <form method="POST" action="<?php echo e(route('admin.packages.destroy', $package)); ?>" onsubmit="return confirm('Hapus paket ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="rounded-full border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada paket.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/admin/packages/index.blade.php ENDPATH**/ ?>