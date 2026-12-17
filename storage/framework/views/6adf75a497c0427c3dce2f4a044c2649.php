<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Struk <?php echo e($t['trx_number']); ?></title><link rel="icon" href="<?php echo e(aset('img/logo.svg')); ?>"><link rel="stylesheet" href="<?php echo e(aset('css/dasar.css')); ?>">
<style>
body{display:grid;justify-items:center;align-content:start;gap:18px;padding:22px 12px 50px;min-height:100dvh}
.alat{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
.struk{--w:58mm;width:var(--w);padding:4mm 3mm 6mm;background:#fff;color:#000;font:500 11px/1.45 var(--angka);box-shadow:var(--bayang);border-radius:4px}.l80 .struk{--w:80mm;font-size:13px;padding:5mm 5mm 8mm}
.struk header,.struk footer{text-align:center}.struk img{width:13mm;margin:0 auto 1.5mm;filter:grayscale(1) contrast(1.4)}.struk h1{font-size:1.5em}
.struk hr{border:0;border-top:1px dashed #000;margin:2.2mm 0}.struk p{display:flex;justify-content:space-between;gap:3mm}.struk header p,.struk footer p{display:block}
.struk .i{margin-bottom:1.2mm}.struk .i b{display:block;font-weight:700}.struk .t{font-size:1.28em;font-weight:800}.batal{margin:2mm 0;padding:1mm;border:2px solid #000;text-align:center;font-weight:800;letter-spacing:.1em}
@media print{.alat{display:none}body{display:block;padding:0;background:#fff;min-height:0}.struk{box-shadow:none;border-radius:0}}
</style><style id="kertas"></style></head>
<?php ($p = $t['payment']); ?>
<body class="l<?php echo e($toko['receipt_width']); ?>">
<div class="alat"><button class="tombol" onclick="print()"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'printer','s' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'printer','s' => '18']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>Cetak struk</button><button class="tombol lembut" id="pdf"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['n' => 'download','s' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['n' => 'download','s' => '18']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>Simpan PDF</button>
<button class="tombol garis" id="lebar"></button><a class="tombol garis" href="<?php echo e(route('kasir')); ?>"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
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
<?php endif; ?>Transaksi baru</a><a class="tombol garis" href="<?php echo e(route('transaksi.detail', $t['id'])); ?>">Detail</a></div>
<article class="struk">
<header><img src="<?php echo e(aset('img/logo.svg')); ?>" alt=""><h1><?php echo e($toko['store_name']); ?></h1><?php if($toko['address']): ?><p><?php echo e($toko['address']); ?></p><?php endif; ?> <?php if($toko['whatsapp']): ?><p>WA <?php echo e($toko['whatsapp']); ?></p><?php endif; ?></header>
<?php if($t['status'] === 'batal'): ?><div class="batal">DIBATALKAN</div><?php endif; ?>
<hr><p><span>No.</span><span><?php echo e($t['trx_number']); ?></span></p><p><span>Waktu</span><span><?php echo e(waktu($t['completed_at'] ?? $t['created_at'], 'd/m/Y H:i')); ?></span></p><p><span>Kasir</span><span><?php echo e($t['cashier_name']); ?></span></p><hr>
<?php $__currentLoopData = $t['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="i"><b><?php echo e($i['product_name']); ?><?php echo e($i['variant_name'] ? ' ('.$i['variant_name'].')' : ''); ?></b><?php if($i['note']): ?><span>* <?php echo e($i['note']); ?></span><?php endif; ?><p><span><?php echo e($i['quantity']); ?> x <?php echo e(number_format($i['unit_price'], 0, ',', '.')); ?></span><span><?php echo e(number_format($i['line_total'], 0, ',', '.')); ?></span></p></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<hr><p><span>Subtotal (<?php echo e($t['item_count']); ?> item)</span><span><?php echo e(number_format($t['subtotal'], 0, ',', '.')); ?></span></p>
<?php if($t['discount'] > 0): ?><p><span>Diskon</span><span>-<?php echo e(number_format($t['discount'], 0, ',', '.')); ?></span></p><?php endif; ?>
<p class="t"><span>TOTAL</span><span><?php echo e(rupiah($t['total'])); ?></span></p><hr>
<?php if($p['method'] === 'tunai'): ?><p><span>Tunai</span><span><?php echo e(number_format($p['cash_received'], 0, ',', '.')); ?></span></p><p><span>Kembalian</span><span><?php echo e(number_format($p['change_amount'], 0, ',', '.')); ?></span></p>
<?php else: ?><p><span>Bayar</span><span>QRIS</span></p><p><span>Ref.</span><span><?php echo e($p['reference'] ?? '-'); ?></span></p><?php endif; ?>
<hr><footer><p><?php echo e($toko['receipt_footer']); ?></p><?php if($toko['instagram']): ?><p>IG <?php echo e('@'.$toko['instagram']); ?></p><?php endif; ?></footer>
</article>
<script>
const b = document.body, tombol = document.getElementById('lebar'), struk = document.querySelector('.struk');
function atur(w) { b.className = 'l' + w; tombol.textContent = 'Kertas ' + w + 'mm'; document.getElementById('kertas').textContent = `@page{size:${w}mm ${Math.ceil(struk.offsetHeight / 3.78) + 4}mm;margin:0}`; }
tombol.onclick = () => atur(b.className === 'l58' ? 80 : 58);
document.fonts.ready.then(() => { atur(<?php echo e($toko['receipt_width']); ?>); if (new URLSearchParams(location.search).has('cetak')) print(); });

// PDF asli berisi teks, dibuat di browser.
document.getElementById('pdf').onclick = async e => {
  e.currentTarget.disabled = true; const btn = e.currentTarget;
  try {
    if (!window.jspdf) await new Promise((ok, no) => { const s = document.createElement('script'); s.src = <?php echo json_encode(aset('js/jspdf.min.js'), 15, 512) ?>; s.onload = ok; s.onerror = no; document.head.append(s); });
    const w = b.className === 'l58' ? 58 : 80, f = w === 58 ? 8 : 10, h = f * .46, m = 4;
    const isi = doc => { let y = 7;
      const tengah = (t, u = f, g = 'normal') => { doc.setFont('helvetica', g).setFontSize(u); doc.splitTextToSize(t, w - m * 2).forEach(x => { doc.text(x, w / 2, y, { align: 'center' }); y += u * .46; }); };
      const garis = () => { doc.setLineDashPattern([1, 1], 0); doc.line(m, y - h * .4, w - m, y - h * .4); y += h * .8; };
      const baris = (a, c, u = f, g = 'normal') => { doc.setFont('helvetica', g).setFontSize(u); doc.text(c, w - m, y, { align: 'right' }); doc.splitTextToSize(a, w - m * 2 - doc.getTextWidth(c) - 2).forEach(x => { doc.text(x, m, y); y += u * .46; }); };
      [...struk.children].forEach(el => {
        if (el.tagName === 'HR') garis();
        else if (el.matches('header,footer,.batal')) (el.children.length ? [...el.children] : [el]).filter(x => x.textContent.trim()).forEach(x => tengah(x.textContent.trim(), x.tagName === 'H1' ? f * 1.5 : f, x.tagName === 'H1' || el.matches('.batal') ? 'bold' : 'normal'));
        else if (el.matches('.i')) [...el.children].forEach(x => x.tagName === 'P' ? baris(x.children[0].textContent, x.children[1].textContent) : baris(x.textContent, '', f, x.tagName === 'B' ? 'bold' : 'normal'));
        else if (el.tagName === 'P') baris(el.children[0].textContent, el.children[1].textContent, el.matches('.t') ? f * 1.25 : f, el.matches('.t') ? 'bold' : 'normal');
      }); return y; };
    const tinggi = isi(new jspdf.jsPDF({ unit: 'mm', format: [w, 1000] })) + 5;
    const doc = new jspdf.jsPDF({ unit: 'mm', format: [w, Math.max(tinggi, w + 1)] }); isi(doc); doc.save(<?php echo json_encode('struk-'.$t['trx_number'].'.pdf', 15, 512) ?>);
  } catch { alert('PDF gagal dibuat. Pakai Cetak, lalu pilih Save as PDF.'); }
  btn.disabled = false;
};
</script></body></html>
<?php /**PATH C:\Users\DELL\Documents\kasir-bossboba\resources\views/transaksi/struk.blade.php ENDPATH**/ ?>