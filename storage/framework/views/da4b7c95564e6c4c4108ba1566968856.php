<?php $__env->startSection('title', 'Riwayat Setoran'); ?>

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
                <tr><th>Kode</th><th>Tanggal</th><th>Jenis Sampah</th><th>Total Berat</th><th>Total Nilai</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $setorans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($s->kode_setoran); ?></td>
                        <td><?php echo e($s->tanggal->format('d/m/Y')); ?></td>
                        <td><?php echo e($s->details->pluck('jenisSampah.nama_jenis')->join(', ')); ?></td>
                        <td><?php echo e(number_format($s->total_berat, 1)); ?> kg</td>
                        <td>Rp <?php echo e(number_format($s->total_nilai, 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-8">Belum ada riwayat setoran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($setorans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/portal/riwayat-setoran.blade.php ENDPATH**/ ?>