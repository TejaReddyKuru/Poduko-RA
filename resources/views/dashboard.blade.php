<x-app-layout>
    <div class="py-6 min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-8 glass p-8 rounded-3xl border border-white/10 shadow-2xl">
                <div>
                    <h2 class="text-5xl font-extrabold tracking-tight italic text-glow">
                        HELLO, {{ explode(' ', auth()->user()->name)[0] }}!
                    </h2>
                    <p class="text-white/70 font-medium mt-2 text-xl">Your sleep stats are looking <span class="text-accent-blue font-bold">premium</span> today.</p>
                </div>
                <div class="flex gap-4 flex-wrap">
                    @if(!auth()->user()->google_id)
                        <a href="{{ route('login.google') }}" class="glass-card px-6 py-4 font-bold flex items-center gap-3 rounded-2xl hover:bg-white/10 transition-all uppercase tracking-wider text-sm">
                            <img src="https://www.google.com/favicon.ico" class="w-6 h-6">
                            Connect Google Fit
                        </a>
                    @endif
                    <a href="{{ route('sleep-logs.index') }}" class="bg-accent-blue/20 border border-accent-blue/30 px-6 py-4 font-bold rounded-2xl hover:bg-accent-blue/40 transition-all uppercase tracking-wider text-sm shadow-[0_0_20px_rgba(59,130,246,0.3)]">
                        Log Sleep Data
                    </a>
                </div>
            </div>

            <!-- Fitness Overview (Google Fit) -->
            <div class="glass-dark border border-white/5 p-10 rounded-3xl shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-accent-blue/10 blur-[100px] rounded-full -mr-32 -mt-32"></div>
                <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-10">
                    <div class="text-center lg:text-left">
                        <h3 class="text-3xl font-bold text-white flex items-center gap-3 justify-center lg:justify-start uppercase tracking-tight">
                            <span class="glass p-2 rounded-xl border border-white/20">🏃‍♂️</span> {{ __('Fitness Activity') }}
                        </h3>
                        <p class="text-white/50 font-medium mt-2 uppercase tracking-widest text-xs">Synced Live from Google Fit</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-8 w-full lg:w-auto">
                        <div class="glass-card px-10 py-8 rounded-2xl text-center flex-grow">
                            <div class="text-white/40 text-xs font-bold uppercase tracking-widest mb-2">{{ __('Total Steps') }}</div>
                            <div class="text-6xl font-black text-white text-glow">{{ number_format($todayFitness->steps ?? 0) }}</div>
                        </div>
                        <div class="glass px-10 py-8 rounded-2xl border border-white/20 text-center flex-grow shadow-[inset_0_0_20px_rgba(255,255,255,0.05)]">
                            <div class="text-white/40 text-xs font-bold uppercase tracking-widest mb-2">{{ __('Calories') }}</div>
                            <div class="text-6xl font-black text-white text-glow">{{ number_format($todayFitness->calories ?? 0) }}</div>
                        </div>
                    </div>

                    <form action="{{ route('fitness.refresh') }}" method="POST">
                        @csrf
                        <button type="submit" class="glass-card px-8 py-5 rounded-2xl font-bold hover:bg-white/10 transition-all flex items-center gap-3 uppercase tracking-widest text-sm">
                            <span class="text-xl">🔄</span>
                            {{ __('Refresh') }}
                        </button>
                    </form>
                </div>
            </div>


            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card p-8 rounded-3xl">
                    <div class="text-white/40 text-xs font-bold uppercase tracking-widest mb-2">Avg Duration</div>
                    <div class="flex items-end gap-3">
                        <span class="text-6xl font-black text-white text-glow">{{ number_format($averageSleep, 1) }}</span>
                        <span class="text-white/50 font-bold uppercase mb-2">HRS</span>
                    </div>
                    <div class="mt-6 h-3 bg-white/5 rounded-full overflow-hidden border border-white/10">
                        <div class="h-full bg-accent-blue shadow-[0_0_15px_rgba(59,130,246,0.6)] rounded-full" style="width: {{ ($averageSleep / 10) * 100 }}%"></div>
                    </div>
                </div>

                <div class="glass-card p-8 rounded-3xl">
                    <div class="text-white/40 text-xs font-bold uppercase tracking-widest mb-2">Avg Quality</div>
                    <div class="flex items-end gap-3">
                        <span class="text-6xl font-black text-white text-glow">{{ number_format($averageQuality, 1) }}</span>
                        <span class="text-white/50 font-bold uppercase mb-2">/ 5.0</span>
                    </div>
                    <div class="mt-6 flex gap-2">
                        @for($i = 1; $i <= 5; $i++)
                            <div class="h-8 flex-1 rounded-lg border border-white/10 {{ $i <= round($averageQuality) ? 'bg-accent-purple shadow-[0_0_15px_rgba(139,92,246,0.5)]' : 'bg-white/5' }}"></div>
                        @endfor
                    </div>
                </div>

                <div class="bg-accent-purple/20 border border-accent-purple/30 p-8 rounded-3xl shadow-[0_0_30px_rgba(139,92,246,0.2)]">
                    <div class="text-white/40 text-xs font-bold uppercase tracking-widest mb-2">Best Day</div>
                    @if($bestDay)
                        <div class="text-4xl font-black text-white uppercase leading-none tracking-tight">{{ \Carbon\Carbon::parse($bestDay->sleep_date)->format('l') }}</div>
                        <div class="text-xl font-medium text-white/60 mt-1 uppercase">{{ \Carbon\Carbon::parse($bestDay->sleep_date)->format('M d') }}</div>
                        <div class="mt-6 glass px-4 py-3 font-bold text-center rounded-xl uppercase tracking-widest text-sm">
                            {{ $bestDay->duration }}h Sleep
                        </div>
                    @else
                        <div class="text-white/30 font-bold uppercase italic mt-4 text-2xl">No data yet</div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Main Chart -->
                <div class="lg:col-span-2 glass-card p-8 rounded-3xl">
                    <h4 class="text-3xl font-bold uppercase mb-10 tracking-tight italic">{{ __('Sleep Trends & Quality') }}</h4>
                    <div class="h-96 rounded-2xl overflow-hidden p-4">
                        <canvas id="sleepChart"></canvas>
                    </div>
                </div>

                <!-- Actionable Insights -->
                <div class="glass-dark border border-white/5 p-8 rounded-3xl">
                    <h4 class="text-3xl font-bold mb-8 flex items-center gap-3 uppercase italic tracking-tight">
                        <span class="glass p-2 rounded-xl border border-white/20">✨</span> {{ __('Insights') }}
                    </h4>
                    <div class="space-y-6">
                        @forelse($insights as $insight)
                            <div class="p-6 rounded-2xl border border-white/10 glass-card">
                                <div class="flex items-center gap-4 mb-3">
                                    <span class="text-3xl">{{ $insight['icon'] }}</span>
                                    <span class="font-bold uppercase tracking-wide text-lg text-glow">{{ $insight['title'] }}</span>
                                </div>
                                <p class="text-white/70 font-medium leading-relaxed">{{ $insight['text'] }}</p>
                            </div>
                        @empty
                            <div class="text-center py-12 rounded-2xl border border-dashed border-white/20">
                                <div class="text-6xl mb-6 opacity-30">📊</div>
                                <p class="text-white/30 font-bold uppercase">Not enough data!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Wellness Tool: Breathing Exercise -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pb-12">
                <div class="glass border border-white/10 p-10 rounded-3xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-accent-purple/10 to-transparent opacity-50"></div>
                    <div class="relative z-10 text-center">
                        <h4 class="text-4xl font-extrabold text-white mb-3 uppercase tracking-tight italic">Breathe Deep</h4>
                        <p class="text-white/60 font-medium mb-10 uppercase tracking-widest text-sm">Calm your mind. Rule your sleep.</p>
                        
                        <div class="flex flex-col items-center justify-center py-6">
                            <div id="breathing-circle" class="w-64 h-64 rounded-full glass-dark border border-white/10 shadow-[0_0_50px_rgba(255,255,255,0.05)] flex items-center justify-center transition-all duration-1000 ease-in-out">
                                <div id="breathing-inner" class="w-32 h-32 rounded-full bg-accent-blue/30 border border-accent-blue/50 flex items-center justify-center shadow-[0_0_30px_rgba(59,130,246,0.3)] transition-all ease-in-out">
                                    <span id="breathing-text" class="text-white font-bold uppercase tracking-widest text-lg">Start</span>
                                </div>
                            </div>
                            <button id="start-breathing" class="mt-12 glass-card px-12 py-5 rounded-2xl font-bold hover:bg-white/10 transition-all uppercase text-xl tracking-widest border border-white/20">
                                Begin Session
                            </button>
                        </div>
                    </div>
                </div>

                <div class="glass-dark border border-white/5 p-10 rounded-3xl">
                    <h4 class="text-4xl font-bold text-white mb-10 uppercase tracking-tight italic">Pro Advice</h4>
                    <div class="space-y-8">
                        <div class="flex gap-6 items-start">
                            <div class="w-16 h-16 rounded-2xl glass border border-white/20 flex items-center justify-center text-3xl shadow-xl flex-shrink-0">🛁</div>
                            <div>
                                <h5 class="font-bold text-white uppercase text-xl tracking-tight">Keep it Cool</h5>
                                <p class="text-white/60 font-medium mt-1 leading-relaxed">18°C is the sweet spot. Freeze your room for peak recovery.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 items-start">
                            <div class="w-16 h-16 rounded-2xl glass border border-white/20 flex items-center justify-center text-3xl shadow-xl flex-shrink-0">🌞</div>
                            <div>
                                <h5 class="font-bold text-white uppercase text-xl tracking-tight">Sun Rush</h5>
                                <p class="text-white/60 font-medium mt-1 leading-relaxed">15 mins of morning sun resets your clock. Go outside!</p>
                            </div>
                        </div>
                        <div class="flex gap-6 items-start">
                            <div class="w-16 h-16 rounded-2xl glass border border-white/20 flex items-center justify-center text-3xl shadow-xl flex-shrink-0">📖</div>
                            <div>
                                <h5 class="font-bold text-white uppercase text-xl tracking-tight">Brain Dump</h5>
                                <p class="text-white/60 font-medium mt-1 leading-relaxed">Write your worries in the journal. Don't take them to bed.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('sleepChart').getContext('2d');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: [
                        {
                            label: 'DURATION (HRS)',
                            data: {!! json_encode($durations) !!},
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 4,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#FFFFFF',
                            pointBorderColor: '#3B82F6',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 10,
                        },
                        {
                            label: 'QUALITY (1-5)',
                            data: {!! json_encode($qualities) !!},
                            borderColor: '#8B5CF6',
                            backgroundColor: 'rgba(139, 92, 246, 0.1)',
                            borderWidth: 4,
                            yAxisID: 'y1',
                            tension: 0.4,
                            pointBackgroundColor: '#FFFFFF',
                            pointBorderColor: '#8B5CF6',
                            pointBorderWidth: 2,
                            pointRadius: 6,
                            pointHoverRadius: 10,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.05)', lineWidth: 1 },
                            ticks: { color: 'rgba(255, 255, 255, 0.5)', font: { weight: '600', size: 12 } }
                        },
                        y1: {
                            position: 'right',
                            beginAtZero: true,
                            max: 5,
                            grid: { display: false },
                            ticks: { color: 'rgba(139, 92, 246, 0.5)', font: { weight: '600', size: 12 } }
                        },
                        x: {
                            grid: { color: 'rgba(255, 255, 255, 0.05)', lineWidth: 1 },
                            ticks: { color: 'rgba(255, 255, 255, 0.5)', font: { weight: '600', size: 12 } }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: { color: '#FFFFFF', font: { weight: '600', size: 14, family: 'Figtree' } }
                        }
                    }
                }
            });

            // Breathing Timer Logic
            const startBtn = document.getElementById('start-breathing');
            const circle = document.getElementById('breathing-circle');
            const inner = document.getElementById('breathing-inner');
            const text = document.getElementById('breathing-text');
            let isRunning = false;

            const breathingCycle = () => {
                if (!isRunning) return;
                
                // 1. Inhale (4s)
                text.innerText = 'INHALE';
                inner.style.transitionDuration = '4000ms';
                inner.style.transform = 'scale(2)';
                inner.style.backgroundColor = 'rgba(59, 130, 246, 0.4)';
                
                setTimeout(() => {
                    if (!isRunning) return;
                    // 2. Hold (7s)
                    text.innerText = 'HOLD';
                    inner.style.backgroundColor = 'rgba(139, 92, 246, 0.4)';
                    
                    setTimeout(() => {
                        if (!isRunning) return;
                        // 3. Exhale (8s)
                        text.innerText = 'EXHALE';
                        inner.style.transitionDuration = '8000ms';
                        inner.style.transform = 'scale(1)';
                        inner.style.backgroundColor = 'rgba(59, 130, 246, 0.2)';
                        
                        setTimeout(breathingCycle, 8000);
                    }, 7000);
                }, 4000);
            };

            startBtn.addEventListener('click', () => {
                isRunning = !isRunning;
                if (isRunning) {
                    startBtn.innerText = 'STOP SESSION';
                    startBtn.classList.add('bg-red-500/20', 'border-red-500/30');
                    breathingCycle();
                } else {
                    startBtn.innerText = 'BEGIN SESSION';
                    startBtn.classList.remove('bg-red-500/20', 'border-red-500/30');
                    text.innerText = 'START';
                    inner.style.transitionDuration = '500ms';
                    inner.style.transform = 'scale(1)';
                    inner.style.backgroundColor = 'rgba(59, 130, 246, 0.3)';
                }
            });
        });
    </script>
</x-app-layout>

