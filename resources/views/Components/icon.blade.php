@props(['name' => 'arrow', 'size' => 18])
@php
$paths = [
    'arrow'    => 'M4 12h15m-6-6 6 6-6 6',
    'diagonal' => 'M6 18 18 6M8 6h10v10',
    'menu'     => 'M4 7h16M4 12h16M4 17h16',
    'close'    => 'm6 6 12 12M18 6 6 18',
    'check'    => 'm5 12 4 4L19 6',
    'chat'     => 'M20.5 11.5a8.5 8.5 0 0 1-12.7 7.4L3 20l1.2-4.6A8.5 8.5 0 1 1 20.5 11.5ZM9 8c.7 3.5 2.4 5.2 6 6l1-1.5m-8-4 1.5-1',
];
@endphp
<svg aria-hidden="true" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" {{ $attributes }}><path d="{{ $paths[$name] }}" /></svg>