@extends('layouts.app')
@section('judul', $t['trx_number'])
@php($p = $t['payment'])
@section('aksi')
@if ($t['status'] !== 'menunggu')<a class="tombol" href="{{ route('transaksi.struk', $t['id']) }}"><x-ikon n="printer" s="18"/>Struk</a>@endif
@if ($t['status'] === 'menunggu' || ($t['status'] === 'selesai' && session('user.role') === 'admin'))<button class="tombol bahaya" data-dialog="batal">{{ $t['status'] === 'menunggu' ? 'Batalkan' : 'Batalkan / refund' }}</button>@endif
@endsection
@section('isi')
@if ($t['status'] === 'batal')<div class="catatan merah"><x-ikon n="circle-alert"/><div>Dibatalkan {{ waktu($t['cancelled_at']) }}. Alasan: {{ $t['cancel_reason'] }}</div></div>@endif
<div class="kisi k21">
<section class="kartu"><h2>Pesanan</h2><div class="gulir"><table><thead><tr><th>Produk</th><th class="kanan">Harga</th><th class="kanan">Jumlah</th><th class="kanan">Subtotal</th></tr></thead><tbody>
@foreach ($t['items'] as $i)<tr><td><b>{{ $i['product_name'] }}</b>{{ $i['variant_name'] ? ' ('.$i['variant_name'].')' : '' }}@if ($i['note'])<br><small class="redup">{{ $i['note'] }}</small>@endif</td><td class="kanan angka">{{ rupiah($i['unit_price']) }}</td><td class="kanan angka">{{ $i['quantity'] }}</td><td class="kanan angka">{{ rupiah($i['line_total']) }}</td></tr>@endforeach
@if ($t['discount'] > 0)<tr><td colspan="3" class="kanan">Diskon</td><td class="kanan angka">-{{ rupiah($t['discount']) }}</td></tr>@endif
<tr><td colspan="3" class="kanan"><b>Total</b></td><td class="kanan angka"><b>{{ rupiah($t['total']) }}</b></td></tr></tbody></table></div>
@if ($t['note'])<p class="redup">Catatan: {{ $t['note'] }}</p>@endif</section>
<div class="kisi" style="align-content:start">
<section class="kartu"><h2>Pembayaran</h2><table><tbody>
<tr><td class="redup">Status</td><td class="kanan"><x-status :s="$t['status']"/></td></tr><tr><td class="redup">Waktu</td><td class="kanan">{{ waktu($t['created_at']) }}</td></tr><tr><td class="redup">Kasir</td><td class="kanan">{{ $t['cashier_name'] }}</td></tr>
<tr><td class="redup">Metode</td><td class="kanan">{{ $t['payment_method'] === 'qris' ? 'QRIS' : 'Tunai' }}</td></tr>
@if ($p['method'] === 'tunai')<tr><td class="redup">Uang diterima</td><td class="kanan angka">{{ rupiah($p['cash_received']) }}</td></tr><tr><td class="redup">Kembalian</td><td class="kanan angka">{{ rupiah($p['change_amount']) }}</td></tr>
@elseif ($p['reference'])<tr><td class="redup">Referensi</td><td class="kanan angka">{{ $p['reference'] }}</td></tr><tr><td class="redup">Diverifikasi</td><td class="kanan">{{ waktu($p['verified_at']) }}</td></tr>@endif
</tbody></table></section>
@if ($t['status'] === 'menunggu')
<section class="kartu"><h2>Verifikasi QRIS</h2><form class="kisi" method="post" action="{{ route('transaksi.verifikasi', $t['id']) }}">@csrf
<p class="redup">Buka aplikasi merchant QRIS. Pastikan uang {{ rupiah($t['total']) }} sudah masuk, lalu salin nomor referensinya.</p>
<label class="isian">Nomor referensi<input name="referensi" required minlength="6" maxlength="40" pattern="[A-Za-z0-9\-]+" autocomplete="off"></label><button class="tombol">Verifikasi pembayaran</button></form></section>
@endif
</div></div>
<dialog id="batal"><div class="dkepala"><h2>Batalkan transaksi?</h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div>
<form class="disi" method="post" action="{{ route('transaksi.batal', $t['id']) }}">@csrf
<p class="redup">Transaksi tidak dihapus, hanya ditandai batal dan tidak dihitung di omzet. Stok yang terpotong dikembalikan.{{ $t['status'] === 'selesai' ? ' Uang pelanggan dikembalikan sendiri oleh kasir, aplikasi ini hanya mencatat.' : '' }}</p>
<label class="isian">Alasan<textarea name="alasan" required minlength="5" maxlength="300"></textarea></label><div class="dkaki"><button type="button" class="tombol garis" data-tutup>Tidak jadi</button><button class="tombol bahaya">Ya, batalkan</button></div></form></dialog>
@endsection
