@props(['r', 'rute'])
<div class="saring">
  <div class="pil">@foreach (App\Support\Rentang::PILIHAN as $k => $n)<a href="{{ route($rute, $k === 'khusus' ? ['rentang' => $k, 'dari' => $r->dari->toDateString(), 'sampai' => $r->sampai->toDateString()] : ['rentang' => $k]) }}" @class(['aktif' => $r->pilihan === $k])>{{ $n }}</a>@endforeach</div>
  @if ($r->pilihan === 'khusus')
  <form><input type="hidden" name="rentang" value="khusus"><input type="date" name="dari" value="{{ $r->dari->toDateString() }}" aria-label="Dari tanggal"><input type="date" name="sampai" value="{{ $r->sampai->toDateString() }}" aria-label="Sampai tanggal"><button class="tombol kecil">Terapkan</button></form>
  @endif
</div>
