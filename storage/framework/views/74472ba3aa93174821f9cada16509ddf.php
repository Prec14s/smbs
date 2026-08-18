<?php $__env->startSection('title', 'Tambah Nasabah'); ?>

<?php $__env->startSection('content'); ?>
<div class="pixel-card p-6 max-w-2xl">
    <form method="POST" action="<?php echo e(route('nasabah.store')); ?>" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="label-pixel">Kode Nasabah</label>
                <input type="text" name="kode_nasabah" value="<?php echo e(old('kode_nasabah', $kode)); ?>" class="input-pixel" required>
            </div>
            <div>
                <label class="label-pixel">Nama Lengkap</label>
                <input type="text" name="nama" value="<?php echo e(old('nama')); ?>" class="input-pixel" required>
            </div>
            <div>
                <label class="label-pixel">NIK</label>
                <input type="text" name="nik" value="<?php echo e(old('nik')); ?>" class="input-pixel">
            </div>
            <div>
                <label class="label-pixel">No. Telepon</label>
                <input type="text" name="no_telepon" value="<?php echo e(old('no_telepon')); ?>" class="input-pixel">
            </div>
            <div>
                <label class="label-pixel">RT/RW</label>
                <input type="text" name="rt_rw" value="<?php echo e(old('rt_rw')); ?>" class="input-pixel">
            </div>
            <div>
                <label class="label-pixel">Tanggal Bergabung</label>
                <input type="date" name="tanggal_bergabung" value="<?php echo e(old('tanggal_bergabung', date('Y-m-d'))); ?>" class="input-pixel" required>
            </div>
            <div class="md:col-span-2">
                <label class="label-pixel">Alamat</label>
                <textarea name="alamat" rows="3" class="input-pixel"><?php echo e(old('alamat')); ?></textarea>
            </div>
            <div>
                <label class="label-pixel">Status</label>
                <select name="status" class="input-pixel" required>
                    <option value="aktif" <?php if(old('status')=='aktif'): echo 'selected'; endif; ?>>Aktif</option>
                    <option value="nonaktif" <?php if(old('status')=='nonaktif'): echo 'selected'; endif; ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Simpan</button>
            <a href="<?php echo e(route('nasabah.index')); ?>" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/nasabah/create.blade.php ENDPATH**/ ?>