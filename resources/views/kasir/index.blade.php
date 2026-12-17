@extends('layouts.app')
@section('judul', 'Kasir')
@section('penuh')
<main class="pos">
  <section class="pos-kiri" aria-label="Daftar produk">
    <h1 class="sr">Kasir</h1>
    <div class="pos-atas"><button class="bulat" data-sisi aria-label="Buka atau ciutkan menu"><x-ikon n="menu"/></button>
      <div class="cari"><x-ikon n="search"/><input type="search" id="cari" placeholder="Cari menu (F2)" aria-label="Cari menu" autocomplete="off"></div></div>
    <div class="pil" id="kategori" role="group" aria-label="Kategori"><button class="aktif" data-k="">Semua</button>@foreach ($kategori as $k)<button data-k="{{ $k['id'] }}">{{ $k['name'] }}</button>@endforeach</div>
    <div class="rak" id="rak">
      @foreach ($produk as $p)
      @php($habis = ! $p['is_available'] || ($p['track_stock'] && $p['stock'] < 1))
      <button class="item" data-id="{{ $p['id'] }}" data-k="{{ $p['category_id'] }}" data-n="{{ mb_strtolower($p['name']) }}" @disabled($habis)>
        <span class="wadah"><x-gambar :p="$p"/></span><b>{{ $p['name'] }}</b>
        <span class="harga angka">{{ $habis ? 'Habis' : (count($p['variants']) ? 'Mulai '.rupiah(min(array_column($p['variants'], 'price'))) : rupiah($p['price'])) }}</span>
        @if ($p['track_stock'] && ! $habis)<span class="stok">Stok {{ $p['stock'] }}</span>@endif<span class="jml" hidden></span>
      </button>
      @endforeach
      <div class="kosong" id="nihil" style="grid-column:1/-1" hidden><b>Menu tidak ketemu</b>Coba kata lain atau pilih Semua.</div>
    </div>
  </section>
  <aside class="troli" id="troli" aria-label="Keranjang">
    <header><h2>Pesanan</h2><span><button class="bulat bahaya" id="kosongkan" title="Kosongkan" aria-label="Kosongkan keranjang"><x-ikon n="trash-2"/></button><button class="bulat bar-tutup" id="tutup-troli" aria-label="Tutup keranjang"><x-ikon n="chevron-down"/></button></span></header>
    <div class="baris" id="baris"></div>
    <div class="total"><dl><dt id="jumlah-item">0 item</dt><dd></dd><dt class="akbar">Total</dt><dd class="akbar angka" id="total">Rp0</dd></dl><button class="tombol besar penuh" id="ke-bayar" disabled>Bayar<span class="tuts"> (F9)</span></button></div>
  </aside>
  <button class="tombol besar bar-hp" id="buka-troli" hidden><span id="hp-jumlah"></span><span class="angka" id="hp-total"></span></button>
</main>

<dialog id="varian"><div class="dkepala"><h2></h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div><form class="disi" method="dialog"><div class="pilihan"></div><button class="tombol besar">Tambah ke pesanan</button></form></dialog>
<dialog id="catatan"><div class="dkepala"><h2>Catatan</h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div><form class="disi" method="dialog"><label class="isian"><span></span><textarea maxlength="200" placeholder="Contoh: es sedikit, gula setengah"></textarea></label><button class="tombol">Simpan catatan</button></form></dialog>
<dialog id="bayar" data-kunci="1"><div id="isi-bayar"></div></dialog>

