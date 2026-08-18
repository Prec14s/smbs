<?php $__env->startSection('title', 'Manajemen User'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama / email..." class="input-pixel w-64">
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <a href="<?php echo e(route('users.create')); ?>" class="btn-pixel text-center">+ Tambah Akun</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Tertaut</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($u->name); ?></td>
                        <td><?php echo e($u->email); ?></td>
                        <td>
                            <span class="badge-pixel
                                <?php echo e($u->role === 'super_admin' ? 'border-[#A9812F] text-[#A9812F]' : ($u->role === 'admin' ? 'border-[#2F6F4E] text-[#2F6F4E]' : ($u->role === 'nasabah' ? 'border-[#3E7CB1] text-[#3E7CB1]' : 'border-[#1F5C43] text-[#1F5C43]'))); ?>">
                                <?php echo e(strtoupper(\App\Models\User::roleLabel($u->role))); ?>

                            </span>
                        </td>
                        <td class="text-sm text-[#3F5C4A]"><?php echo e($u->nasabah->nama ?? '-'); ?></td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="<?php echo e(route('users.edit', $u)); ?>" class="text-xs text-[#3F5C4A] underline">Ubah</a>
                            <?php if($u->id !== auth()->id()): ?>
                                <form action="<?php echo e(route('users.destroy', $u)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus akun ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-xs text-[#B3413E] underline">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-8">Belum ada akun pengguna.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-5"><?php echo e($users->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/users/index.blade.php ENDPATH**/ ?>