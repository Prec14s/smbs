<?php $__env->startSection('title', 'Data Nasabah'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama / kode / telepon..." class="input-pixel w-64">
        <select name="status" class="input-pixel w-40">
            <option value="">Semua Status</option>
            <option value="aktif" <?php if(request('status')=='aktif'): echo 'selected'; endif; ?>>Aktif</option>
            <option value="nonaktif" <?php if(request('status')=='nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
        </select>
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <a href="<?php echo e(route('nasabah.create')); ?>" class="btn-pixel text-center">+ Tambah Nasabah</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr>
                    <th>Kode</th><th>Nama</th><th>Telepon</th><th>Saldo</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($n->kode_nasabah); ?></td>
                        <td><?php echo e($n->nama); ?></td>
                        <td><?php echo e($n->no_telepon ?: '-'); ?></td>
                        <td>Rp <?php echo e(number_format($n->saldo, 0, ',', '.')); ?></td>
                        <td>
                            <span class="badge-pixel <?php echo e($n->status == 'aktif' ? 'border-[#2F6F4E] text-[#2F6F4E]' : 'border-[#B3413E] text-[#B3413E]'); ?>">
                                <?php echo e(strtoupper($n->status)); ?>

                            </span>
                        </td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="<?php echo e(route('nasabah.show', $n)); ?>" class="text-xs text-[#1F5C43] underline">Detail</a>
                            <a href="<?php echo e(route('nasabah.edit', $n)); ?>" class="text-xs text-[#3F5C4A] underline">Ubah</a>
                            <?php if(auth()->user()->isAdmin()): ?>
                            <form action="<?php echo e(route('nasabah.destroy', $n)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus nasabah ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-xs text-[#B3413E] underline">Hapus</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-[#7C8B80] py-8">Belum ada data nasabah.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($nasabahs->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/nasabah/index.blade.php ENDPATH**/ ?>