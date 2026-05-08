<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-8 py-4 bg-accent-blue/20 border border-accent-blue/30 rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-accent-blue/40 focus:outline-none transition ease-in-out duration-150 shadow-[0_0_20px_rgba(59,130,246,0.2)] active:scale-95']) }}>
    {{ $slot }}
</button>
