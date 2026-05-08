@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-black/50 border border-white/10 focus:ring-2 focus:ring-accent-blue focus:outline-none rounded-xl font-medium text-white placeholder-white/20 px-6 py-4 w-full transition-all']) }}>


