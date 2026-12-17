@extends('layouts.app')
@section('judul', 'Pengguna')
@section('aksi')<button class="tombol" id="baru" @disabled(! $bisaTambah)><x-ikon n="plus" s="18"/>Tambah pengguna</button>@endsection
@section('isi')
@unless ($bisaTambah)<div class="catatan"><x-ikon n="triangle-alert"/><span>Isi SUPABASE_SECRET_KEY di file .env supaya akun bisa dibuat dari sini. Tanpa itu, buat akunnya di Supabase (Authentication, Users), lalu aktifkan di daftar ini.</span></div>@endunless
<section class="kartu"><div class="gulir"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>@foreach ($pengguna as $u)<tr><td><b>{{ $u['full_name'] }}</b>{{ $u['id'] === session('user.id') ? ' (kamu)' : '' }}</td><td>{{ $u['email'] }}</td><td>{{ ucfirst($u['role']) }}</td><td><span class="lencana {{ $u['is_active'] ? 'ya' : 'habis' }}">{{ $u['is_active'] ? 'Aktif' : 'Nonaktif' }}</span></td><td><div class="aksi"><button class="bulat" data-ubah="{{ $loop->index }}" aria-label="Ubah {{ $u['full_name'] }}" title="Ubah"><x-ikon n="pencil" s="18"/></button></div></td></tr>@endforeach</tbody></table></div></section>
<dialog id="form"><div class="dkepala"><h2></h2><button class="bulat" data-tutup aria-label="Tutup"><x-ikon n="x"/></button></div><form class="disi" method="post" autocomplete="off">@csrf<input type="hidden" name="_method" value="post">
<label class="isian">Nama lengkap<input name="full_name" required minlength="2" maxlength="80"></label><label class="isian">Email<input type="email" name="email" required maxlength="190"></label>
<label class="isian"><span id="l-pw"></span><input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" @disabled(! $bisaTambah)><small>Minimal 8 karakter.</small></label>
<label class="isian">Role<select name="role"><option value="kasir">Kasir</option><option value="admin">Admin</option></select></label><label class="saklar"><input type="checkbox" name="is_active" value="1">Akun aktif (boleh masuk)</label>
<div class="dkaki"><button type="button" class="tombol garis" data-tutup>Batal</button><button class="tombol">Simpan pengguna</button></div></form></dialog>
@endsection
@push('js')<script>
const A = @json($pengguna), D = $('#form'), F = $('form', D), U = @json(route('pengguna'));
function buka(u) { F.reset(); $('h2', D).textContent = u ? 'Ubah pengguna' : 'Tambah pengguna'; F.action = u ? U + '/' + u.id : U; F._method.value = u ? 'put' : 'post'; F.full_name.value = u?.full_name ?? ''; F.email.value = u?.email ?? ''; F.email.disabled = !!u; F.role.value = u?.role ?? 'kasir'; F.is_active.checked = u ? u.is_active : true; F.is_active.closest('label').hidden = !u; F.password.required = !u; $('#l-pw').textContent = u ? 'Password baru (kosongkan kalau tidak diganti)' : 'Password'; D.showModal(); }
$('#baru').onclick = () => buka(); $$('[data-ubah]').forEach(b => b.onclick = () => buka(A[b.dataset.ubah]));
</script>@endpush
