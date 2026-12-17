<?php $__env->startSection('judul', 'Pengguna'); ?>
<?php $__env->startSection('aksi'); ?><button class="tombol" id="baru" <?php if(! $bisaTambah): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'plus','s' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'plus','s' => '18']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>Tambah pengguna</button><?php $__env->stopSection(); ?>
<?php $__env->startSection('isi'); ?>
<?php if (! ($bisaTambah)): ?><div class="catatan"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'triangle-alert']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'triangle-alert']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?><span>Isi SUPABASE_SECRET_KEY di file .env supaya akun bisa dibuat dari sini. Tanpa itu, buat akunnya di Supabase (Authentication, Users), lalu aktifkan di daftar ini.</span></div><?php endif; ?>
<section class="kartu"><div class="gulir"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody><?php $__currentLoopData = $pengguna; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><b><?php echo e($u['full_name']); ?></b><?php echo e($u['id'] === session('user.id') ? ' (kamu)' : ''); ?></td><td><?php echo e($u['email']); ?></td><td><?php echo e(ucfirst($u['role'])); ?></td><td><span class="lencana <?php echo e($u['is_active'] ? 'ya' : 'habis'); ?>"><?php echo e($u['is_active'] ? 'Aktif' : 'Nonaktif'); ?></span></td><td><div class="aksi"><button class="bulat" data-ubah="<?php echo e($loop->index); ?>" aria-label="Ubah <?php echo e($u['full_name']); ?>" title="Ubah"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'pencil','s' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'pencil','s' => '18']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?></button></div></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></section>
<dialog id="form"><div class="dkepala"><h2></h2><button class="bulat" data-tutup aria-label="Tutup"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'x']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?></button></div><form class="disi" method="post" autocomplete="off"><?php echo csrf_field(); ?><input type="hidden" name="_method" value="post">
<label class="isian">Nama lengkap<input name="full_name" required minlength="2" maxlength="80"></label><label class="isian">Email<input type="email" name="email" required maxlength="190"></label>
<label class="isian"><span id="l-pw"></span><input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" <?php if(! $bisaTambah): echo 'disabled'; endif; ?>><small>Minimal 8 karakter.</small></label>
<label class="isian">Role<select name="role"><option value="kasir">Kasir</option><option value="admin">Admin</option></select></label><label class="saklar"><input type="checkbox" name="is_active" value="1">Akun aktif (boleh masuk)</label>
<div class="dkaki"><button type="button" class="tombol garis" data-tutup>Batal</button><button class="tombol">Simpan pengguna</button></div></form></dialog>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?><script>
const A = <?php echo json_encode($pengguna, 15, 512) ?>, D = $('#form'), F = $('form', D), U = <?php echo json_encode(route('pengguna'), 15, 512) ?>;
function buka(u) { F.reset(); $('h2', D).textContent = u ? 'Ubah pengguna' : 'Tambah pengguna'; F.action = u ? U + '/' + u.id : U; F._method.value = u ? 'put' : 'post'; F.full_name.value = u?.full_name ?? ''; F.email.value = u?.email ?? ''; F.email.disabled = !!u; F.role.value = u?.role ?? 'kasir'; F.is_active.checked = u ? u.is_active : true; F.is_active.closest('label').hidden = !u; F.password.required = !u; $('#l-pw').textContent = u ? 'Password baru (kosongkan kalau tidak diganti)' : 'Password'; D.showModal(); }
$('#baru').onclick = () => buka(); $$('[data-ubah]').forEach(b => b.onclick = () => buka(A[b.dataset.ubah]));
</script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/pengguna.blade.php ENDPATH**/ ?>