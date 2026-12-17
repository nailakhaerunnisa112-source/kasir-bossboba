@extends('layouts.app')
@section('judul', 'Stok')
@section('isi')
@php($hampir = collect($produk)->filter(fn ($p) => $p['stock'] <= $p['low_stock'])->count())
@if ($hampir)<div class="catatan"><x-ikon n="triangle-alert"/><span>{{ $hampir }} produk hampir atau sudah habis.</span></div>@endif
<div class="kisi k21"><section class="kartu"><h2>Persediaan</h2>
@if ($produk)<div class="gulir"><table><thead><tr><th>Produk</th><th class="kanan">Sisa</th><th class="kanan">Nilai jual</th><th>Status</th></tr></thead><tbody>@foreach ($produk as $p)<tr><td><b>{{ $p['name'] }}</b></td><td class="kanan angka">{{ $p['stock'] }}</td><td class="kanan angka">{{ rupiah($p['stock'] * $p['price']) }}</td><td><span class="lencana {{ $p['stock'] === 0 ? 'habis' : ($p['stock'] <= $p['low_stock'] ? 'menunggu' : 'ya') }}">{{ $p['stock'] === 0 ? 'Habis' : ($p['stock'] <= $p['low_stock'] ? 'Menipis' : 'Aman') }}</span></td></tr>@endforeach</tbody></table></div>
@else<div class="kosong"><svg class="art" viewBox="0 0 100 130" style="color:#F5B58E"><use href="#art-snack"/></svg><b>Belum ada produk yang dicatat stoknya</b>Buka Produk, pilih ubah, lalu nyalakan "Catat stok produk ini".<a class="tombol lembut kecil" href="{{ route('produk') }}">Buka Produk</a></div>@endif</section>
<section class="kartu"><h2>Ubah stok</h2><form class="kisi" method="post" action="{{ route('stok.ubah') }}">@csrf
<label class="isian">Produk<select name="product_id" required @disabled(! $produk)>@foreach ($produk as $p)<option value="{{ $p['id'] }}">{{ $p['name'] }} (sisa {{ $p['stock'] }})</option>@endforeach</select></label>
<div class="form2"><label class="isian">Jenis<select name="jenis"><option value="masuk">Stok masuk</option><option value="keluar">Stok keluar</option></select></label><label class="isian">Jumlah<input type="number" name="jumlah" min="1" max="100000" required></label></div>
<label class="isian">Keterangan<input name="alasan" maxlength="200" placeholder="Contoh: belanja, rusak, tumpah"></label><button class="tombol" @disabled(! $produk)>Simpan perubahan</button></form></section></div>
<section class="kartu"><h2>Riwayat perubahan stok</h2>@if ($mutasi)<div class="gulir"><table><thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="kanan">Jumlah</th><th class="kanan">Sebelum</th><th class="kanan">Sesudah</th><th>Keterangan</th></tr></thead><tbody>
@foreach ($mutasi as $m)<tr><td class="rapat">{{ waktu($m['created_at']) }}</td><td>{{ $m['product_name'] }}</td><td>{{ ucfirst($m['type']) }}</td><td class="kanan angka"><b>{{ in_array($m['type'], ['masuk', 'retur']) ? '+' : '-' }}{{ $m['quantity'] }}</b></td><td class="kanan angka">{{ $m['stock_before'] }}</td><td class="kanan angka">{{ $m['stock_after'] }}</td><td class="redup">{{ $m['reason'] }}</td></tr>@endforeach</tbody></table></div>@else<p class="redup">Belum ada perubahan stok.</p>@endif</section>
@endsection
