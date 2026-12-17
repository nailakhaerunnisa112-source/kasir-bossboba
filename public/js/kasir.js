/* Halaman kasir: keranjang, checkout, tunai, QRIS. Semua tanpa muat ulang halaman. */
(() => {
  const P = KASIR.produk, kunci = 'troli-' + KASIR.user;
  let troli = [], ref = idBaru(), metode = 'tunai', diskon = 0, tagihan = null, sibuk = false;

  function idBaru() {
    if (crypto.randomUUID) return crypto.randomUUID();
    const b = crypto.getRandomValues(new Uint8Array(16)); b[6] = b[6] & 15 | 64; b[8] = b[8] & 63 | 128;
    return [...b].map((x, i) => ([4, 6, 8, 10].includes(i) ? '-' : '') + x.toString(16).padStart(2, '0')).join('');
  }
  const harga = b => { const p = P[b.id]; return b.v ? p.varian.find(v => v.n === b.v).h : p.harga; };
  const jumlah = () => troli.reduce((n, b) => n + b.q, 0);
  const subtotal = () => troli.reduce((n, b) => n + harga(b) * b.q, 0);
  const total = () => subtotal() - diskon;
  const dipakai = id => troli.reduce((n, b) => n + (b.id === id ? b.q : 0), 0);

  // Keranjang tetap ada walau halaman tidak sengaja dimuat ulang.
  try {
    const s = JSON.parse(sessionStorage.getItem(kunci) || '{}');
    troli = (s.troli || []).filter(b => P[b.id]?.ada && (b.v ? P[b.id].varian.some(v => v.n === b.v) : !P[b.id].varian.length));
    if (s.ref && troli.length === (s.troli || []).length) ref = s.ref;
  } catch {}
  const simpan = () => { try { sessionStorage.setItem(kunci, JSON.stringify({ troli, ref })); } catch {} };

  function ubah(dari) { ref = idBaru(); diskon = 0; simpan(); gambar(dari); }

  function gambar(dari) {
    const kotak = $('#baris'), n = jumlah(), geser = kotak.scrollTop;
    if (!troli.length) kotak.replaceChildren($('#t-kosong').content.cloneNode(true));
    else {
      const ul = document.createElement('ul');
      troli.forEach((b, i) => {
        const li = $('#t-baris').content.cloneNode(true).firstElementChild;
        li.dataset.i = i; if (dari !== i) li.style.animation = 'none';
        $('b', li).textContent = P[b.id].nama; $('.v', li).textContent = b.v || ''; $('.c', li).textContent = b.c ? 'Catatan: ' + b.c : '';
        $('.h', li).textContent = rupiah(harga(b) * b.q); $('output', li).textContent = b.q;
        ul.append(li);
      });
      kotak.replaceChildren(ul); kotak.scrollTop = dari === troli.length - 1 ? 1e6 : geser;
    }
    const t = $('#total'), baru = rupiah(subtotal());
    if (t.textContent !== baru) { t.textContent = baru; t.classList.remove('denyut'); void t.offsetWidth; t.classList.add('denyut'); }
    $('#jumlah-item').textContent = n + ' item'; $('#ke-bayar').disabled = !n; $('#kosongkan').hidden = !n;
    $('#buka-troli').hidden = !n; $('#hp-jumlah').textContent = n + ' item'; $('#hp-total').textContent = baru;
    $$('.item').forEach(el => { const q = dipakai(el.dataset.id), j = $('.jml', el); j.hidden = !q; j.textContent = q; });
    if (!n) $('#troli').classList.remove('buka');
  }

  function cukup(id, tambah = 1) {
    const s = P[id].stok;
    if (s !== null && dipakai(id) + tambah > s) { kabar(`Stok ${P[id].nama} tinggal ${s}.`, 'error'); return false; }
    return true;
  }
  function tambah(id, v = '') {
    if (!cukup(id)) return;
    let i = troli.findIndex(b => b.id === id && b.v === v && !b.c);
    if (i < 0) i = troli.push({ id, v, q: 1, c: '' }) - 1; else if (troli[i].q < 999) troli[i].q++;
    ubah(i); kabar(`${P[id].nama}${v ? ' (' + v + ')' : ''} ditambahkan`);
  }

  // ---- Daftar produk
  $('#rak').addEventListener('click', e => {
    const el = e.target.closest('.item'); if (!el) return;
    const p = P[el.dataset.id];
    if (!p.varian.length) return tambah(p.id);
    const d = $('#varian'); $('h2', d).textContent = p.nama;
    $('.pilihan', d).innerHTML = p.varian.map((v, i) => `<label><span>${aman(v.n)}</span><span class="angka">${rupiah(v.h)}</span><input type="radio" name="v" value="${i}" ${i ? '' : 'checked'}></label>`).join('');
    $('form', d).onsubmit = () => tambah(p.id, p.varian[+new FormData($('form', d)).get('v')].n);
    d.showModal();
  });
  let kat = '';
  function saring() {
    const q = $('#cari').value.trim().toLowerCase(); let ada = 0;
    $$('.item').forEach(el => { const ok = (q || !kat || el.dataset.k === kat) && q.split(/\s+/).every(k => el.dataset.n.includes(k)); el.hidden = !ok; ada += ok; });
    $('#nihil').hidden = !!ada;
  }
  $('#cari').addEventListener('input', saring);
  $('#cari').addEventListener('keydown', e => { if (e.key === 'Enter') { const el = $$('.item').find(x => !x.hidden && !x.disabled); if (el && e.target.value.trim()) { el.click(); e.target.value = ''; saring(); } } });
  $('#kategori').addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    kat = b.dataset.k; $('#cari').value = ''; $$('#kategori button').forEach(x => x.classList.toggle('aktif', x === b)); saring(); $('#rak').scrollTop = 0;
  });

  // ---- Keranjang
  $('#baris').addEventListener('click', e => {
    const a = e.target.closest('[data-a]')?.dataset.a; if (!a) return;
    const i = +e.target.closest('li').dataset.i, b = troli[i];
    if (a === 'tambah') { if (b.q >= 999 || !cukup(b.id)) return; b.q++; }
    if (a === 'kurang' && --b.q < 1) troli.splice(i, 1);
    if (a === 'hapus') troli.splice(i, 1);
    if (a === 'catatan') {
      const d = $('#catatan'); $('.isian span', d).textContent = P[b.id].nama; $('textarea', d).value = b.c;
      $('form', d).onsubmit = () => { b.c = $('textarea', d).value.trim(); ubah(); };
      return d.showModal();
    }
    ubah();
  });
  $('#kosongkan').onclick = () => { if (confirm('Kosongkan semua pesanan?')) { troli = []; ubah(); } };
  $('#buka-troli').onclick = () => $('#troli').classList.add('buka');
  $('#tutup-troli').onclick = () => $('#troli').classList.remove('buka');
  addEventListener('keydown', e => {
    if (e.key === 'F2') { e.preventDefault(); $('#cari').focus(); $('#cari').select(); }
    if (e.key === 'F9') { e.preventDefault(); if (troli.length && !$('dialog[open]')) checkout(); }
  });

  // ---- Checkout
  const D = $('#bayar'), isi = $('#isi-bayar');
  const pasang = id => isi.replaceChildren($(id).content.cloneNode(true));
  const angka = el => +el.value.replace(/\D/g, '') || 0;
  const format = el => { const n = angka(el); el.value = n ? n.toLocaleString('id-ID') : ''; return n; };
  D.addEventListener('cancel', e => { if (sibuk || tagihan) e.preventDefault(); });
  $('#ke-bayar').onclick = checkout;

  function checkout() {
    pasang('#t-bayar');
    $('.ringkas ul', D).innerHTML = troli.map(b => `<li><span>${b.q} × ${aman(P[b.id].nama)}${b.v ? ' (' + aman(b.v) + ')' : ''}</span><span class="angka">${rupiah(harga(b) * b.q)}</span></li>`).join('');
    $$('[data-m]', D).forEach(b => b.onclick = () => { if (metode !== b.dataset.m) { metode = b.dataset.m; ref = idBaru(); simpan(); } hitung(); if (metode === 'tunai') $('#uang').focus(); });
    $$('form', D).forEach(f => f.onsubmit = e => { e.preventDefault(); kirimBayar(); });
    $('#uang').oninput = e => { format(e.target); hitung(); };
    const dk = $('#diskon');
    if (dk) { dk.value = diskon ? diskon.toLocaleString('id-ID') : ''; dk.oninput = () => { const maks = Math.floor(subtotal() * KASIR.diskonPersen / 100); let n = format(dk); if (n > maks) { n = maks; dk.value = n ? n.toLocaleString('id-ID') : ''; kabar('Diskon maksimal ' + rupiah(maks), 'error'); } diskon = n; ref = idBaru(); simpan(); cepat(); hitung(); }; }
    cepat(); hitung(); D.showModal(); if (metode === 'tunai') $('#uang').focus();
  }
  function cepat() {
    const t = total(), n = [...new Set([t, ...[5e3, 1e4, 2e4, 5e4, 1e5].map(k => Math.ceil(t / k) * k)])].filter(x => x >= t && x > 0).sort((a, b) => a - b).slice(0, 6);
    $('.cepat', D).replaceChildren(...n.map(x => { const b = document.createElement('button'); b.type = 'button'; b.textContent = x === t ? 'Uang pas' : x.toLocaleString('id-ID'); b.onclick = () => { $('#uang').value = x.toLocaleString('id-ID'); hitung(); }; return b; }));
  }
  function hitung() {
    const t = total(), u = angka($('#uang')), k = $('.kembali', D);
    $('[data-sub]', D).textContent = rupiah(subtotal()); $('[data-total]', D).textContent = rupiah(t);
    $$('[data-disc]', D).forEach((el, i) => { el.hidden = !diskon; if (i) el.textContent = rupiah(-diskon); });
    $$('[data-m]', D).forEach(b => { b.classList.toggle('aktif', b.dataset.m === metode); b.setAttribute('aria-pressed', b.dataset.m === metode); });
    $$('[data-panel]', D).forEach(f => f.hidden = f.dataset.panel !== metode);
    k.classList.toggle('kurang', u < t); $('span', k).textContent = u < t ? 'Kurang' : 'Kembalian'; $('strong', k).textContent = rupiah(Math.abs(u - t));
    $('[data-panel=tunai] [data-kirim]', D).disabled = u < t;
  }
  async function aksi(tombol, kerja) {
    if (sibuk) return; sibuk = true; tombol.classList.add('muat');
    try { await kerja(); } catch (e) { kabar(e.putus ? e.message + ' Tekan tombolnya lagi. Pesanan tidak akan tercatat dua kali.' : e.message, 'error'); }
    sibuk = false; tombol.classList.remove('muat');
  }
  function kirimBayar() {
    const tunai = metode === 'tunai'; if (tunai && angka($('#uang')) < total()) return;
    const tombol = $(`[data-panel=${metode}] [data-kirim]`, D);
    aksi(tombol, async () => {
      const t = await kirim('/kasir/bayar', { client_ref: ref, metode, uang: tunai ? angka($('#uang')) : null, diskon,
        items: troli.map(b => ({ product_id: b.id, variant: b.v, quantity: b.q, note: b.c })) });
      // Kurangi stok yang tampil supaya sama dengan database.
      troli.forEach(b => { const p = P[b.id]; if (p.stok !== null) { p.stok -= b.q; stokTampil(p); } });
      troli = []; ubah();
      t.status === 'menunggu' ? tampilQris(t) : sukses(t);
    });
  }
  function stokTampil(p) {
    const el = $(`.item[data-id="${p.id}"]`), s = $('.stok', el); el.disabled = p.stok < 1;
    if (p.stok < 1) $('.harga', el).textContent = 'Habis';
    if (s) { s.textContent = 'Stok ' + p.stok; s.hidden = p.stok < 1; }
  }
  function tampilQris(t) {
    tagihan = t; pasang('#t-qris');
    $('[data-no]', D).textContent = t.trx_number; $('[data-total]', D).textContent = rupiah(+t.total);
    const f = $('form', D);
    f.onsubmit = e => { e.preventDefault(); aksi($('.penuh', f), async () => sukses(await kirim(`/transaksi/${t.id}/verifikasi`, { referensi: f.referensi.value }))); };
    $('[data-nanti]', D).onclick = () => { tagihan = null; D.close(); kabar('Tagihan tersimpan di menu Transaksi.'); };
    $('[data-batal]', D).onclick = e => { if (confirm('Batalkan tagihan ini?')) aksi(e.currentTarget, async () => { await kirim(`/transaksi/${t.id}/batal`, { alasan: 'Dibatalkan di kasir sebelum dibayar' }); tagihan = null; location.reload(); }); };
  }
  function sukses(t) {
    tagihan = null; pasang('#t-sukses'); const p = t.payment, tunai = p.method === 'tunai';
    $('.cek', D).append($('#t-cek').content.cloneNode(true)); $('[data-no]', D).textContent = t.trx_number;
    $('[data-ket]', D).textContent = tunai ? 'Kembalian' : 'Dibayar dengan QRIS'; $('[data-besar]', D).textContent = rupiah(+(tunai ? p.change_amount : t.total));
    $('[data-struk]', D).href = `/transaksi/${t.id}/struk?cetak`; metode = 'tunai';
    const b = $('[data-baru]', D); b.onclick = () => D.close(); b.focus();
  }
  gambar();
})();
