<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><meta name="theme-color" content="#FFF4ED">
<title>Masuk | Kasir BossBoba</title><link rel="icon" href="<?php echo e(aset('img/logo.svg')); ?>" type="image/svg+xml"><link rel="stylesheet" href="<?php echo e(aset('css/dasar.css')); ?>">
<style>
body{display:grid;grid-template-columns:1.1fr 1fr;min-height:100dvh;overflow-x:hidden}
.kiri{position:relative;display:grid;place-items:center;background:var(--peach);overflow:hidden}.kiri h2{position:absolute;left:clamp(24px,4vw,56px);top:clamp(24px,5vh,48px);font-size:clamp(32px,4.6vw,62px);font-weight:700;max-width:9ch;line-height:1;z-index:1}
.tiga-d{width:100%;height:100%;position:absolute;inset:9% 0 0 20%;width:80%;height:91%}
.kanan-form{display:grid;place-items:center;padding:30px clamp(20px,5vw,72px)}form{display:grid;gap:16px;width:min(390px,100%)}
.merek{display:flex;align-items:center;gap:12px;font:600 21px var(--judul);margin-bottom:10px}h1{font-size:30px}
.sandi{position:relative}.sandi input{padding-right:52px!important}.sandi button{position:absolute;right:4px;bottom:3px}
.pesan{display:flex;gap:10px;padding:12px 15px;border-radius:14px;background:#FBE7E7;color:#8C2323;font-weight:600;font-size:14px}.pesan.ok{background:#E0F3E7;color:#1B6337}
@media(max-width:820px){body{grid-template-columns:minmax(0,1fr);grid-template-rows:34dvh auto;align-content:start}.kiri h2{font-size:29px;top:22px}.tiga-d{inset:0 0 0 34%;width:66%}.kanan-form{place-items:start center;padding-top:26px}}
</style></head>
<body><?php if (isset($component)) { $__componentOriginal62be1d7d3eb82d5672b5dba96a1159c9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal62be1d7d3eb82d5672b5dba96a1159c9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sprite','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sprite'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal62be1d7d3eb82d5672b5dba96a1159c9)): ?>
<?php $attributes = $__attributesOriginal62be1d7d3eb82d5672b5dba96a1159c9; ?>
<?php unset($__attributesOriginal62be1d7d3eb82d5672b5dba96a1159c9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal62be1d7d3eb82d5672b5dba96a1159c9)): ?>
<?php $component = $__componentOriginal62be1d7d3eb82d5672b5dba96a1159c9; ?>
<?php unset($__componentOriginal62be1d7d3eb82d5672b5dba96a1159c9); ?>
<?php endif; ?>
<section class="kiri"><h2>Mau rasa apa hari ini, Boss?</h2><div class="tiga-d" data-cup3d="#C08552"><svg class="cadangan" viewBox="0 0 100 130" style="color:#B9794A;height:72%;margin:8% auto 0"><use href="#art-boba"/></svg></div></section>
<main class="kanan-form"><form class="muncul" method="post" action="<?php echo e(route('login.kirim')); ?>" id="f"><?php echo csrf_field(); ?>
<div class="merek"><img src="<?php echo e(aset('img/logo.svg')); ?>" alt="" width="46" height="46">The BossBoba.Ind</div>
<div><h1>Masuk ke kasir</h1><p class="redup" style="margin-top:6px">Pakai akun yang dibuatkan admin.</p></div>
<?php if(! $siap): ?><div class="pesan" role="alert"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'circle-alert']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'circle-alert']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?><span>Supabase belum disambungkan. Isi file .env, lalu jalankan php artisan kasir:cek di terminal.</span></div><?php endif; ?>
<?php if(session('error') || $errors->any()): ?><div class="pesan" role="alert"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'circle-alert']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'circle-alert']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?><span><?php echo e(session('error') ?? $errors->first()); ?></span></div><?php elseif(session('ok')): ?><div class="pesan ok" role="status"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'circle-check']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'circle-check']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?><span><?php echo e(session('ok')); ?></span></div><?php endif; ?>
<label class="isian">Email<input type="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="username" autofocus></label>
<div class="sandi"><label class="isian">Password<input type="password" name="password" id="pw" required autocomplete="current-password"></label><button type="button" class="bulat" id="lihat" aria-label="Tampilkan password" aria-pressed="false"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'eye']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'eye']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?></button></div>
<button class="tombol besar" id="kirim">Masuk</button></form></main>
<script>
document.getElementById('lihat').onclick = e => { const p = document.getElementById('pw'), b = e.currentTarget, l = p.type === 'password'; p.type = l ? 'text' : 'password'; b.setAttribute('aria-pressed', l); b.setAttribute('aria-label', l ? 'Sembunyikan password' : 'Tampilkan password'); };
document.getElementById('f').onsubmit = () => document.getElementById('kirim').classList.add('muat'); addEventListener('pageshow', () => document.getElementById('kirim').classList.remove('muat'));
</script><script type="module" src="<?php echo e(aset('js/cup3d.js')); ?>"></script></body></html>
<?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/auth/login.blade.php ENDPATH**/ ?>