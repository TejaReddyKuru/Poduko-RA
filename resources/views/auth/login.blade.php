<x-guest-layout>
    <div class="flex justify-end mb-6">
        <div class="flex bg-slate-800/50 p-1 rounded-xl border border-white/5">
            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 text-xs font-bold rounded-lg transition-all {{ app()->getLocale() == 'en' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white' }}">EN</a>
            <a href="{{ route('lang.switch', 'hi') }}" class="px-3 py-1 text-xs font-bold rounded-lg transition-all {{ app()->getLocale() == 'hi' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white' }}">HI</a>
            <a href="{{ route('lang.switch', 'te') }}" class="px-3 py-1 text-xs font-bold rounded-lg transition-all {{ app()->getLocale() == 'te' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white' }}">TE</a>
        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-slate-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-8">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-slate-400 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-4">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="mt-8 relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-white/10"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-slate-900 text-slate-500 uppercase tracking-widest text-xs">Or continue with</span>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('login.google') }}" class="w-full flex items-center justify-center gap-3 bg-white hover:bg-slate-100 text-slate-900 py-4 rounded-2xl font-bold transition-all shadow-xl shadow-white/5">
                <img src="https://www.google.com/favicon.ico" class="w-5 h-5">
                Google Account
            </a>
        </div>
    </form>

</x-guest-layout>
