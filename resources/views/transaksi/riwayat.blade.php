@extends('layouts.app')
@section('judul', 'Riwayat transaksi')
@section('isi')
<form class="saring" id="saring">
  <input type="search" name="cari" value="{{ $f['cari'] ?? '' }}" placeholder="Cari nomor transaksi" aria-label="Cari nomor transaksi">
  <select name="rentang" aria-label="Rentang tanggal">@foreach (App\Support\Rentang::PILIHAN as $k => $n)<option value="{{ $k }}" @selected($rentang->pilihan === $k)>{{ $n }}</option>@endforeach</select>
  <input type="date" name="dari" value="{{ $rentang->dari->toDateString() }}" aria-label="Dari tanggal" @disabled($rentang->pilihan !== 'khusus') @if ($rentang->pilihan !== 'khusus') hidden @endif>
  <input type="date" name="sampai" value="{{ $rentang->sampai->toDateString() }}" aria-label="Sampai tanggal" @disabled($rentang->pilihan !== 'khusus') @if ($rentang->pilihan !== 'khusus') hidden @endif>
  <select name="status" aria-label="Status"><option value="">Semua status</option>@foreach (['selesai' => 'Selesai', 'menunggu' => 'Menunggu', 'batal' => 'Batal'] as $k => $n)<option value="{{ $k }}" @selected(($f['status'] ?? '') === $k)>{{ $n }}</option>@endforeach</select>
  <select name="metode" aria-label="Metode pembayaran"><option value="">Semua metode</option><option value="tunai" @selected(($f['metode'] ?? '') === 'tunai')>Tunai</option><option value="qris" @selected(($f['metode'] ?? '') === 'qris')>QRIS</option></select>
  <button class="tombol kecil"><x-ikon n="search" s="16"/>Cari</button>
</form>
<section class="kartu">@include('transaksi._tabel', ['daftar' => $daftar->items(), 'kosong' => 'Coba ubah filter atau rentang tanggalnya.'])
<div class="halaman"><span class="redup">{{ number_format($daftar->total(), 0, ',', '.') }} transaksi, {{ $rentang->label() }}</span><span class="aksi">
@if ($daftar->previousPageUrl())<a class="tombol garis kecil" href="{{ $daftar->previousPageUrl() }}">Sebelumnya</a>@endif
@if ($daftar->hasMorePages())<a class="tombol garis kecil" href="{{ $daftar->nextPageUrl() }}">Berikutnya</a>@endif</span></div></section>
@endsection
@push('js')<script>$('#saring [name=rentang]').onchange = e => $$('#saring [type=date]').forEach(i => i.hidden = i.disabled = e.target.value !== 'khusus')</script>@endpush
