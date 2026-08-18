<?php $__env->startSection('title', 'Riwayat Penarikan'); ?>

<?php $__env->startSection('content'); ?>
<form method="GET" class="flex flex-wrap gap-3 mb-5">
    <input type="date" name="dari" value="<?php echo e(request('dari')); ?>" class="input-pixel w-40">
    <input type="date" name="sampai" value="<?php echo e(request('sampai')); ?>" class="input-pixel w-40">
    <button type="submit" class="btn-pixel-outline">Filter</button>
</form>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Tanggal</th><th>Nominal</th><th>Metode</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $penarikans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pnk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($pnk->kode_penarikan); ?></td>
                        <td><?php echo e($pnk->tanggal->format('d/m/Y')); ?></td>
                        <td>Rp <?php echo e(number_format($pnk->nominal, 0, ',', '.')); ?></td>
                        <td class="capitalize"><?php echo e($pnk->metode); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="text-center text-[#7C8B80] py-8">Belum ada riwayat penarikan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($penarikans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/portal/riwayat-penarikan.blade.php ENDPATH**/ ?>