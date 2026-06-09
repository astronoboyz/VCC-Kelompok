<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'VPS Rent Server'); ?></title>
        <?php
            $manifestPath = public_path('build/manifest.json');
        ?>
        <?php if(file_exists($manifestPath)): ?>
            <?php $manifest = json_decode(file_get_contents($manifestPath), true); $entry = $manifest['resources/js/app.js'] ?? null; ?>
            <?php if($entry): ?>
                <?php if(!empty($entry['css'])): ?>
                    <?php $__currentLoopData = $entry['css']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $css): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <link rel="stylesheet" href="<?php echo e(asset('build/'.$css)); ?>">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <script type="module" src="<?php echo e(asset('build/'.$entry['file'])); ?>"></script>
            <?php endif; ?>
        <?php else: ?>
            <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
        <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(99,102,241,0.08),_transparent_30%),linear-gradient(180deg,_#ffffff_0%,_#f8fafc_100%)]">
        <header class="border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4 lg:px-8">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-indigo-500 text-xl font-bold text-white shadow-soft">V</span>
                    <div>
                        <p class="text-2xl font-extrabold tracking-tight text-slate-800">VPS Rent Server</p>
                    </div>
                </a>

                <?php if(request()->routeIs('home') && !Auth::check()): ?>
                    <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 lg:flex">
                        <a href="#beranda" class="transition hover:text-slate-900">Beranda</a>
                        <a href="#layanan" class="transition hover:text-slate-900">Layanan</a>
                        <a href="#tentang" class="transition hover:text-slate-900">Tentang</a>
                        <a href="#kontak" class="transition hover:text-slate-900">Kontak</a>
                    </nav>
                <?php endif; ?>

                <div class="flex items-center gap-3">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900">Dashboard</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="inline-flex items-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\VCC\vps-rent-server\resources\views/layouts/app.blade.php ENDPATH**/ ?>