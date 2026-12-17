@extends('layouts.app')
@section('judul', 'Produk')
@section('aksi')<button class="tombol" id="baru"><x-ikon n="plus" s="18"/>Tambah produk</button>@endsection
@php($nama = array_column($kategori, 'name', 'id'))
@section('isi')
<div class="saring"><input type="search" id="cari" placeholder="Cari produk" aria-label="Cari produk"><select id="kat" aria-label="Kategori"><option value="">Semua kategori</option>@foreach ($kategori as $k)<option value="{{ $k['id'] }}">{{ $k['name'] }}</option>@endforeach</select></div>
<section class="kartu"><div class="gulir"><table><thead><tr><th>Produk</th><th>Kategori</th><th class="kanan">Harga</th><th>Stok</th><th>Tersedia</th><th></th></tr></thead><tbody id="isi">
@foreach ($produk as $p)
<tr data-n="{{ mb_strtolower($p['name']) }}" data-k="{{ $p['category_id'] }}"><td><div class="produk-sel"><x-gambar :p="$p"/><div>{{ $p['name'] }}<small>{{ implode(', ', array_filter([$p['size'] ? 'Ukuran '.$p['size'] : '', count($p['variants']) ? count($p['variants']).' varian' : '', $p['is_featured'] ? 'Andalan' : ''])) }}</small></div></div></td>
<td>{{ $nama[$p['category_id']] ?? '-' }}</td><td class="kanan angka rapat"><b>{{ rupiah($p['price']) }}</b></td>
<td>@if ($p['track_stock'])<span class="lencana {{ $p['stock'] === 0 ? 'habis' : ($p['stock'] <= $p['low_stock'] ? 'menunggu' : 'ya') }}">{{ $p['stock'] }}</span>@else<span class="redup">Tidak dicatat</span>@endif</td>
<td><label class="saklar"><input type="checkbox" data-tersedia="{{ route('produk.tersedia', $p['id']) }}" @checked($p['is_available']) aria-label="{{ $p['name'] }} tersedia"></label></td>
<td><div class="aksi"><button class="bulat" data-ubah="{{ $p['id'] }}" aria-label="Ubah {{ $p['name'] }}" title="Ubah"><x-ikon n="pencil" s="18"/></button>
<form method="post" action="{{ route('produk.hapus', $p['id']) }}" data-tanya="Hapus {{ $p['name'] }} dari daftar? Riwayat transaksinya tetap aman.">@csrf @method('delete')<button class="bulat bahaya" aria-label="Hapus {{ $p['name'] }}" title="Hapus"><x-ikon n="trash-2" s="18"/></button></form></div></td></tr>
@endforeach</tbody></table></div><div class="kosong" id="nihil" hidden><b>Produk tidak ketemu</b></div></section>

