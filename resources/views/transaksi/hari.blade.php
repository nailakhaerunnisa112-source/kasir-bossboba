@extends('layouts.app')
@section('judul', 'Transaksi hari ini')
@section('aksi')<a class="tombol" href="{{ route('kasir') }}"><x-ikon n="plus" s="18"/>Transaksi baru</a>@endsection
@section('isi')
@if (count($menunggu))
<section class="kartu"><h2>QRIS menunggu verifikasi</h2>@include('transaksi._tabel', ['daftar' => $menunggu])</section>
@endif
<section class="kartu"><h2>Hari ini</h2>@include('transaksi._tabel', ['daftar' => $daftar, 'kosong' => 'Belum ada penjualan hari ini.'])</section>
@endsection
