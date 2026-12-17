<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['r', 'rute']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['r', 'rute']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="saring">
  <div class="pil"><?php $__currentLoopData = App\Support\Rentang::PILIHAN; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route($rute, $k === 'khusus' ? ['rentang' => $k, 'dari' => $r->dari->toDateString(), 'sampai' => $r->sampai->toDateString()] : ['rentang' => $k])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['aktif' => $r->pilihan === $k]); ?>"><?php echo e($n); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
  <?php if($r->pilihan === 'khusus'): ?>
  <form><input type="hidden" name="rentang" value="khusus"><input type="date" name="dari" value="<?php echo e($r->dari->toDateString()); ?>" aria-label="Dari tanggal"><input type="date" name="sampai" value="<?php echo e($r->sampai->toDateString()); ?>" aria-label="Sampai tanggal"><button class="tombol kecil">Terapkan</button></form>
  <?php endif; ?>
</div>
<?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/components/rentang.blade.php ENDPATH**/ ?>