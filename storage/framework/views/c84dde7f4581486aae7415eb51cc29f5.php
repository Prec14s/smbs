<?php $__env->startSection('title', 'Penarikan Saldo Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="pixel-card p-6 max-w-xl">
    <form method="POST" action="<?php echo e(route('penarikan.store')); ?>" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div>
            <label class="label-pixel">Nasabah</label>
            <select name="nasabah_id" id="nasabah_id" class="input-pixel" required>
                <option value="">-- Pilih Nasabah --</option>
                <?php $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($n->id); ?>" data-saldo="<?php echo e($n->saldo); ?>" <?php if(old('nasabah_id')==$n->id): echo 'selected'; endif; ?>><?php echo e($n->kode_nasabah); ?> - <?php echo e($n->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <p class="text-xs text-[#7C8B80] mt-2">Saldo tersedia: <span id="saldo-info" class="text-[#1F5C43] font-semibold">Rp 0</span></p>
        </div>
        <div>
            <label class="label-pixel">Tanggal</label>
            <input type="date" name="tanggal" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Nominal Penarikan (Rp)</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-[#7C8B80]">Rp</span>
                <input type="text" inputmode="numeric" id="nominal_display" class="input-pixel !pl-9" placeholder="0" autocomplete="off">
                <input type="hidden" name="nominal" id="nominal_hidden" value="<?php echo e(old('nominal')); ?>">
            </div>
        </div>
        <div>
            <label class="label-pixel">Metode</label>
            <select name="metode" class="input-pixel" required>
                <option value="tunai" <?php if(old('metode')=='tunai'): echo 'selected'; endif; ?>>Tunai</option>
                <option value="transfer" <?php if(old('metode')=='transfer'): echo 'selected'; endif; ?>>Transfer</option>
            </select>
        </div>
        <div>
            <label class="label-pixel">Catatan</label>
            <textarea name="catatan" rows="2" class="input-pixel"><?php echo e(old('catatan')); ?></textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Proses Penarikan</button>
            <a href="<?php echo e(route('penarikan.index')); ?>" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        bindRupiahInput('nominal_display', 'nominal_hidden');

        document.getElementById('nasabah_id').addEventListener('change', function() {
            const saldo = this.selectedOptions[0]?.dataset.saldo || 0;
            document.getElementById('saldo-info').textContent = 'Rp ' + Number(saldo).toLocaleString('id-ID');
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/penarikan/create.blade.php ENDPATH**/ ?>