@props(['lap', 'beda' => true])
@php($a = $lap['ringkasan'])
@php($b = $lap['sebelumnya'])
<div class="kisi k4">
  @foreach ([['omzet', 'Omzet', 'wallet', true], ['transaksi', 'Transaksi', 'receipt-text', false], ['produk', 'Produk terjual', 'cup-soda', false], ['rata', 'Rata-rata transaksi', 'chart-column', true]] as $i => [$k, $n, $ikon, $uang])
  <div class="kartu angka-kartu muncul" style="--i:{{ $i }}">
    <span><x-ikon :n="$ikon" s="18"/>{{ $n }}</span><strong>{{ $uang ? rupiah($a[$k]) : number_format($a[$k], 0, ',', '.') }}</strong>
    @php($p = $b[$k] > 0 ? round(($a[$k] - $b[$k]) / $b[$k] * 100) : null)
    <small @class(['naik' => $p > 0, 'turun' => $p < 0])>@if ($p === null) Belum ada pembanding @else @if ($p) <x-ikon :n="$p > 0 ? 'trending-up' : 'trending-down'" s="16"/> @endif {{ $p > 0 ? '+' : '' }}{{ $p }}% dari periode sebelumnya @endif</small>
  </div>
  @endforeach
</div>
