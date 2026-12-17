@extends('layouts.app')
@section('judul', 'Kategori')
@section('aksi')<button class="tombol" id="baru"><x-ikon n="plus" s="18"/>Tambah kategori</button>@endsection
@section('isi')
<section class="kartu"><div class="gulir"><table><thead><tr><th class="kanan">Urutan</th><th>Nama</th><th>Keterangan</th><th class="kanan">Produk</th><th>Status</th><th></th></tr></thead><tbody>
@foreach ($kategori as $k)<tr><td class="kanan angka">{{ $k['sort_order'] }}</td><td><b>{{ $k['name'] }}</b></td><td class="redup">{{ $k['description'] }}</td><td class="kanan angka">{{ $jumlah[$k['id']] ?? 0 }}</td><td><span class="lencana {{ $k['is_active'] ? 'ya' : '' }}">{{ $k['is_active'] ? 'Aktif' : 'Nonaktif' }}</span></td>
<td><div class="aksi"><button class="bulat" data-ubah="{{ $loop->index }}" aria-label="Ubah {{ $k['name'] }}" title="Ubah"><x-ikon n="pencil" s="18"/></button><form method="post" action="{{ route('kategori.hapus', $k['id']) }}" data-tanya="Hapus kategori {{ $k['name'] }}?">@csrf @method('delete')<button class="bulat bahaya" aria-label="Hapus {{ $k['name'] }}" title="Hapus"><x-ikon n="trash-2" s="18"/></button></form></div></td></tr>@endforeach
</tbody></table></div></section>
<dialog id="form"><div class="dkepala"><h2></h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div><form class="disi" method="post">@csrf<input type="hidden" name="_method" value="post">
<label class="isian">Nama kategori<input name="name" required maxlength="60"></label><label class="isian">Keterangan<input name="description" maxlength="200"></label><label class="isian">Urutan<input type="number" name="sort_order" min="0" max="999" required></label>
<label class="saklar"><input type="checkbox" name="is_active" value="1">Aktif (tampil di kasir dan website)</label><div class="dkaki"><button type="button" class="tombol garis" data-tutup>Batal</button><button class="tombol">Simpan kategori</button></div></form></dialog>
@endsection
@push('js')<script>
const K = @json($kategori), D = $('#form'), F = $('form', D), U = @json(route('kategori'));
function buka(k) { F.reset(); $('h2', D).textContent = k ? 'Ubah kategori' : 'Tambah kategori'; F.action = k ? U + '/' + k.id : U; F._method.value = k ? 'put' : 'post'; F.elements.name.value = k?.name ?? ''; F.description.value = k?.description ?? ''; F.sort_order.value = k?.sort_order ?? K.length + 1; F.is_active.checked = k ? k.is_active : true; D.showModal(); }
$('#baru').onclick = () => buka(); $$('[data-ubah]').forEach(b => b.onclick = () => buka(K[b.dataset.ubah]));
</script>@endpush
