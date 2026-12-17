@extends('layouts.app')
@section('judul', 'Laporan penjualan')
@section('aksi')<a class="tombol garis" href="{{ route('laporan.csv', request()->query()) }}"><x-ikon n="download" s="18"/>Unduh CSV</a><button class="tombol" onclick="print()"><x-ikon n="printer" s="18"/>Cetak / PDF</button>@endsection
@section('isi')
<x-rentang :r="$rentang" rute="laporan"/>
<p class="redup" style="margin-bottom:14px">Periode {{ $rentang->label() }}. Hanya transaksi selesai yang dihitung.</p>
<x-angka :lap="$lap"/>
<section class="kartu"><h2>Omzet</h2><div class="grafik"><canvas id="g" role="img" aria-label="Grafik garis omzet"></canvas></div></section>
<div class="kisi k21"><section class="kartu"><h2>10 produk terlaris</h2>@if ($lap['terlaris'])<div class="grafik" style="height:{{ max(150, count($lap['terlaris']) * 34 + 40) }}px"><canvas id="p" role="img" aria-label="Grafik batang produk terlaris"></canvas></div>@else<p class="redup">Belum ada penjualan di periode ini.</p>@endif</section>
<section class="kartu"><h2>Metode pembayaran</h2>@if ($lap['metode'])<div class="batang">@foreach ($lap['metode'] as $m)<div><span>{{ $m['metode'] === 'qris' ? 'QRIS' : 'Tunai' }} <span class="redup">({{ $m['transaksi'] }} transaksi)</span></span><span class="angka">{{ rupiah($m['total']) }}</span><i style="--p:{{ $lap['ringkasan']['omzet'] > 0 ? $m['total'] / $lap['ringkasan']['omzet'] * 100 : 0 }}%"></i></div>@endforeach</div>@else<p class="redup">Belum ada pembayaran.</p>@endif
@if ($lap['ringkasan']['diskon'] > 0)<p class="redup" style="margin-top:16px">Total diskon {{ rupiah($lap['ringkasan']['diskon']) }}</p>@endif</section></div>
<section class="kartu"><h2>Penjualan terendah</h2><div class="gulir"><table><thead><tr><th>Produk</th><th class="kanan">Terjual</th><th class="kanan">Omzet</th></tr></thead><tbody>@foreach ($lap['terendah'] as $p)<tr><td>{{ $p['nama'] }}</td><td class="kanan angka">{{ $p['qty'] }}</td><td class="kanan angka">{{ rupiah($p['total']) }}</td></tr>@endforeach</tbody></table></div></section>
@endsection
@push('js')<script src="{{ aset('js/chart.min.js') }}"></script><script>grafikOmzet('g', @json($lap['grafik']), @json($lap['satuan']));@if ($lap['terlaris'])grafikProduk('p', @json($lap['terlaris']));@endif
addEventListener('beforeprint', () => Object.values(Chart.instances).forEach(c => c.resize()));</script>@endpush
