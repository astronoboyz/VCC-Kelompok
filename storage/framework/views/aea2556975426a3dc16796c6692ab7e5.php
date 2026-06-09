

<?php $__env->startSection('content'); ?>
    <section id="beranda" class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
        <div class="max-w-2xl">
            <p class="inline-flex rounded-full border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-600">Solusi VPS untuk proyek, bisnis, dan development</p>
            <h1 class="mt-6 text-4xl font-black tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">Kelola VPS lebih cepat, aman, dan siap dipakai dalam hitungan menit.</h1>
            <p class="mt-5 text-lg leading-8 text-slate-600">VPS Rent Server menyediakan paket VPS yang praktis untuk website, aplikasi, dan environment testing. Login jika sudah punya akun, atau lihat layanan kami dulu sebelum mulai.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Masuk Sekarang</a>
                <a href="#layanan" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900">Lihat Layanan</a>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-2xl font-black text-slate-900">99%</p>
                    <p class="mt-1 text-sm text-slate-500">Uptime stabil</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-2xl font-black text-slate-900">24/7</p>
                    <p class="mt-1 text-sm text-slate-500">Akses kapan saja</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-2xl font-black text-slate-900">3+</p>
                    <p class="mt-1 text-sm text-slate-500">Pilihan paket siap pakai</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute inset-0 -z-10 rounded-[2rem] bg-[radial-gradient(circle_at_top,_rgba(99,102,241,0.24),_transparent_55%)] blur-3xl"></div>
            <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-soft">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Preview</p>
                </div>
                <div class="grid gap-4 p-6 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-sm text-slate-500">Paket populer</p>
                        <p class="mt-2 text-xl font-bold text-slate-900">VPS Starter</p>
                        <p class="mt-3 text-3xl font-black text-indigo-600">Rp99.000</p>
                    </div>
                    <div class="rounded-2xl bg-indigo-600 p-5 text-white">
                        <p class="text-sm text-white/80">Cocok untuk</p>
                        <p class="mt-2 text-xl font-bold">Website, landing page, API kecil</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-5 sm:col-span-2">
                        <p class="text-sm text-slate-500">Alur cepat</p>
                        <div class="mt-4 grid gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl bg-slate-50 p-4 text-center">
                                <p class="font-semibold text-slate-900">1. Login</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 text-center">
                                <p class="font-semibold text-slate-900">2. Pilih Paket</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 text-center">
                                <p class="font-semibold text-slate-900">3. Order</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="mt-20 scroll-mt-24">
        <div class="flex items-end justify-between gap-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Layanan</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Semua yang Anda butuhkan untuk mulai cepat.</h2>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold text-indigo-600">VPS Siap Pakai</p>
                <h3 class="mt-3 text-xl font-bold text-slate-900">Instan dan fleksibel</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Pilih paket sesuai kebutuhan aplikasi, website, atau testing environment.</p>
            </article>
            <article class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold text-indigo-600">Manajemen Order</p>
                <h3 class="mt-3 text-xl font-bold text-slate-900">Pantau pesanan mudah</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">User dapat memesan dan membatalkan order pending langsung dari dashboard.</p>
            </article>
            <article class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold text-indigo-600">Akses Aman</p>
                <h3 class="mt-3 text-xl font-bold text-slate-900">Login terpisah admin/user</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Tiap role punya dashboard masing-masing untuk pengalaman yang lebih rapi.</p>
            </article>
            <article class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold text-indigo-600">Dukungan Cepat</p>
                <h3 class="mt-3 text-xl font-bold text-slate-900">Responsif untuk semua layar</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Tampilan nyaman di HP maupun laptop dengan struktur yang tetap jelas.</p>
            </article>
        </div>
    </section>

    <section id="tentang" class="mt-20 grid gap-8 lg:grid-cols-2 lg:items-start scroll-mt-24">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Tentang</p>
            <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Kami membantu Anda memulai dan mengelola server dengan sederhana.</h2>
            <p class="mt-5 text-lg leading-8 text-slate-600">Platform ini dibuat untuk menampilkan layanan VPS dengan tampilan modern, alur login yang jelas, dan dashboard yang mudah digunakan. Fokusnya adalah pengalaman yang cepat dibaca dan mudah dipakai.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Fokus</p>
                <p class="mt-2 text-lg font-bold text-slate-900">Website promosi + sistem order</p>
            </div>
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Target</p>
                <p class="mt-2 text-lg font-bold text-slate-900">Pemilik usaha, developer, dan tim kecil</p>
            </div>
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2">
                <p class="text-sm text-slate-500">Keunggulan</p>
                <p class="mt-2 text-lg font-bold text-slate-900">Jelas, ringan, dan siap dikembangkan menjadi platform penjualan VPS yang lengkap.</p>
            </div>
        </div>
    </section>

    <section class="mt-20 rounded-[2rem] border border-slate-200 bg-white p-6 shadow-soft sm:p-8">
        <div class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Paket Unggulan</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Paket siap pakai untuk memulai lebih cepat.</h2>
                <p class="mt-4 text-slate-600">Berikut beberapa paket yang dapat dipilih setelah login.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <?php $__empty_1 = true; $__currentLoopData = $featuredPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="rounded-[1.25rem] border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-semibold text-indigo-600"><?php echo e($package->name); ?></p>
                        <p class="mt-3 text-2xl font-black text-slate-900">Rp<?php echo e(number_format($package->price, 0, ',', '.')); ?></p>
                        <p class="mt-2 text-sm text-slate-500"><?php echo e($package->description); ?></p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-[1.25rem] border border-slate-200 bg-slate-50 p-5 text-slate-500 sm:col-span-3">Belum ada paket untuk ditampilkan.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="kontak" class="mt-20 grid gap-6 lg:grid-cols-2 scroll-mt-24">
        <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Kontak</p>
            <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Hubungi kami untuk kebutuhan VPS Anda.</h2>
            <p class="mt-4 text-slate-600">Jika Anda ingin konsultasi paket atau butuh bantuan login, gunakan kontak berikut.</p>
        </div>
        <div class="rounded-[1.5rem] border border-slate-200 bg-slate-900 p-6 text-white shadow-sm">
            <div class="space-y-4 text-sm text-white/80">
                <p><span class="font-semibold text-white">Email:</span> support@vpsrentserver.test</p>
                <p><span class="font-semibold text-white">WhatsApp:</span> +62 812-0000-0000</p>
                <p><span class="font-semibold text-white">Jam Operasional:</span> Senin - Minggu, 08.00 - 22.00</p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/landing.blade.php ENDPATH**/ ?>