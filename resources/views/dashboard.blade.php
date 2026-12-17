@extends('layouts.app')
@section('judul', 'Dashboard')
@section('aksi')<a class="tombol" href="{{ route('kasir') }}"><x-ikon n="shopping-cart" s="18"/>Buka kasir</a>@endsection
@section('isi')
<section class="sapa">
  <div><h2>Halo, {{ session('user.full_name') }}!</h2><p>Penjualan {{ $rentang->pilihan === 'hari' ? 'hari ini' : $rentang->label() }}: {{ $lap['ringkasan']['transaksi'] }} transaksi, {{ rupiah($lap['ringkasan']['omzet']) }}.</p><a class="tombol gelap kecil" href="{{ route('laporan') }}">Lihat laporan</a></div>
  <i class="mutiara" style="--u:20px;--d:-1s;right:27%;top:26px"></i><i class="mutiara" style="--u:13px;--d:-2s;right:24%;bottom:30px"></i><i class="mutiara" style="--u:24px;--d:-3s;right:3%;bottom:26px"></i>
  <div class="cup3d" aria-hidden="true"><svg viewBox="0 0 100 130" style="color:#B9794A"><use href="#art-boba"/></svg></div>
</section>
<x-rentang :r="$rentang" rute="dashboard"/>
<x-angka :lap="$lap"/>
<div class="kisi k21">
  <section class="kartu"><h2>Grafik penjualan</h2><div class="grafik"><canvas id="g" role="img" aria-label="Grafik garis omzet"></canvas></div></section>
  <section class="kartu"><h2>Produk terlaris</h2>
    @forelse (array_slice($lap['terlaris'], 0, 6) as $p)
      @if ($loop->first)<div class="batang">@endif
      <div><span>{{ $p['nama'] }}</span><span class="angka">{{ $p['qty'] }}</span><i style="--p:{{ $p['qty'] / $lap['terlaris'][0]['qty'] * 100 }}%"></i></div>
      @if ($loop->last)</div>@endif
    @empty <div class="kosong"><svg class="art" viewBox="0 0 100 130" style="color:#F5B58E"><use href="#art-boba"/></svg><b>Belum ada penjualan</b>Data muncul setelah transaksi pertama.</div> @endforelse
  </section>
</div>
<div class="kisi k21">
  <section class="kartu"><div class="judul-kartu"><h2>Transaksi terbaru</h2><a href="{{ route('riwayat') }}">Lihat semua</a></div>@include('transaksi._tabel', ['daftar' => $terbaru, 'ringkas' => true])</section>
  <section class="kartu"><div class="judul-kartu"><h2>Stok menipis</h2><a href="{{ route('stok') }}">Atur stok</a></div>
    @forelse ($tipis as $p)<p class="judul-kartu"><span>{{ $p['name'] }}</span><span class="lencana {{ $p['stock'] ? 'menunggu' : 'habis' }}">{{ $p['stock'] ? 'Sisa '.$p['stock'] : 'Habis' }}</span></p>
    @empty <p class="redup">Tidak ada produk yang stoknya menipis.</p> @endforelse
  </section>
</div>
@endsection
@push('js')<script src="{{ aset('js/chart.min.js') }}"></script><script>grafikOmzet('g', @json($lap['grafik']), @json($lap['satuan']))</script>@endpush
