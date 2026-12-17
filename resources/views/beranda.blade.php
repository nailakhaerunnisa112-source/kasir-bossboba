@php
$perKategori = collect($produk)->groupBy('category_id');
$kategori = array_values(array_filter($kategori, fn ($k) => isset($perKategori[$k['id']])));
$aktif = array_column($kategori, 'id');
$jual = collect($produk)->filter(fn ($p) => in_array($p['category_id'], $aktif) && $p['is_available']);
$harga = fn ($p) => count($p['variants']) ? min(array_column($p['variants'], 'price')) : $p['price'];
$minuman = $jual->whereIn('art_type', ['cup', 'boba']);
$rasa = $minuman->filter(fn ($p) => in_array($p['name'], ['Taro Boba Milk', 'Matcha Matchi Boba Milk', 'Strawberry Boba Milk', 'Brown Sugar Boba Milk', 'Blue Mocktail', 'Choco Delight Boba Milk']))->whenEmpty(fn () => $minuman->take(6))->sortByDesc('is_featured')->values();
$andalan = $jual->where('is_featured', true)->take(5)->values();
$mulai = $jual->min($harga);
$pesan = $toko['whatsapp'] ? 'https://wa.me/'.$toko['whatsapp'].'?text='.rawurlencode('Halo BossBoba, saya mau pesan.') : ($toko['instagram'] ? 'https://www.instagram.com/'.$toko['instagram'].'/' : null);
$peta = $toko['maps_url'] ?: 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($toko['store_name'].' Slawi '.$toko['address']);
$faq = array_filter([
  $toko['address'] ? ['The BossBoba.Ind Slawi ada di mana?', $toko['address'].'.'] : null,
  $toko['opening_hours'] ? ['Jam berapa bukanya?', $toko['opening_hours'].'.'] : null,
  ['Bisa duduk di tempat?', 'Bisa. Kamu boleh duduk dulu di tempat atau bawa pulang.'],
  $mulai ? ['Harganya mulai berapa?', 'Mulai '.rupiah($mulai).'. Harga di halaman ini mengikuti data kasir toko. Harga di aplikasi pesan antar bisa berbeda.'] : null,
]);
$judul = $toko['store_name'].' Slawi | Boba, Kopi, Yakult, dan Es Krim';
$desk = 'Minuman boba di Slawi: boba milk, kopi, yakult, smoothie, es krim, dan camilan.'.($mulai ? ' Mulai '.rupiah($mulai).', bisa duduk di tempat.' : '');
$ld = ['@context' => 'https://schema.org', '@type' => 'CafeOrCoffeeShop', 'name' => $toko['store_name'].' Slawi', 'url' => route('beranda'), 'address' => ['@type' => 'PostalAddress', 'streetAddress' => $toko['address'], 'addressLocality' => 'Slawi', 'addressRegion' => 'Jawa Tengah', 'addressCountry' => 'ID']]
  + ($toko['whatsapp'] ? ['telephone' => '+'.$toko['whatsapp']] : []) + ($toko['instagram'] ? ['sameAs' => ['https://www.instagram.com/'.$toko['instagram'].'/']] : []);
@endphp
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $judul }}</title><meta name="description" content="{{ $desk }}"><link rel="canonical" href="{{ route('beranda') }}"><meta name="theme-color" content="#FFF4ED">
<meta property="og:type" content="website"><meta property="og:locale" content="id_ID"><meta property="og:title" content="{{ $judul }}"><meta property="og:description" content="{{ $desk }}"><meta property="og:url" content="{{ route('beranda') }}">
<link rel="icon" href="{{ aset('img/logo.svg') }}" type="image/svg+xml"><link rel="preload" href="{{ asset('fonts/fredoka.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ aset('css/dasar.css') }}"><link rel="stylesheet" href="{{ aset('css/beranda.css') }}">
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script></head>
<body><x-sprite/><a class="lompat" href="#menu">Langsung ke menu</a>
<header class="kop" id="kop"><a class="nama" href="#atas">The BossBoba.Ind</a><nav aria-label="Navigasi"><a href="#menu">Menu</a><a href="#tempat">Tempat</a><a href="#tanya">Tanya jawab</a></nav>@if ($pesan)<a class="tombol" href="{{ $pesan }}" target="_blank" rel="noopener">Pesan sekarang</a>@endif</header>
<main id="atas">
<section class="hero"><div class="kata"><h1>@foreach (explode(' ', $toko['tagline']) as $i => $k)<span><i style="--i:{{ $i }}">{{ $k }}</i></span> @endforeach</h1>
<p>Boba, kopi, yakult, sampai es krim cone di Slawi.@if ($mulai) Mulai {{ rupiah($mulai) }}, dan kamu bisa duduk dulu di tempat.@endif</p>
<div class="rasa" role="group" aria-label="Pilih rasa"><b>Ketuk rasanya, lihat cupnya berubah</b>@foreach ($rasa as $p)<button data-warna="{{ $p['art_color'] }}" data-nama="{{ $p['name'] }}" data-harga="{{ rupiah($harga($p)) }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><i style="background:{{ $p['art_color'] }}"></i>{{ trim(str_replace(['Boba Milk', 'Matchi'], '', $p['name'])) }}</button>@endforeach</div>
<div class="ajak"><a class="tombol besar" href="#menu">Lihat menu</a><a class="tombol garis besar" href="{{ $peta }}" target="_blank" rel="noopener">Kunjungi toko</a></div></div>
<div class="panggung"><div class="tiga-d" id="cup" data-cup3d="{{ $rasa[0]['art_color'] ?? '#C08552' }}"><svg class="cadangan" viewBox="0 0 100 130" style="color:{{ $rasa[0]['art_color'] ?? '#C08552' }}"><use href="#art-boba"/></svg></div>@if ($rasa->count())<p class="label" aria-live="polite"><b id="r-nama">{{ $rasa[0]['name'] }}</b><span class="angka" id="r-harga">{{ rupiah($harga($rasa[0])) }}</span></p>@endif</div></section>

