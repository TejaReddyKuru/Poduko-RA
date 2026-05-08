<x-app-layout>
    <div class="py-6 min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            
            <!-- Quick Entry Form -->
            <div class="glass border border-white/10 shadow-2xl p-8 rounded-3xl relative overflow-hidden">
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-accent-purple/10 blur-[80px] rounded-full"></div>
                <h3 class="text-2xl font-bold text-accent-purple mb-8 flex items-center gap-3 italic tracking-tight relative z-10">
                    <span class="glass p-2 rounded-xl border border-white/20">✍️</span>
                    How are you feeling today?
                </h3>
                
                <form action="{{ route('journal.store') }}" method="POST" class="space-y-8 relative z-10">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Entry Date</label>
                            <input type="date" name="entry_date" required class="w-full bg-black/50 border border-white/10 rounded-xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-purple focus:outline-none transition-all text-white">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Current Mood</label>
                            <select name="mood" required class="w-full bg-black/50 border border-white/10 rounded-xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-purple focus:outline-none transition-all text-white appearance-none">
                                <option value="Calm" class="bg-gray-900">😌 Calm</option>
                                <option value="Happy" class="bg-gray-900">😊 Happy</option>
                                <option value="Anxious" class="bg-gray-900">😰 Anxious</option>
                                <option value="Tired" class="bg-gray-900">😴 Tired</option>
                                <option value="Energetic" class="bg-gray-900">⚡ Energetic</option>
                                <option value="Stressed" class="bg-gray-900">😖 Stressed</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Daily Reflection</label>
                        <textarea name="content" rows="4" required placeholder="What's on your mind? How did you sleep after yesterday's activities?" class="w-full bg-black/50 border border-white/10 rounded-2xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-purple focus:outline-none transition-all text-white placeholder-white/20"></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-accent-purple/20 border border-accent-purple/30 text-white font-bold uppercase py-4 px-10 rounded-xl shadow-[0_0_20px_rgba(139,92,246,0.2)] hover:bg-accent-purple/40 transition-all active:scale-95 tracking-widest text-sm">
                            Save Reflection
                        </button>
                    </div>
                </form>
            </div>

            <!-- Journal Timeline -->
            <div class="space-y-8">
                <h3 class="text-2xl font-bold text-white/80 px-2 flex items-center gap-3 italic tracking-tight">
                    <span class="text-xl">🕰️</span> Past Reflections
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($entries as $entry)
                        <div class="glass-card border border-white/5 shadow-xl p-8 rounded-3xl relative overflow-hidden group">
                            <div class="absolute top-0 left-0 w-1.5 h-full bg-accent-purple/50 group-hover:bg-accent-purple transition-all"></div>
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <span class="bg-accent-purple/20 text-accent-purple px-3 py-1 rounded-full font-bold uppercase text-[10px] tracking-[0.2em] border border-accent-purple/30">{{ $entry->mood }}</span>
                                    <h4 class="text-xl font-bold text-white mt-3 tracking-tight">{{ \Carbon\Carbon::parse($entry->entry_date)->format('F d, Y') }}</h4>
                                </div>
                                <span class="text-white/30 text-xs font-medium uppercase tracking-widest">{{ $entry->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-white/70 leading-relaxed italic font-medium">
                                "{{ $entry->content }}"
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $entries->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
