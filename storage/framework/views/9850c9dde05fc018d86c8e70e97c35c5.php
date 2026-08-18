<?php $__env->startSection('title', 'Laporan'); ?>

<?php $__env->startSection('content'); ?>
<style>
.print-only {
    display: none !important;
}

@media print {
    aside, header, form, button, .no-print {
        display: none !important;
    }
    
    body {
        background: #ffffff !important;
        color: #000000 !important;
        font-size: 11pt !important;
        font-family: Arial, Helvetica, sans-serif !important;
    }

    main {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }

    .pixel-card, .stat-card {
        border: 1px solid #444444 !important;
        box-shadow: none !important;
        background: #ffffff !important;
        border-radius: 4px !important;
        page-break-inside: avoid;
    }

    .table-pixel {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    .table-pixel th {
        background-color: #f1f5f9 !important;
        color: #000000 !important;
        border: 1px solid #333333 !important;
        padding: 6px 10px !important;
        font-size: 10pt !important;
    }

    .table-pixel td {
        border: 1px solid #666666 !important;
        padding: 6px 10px !important;
        color: #000000 !important;
        font-size: 10pt !important;
    }

    .print-only {
        display: block !important;
    }

    @page {
        size: A4 portrait;
        margin: 15mm;
    }
}
</style>


<div class="print-only" style="margin-bottom: 20px;">
    <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px;">
        <h1 style="font-size: 16pt; font-weight: bold; margin: 0; text-transform: uppercase; letter-spacing: 0.05em;">BANK SAMPAH MANDIRI SEJAHTERA (SMBS)</h1>
        <p style="font-size: 9pt; margin: 4px 0 0 0; color: #333;">Jl. Lingkungan Operasional No. 12, Telp: (021) 555-0199 | Email: info@smbs.test</p>
    </div>
    <div style="text-align: center; margin-top: 12px; margin-bottom: 16px;">
        <h2 style="font-size: 12pt; font-weight: bold; margin: 0; text-decoration: underline;">LAPORAN REKAPITULASI OPERASIONAL & KEUANGAN</h2>
        <p style="font-size: 10pt; margin: 4px 0 0 0;">
            Periode: <strong><?php echo e(\Carbon\Carbon::parse($dari)->format('d/m/Y')); ?></strong> s.d. <strong><?php echo e(\Carbon\Carbon::parse($sampai)->format('d/m/Y')); ?></strong>
        </p>
        <p style="font-size: 8pt; margin: 2px 0 0 0; color: #555; font-style: italic;">
            Dicetak pada: <?php echo e(now()->translatedFormat('d F Y, H:i')); ?> WIB | Oleh: <?php echo e(auth()->user()->name); ?> (<?php echo e(\App\Models\User::roleLabel(auth()->user()->role)); ?>)
        </p>
    </div>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-5 no-print">
    <div>
        <label class="label-pixel">Dari</label>
        <input type="date" name="dari" value="<?php echo e($dari); ?>" class="input-pixel">
    </div>
    <div>
        <label class="label-pixel">Sampai</label>
        <input type="date" name="sampai" value="<?php echo e($sampai); ?>" class="input-pixel">
    </div>
    <div class="self-end">
        <button type="submit" class="btn-pixel">Terapkan</button>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL SETORAN</p>
        <p class="text-lg font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalSetoran, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2"><?php echo e($jumlahTransaksiSetoran); ?> transaksi • <?php echo e(number_format($totalBerat, 1)); ?> kg</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL PENARIKAN</p>
        <p class="text-lg font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalPenarikan, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2"><?php echo e($jumlahTransaksiPenarikan); ?> transaksi</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">NERACA PERIODE</p>
        <p class="text-lg font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalSetoran - $totalPenarikan, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2">Setoran - Penarikan</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL SALDO NASABAH</p>
        <p class="text-lg font-pixel text-[#1F5C43]">Rp <?php echo e(number_format($totalSaldoNasabah, 0, ',', '.')); ?></p>
        <p class="text-xs text-[#7C8B80] mt-2">Posisi saat ini</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="pixel-card p-5">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">REKAP PER JENIS SAMPAH</p>
        <table class="w-full table-pixel">
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th class="text-right">Berat</th>
                    <th class="text-right">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rekapPerJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($r->nama_jenis); ?></td>
                        <td class="text-right"><?php echo e(number_format($r->total_berat, 1)); ?> kg</td>
                        <td class="text-right">Rp <?php echo e(number_format($r->total_nilai, 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="text-center text-[#7C8B80] py-6">Tidak ada data pada periode ini.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if(count($rekapPerJenis) > 0): ?>
            <tfoot>
                <tr style="font-weight: bold; background-color: #f8fafc;">
                    <td style="text-align: right; text-transform: uppercase;">Total:</td>
                    <td style="text-align: right;"><?php echo e(number_format($totalBerat, 1)); ?> kg</td>
                    <td style="text-align: right;">Rp <?php echo e(number_format($totalSetoran, 0, ',', '.')); ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>

    <div class="pixel-card p-5">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">TOP 10 NASABAH (SETORAN TERBANYAK)</p>
        <table class="w-full table-pixel">
            <thead>
                <tr>
                    <th>Nasabah</th>
                    <th class="text-center">Transaksi</th>
                    <th class="text-right">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rekapPerNasabah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($r->nama); ?></td>
                        <td class="text-center"><?php echo e($r->jumlah_transaksi); ?>x</td>
                        <td class="text-right">Rp <?php echo e(number_format($r->total_nilai, 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="text-center text-[#7C8B80] py-6">Tidak ada data pada periode ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div class="print-only" style="margin-top: 40px; page-break-inside: avoid;">
    <div style="display: flex; justify-content: space-between; font-size: 10pt; text-align: center;">
        <div style="width: 200px;">
            <p style="margin: 0;">Mengetahui,</p>
            <p style="margin: 4px 0 0 0; font-weight: bold;">Ketua Bank Sampah SMBS</p>
            <div style="height: 60px;"></div>
            <p style="margin: 0; font-weight: bold; text-decoration: underline;">( ___________________ )</p>
        </div>
        <div style="width: 200px;">
            <p style="margin: 0;">Dibuat Oleh,</p>
            <p style="margin: 4px 0 0 0; font-weight: bold;">Petugas / Pengelola</p>
            <div style="height: 60px;"></div>
            <p style="margin: 0; font-weight: bold; text-decoration: underline;">( <?php echo e(auth()->user()->name); ?> )</p>
        </div>
    </div>
</div>

<div class="mt-5 flex gap-3 no-print">
    <button onclick="window.print()" class="btn-pixel-outline cursor-pointer flex items-center gap-2">
        <span>🖨 Cetak Laporan</span>
    </button>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\SMBS\resources\views/laporan/index.blade.php ENDPATH**/ ?>