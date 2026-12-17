@props(['p'])
@if ($p['image_path'])
<img {{ $attributes->class('foto') }} src="{{ foto($p['image_path']) }}" alt="{{ $p['name'] }}" loading="lazy" decoding="async">
@else
<svg {{ $attributes->class('art') }} style="color:{{ $p['art_color'] }}" viewBox="0 0 100 130" role="img" aria-label="{{ $p['name'] }}"><use href="#art-{{ $p['art_type'] }}"/></svg>
@endif
