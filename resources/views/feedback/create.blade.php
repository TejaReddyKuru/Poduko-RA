<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Feedback') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900/50 backdrop-blur-xl border border-white/10 overflow-hidden shadow-2xl sm:rounded-[30px] p-10">
                
                @if (session('status'))
                    <div class="mb-6 p-4 bg-green-500/20 border border-green-500/30 text-green-400 rounded-2xl font-bold">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('feedback.store') }}">
                    @csrf {{-- Unit V: CSRF Field --}}

                    <!-- Subject -->
                    <div class="mb-6">
                        <label for="subject" class="block text-slate-400 text-sm font-bold uppercase tracking-widest mb-2">Subject</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" {{-- Unit IV: Old Input --}}
                               class="w-full bg-black/40 border border-white/10 text-white rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
                        @error('subject') {{-- Unit V: Error Messages --}}
                            <p class="text-red-500 text-xs mt-2 italic font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Message -->
                    <div class="mb-6">
                        <label for="message" class="block text-slate-400 text-sm font-bold uppercase tracking-widest mb-2">Message</label>
                        <textarea name="message" id="message" rows="5" 
                                  class="w-full bg-black/40 border border-white/10 text-white rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-xs mt-2 italic font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rating -->
                    <div class="mb-8">
                        <label for="rating" class="block text-slate-400 text-sm font-bold uppercase tracking-widest mb-2">Rating (1-5)</label>
                        <select name="rating" id="rating" 
                                class="w-full bg-black/40 border border-white/10 text-white rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
                            <option value="" disabled selected>Select Rating</option>
                            @for($i=1; $i<=5; $i++)
                                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                            @endfor
                        </select>
                        @error('rating')
                            <p class="text-red-500 text-xs mt-2 italic font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-[0.2em] py-5 rounded-2xl transition-all shadow-lg shadow-indigo-500/20">
                        Submit Feedback
                    </button>
                </form>

                <div class="mt-8 pt-8 border-t border-white/5 flex items-center justify-between text-slate-500 text-xs uppercase tracking-widest">
                    <span>Current URL: {{ url()->current() }}</span> {{-- Unit III: URL Generation --}}
                    <span>Asset: {{ asset('css/app.css') }}</span> {{-- Unit III: Asset URLs --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