<dialog id="form" data-kunci="1"><div class="dkepala"><h2>Tambah produk</h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div>
<form class="disi" method="post" enctype="multipart/form-data" action="{{ route('produk.tambah') }}">@csrf<input type="hidden" name="_method" value="post">
<div class="unggah"><div class="pratinjau"></div><label class="isian">Foto produk<input type="file" name="foto" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP. Maksimal 2 MB. Tanpa foto, ilustrasi yang dipakai.</small></label></div>
<label class="saklar" id="hapus-foto" hidden><input type="checkbox" name="hapus_foto" value="1">Hapus foto, pakai ilustrasi</label>
<div class="form2"><label class="isian lebar">Nama produk<input name="name" required maxlength="120"></label>
<label class="isian">Kategori<select name="category_id" required>@foreach ($kategori as $k)<option value="{{ $k['id'] }}">{{ $k['name'] }}</option>@endforeach</select></label><label class="isian">Harga (rupiah)<input type="number" name="price" required min="0" max="10000000" step="1" inputmode="numeric"></label>
<label class="isian lebar">Deskripsi<textarea name="description" maxlength="300"></textarea></label>
<label class="isian">Ukuran<input name="size" maxlength="20" placeholder="Contoh: L"></label><label class="isian">Urutan tampil<input type="number" name="sort_order" min="0" max="9999" value="0"></label>
<label class="isian">Ilustrasi<select name="art_type"><option value="cup">Minuman</option><option value="boba">Minuman boba</option><option value="cone">Es krim cone</option><option value="snack">Camilan</option></select></label><label class="isian">Warna ilustrasi<input type="color" name="art_color" value="#C98F62"></label></div>
<div class="isian">Varian (opsional)<small>Kalau diisi, kasir wajib memilih varian dan harga varian yang dipakai.</small><div id="varian"></div><button type="button" class="tombol lembut kecil" id="tambah-varian" style="justify-self:start"><x-ikon n="plus" s="16"/>Tambah varian</button></div>
<div class="form2"><label class="saklar"><input type="checkbox" name="is_available" value="1">Tersedia dijual</label><label class="saklar"><input type="checkbox" name="is_featured" value="1">Menu andalan di website</label>
<label class="saklar"><input type="checkbox" name="track_stock" value="1">Catat stok produk ini</label><label class="isian" id="batas-stok">Ingatkan kalau sisa<input type="number" name="low_stock" min="0" value="5"></label></div>
<div class="dkaki"><button type="button" class="tombol garis" data-tutup>Batal</button><button class="tombol">Simpan produk</button></div></form></dialog>
<template id="t-varian"><div class="varian-baris"><input name="varian_nama[]" maxlength="40" placeholder="Nama, contoh: Large" aria-label="Nama varian"><input type="number" name="varian_harga[]" min="0" placeholder="Harga" aria-label="Harga varian"><button type="button" class="bulat bahaya" aria-label="Hapus varian"><x-ikon n="x" s="18"/></button></div></template>
@endsection
@push('js')<script>
const DATA = @json($produk->keyBy('id')->map(fn ($p) => $p + ['foto' => foto($p['image_path'])])), URL_PRODUK = @json(route('produk'));
const D = $('#form'), F = $('form', D), pv = $('.pratinjau', D); let fotoLama = null;
const ilustrasi = () => `<svg viewBox="0 0 100 130" style="color:${F.art_color.value}"><use href="#art-${F.art_type.value}"/></svg>`;
function pratinjau() { const f = F.foto.files[0]; pv.innerHTML = f ? `<img src="${URL.createObjectURL(f)}" alt="Pratinjau">` : fotoLama && !F.hapus_foto.checked ? `<img src="${aman(fotoLama)}" alt="Foto sekarang">` : ilustrasi(); }
function varian(n = '', h = '') { const b = $('#t-varian').content.cloneNode(true).firstElementChild, [a, c] = $$('input', b); a.value = n; c.value = h; $('button', b).onclick = () => b.remove(); $('#varian').append(b); }
function buka(p) {
  F.reset(); $('#varian').replaceChildren(); fotoLama = p?.foto || null; $('#hapus-foto').hidden = !fotoLama;
  $('h2', D).textContent = p ? 'Ubah produk' : 'Tambah produk'; F.action = p ? URL_PRODUK + '/' + p.id : URL_PRODUK; F._method.value = p ? 'put' : 'post';
  if (p) { for (const k of ['name','category_id','description','size','sort_order','art_type','art_color','low_stock']) F[k].value = p[k]; F.price.value = Math.round(p.price); p.variants.forEach(v => varian(v.name, v.price)); }
  for (const k of ['is_available','is_featured','track_stock']) F[k].checked = p ? p[k] : k === 'is_available';
  $('#batas-stok').hidden = !F.track_stock.checked; pratinjau(); D.showModal(); D.scrollTop = 0;
}
$('#baru').onclick = () => buka(); $('#tambah-varian').onclick = () => varian();
F.track_stock.onchange = () => $('#batas-stok').hidden = !F.track_stock.checked;
F.foto.onchange = () => { const f = F.foto.files[0]; if (f && (f.size > 2097152 || !['image/jpeg','image/png','image/webp'].includes(f.type))) { kabar('Foto harus JPG, PNG, atau WebP dan maksimal 2 MB.', 'error'); F.foto.value = ''; } pratinjau(); };
F.art_type.onchange = F.art_color.oninput = F.hapus_foto.onchange = pratinjau;
$('#isi').addEventListener('click', e => { const b = e.target.closest('[data-ubah]'); if (b) buka(DATA[b.dataset.ubah]); });
$('#isi').addEventListener('change', async e => { const c = e.target.closest('[data-tersedia]'); if (!c) return; c.disabled = true; try { kabar((await kirim(c.dataset.tersedia, { tersedia: c.checked }, 'PATCH')).message); } catch (x) { c.checked = !c.checked; kabar(x.message, 'error'); } c.disabled = false; });
const saring = () => { const q = $('#cari').value.trim().toLowerCase(), k = $('#kat').value; let n = 0; $$('#isi tr').forEach(r => { const ok = r.dataset.n.includes(q) && (!k || r.dataset.k === k); r.hidden = !ok; n += ok; }); $('#nihil').hidden = !!n; };
$('#cari').oninput = $('#kat').onchange = saring;
</script>@endpush
