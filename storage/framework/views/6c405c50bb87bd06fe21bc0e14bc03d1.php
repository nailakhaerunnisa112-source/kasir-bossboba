<?php $__env->startSection('judul', 'Riwayat transaksi'); ?>
<?php $__env->startSection('isi'); ?>
<form class="saring" id="saring">
  <input type="search" name="cari" value="<?php echo e($f['cari'] ?? ''); ?>" placeholder="Cari nomor transaksi" aria-label="Cari nomor transaksi">
  <select name="rentang" aria-label="Rentang tanggal"><?php $__currentLoopData = App\Support\Rentang::PILIHAN; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($rentang->pilihan === $k): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  <input type="date" name="dari" value="<?php echo e($rentang->dari->toDateString()); ?>" aria-label="Dari tanggal" <?php if($rentang->pilihan !== 'khusus'): echo 'disabled'; endif; ?> <?php if($rentang->pilihan !== 'khusus'): ?> hidden <?php endif; ?>>
  <input type="date" name="sampai" value="<?php echo e($rentang->sampai->toDateString()); ?>" aria-label="Sampai tanggal" <?php if($rentang->pilihan !== 'khusus'): echo 'disabled'; endif; ?> <?php if($rentang->pilihan !== 'khusus'): ?> hidden <?php endif; ?>>
  <select name="status" aria-label="Status"><option value="">Semua status</option><?php $__currentLoopData = ['selesai' => 'Selesai', 'menunggu' => 'Menunggu', 'batal' => 'Batal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(($f['status'] ?? '') === $k): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
  <select name="metode" aria-label="Metode pembayaran"><option value="">Semua metode</option><option value="tunai" <?php if(($f['metode'] ?? '') === 'tunai'): echo 'selected'; endif; ?>>Tunai</option><option value="qris" <?php if(($f['metode'] ?? '') === 'qris'): echo 'selected'; endif; ?>>QRIS</option></select>
  <button class="tombol kecil"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'search','s' => '16']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'search','s' => '16']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>Cari</button>
</form>
<section class="kartu"><?php echo $__env->make('transaksi._tabel', ['daftar' => $daftar->items(), 'kosong' => 'Coba ubah filter atau rentang tanggalnya.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="halaman"><span class="redup"><?php echo e(number_format($daftar->total(), 0, ',', '.')); ?> transaksi, <?php echo e($rentang->label()); ?></span><span class="aksi">
<?php if($daftar->previousPageUrl()): ?><a class="tombol garis kecil" href="<?php echo e($daftar->previousPageUrl()); ?>">Sebelumnya</a><?php endif; ?>
<?php if($daftar->hasMorePages()): ?><a class="tombol garis kecil" href="<?php echo e($daftar->nextPageUrl()); ?>">Berikutnya</a><?php endif; ?></span></div></section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?><script>$('#saring [name=rentang]').onchange = e => $$('#saring [type=date]').forEach(i => i.hidden = i.disabled = e.target.value !== 'khusus')</script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/transaksi/riwayat.blade.php ENDPATH**/ ?>