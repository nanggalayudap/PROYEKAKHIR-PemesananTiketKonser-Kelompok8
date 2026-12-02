@php
    $hasHeight = preg_match('/\bh-(?:\d+|\[[^\]]+\]|auto|full|screen|fit|min|max)\b/', $attributes->get('class', '')) === 1;
@endphp
<img
    src="{{ asset('images/EVENTRA-logo.svg') }}"
    alt="EVENTRA"
    {{ $attributes->merge(['class' => ($hasHeight ? '' : 'h-10 ') . 'w-auto object-contain select-none']) }}
/>
