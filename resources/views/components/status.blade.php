@props(['s'])
<span class="lencana {{ $s }}">{{ ['selesai' => 'Selesai', 'menunggu' => 'Menunggu', 'batal' => 'Batal'][$s] ?? $s }}</span>
