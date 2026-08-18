<?php $__env->startSection('title', 'Penarikan Saldo'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode / nasabah..." class="input-pixel w-64">
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <a href="<?php echo e(route('penarikan.create')); ?>" class="btn-pixel text-center">+ Penarikan Baru</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Nominal</th><th>Metode</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $penarikans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pnk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($pnk->kode_penarikan); ?></td>
                        <td><?php echo e($pnk->nasabah->nama); ?></td>
                        <td><?php echo e($pnk->tanggal->format('d/m/Y')); ?></td>
                        <td>Rp <?php echo e(number_format($pnk->nominal, 0, ',', '.')); ?></td>
                        <td class="capitalize"><?php echo e($pnk->metode); ?></td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="<?php echo e(route('penarikan.show', $pnk)); ?>" class="text-xs text-[#1F5C43] underline">Detail</a>
                            <?php if(auth()->user()->isAdmin()): ?>
                            <form action="<?php echo e(route('penarikan.destroy', $pnk)); ?>" method="POST" class="inline" onsubmit="return confirm('Batalkan penarikan ini? Saldo nasabah akan dikembalikan.')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-xs text-[#B3413E] underline">Batalkan</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-[#7C8B80] py-8">Belum ada transaksi penarikan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($penarikans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/penarikan/index.blade.php ENDPATH**/ ?>