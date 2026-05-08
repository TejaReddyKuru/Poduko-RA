@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-base text-slate-300 mb-2']) }}>


    {{ $value ?? $slot }}
</label>
