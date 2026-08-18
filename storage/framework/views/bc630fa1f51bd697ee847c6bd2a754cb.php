<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Portal Nasabah'); ?> - SMBS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-[#F6F7F3] min-h-screen text-[#22291F] font-body">
    <div class="flex min-h-screen">
        
        <aside class="w-64 bg-[#14301F] flex-shrink-0 hidden md:flex md:flex-col">
            <div class="p-6">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">🌿</span>
                    <span class="font-display text-lg text-white tracking-tight">SMBS</span>
                </div>
                <p class="text-[12px] text-[#9DB0A2] mt-1.5">Portal Nasabah</p>
            </div>
            <nav class="px-4 space-y-1 flex-1">
                <?php
                    $menu = [
                        ['route' => 'portal.dashboard', 'label' => 'Ringkasan Saldo', 'icon' => 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z'],
                        ['route' => 'portal.riwayat-setoran', 'label' => 'Riwayat Setoran', 'icon' => 'M12 4v13m0 0-5-5m5 5 5-5M5 20h14'],
                        ['route' => 'portal.riwayat-penarikan', 'label' => 'Riwayat Penarikan', 'icon' => 'M12 20V7m0 0-5 5m5-5 5 5M5 4h14'],
                    ];
                ?>
                <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $active = request()->routeIs($item['route'].'*'); ?>
                    <a href="<?php echo e(route($item['route'])); ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[13.5px] font-medium transition-colors <?php echo e($active ? 'bg-[#1F5C43] text-white' : 'text-[#B7C6BB] hover:bg-white/5 hover:text-white'); ?>">
                        <svg class="w-[18px] h-[18px] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="<?php echo e($item['icon']); ?>" />
                        </svg>
                        <span><?php echo e($item['label']); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
            <div class="p-4 mx-4 mb-4 border-t border-white/10 pt-4">
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-left flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-[13.5px] font-medium text-[#B7C6BB] hover:bg-white/5 hover:text-white transition-colors">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-[#E2E7DE] px-8 py-5 flex items-center justify-between">
                <h1 class="font-display text-[22px] text-[#22291F]"><?php echo $__env->yieldContent('title', 'Portal Nasabah'); ?></h1>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-[#5B6459]"><?php echo e(auth()->user()->nasabah->nama ?? auth()->user()->name); ?></span>
                    <span class="badge-pixel border-[#C7D1C3] text-[#3F5C4A] bg-[#F6F7F3]">NASABAH</span>
                </div>
            </header>

            <main class="flex-1 p-8">
                <?php if(session('success')): ?>
                    <div class="pixel-card border-[#BFE0CC] bg-[#E9F3EC] text-[#1F5C43] px-4 py-3 mb-6 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\SMBS\resources\views/layouts/portal.blade.php ENDPATH**/ ?>