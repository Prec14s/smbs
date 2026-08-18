<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL NASABAH</p>
        <p class="text-3xl font-pixel text-[#1F5C43]"><?php echo e($totalNasabah); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2"><?php echo e($nasabahAktif); ?> aktif</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL SALDO</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalSaldo, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2">Seluruh nasabah</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">SETORAN BULAN INI</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalSetoranBulanIni, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2"><?php echo e(number_format($totalBeratBulanIni, 1)); ?> kg terkumpul</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">PENARIKAN BULAN INI</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalPenarikanBulanIni, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2">Total pencairan saldo</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 pixel-card p-5">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">SETORAN TERBARU</p>
        <div class="overflow-x-auto">
            <table class="w-full table-pixel">
                <thead>
                    <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Nilai</th></tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $setoranTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($s->kode_setoran); ?></td>
                            <td><?php echo e($s->nasabah->nama); ?></td>
                            <td><?php echo e($s->tanggal->format('d/m/Y')); ?></td>
                            <td>Rp <?php echo e(number_format($s->total_nilai, 0, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-[#7C8B80] py-6">Belum ada data setoran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="pixel-card p-5">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">HARGA SAMPAH AKTIF</p>
        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $jenisSampahAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex justify-between items-center border-b border-[#EEF1EC] pb-2">
                    <span class="text-sm text-[#33392F]"><?php echo e($j->nama_jenis); ?></span>
                    <span class="text-sm text-[#1F5C43] font-semibold">Rp <?php echo e(number_format($j->harga_per_kg, 0, ',', '.')); ?>/<?php echo e($j->satuan); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-[#7C8B80]">Belum ada jenis sampah.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="pixel-card p-5 mt-5">
    <p class="font-pixel text-xs text-[#1F5C43] mb-4">PENARIKAN TERBARU</p>
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Nominal</th><th>Metode</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $penarikanTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pnk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($pnk->kode_penarikan); ?></td>
                        <td><?php echo e($pnk->nasabah->nama); ?></td>
                        <td><?php echo e($pnk->tanggal->format('d/m/Y')); ?></td>
                        <td>Rp <?php echo e(number_format($pnk->nominal, 0, ',', '.')); ?></td>
                        <td class="capitalize"><?php echo e($pnk->metode); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-6">Belum ada data penarikan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/dashboard/index.blade.php ENDPATH**/ ?>