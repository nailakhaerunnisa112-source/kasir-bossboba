@php($admin = session('user.role') === 'admin')
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#35170E">
<title>@yield('judul') | Kasir BossBoba</title>
<link rel="icon" href="{{ aset('img/logo.svg') }}" type="image/svg+xml">
<link rel="preload" href="{{ asset('fonts/plus-jakarta-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ aset('css/dasar.css') }}"><link rel="stylesheet" href="{{ aset('css/aplikasi.css') }}">
</head>
<body>
<script>try{const c=localStorage.getItem('ciut');if(c==='1'||(c===null&&(innerWidth<1240||@json(request()->routeIs('kasir'))&&innerWidth<1500)))document.body.classList.add('ciut')}catch{}</script>
<x-sprite/>
<div class="rangka">
  <aside class="sisi" id="sisi">
    <a class="merek" href="{{ route($admin ? 'dashboard' : 'kasir') }}"><img src="{{ aset('img/logo.svg') }}" alt="" width="38" height="38"><span>BossBoba.Ind</span></a>
    <nav aria-label="Menu utama">
      @foreach ([
        ['dashboard', 'layout-dashboard', 'Dashboard', true], ['kasir', 'shopping-cart', 'Kasir', false], ['transaksi', 'receipt-text', 'Transaksi', false],
        ['riwayat', 'history', 'Riwayat', false], ['produk', 'cup-soda', 'Produk', true], ['kategori', 'tags', 'Kategori', true], ['stok', 'boxes', 'Stok', true],
        ['laporan', 'chart-column', 'Laporan', true], ['pengguna', 'users', 'Pengguna', true], ['pengaturan', 'settings', 'Pengaturan', true],
      ] as [$rute, $ikon, $nama, $khusus])
        @if ($admin || ! $khusus)
        <a href="{{ route($rute) }}" title="{{ $nama }}" @class(['aktif' => request()->routeIs($rute)]) @if (request()->routeIs($rute)) aria-current="page" @endif><x-ikon :n="$ikon"/><span>{{ $nama }}</span></a>
        @endif
      @endforeach
    </nav>
    <div class="saya">
      <p>{{ session('user.full_name') }}<small>{{ $admin ? 'Admin' : 'Kasir' }}</small></p>
      <form method="post" action="{{ route('logout') }}">@csrf<button title="Keluar"><x-ikon n="log-out"/><span>Keluar</span></button></form>
    </div>
  </aside>
  <div class="tirai" data-sisi></div>
  @hasSection('penuh') @yield('penuh') @else
  <main class="utama">
    <header class="atas"><button class="bulat menu" data-sisi aria-label="Buka atau ciutkan menu"><x-ikon n="menu"/></button><h1>@yield('judul')</h1>@yield('aksi')</header>
    @if ($errors->any())<div class="catatan merah" role="alert"><x-ikon n="circle-alert"/><div>@foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div></div>@endif
    @yield('isi')
  </main>
  @endif
</div>
<div class="kabar" id="kabar" role="status" aria-live="polite" popover="manual"></div>
<template id="ikon-ok"><x-ikon n="circle-check"/></template><template id="ikon-error"><x-ikon n="circle-alert"/></template>
<script src="{{ aset('js/aplikasi.js') }}"></script>
@foreach (['ok', 'error'] as $j) @if (session($j))<script>kabar(@json(session($j)), @json($j))</script>@endif @endforeach
@stack('js')
</body>
</html>