<template id="t-baris"><li><div><b></b><small class="v"></small><small class="c"></small></div><span class="angka h"></span><div class="jumlah"><button data-a="kurang" aria-label="Kurangi"><x-ikon n="minus" s="16"/></button><output></output><button data-a="tambah" aria-label="Tambah"><x-ikon n="plus" s="16"/></button></div><div><button class="bulat" data-a="catatan" title="Catatan" aria-label="Beri catatan"><x-ikon n="sticky-note" s="17"/></button><button class="bulat bahaya" data-a="hapus" title="Hapus" aria-label="Hapus dari pesanan"><x-ikon n="trash-2" s="17"/></button></div></li></template>
<template id="t-kosong"><div class="kosong"><svg class="art" viewBox="0 0 100 130" style="color:#F5B58E"><use href="#art-boba"/></svg><b>Belum ada pesanan</b>Ketuk menu untuk menambahkan.</div></template>
<template id="t-cek"><x-ikon n="check" s="40"/></template>
<template id="t-bayar">
  <div class="bayar"><div class="ringkas"><h2>Ringkasan pesanan</h2><ul></ul><dl><dt>Subtotal</dt><dd class="angka" data-sub></dd><dt data-disc hidden>Diskon</dt><dd class="angka" data-disc hidden></dd><dt class="akbar">Total</dt><dd class="akbar angka" data-total></dd></dl>
    @if ($toko['discount_enabled'])<label class="isian">Diskon (rupiah)<input id="diskon" inputmode="numeric" placeholder="0" autocomplete="off"><small>Maksimal {{ $toko['max_discount_percent'] }}% dari subtotal</small></label>@endif</div>
  <div><div class="judul-kartu"><h2 style="margin:0">Pembayaran</h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div>
    <div class="cara" role="group" aria-label="Metode pembayaran"><button data-m="tunai"><x-ikon n="banknote"/>Tunai</button><button data-m="qris"><x-ikon n="qr-code"/>QRIS</button></div>
    <form data-panel="tunai"><label class="isian">Uang diterima<input id="uang" inputmode="numeric" placeholder="0" autocomplete="off"></label><div class="cepat"></div><div class="kembali"><span></span><strong class="angka"></strong></div><button class="tombol besar penuh" data-kirim>Selesaikan pembayaran</button></form>
    <form data-panel="qris" hidden><p class="redup" style="margin-bottom:16px">Tagihan dibuat dulu, lalu pelanggan memindai QRIS toko. Transaksi baru dihitung selesai setelah uang masuk dicek di aplikasi merchant.</p><button class="tombol besar penuh" data-kirim>Buat tagihan QRIS</button></form>
  </div></div>
</template>
<template id="t-qris">
  <div class="dkepala"><h2>Menunggu pembayaran QRIS</h2></div>
  <form class="disi qris"><p><span class="redup" data-no></span><br><strong class="angka" style="font-size:32px" data-total></strong></p>
    @if ($toko['qris_image_path'])<img src="{{ foto($toko['qris_image_path']) }}" alt="QRIS {{ $toko['store_name'] }}">@else<div class="catatan"><x-ikon n="qr-code"/><span>Gambar QRIS belum diunggah di Pengaturan. Pakai QRIS yang terpasang di meja kasir.</span></div>@endif
    <label class="isian">Nomor referensi dari aplikasi merchant<input name="referensi" required minlength="6" maxlength="40" pattern="[A-Za-z0-9\-]+" autocomplete="off"><small>Isi hanya setelah uangnya benar-benar masuk. Bukti layar dari pelanggan belum cukup.</small></label>
    <button class="tombol besar penuh">Verifikasi pembayaran</button><div class="dkaki"><button type="button" class="tombol bahaya kecil" data-batal>Batalkan tagihan</button><button type="button" class="tombol garis kecil" data-nanti>Verifikasi nanti</button></div></form>
</template>
<template id="t-sukses">
  <div class="sukses"><span class="cek"></span><h2>Pembayaran berhasil</h2><p class="redup angka" data-no></p><p data-ket></p><p class="besar-angka" data-besar></p>
  <div class="dkaki"><a class="tombol lembut besar" target="_blank" data-struk><x-ikon n="printer"/>Cetak struk</a><button class="tombol besar" data-baru>Transaksi baru</button></div></div>
</template>
@endsection
@php($dataKasir = ['produk' => $produk->map(fn ($p) => ['id' => $p['id'], 'nama' => $p['name'], 'harga' => (int) $p['price'], 'varian' => array_map(fn ($v) => ['n' => $v['name'], 'h' => (int) $v['price']], $p['variants']), 'stok' => $p['track_stock'] ? $p['stock'] : null, 'ada' => $p['is_available']])->keyBy('id'), 'diskonPersen' => $toko['discount_enabled'] ? $toko['max_discount_percent'] : 0, 'user' => session('user.id')])
@push('js')
<script>window.KASIR = @json($dataKasir);</script>
<script src="{{ aset('js/kasir.js') }}"></script>
@endpush
