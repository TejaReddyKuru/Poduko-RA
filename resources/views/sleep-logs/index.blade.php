<x-app-layout>
    <div class="py-6 min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            
            <!-- Header -->
            <div class="flex justify-between items-center glass p-6 rounded-3xl border border-white/10 shadow-2xl">
                <h2 class="text-4xl font-bold tracking-tight italic text-glow">
                    Sleep History
                </h2>
                <a href="{{ route('dashboard') }}" class="glass-card px-6 py-3 font-bold uppercase text-xs tracking-widest rounded-xl hover:bg-white/10 transition-all flex items-center gap-2 border border-white/20">
                    <span>←</span> Back
                </a>
            </div>

            <!-- Log New Sleep Card -->
            <div class="glass border border-white/10 shadow-2xl p-10 rounded-3xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-accent-blue/10 blur-[80px] rounded-full"></div>
                <h3 class="text-3xl font-bold text-white mb-10 flex items-center gap-3 uppercase italic tracking-tight relative z-10">
                    <span class="glass p-2 rounded-xl border border-white/20">➕</span>
                    Log New Entry
                </h3>
                
                <form action="{{ route('sleep-logs.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    @csrf
                    <div class="space-y-2">
                        <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Sleep Date</label>
                        <input type="date" name="sleep_date" required class="w-full bg-black/50 border border-white/10 rounded-xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-blue focus:outline-none transition-all text-white">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Duration (h)</label>
                        <input type="number" step="0.1" name="duration" required placeholder="7.5" class="w-full bg-black/50 border border-white/10 rounded-xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-blue focus:outline-none transition-all text-white placeholder-white/20">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Quality (1-5)</label>
                        <select name="quality" required class="w-full bg-black/50 border border-white/10 rounded-xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-blue focus:outline-none transition-all text-white appearance-none">
                            <option value="1" class="bg-gray-900">1 - Poor</option>
                            <option value="2" class="bg-gray-900">2 - Fair</option>
                            <option value="3" class="bg-gray-900">3 - Good</option>
                            <option value="4" class="bg-gray-900">4 - Very Good</option>
                            <option value="5" class="bg-gray-900">5 - Excellent</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold uppercase tracking-widest text-white/50 ml-1">Screen Time (h)</label>
                        <input type="number" step="0.1" name="screen_time" placeholder="2.0" class="w-full bg-black/50 border border-white/10 rounded-xl font-medium py-4 px-6 focus:ring-2 focus:ring-accent-blue focus:outline-none transition-all text-white placeholder-white/20">
                    </div>
                    <div class="md:col-span-4 flex justify-end pt-4">
                        <button type="submit" class="bg-accent-blue/20 border border-accent-blue/30 text-white font-bold uppercase py-5 px-12 text-lg rounded-2xl shadow-[0_0_20px_rgba(59,130,246,0.2)] hover:bg-accent-blue/40 transition-all active:scale-95 tracking-widest">
                            Save Entry
                        </button>
                    </div>
                </form>
            </div>

            <!-- History Table -->
            <div class="glass-dark border border-white/5 shadow-2xl overflow-hidden rounded-3xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="glass border-b border-white/10 text-white text-xs font-bold uppercase tracking-[0.2em]">
                                <th class="px-8 py-6">Date</th>
                                <th class="px-8 py-6">Duration</th>
                                <th class="px-8 py-6">Quality</th>
                                <th class="px-8 py-6">Screen</th>
                                <th class="px-8 py-6">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($sleepLogs as $log)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="px-8 py-8">
                                        <div class="font-bold text-2xl tracking-tight">{{ \Carbon\Carbon::parse($log->sleep_date)->format('M d') }}</div>
                                        <div class="text-xs font-medium uppercase text-white/40 tracking-wider mt-1">{{ \Carbon\Carbon::parse($log->sleep_date)->format('l') }}</div>
                                    </td>
                                    <td class="px-8 py-8">
                                        <span class="text-4xl font-black text-glow">{{ $log->duration }}</span>
                                        <span class="text-sm font-bold text-white/50 ml-1 uppercase">h</span>
                                    </td>
                                    <td class="px-8 py-8">
                                        <div class="flex gap-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <div class="w-3 h-10 rounded-full border border-white/10 {{ $i <= $log->quality ? ($log->quality >= 4 ? 'bg-accent-blue shadow-[0_0_10px_rgba(59,130,246,0.5)]' : ($log->quality >= 3 ? 'bg-accent-purple shadow-[0_0_10px_rgba(139,92,246,0.5)]' : 'bg-red-500/50')) : 'bg-white/5' }}"></div>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="px-8 py-8 text-2xl font-bold text-white/70">
                                        {{ $log->screen_time ?? '0' }}<span class="text-xs ml-1 text-white/30">H</span>
                                    </td>
                                    <td class="px-8 py-8">
                                        @if($log->duration >= 7 && $log->quality >= 4)
                                            <span class="bg-accent-blue/20 border border-accent-blue/30 px-4 py-2 font-bold uppercase tracking-widest text-[10px] rounded-lg text-accent-blue shadow-[0_0_15px_rgba(59,130,246,0.2)]">Optimal</span>
                                        @elseif($log->duration < 6)
                                            <span class="bg-red-500/20 border border-red-500/30 px-4 py-2 font-bold uppercase tracking-widest text-[10px] rounded-lg text-red-200">Low Rest</span>
                                        @else
                                            <span class="bg-accent-purple/20 border border-accent-purple/30 px-4 py-2 font-bold uppercase tracking-widest text-[10px] rounded-lg text-accent-purple">Moderate</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-8 glass-dark">
                    {{ $sleepLogs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

