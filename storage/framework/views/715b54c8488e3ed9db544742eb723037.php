<?php $__env->startSection('title', 'Setoran Sampah'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode / nasabah..." class="input-pixel w-56">
        <input type="date" name="dari" value="<?php echo e(request('dari')); ?>" class="input-pixel w-40">
        <input type="date" name="sampai" value="<?php echo e(request('sampai')); ?>" class="input-pixel w-40">
        <button type="submit" class="btn-pixel-outline">Filter</button>
    </form>
    <a href="<?php echo e(route('setoran.create')); ?>" class="btn-pixel text-center">+ Setoran Baru</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Berat</th><th>Nilai</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $setorans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($s->kode_setoran); ?></td>
                        <td><?php echo e($s->nasabah->nama); ?></td>
                        <td><?php echo e($s->tanggal->format('d/m/Y')); ?></td>
                        <td><?php echo e(number_format($s->total_berat, 1)); ?> kg</td>
                        <td>Rp <?php echo e(number_format($s->total_nilai, 0, ',', '.')); ?></td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="<?php echo e(route('setoran.show', $s)); ?>" class="text-xs text-[#1F5C43] underline">Detail</a>
                            <?php if(auth()->user()->isAdmin()): ?>
                            <form action="<?php echo e(route('setoran.destroy', $s)); ?>" method="POST" class="inline" onsubmit="return confirm('Batalkan transaksi ini? Saldo nasabah akan disesuaikan.')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-xs text-[#B3413E] underline">Batalkan</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-[#7C8B80] py-8">Belum ada transaksi setoran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($setorans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/setoran/index.blade.php ENDPATH**/ ?>