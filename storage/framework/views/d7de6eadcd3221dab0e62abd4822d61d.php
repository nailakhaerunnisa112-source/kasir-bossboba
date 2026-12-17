<?php $__env->startSection('judul', 'Dashboard'); ?>
<?php $__env->startSection('aksi'); ?><a class="tombol" href="<?php echo e(route('kasir')); ?>"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'shopping-cart','s' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'shopping-cart','s' => '18']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>Buka kasir</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('isi'); ?>
<section class="sapa">
  <div><h2>Halo, <?php echo e(session('user.full_name')); ?>!</h2><p>Penjualan <?php echo e($rentang->pilihan === 'hari' ? 'hari ini' : $rentang->label()); ?>: <?php echo e($lap['ringkasan']['transaksi']); ?> transaksi, <?php echo e(rupiah($lap['ringkasan']['omzet'])); ?>.</p><a class="tombol gelap kecil" href="<?php echo e(route('laporan')); ?>">Lihat laporan</a></div>
  <i class="mutiara" style="--u:20px;--d:-1s;right:27%;top:26px"></i><i class="mutiara" style="--u:13px;--d:-2s;right:24%;bottom:30px"></i><i class="mutiara" style="--u:24px;--d:-3s;right:3%;bottom:26px"></i>
  <div class="cup3d" aria-hidden="true"><svg viewBox="0 0 100 130" style="color:#B9794A"><use href="#art-boba"/></svg></div>
</section>
<?php if (isset($component)) { $__componentOriginal249d9fd3d3b669801c847f8491c8287d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal249d9fd3d3b669801c847f8491c8287d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.rentang','data' => ['r' => $rentang,'rute' => 'dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('rentang'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['r' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rentang),'rute' => 'dashboard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal249d9fd3d3b669801c847f8491c8287d)): ?>
<?php $attributes = $__attributesOriginal249d9fd3d3b669801c847f8491c8287d; ?>
<?php unset($__attributesOriginal249d9fd3d3b669801c847f8491c8287d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal249d9fd3d3b669801c847f8491c8287d)): ?>
<?php $component = $__componentOriginal249d9fd3d3b669801c847f8491c8287d; ?>
<?php unset($__componentOriginal249d9fd3d3b669801c847f8491c8287d); ?>
<?php endif; ?>
<?php if (isset($component)) { $__componentOriginalf6c0f0736542ef373f8377ade61ea8db = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf6c0f0736542ef373f8377ade61ea8db = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.angka','data' => ['lap' => $lap]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('angka'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['lap' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($lap)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf6c0f0736542ef373f8377ade61ea8db)): ?>
<?php $attributes = $__attributesOriginalf6c0f0736542ef373f8377ade61ea8db; ?>
<?php unset($__attributesOriginalf6c0f0736542ef373f8377ade61ea8db); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf6c0f0736542ef373f8377ade61ea8db)): ?>
<?php $component = $__componentOriginalf6c0f0736542ef373f8377ade61ea8db; ?>
<?php unset($__componentOriginalf6c0f0736542ef373f8377ade61ea8db); ?>
<?php endif; ?>
<div class="kisi k21">
  <section class="kartu"><h2>Grafik penjualan</h2><div class="grafik"><canvas id="g" role="img" aria-label="Grafik garis omzet"></canvas></div></section>
  <section class="kartu"><h2>Produk terlaris</h2>
    <?php $__empty_1 = true; $__currentLoopData = array_slice($lap['terlaris'], 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php if($loop->first): ?><div class="batang"><?php endif; ?>
      <div><span><?php echo e($p['nama']); ?></span><span class="angka"><?php echo e($p['qty']); ?></span><i style="--p:<?php echo e($p['qty'] / $lap['terlaris'][0]['qty'] * 100); ?>%"></i></div>
      <?php if($loop->last): ?></div><?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="kosong"><svg class="art" viewBox="0 0 100 130" style="color:#F5B58E"><use href="#art-boba"/></svg><b>Belum ada penjualan</b>Data muncul setelah transaksi pertama.</div> <?php endif; ?>
  </section>
</div>
<div class="kisi k21">
  <section class="kartu"><div class="judul-kartu"><h2>Transaksi terbaru</h2><a href="<?php echo e(route('riwayat')); ?>">Lihat semua</a></div><?php echo $__env->make('transaksi._tabel', ['daftar' => $terbaru, 'ringkas' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></section>
  <section class="kartu"><div class="judul-kartu"><h2>Stok menipis</h2><a href="<?php echo e(route('stok')); ?>">Atur stok</a></div>
    <?php $__empty_1 = true; $__currentLoopData = $tipis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><p class="judul-kartu"><span><?php echo e($p['name']); ?></span><span class="lencana <?php echo e($p['stock'] ? 'menunggu' : 'habis'); ?>"><?php echo e($p['stock'] ? 'Sisa '.$p['stock'] : 'Habis'); ?></span></p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="redup">Tidak ada produk yang stoknya menipis.</p> <?php endif; ?>
  </section>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?><script src="<?php echo e(aset('js/chart.min.js')); ?>"></script><script>grafikOmzet('g', <?php echo json_encode($lap['grafik'], 15, 512) ?>, <?php echo json_encode($lap['satuan'], 15, 512) ?>)</script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/dashboard.blade.php ENDPATH**/ ?>