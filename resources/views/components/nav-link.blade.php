@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-4 py-2 bg-white/20 text-sm font-bold uppercase tracking-wider text-white rounded-lg backdrop-blur-md border border-white/30 shadow-lg transition duration-150 ease-in-out'
            : 'inline-flex items-center px-4 py-2 text-sm font-medium uppercase tracking-wider text-white/70 hover:text-white hover:bg-white/10 rounded-lg transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
