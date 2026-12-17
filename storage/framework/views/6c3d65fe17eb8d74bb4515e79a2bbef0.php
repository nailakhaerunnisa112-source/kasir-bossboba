<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['p']));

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

foreach (array_filter((['p']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if($p['image_path']): ?>
<img <?php echo e($attributes->class('foto')); ?> src="<?php echo e(foto($p['image_path'])); ?>" alt="<?php echo e($p['name']); ?>" loading="lazy" decoding="async">
<?php else: ?>
<svg <?php echo e($attributes->class('art')); ?> style="color:<?php echo e($p['art_color']); ?>" viewBox="0 0 100 130" role="img" aria-label="<?php echo e($p['name']); ?>"><use href="#art-<?php echo e($p['art_type']); ?>"/></svg>
<?php endif; ?>
<?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/components/gambar.blade.php ENDPATH**/ ?>