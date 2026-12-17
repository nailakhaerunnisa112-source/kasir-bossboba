@extends('layouts.app')
@section('judul', 'Pengaturan toko')
@section('isi')
<form method="post" enctype="multipart/form-data" action="{{ route('pengaturan.simpan') }}">@csrf @method('put')
<div class="kisi k2"><section class="kartu"><h2>Identitas toko</h2><div class="kisi">
@foreach ([['store_name', 'Nama toko', ''], ['tagline', 'Tagline', ''], ['address', 'Alamat', 'Tampil di struk dan website'], ['opening_hours', 'Jam buka', ''], ['whatsapp', 'WhatsApp', 'Contoh: 081234567890. Dipakai tombol pesan di website'], ['instagram', 'Instagram', 'Tanpa @'], ['maps_url', 'Link Google Maps', 'Diawali https://']] as [$k, $n, $b])
<label class="isian">{{ $n }}<input name="{{ $k }}" value="{{ old($k, $s[$k]) }}" @required($k === 'store_name')>@if ($b)<small>{{ $b }}</small>@endif</label>@endforeach
<label class="saklar"><input type="checkbox" name="landing_enabled" value="1" @checked($s['landing_enabled'])>Tampilkan website publik</label></div></section>
<div class="kisi" style="align-content:start"><section class="kartu"><h2>Struk</h2><div class="kisi"><label class="isian">Pesan di bawah struk<textarea name="receipt_footer" maxlength="200">{{ old('receipt_footer', $s['receipt_footer']) }}</textarea></label><label class="isian">Lebar kertas<select name="receipt_width"><option value="58" @selected($s['receipt_width'] === 58)>58 mm</option><option value="80" @selected($s['receipt_width'] === 80)>80 mm</option></select></label></div></section>
<section class="kartu"><h2>QRIS</h2><div class="unggah"><div class="pratinjau">@if ($s['qris_image_path'])<img src="{{ foto($s['qris_image_path']) }}" alt="QRIS sekarang">@else<x-ikon n="qr-code" s="40"/>@endif</div><label class="isian">Gambar QRIS resmi toko<input type="file" name="qris" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, atau WebP. Maksimal 2 MB.</small></label></div></section>
<section class="kartu"><h2>Diskon</h2><div class="kisi"><label class="saklar"><input type="checkbox" name="discount_enabled" value="1" @checked($s['discount_enabled'])>Kasir boleh memberi diskon</label><label class="isian">Batas diskon (%)<input type="number" name="max_discount_percent" min="0" max="100" required value="{{ old('max_discount_percent', $s['max_discount_percent']) }}"></label></div></section>
<button class="tombol besar">Simpan pengaturan</button></div></div></form>
@endsection
