@if (count($daftar))
<div class="gulir"><table>
<thead><tr><th>Nomor</th><th>Waktu</th><th>Kasir</th>@empty($ringkas)<th class="kanan">Item</th>@endempty<th>Metode</th><th class="kanan">Total</th><th>Status</th>@empty($ringkas)<th></th>@endempty</tr></thead>
<tbody>@foreach ($daftar as $t)<tr>
<td class="rapat"><a class="nomor angka" href="{{ route('transaksi.detail', $t['id']) }}">{{ $t['trx_number'] }}</a></td>
<td class="rapat">{{ waktu($t['created_at'], empty($ringkas) ? 'j M Y, H.i' : 'j M, H.i') }}</td><td>{{ $t['cashier_name'] }}</td>
@empty($ringkas)<td class="kanan angka">{{ $t['item_count'] }}</td>@endempty
<td>{{ $t['payment_method'] === 'qris' ? 'QRIS' : 'Tunai' }}</td><td class="kanan angka rapat"><b>{{ rupiah($t['total']) }}</b></td><td><x-status :s="$t['status']"/></td>
@empty($ringkas)<td><div class="aksi"><a class="bulat" href="{{ route('transaksi.detail', $t['id']) }}" aria-label="Detail {{ $t['trx_number'] }}" title="Detail"><x-ikon n="eye" s="18"/></a>@if ($t['status'] === 'selesai')<a class="bulat" href="{{ route('transaksi.struk', $t['id']) }}" aria-label="Struk {{ $t['trx_number'] }}" title="Struk"><x-ikon n="printer" s="18"/></a>@endif</div></td>@endempty
</tr>@endforeach</tbody></table></div>
@else
<div class="kosong"><svg class="art" viewBox="0 0 100 130" style="color:#F5B58E"><use href="#art-cup"/></svg><b>Belum ada transaksi</b>{{ $kosong ?? 'Transaksi akan muncul di sini.' }}</div>
@endif
