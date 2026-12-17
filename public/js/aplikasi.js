/* Fungsi umum untuk semua halaman internal. */
const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const rupiah = n => (n < 0 ? '-' : '') + 'Rp' + Math.abs(Math.round(n)).toLocaleString('id-ID');
const aman = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

function kabar(teks, jenis = 'ok') {
  const kotak = $('#kabar'), el = document.createElement('div');
  el.className = jenis;
  el.append($('#ikon-' + jenis).content.cloneNode(true), document.createTextNode(teks));
  if (jenis === 'ok') $$('.ok', kotak).forEach(x => x.remove()); // cukup satu notifikasi sukses
  while (kotak.children.length > 2) kotak.firstChild.remove();
  kotak.append(el);
  // Popover selalu tampil di atas dialog.
  try { kotak.hidePopover(); } catch {}
  try { kotak.showPopover(); } catch {}
  setTimeout(() => { el.remove(); if (!kotak.children.length) try { kotak.hidePopover(); } catch {} }, jenis === 'error' ? 6000 : 2000);
}

/* Kirim data ke Laravel. Melempar Error berisi pesan yang bisa dibaca. */
async function kirim(url, data, metode = 'POST') {
  let r;
  try {
    r = await fetch(url, { method: metode, headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content }, body: JSON.stringify(data) });
  } catch { throw Object.assign(new Error('Koneksi terputus.'), { putus: true }); }
  const isi = await r.json().catch(() => ({}));
  if (r.ok) return isi;
  if (r.status === 401) { location.href = '/login'; throw new Error('Sesi berakhir.'); }
  if (r.status === 419) throw new Error('Halaman sudah terlalu lama terbuka. Muat ulang dulu (F5).');
  throw Object.assign(new Error(isi.errors ? Object.values(isi.errors)[0][0] : isi.message || 'Terjadi kesalahan.'), { putus: r.status >= 500 });
}

document.addEventListener('click', e => {
  if (e.target.closest('[data-sisi]')) {
    if (innerWidth <= 900) document.body.classList.toggle('buka');
    else { const c = document.body.classList.toggle('ciut'); try { localStorage.setItem('ciut', c ? '1' : '0'); } catch {} }
  }
  const buka = e.target.closest('[data-dialog]');
  if (buka) document.getElementById(buka.dataset.dialog).showModal();
  if (e.target.closest('[data-tutup]') || (e.target.tagName === 'DIALOG' && !e.target.dataset.kunci && e.detail)) {
    const d = e.target.closest('dialog'); const k = d.getBoundingClientRect();
    const luar = e.clientX < k.left || e.clientX > k.right || e.clientY < k.top || e.clientY > k.bottom;
    if (e.target.closest('[data-tutup]') || luar) d.close();
  }
});
document.addEventListener('submit', e => {
  const tanya = e.target.dataset.tanya;
  if (tanya && !confirm(tanya)) return e.preventDefault();
  if (e.target.method !== 'dialog' && !e.defaultPrevented) e.submitter?.classList.add('muat');
});
addEventListener('pageshow', () => $$('.muat').forEach(b => b.classList.remove('muat')));

/* Cup di dashboard mengikuti arah mouse. */
const sapa = $('.sapa'), cup = $('.cup3d');
if (sapa && cup && matchMedia('(hover:hover) and (prefers-reduced-motion:no-preference)').matches) {
  sapa.addEventListener('pointermove', e => { const k = sapa.getBoundingClientRect(); cup.style.transform = `rotateY(${((e.clientX - k.left) / k.width - .5) * 44}deg) rotateX(${(.5 - (e.clientY - k.top) / k.height) * 24}deg)`; });
  sapa.addEventListener('pointerleave', () => cup.style.transform = '');
}

/* Grafik. Dipanggil dari dashboard dan laporan. */
async function grafikOmzet(id, data, satuan) {
  await document.fonts.load('12px Inter'); // ukuran label dihitung setelah huruf siap
  const bln = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  const label = l => satuan === 'hour' ? l : satuan === 'month' ? bln[l.slice(5) - 1] + ' ' + l.slice(0, 4) : +l.slice(8) + ' ' + bln[l.slice(5, 7) - 1];
  Chart.defaults.font.family = 'Inter, sans-serif'; Chart.defaults.color = '#735F56';
  new Chart(document.getElementById(id), { type: 'line',
    data: { labels: data.map(d => label(d.label)), datasets: [{ label: 'Omzet', data: data.map(d => +d.omzet), borderColor: '#C34B12', backgroundColor: 'rgba(245,181,142,.28)', fill: true, borderWidth: 2.5, tension: .3, cubicInterpolationMode: 'monotone', pointRadius: data.length > 40 ? 0 : 3, pointBackgroundColor: '#C34B12', pointHoverRadius: 6 }] },
    options: { maintainAspectRatio: false, animation: matchMedia('(prefers-reduced-motion:reduce)').matches ? false : { duration: 500 }, interaction: { mode: 'index', intersect: false },
      plugins: { legend: { display: false }, tooltip: { displayColors: false, backgroundColor: '#35170E', padding: 11, callbacks: { label: c => [rupiah(c.raw), data[c.dataIndex].transaksi + ' transaksi'] } } },
      scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 9, maxRotation: 0 } }, y: { beginAtZero: true, suggestedMax: 50000, border: { display: false }, grid: { color: '#F4EAE3' }, ticks: { maxTicksLimit: 6, precision: 0, callback: v => v >= 1e6 ? (v / 1e6).toLocaleString('id-ID') + ' jt' : v >= 1e3 ? v / 1e3 + ' rb' : v } } } } });
}
async function grafikProduk(id, data) {
  await document.fonts.load('12px Inter');
  new Chart(document.getElementById(id), { type: 'bar',
    data: { labels: data.map(d => d.nama), datasets: [{ label: 'Terjual', data: data.map(d => d.qty), backgroundColor: '#C34B12', borderRadius: 6, maxBarThickness: 22 }] },
    options: { indexAxis: 'y', maintainAspectRatio: false, animation: { duration: 500 }, plugins: { legend: { display: false }, tooltip: { displayColors: false, backgroundColor: '#35170E', padding: 11, callbacks: { label: c => [c.raw + ' terjual', rupiah(data[c.dataIndex].total)] } } },
      scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F4EAE3' }, border: { display: false } }, y: { grid: { display: false }, ticks: { color: '#35170E', callback(v) { const s = this.getLabelForValue(v); return s.length > 24 ? s.slice(0, 23) + '…' : s; } } } } } });
}
