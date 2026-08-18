<?php $__env->startSection('title', 'Harga & Jenis Sampah'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari jenis sampah..." class="input-pixel w-64">
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <?php if(auth()->user()->isAdmin()): ?>
    <a href="<?php echo e(route('jenis-sampah.create')); ?>" class="btn-pixel text-center">+ Tambah Jenis</a>
    <?php endif; ?>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Jenis Sampah</th><th>Satuan</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $jenisSampahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($j->nama_jenis); ?></td>
                        <td><?php echo e($j->satuan); ?></td>
                        <td>Rp <?php echo e(number_format($j->harga_per_kg, 0, ',', '.')); ?></td>
                        <td>
                            <span class="badge-pixel <?php echo e($j->status == 'aktif' ? 'border-[#2F6F4E] text-[#2F6F4E]' : 'border-[#B3413E] text-[#B3413E]'); ?>">
                                <?php echo e(strtoupper($j->status)); ?>

                            </span>
                        </td>
                        <td class="space-x-2 whitespace-nowrap">
                            <?php if(auth()->user()->isAdmin()): ?>
                            <a href="<?php echo e(route('jenis-sampah.edit', $j)); ?>" class="text-xs text-[#3F5C4A] underline">Ubah</a>
                            <form action="<?php echo e(route('jenis-sampah.destroy', $j)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus jenis sampah ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-xs text-[#B3413E] underline">Hapus</button>
                            </form>
                            <?php else: ?>
                            <span class="text-xs text-[#7C8B80] italic">Lihat Saja</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-8">Belum ada jenis sampah.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($jenisSampahs->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/jenis_sampah/index.blade.php ENDPATH**/ ?>