@if ($andalan->count())<section class="andalan"><h2 class="lihat">Racikan andalan</h2><div class="jajar">@foreach ($andalan as $p)<article class="lihat" style="--i:{{ $loop->index }};--w:{{ $p['art_color'] }}"><x-gambar :p="$p"/><h3>{{ $p['name'] }}</h3><p>{{ $p['description'] }}</p><strong class="angka">{{ rupiah($harga($p)) }}</strong></article>@endforeach</div></section>@endif

<section class="menu" id="menu"><h2 class="lihat">Semua menu</h2><div class="tab" role="tablist" aria-label="Kategori menu">@foreach ($kategori as $k)<button role="tab" id="t{{ $loop->index }}" aria-controls="p{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @if (! $loop->first) tabindex="-1" @endif>{{ $k['name'] }}</button>@endforeach</div>
@foreach ($kategori as $k)<div class="panel" role="tabpanel" id="p{{ $loop->index }}" aria-labelledby="t{{ $loop->index }}" @if (! $loop->first) hidden @endif><p class="redup">{{ $k['description'] }}</p><ul>@foreach ($perKategori[$k['id']] as $p)<li @class(['habis' => ! $p['is_available']])><x-gambar :p="$p"/><div><h3>{{ $p['name'] }}</h3><p>{{ $p['description'] }}</p></div><strong class="angka">{{ $p['is_available'] ? (count($p['variants']) ? 'Mulai ' : '').rupiah($harga($p)) : 'Habis' }}</strong></li>@endforeach</ul></div>@endforeach</section>

<section class="tempat" id="tempat"><div class="lihat"><h2>Mampir, duduk, minum.</h2><p>Bisa dinikmati di tempat atau dibawa pulang.</p></div>
<dl class="lihat">@if ($toko['address'])<div><dt><x-ikon n="map-pin"/>Alamat</dt><dd>{{ $toko['address'] }}</dd></div>@endif @if ($toko['opening_hours'])<div><dt><x-ikon n="clock"/>Jam buka</dt><dd>{{ $toko['opening_hours'] }}</dd></div>@endif<a class="tombol" href="{{ $peta }}" target="_blank" rel="noopener">Buka Google Maps</a></dl></section>

<section class="tanya" id="tanya"><h2 class="lihat">Tanya jawab</h2><div>@foreach ($faq as [$q, $a])<details class="lihat" name="faq" @if ($loop->first) open @endif><summary>{{ $q }}<x-ikon n="plus"/></summary><p>{{ $a }}</p></details>@endforeach</div></section>
<section class="tutup"><h2 class="lihat">Haus, Boss?</h2><a class="tombol besar" href="{{ $pesan ?? $peta }}" target="_blank" rel="noopener">{{ $pesan ? 'Pesan sekarang' : 'Kunjungi toko' }}</a></section>
</main>
<footer class="kaki"><b>{{ $toko['store_name'] }}</b>@if ($toko['instagram'])<a href="https://www.instagram.com/{{ $toko['instagram'] }}/" target="_blank" rel="noopener">{{ '@'.$toko['instagram'] }}</a>@endif<a href="{{ route('login') }}" rel="nofollow">Masuk kasir</a><span>Dibuat oleh OKNOVA Studio</span></footer>
<script>
const kop = document.getElementById('kop'); addEventListener('scroll', () => kop.classList.toggle('turun', scrollY > 20), { passive: true });
const cup = document.getElementById('cup'), rasa = [...document.querySelectorAll('[data-warna]')];
rasa.forEach(b => b.onclick = () => { rasa.forEach(x => x.setAttribute('aria-pressed', x === b)); document.getElementById('r-nama').textContent = b.dataset.nama; document.getElementById('r-harga').textContent = b.dataset.harga; cup.dispatchEvent(new CustomEvent('warna', { detail: b.dataset.warna })); cup.querySelector('.cadangan').style.color = b.dataset.warna; });
const tab = [...document.querySelectorAll('[role=tab]')], pilih = t => { tab.forEach(x => { const a = x === t; x.setAttribute('aria-selected', a); x.tabIndex = a ? 0 : -1; document.getElementById(x.getAttribute('aria-controls')).hidden = !a; }); t.parentNode.scrollTo({ left: t.offsetLeft - t.parentNode.offsetLeft - 40, behavior: 'smooth' }); };
tab.forEach((t, i) => { t.onclick = () => pilih(t); t.onkeydown = e => { const d = { ArrowRight: 1, ArrowLeft: -1 }[e.key]; if (d) { const n = tab[(i + d + tab.length) % tab.length]; pilih(n); n.focus({ preventScroll: true }); } }; });
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion:reduce)').matches) { document.documentElement.classList.add('gerak'); const o = new IntersectionObserver(a => a.forEach(e => { if (e.isIntersecting) { e.target.classList.add('tampak'); o.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' }); document.querySelectorAll('.lihat').forEach(x => o.observe(x)); }
</script><script type="module" src="{{ aset('js/cup3d.js') }}"></script></body></html>
