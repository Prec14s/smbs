<?php $__env->startSection('title', 'Tambah Akun Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="pixel-card p-6 max-w-xl">
    <form method="POST" action="<?php echo e(route('users.store')); ?>" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div>
            <label class="label-pixel">Nama Lengkap</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Password</label>
            <input type="password" name="password" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Role</label>
            <select name="role" id="role" class="input-pixel" required>
                <option value="">-- Pilih Role --</option>
                <option value="petugas" <?php if(old('role')=='petugas'): echo 'selected'; endif; ?>>Petugas</option>
                <option value="admin" <?php if(old('role')=='admin'): echo 'selected'; endif; ?>>Admin</option>
                <option value="super_admin" <?php if(old('role')=='super_admin'): echo 'selected'; endif; ?>>Super Admin</option>
                <option value="nasabah" <?php if(old('role', request('nasabah_id') ? 'nasabah' : null)=='nasabah'): echo 'selected'; endif; ?>>Nasabah</option>
            </select>
            <p class="text-xs text-[#7C8B80] mt-2">Super Admin dapat mengelola seluruh akun. Nasabah hanya bisa melihat saldo & riwayat miliknya sendiri.</p>
        </div>
        <div id="nasabah-field" class="hidden">
            <label class="label-pixel">Tautkan ke Data Nasabah</label>
            <select name="nasabah_id" class="input-pixel">
                <option value="">-- Pilih Nasabah --</option>
                <?php $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($n->id); ?>" <?php if(old('nasabah_id', request('nasabah_id'))==$n->id): echo 'selected'; endif; ?>><?php echo e($n->kode_nasabah); ?> - <?php echo e($n->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <p class="text-xs text-[#7C8B80] mt-2">Hanya nasabah yang belum memiliki akun login yang muncul di daftar.</p>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Simpan</button>
            <a href="<?php echo e(route('users.index')); ?>" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>

<script>
const roleSelect = document.getElementById('role');
const nasabahField = document.getElementById('nasabah-field');
function toggleNasabahField() {
    nasabahField.classList.toggle('hidden', roleSelect.value !== 'nasabah');
}
roleSelect.addEventListener('change', toggleNasabahField);
toggleNasabahField();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/users/create.blade.php ENDPATH**/ ?>