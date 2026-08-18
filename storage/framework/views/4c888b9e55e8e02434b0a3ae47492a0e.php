<?php $__env->startSection('title', 'Setoran Sampah Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="pixel-card p-6 max-w-3xl">
    <form method="POST" action="<?php echo e(route('setoran.store')); ?>" class="space-y-5" id="setoran-form">
        <?php echo csrf_field(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="label-pixel">Kode Setoran</label>
                <input type="text" value="<?php echo e($kode); ?>" class="input-pixel" disabled>
            </div>
            <div>
                <label class="label-pixel">Tanggal</label>
                <input type="date" name="tanggal" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>" class="input-pixel" required>
            </div>
            <div class="md:col-span-2">
                <label class="label-pixel">Nasabah</label>
                <select name="nasabah_id" class="input-pixel" required>
                    <option value="">-- Pilih Nasabah --</option>
                    <?php $__currentLoopData = $nasabahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($n->id); ?>" <?php if(old('nasabah_id')==$n->id): echo 'selected'; endif; ?>><?php echo e($n->kode_nasabah); ?> - <?php echo e($n->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-3">
                <label class="label-pixel !mb-0">Item Setoran</label>
                <button type="button" id="add-item" class="btn-pixel-outline text-[9px] px-3 py-2">+ Tambah Item</button>
            </div>
            <div id="items-wrapper" class="space-y-3"></div>
        </div>

        <div class="pixel-card p-4 bg-[#EEF3EE]">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-[#3F5C4A]">Total Berat</span>
                <span id="total-berat" class="text-[#1F5C43] font-semibold">0 kg</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-[#3F5C4A]">Total Nilai</span>
                <span id="total-nilai" class="text-[#1F5C43] font-semibold">Rp 0</span>
            </div>
        </div>

        <div>
            <label class="label-pixel">Catatan</label>
            <textarea name="catatan" rows="2" class="input-pixel"><?php echo e(old('catatan')); ?></textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Simpan Setoran</button>
            <a href="<?php echo e(route('setoran.index')); ?>" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>

<template id="item-template">
    <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-3 items-end pixel-border p-3 bg-[#F5F6F2]">
        <div class="md:col-span-6">
            <label class="label-pixel">Jenis Sampah</label>
            <select name="items[__i__][jenis_sampah_id]" class="input-pixel jenis-select" required>
                <option value="">-- Pilih --</option>
                <?php $__currentLoopData = $jenisSampahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($j->id); ?>" data-harga="<?php echo e($j->harga_per_kg); ?>"><?php echo e($j->nama_jenis); ?> (Rp <?php echo e(number_format($j->harga_per_kg,0,',','.')); ?>/kg)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="label-pixel">Berat (kg)</label>
            <input type="number" step="0.01" min="0.01" name="items[__i__][berat_kg]" class="input-pixel berat-input" required>
        </div>
        <div class="md:col-span-2">
            <label class="label-pixel">Subtotal</label>
            <p class="text-sm text-[#1F5C43] py-2 subtotal-text">Rp 0</p>
        </div>
        <div class="md:col-span-1">
            <button type="button" class="btn-pixel-danger remove-item w-full text-center !text-[8px] !px-2">X</button>
        </div>
    </div>
</template>

<script>
(function() {
    let index = 0;
    const wrapper = document.getElementById('items-wrapper');
    const template = document.getElementById('item-template');

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID', {maximumFractionDigits: 0});
    }

    function recalc() {
        let totalBerat = 0, totalNilai = 0;
        wrapper.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.jenis-select');
            const berat = parseFloat(row.querySelector('.berat-input').value) || 0;
            const harga = parseFloat(select.selectedOptions[0]?.dataset.harga || 0);
            const subtotal = berat * harga;
            row.querySelector('.subtotal-text').textContent = formatRupiah(subtotal);
            totalBerat += berat;
            totalNilai += subtotal;
        });
        document.getElementById('total-berat').textContent = totalBerat.toLocaleString('id-ID', {maximumFractionDigits: 2}) + ' kg';
        document.getElementById('total-nilai').textContent = formatRupiah(totalNilai);
    }

    function addItem() {
        const html = template.innerHTML.replaceAll('__i__', index);
        const div = document.createElement('div');
        div.innerHTML = html;
        const node = div.firstElementChild;
        node.querySelector('.jenis-select').addEventListener('change', recalc);
        node.querySelector('.berat-input').addEventListener('input', recalc);
        node.querySelector('.remove-item').addEventListener('click', () => { node.remove(); recalc(); });
        wrapper.appendChild(node);
        index++;
    }

    document.getElementById('add-item').addEventListener('click', addItem);
    addItem();
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/setoran/create.blade.php ENDPATH**/ ?>