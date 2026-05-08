@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-3 bg-white/20 text-start text-base font-bold uppercase text-white rounded-xl border border-white/30 backdrop-blur-md transition duration-150 ease-in-out'
            : 'block w-full px-4 py-3 text-start text-base font-medium uppercase text-white/70 hover:text-white hover:bg-white/10 rounded-xl transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
