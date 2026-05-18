<nav x-data="{ open: false }" class="glass border-b border-white/10 sticky top-4 z-50 mx-4 rounded-2xl">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-white font-bold tracking-tight text-xl">
                        <img src="/logo.png" alt="Logo" class="w-10 h-10 rounded-xl glass border border-white/20">
                        <span class="text-glow">Poduko Ra</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('sleep-logs.index')" :active="request()->routeIs('sleep-logs.*')">
                        {{ __('Sleep Logs') }}
                    </x-nav-link>
                    <x-nav-link :href="route('journal.index')" :active="request()->routeIs('journal.*')">
                        {{ __('Journal') }}
                    </x-nav-link>
                    <x-nav-link :href="route('wellness')" :active="request()->routeIs('wellness')">
                        {{ __('Wellness') }}
                    </x-nav-link>
                    <x-nav-link :href="route('chatbot.index')" :active="request()->routeIs('chatbot.*')">
                        {{ __('AI Chat') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- User Actions -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <a href="{{ route('profile.edit') }}" class="glass-card px-4 py-2 text-white font-medium rounded-xl flex items-center gap-2 hover:bg-white/10">
                    <span class="opacity-70">👤</span>
                    {{ Auth::user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500/20 border border-red-500/30 px-4 py-2 text-red-200 font-bold rounded-xl hover:bg-red-500/40 transition-all uppercase text-xs tracking-widest">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl glass text-white hover:bg-white/10 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 glass-dark rounded-b-2xl mt-2 overflow-hidden">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('sleep-logs.index')" :active="request()->routeIs('sleep-logs.*')">
                {{ __('Sleep Logs') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('journal.index')" :active="request()->routeIs('journal.*')">
                {{ __('Journal') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('wellness')" :active="request()->routeIs('wellness')">
                {{ __('Wellness') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('chatbot.index')" :active="request()->routeIs('chatbot.*')">
                {{ __('AI ChatBot') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-6 py-4 mb-2">
                <div class="font-bold text-lg text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-white/50">{{ Auth::user()->email }}</div>
            </div>

            <div class="space-y-1 px-4 pb-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="glass">
                    {{ __('Profile Settings') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 bg-red-500/20 text-red-200 font-bold uppercase rounded-xl border border-red-500/30">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
