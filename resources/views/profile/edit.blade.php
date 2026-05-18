<x-app-layout>
    <div class="py-6 min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            <div class="px-4 sm:px-0">
                <h2 class="text-4xl font-black italic tracking-tight text-glow">{{ __('Account Settings') }}</h2>
                <p class="mt-2 text-white/50 font-medium uppercase tracking-widest text-xs">Manage your profile, security, and account preferences.</p>
            </div>

            <!-- Profile Info -->
            <div class="p-8 glass border border-white/10 rounded-3xl shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-accent-blue/10 blur-[80px] rounded-full"></div>
                <div class="max-w-xl relative z-10">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        <span class="glass p-2 rounded-xl border border-white/20">👤</span>
                        Profile Information
                    </h3>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Language Preferences -->
            <div class="p-8 glass border border-white/10 rounded-3xl shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-500/10 blur-[80px] rounded-full"></div>
                <div class="max-w-xl relative z-10">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        <span class="glass p-2 rounded-xl border border-white/20">🌐</span>
                        {{ __('Language Settings') }}
                    </h3>
                    <p class="text-white/50 text-sm mb-6">Select your preferred language for the application interface.</p>
                    <div class="flex gap-4">
                        <a href="{{ route('lang.switch', 'en') }}" class="flex-1 text-center py-4 rounded-2xl font-bold transition-all border {{ app()->getLocale() == 'en' ? 'bg-indigo-600 border-indigo-500 text-white shadow-[0_0_20px_rgba(79,70,229,0.3)]' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10' }}">
                            English
                        </a>
                        <a href="{{ route('lang.switch', 'hi') }}" class="flex-1 text-center py-4 rounded-2xl font-bold transition-all border {{ app()->getLocale() == 'hi' ? 'bg-indigo-600 border-indigo-500 text-white shadow-[0_0_20px_rgba(79,70,229,0.3)]' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10' }}">
                            हिन्दी
                        </a>
                        <a href="{{ route('lang.switch', 'te') }}" class="flex-1 text-center py-4 rounded-2xl font-bold transition-all border {{ app()->getLocale() == 'te' ? 'bg-indigo-600 border-indigo-500 text-white shadow-[0_0_20px_rgba(79,70,229,0.3)]' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10' }}">
                            తెలుగు
                        </a>
                    </div>
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-8 glass border border-white/10 rounded-3xl shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-accent-purple/10 blur-[80px] rounded-full"></div>
                <div class="max-w-xl relative z-10">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        <span class="glass p-2 rounded-xl border border-white/20">🔒</span>
                        Security
                    </h3>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="p-8 bg-red-500/5 border border-red-500/10 rounded-3xl shadow-2xl">
                <div class="max-w-xl">
                    <h3 class="text-xl font-bold text-red-400 mb-6 flex items-center gap-3">
                        <span class="bg-red-500/20 p-2 rounded-xl border border-red-500/20">⚠️</span>
                        Danger Zone
                    </h3>
                    <p class="text-sm text-red-200/50 mb-6 font-medium">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
