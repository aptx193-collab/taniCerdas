@props(['name'])

@php
    $paths = [
        'home'  => '<path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'leaf'  => '<path d="M20 4C9 4 4 10 4 20c10 0 16-5 16-16z"/>',
        'chart' => '<rect x="4" y="12" width="4" height="8" rx="1"/><rect x="10" y="7" width="4" height="13" rx="1"/><rect x="16" y="3" width="4" height="17" rx="1"/>',
        'user'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0z"/>',
        'plus'  => '<path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>',
        'lahan' => '<rect x="3" y="4" width="18" height="4" rx="1"/><rect x="3" y="10" width="18" height="4" rx="1"/><rect x="3" y="16" width="18" height="4" rx="1"/>',
        'tunas' => '<rect x="11" y="11" width="2" height="10" rx="1"/><path d="M12 12C12 7 8 5 3 5c0 5 3 8 9 7z"/><path d="M12 12c0-5 4-8 9-8 0 5-3 9-9 8z"/>',
        'koin'  => '<path fill-rule="evenodd" d="M12 3a9 9 0 100 18 9 9 0 000-18zm0 3.5a5.5 5.5 0 110 11 5.5 5.5 0 010-11z"/><circle cx="12" cy="12" r="2.2"/>',
    ];
@endphp

<svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'currentColor', 'aria-hidden' => 'true']) }}>{!! $paths[$name] !!}</svg>