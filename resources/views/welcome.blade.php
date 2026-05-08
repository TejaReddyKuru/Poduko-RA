<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/logo.png">
    <title>Poduko Ra | Premium Rest Intelligence</title>
    
    <!-- Tailwind Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        glass: {
                            DEFAULT: 'rgba(255, 255, 255, 0.1)',
                            border: 'rgba(255, 255, 255, 0.2)',
                            dark: 'rgba(0, 0, 0, 0.4)',
                        },
                        accent: {
                            blue: '#3B82F6',
                            purple: '#8B5CF6',
                        }
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-glow {
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-black text-white font-sans antialiased overflow-x-hidden min-h-screen" style="background-image: url('/bg-glass.png'); background-size: cover; background-attachment: fixed; background-position: center;">

    <div class="relative min-h-screen flex flex-col bg-black/40 backdrop-blur-sm">
        <!-- Navigation -->
        <nav class="container mx-auto px-6 py-8 flex justify-between items-center glass sticky top-4 z-50 rounded-[30px] border border-white/10 mx-4">
            <div class="text-3xl font-bold tracking-tight flex items-center gap-3 italic">
                <img src="/logo.png" alt="Logo" class="w-10 h-10 rounded-xl glass border border-white/20">
                <span class="text-glow">Poduko Ra</span>
            </div>
            <div class="flex gap-4 items-center">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-accent-blue/20 border border-accent-blue/30 px-8 py-2.5 font-bold uppercase text-xs tracking-widest rounded-xl hover:bg-accent-blue/40 transition-all shadow-lg">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-2.5 font-bold uppercase text-xs tracking-widest hover:text-accent-blue transition-all">Log in</a>
                        <a href="{{ route('register') }}" class="bg-white/10 border border-white/20 px-8 py-2.5 font-bold uppercase text-xs tracking-widest rounded-xl hover:bg-white/20 transition-all shadow-xl">Register</a>
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-grow container mx-auto px-6 flex flex-col lg:flex-row items-center justify-center gap-20 py-24 relative overflow-hidden">
            <!-- Glow background -->
            <div class="absolute top-1/2 left-0 w-[500px] h-[500px] bg-accent-blue/20 blur-[150px] rounded-full -translate-y-1/2 -ml-64"></div>
            
            <div class="lg:w-1/2 text-center lg:text-left space-y-10 relative z-10">
                <div class="inline-block glass px-6 py-2 rounded-full font-bold uppercase text-[10px] tracking-[0.4em] border border-white/10 text-white/50">
                    The Future of Rest is Here
                </div>
                <h1 class="text-7xl lg:text-8xl font-black leading-tight uppercase tracking-tighter italic">
                    MASTER <br>YOUR <span class="text-accent-blue text-glow">SLEEP</span>
                </h1>
                <p class="text-xl font-medium text-white/60 mb-10 max-w-xl mx-auto lg:mx-0 leading-relaxed uppercase tracking-widest">
                    Traditional trackers are boring. We provide <span class="text-white border-b-2 border-accent-purple pb-1">actionable insights</span> and proven recovery techniques.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="bg-accent-blue/20 border border-accent-blue/30 text-white px-12 py-6 rounded-2xl font-black text-xl uppercase shadow-[0_0_30px_rgba(59,130,246,0.2)] hover:bg-accent-blue/40 transition-all text-center tracking-widest">
                        GET STARTED
                    </a>

                    <a href="#features" class="glass px-12 py-6 rounded-2xl font-black text-xl uppercase hover:bg-white/10 transition-all text-center tracking-widest border border-white/10">
                        EXPLORE
                    </a>
                </div>
                
                <div class="mt-20 flex items-center justify-center lg:justify-start gap-6 text-xs font-bold uppercase tracking-[0.3em] text-white/40">
                    <div class="flex -space-x-3">
                        <div class="w-12 h-12 rounded-full border border-white/20 glass flex items-center justify-center shadow-lg backdrop-blur-md">👤</div>
                        <div class="w-12 h-12 rounded-full border border-white/20 glass flex items-center justify-center shadow-lg backdrop-blur-md">👥</div>
                        <div class="w-12 h-12 rounded-full border border-white/20 glass flex items-center justify-center shadow-lg backdrop-blur-md">⚡</div>
                    </div>
                    <span>JOIN 5,000+ ELITE SLEEPERS</span>
                </div>
            </div>

            <div class="lg:w-1/2 relative">
                <div class="glass border border-white/10 p-10 rounded-[40px] shadow-2xl relative overflow-hidden animate-float">
                    <div class="absolute inset-0 bg-gradient-to-br from-accent-purple/10 to-transparent"></div>
                    <div class="flex justify-between items-center mb-12 border-b border-white/10 pb-8">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-white/30 mb-2">Optimal Rest Rate</p>
                            <p class="text-7xl font-black text-glow">84%</p>
                        </div>
                        <div class="w-20 h-20 glass border border-white/20 rounded-2xl flex items-center justify-center font-bold text-xl italic text-accent-blue shadow-xl">
                            +12%
                        </div>
                    </div>
                    <!-- Mock Chart -->
                    <div class="flex items-end gap-3 h-64 mb-10 border-b border-white/10 pb-2 p-4">
                        <div class="flex-1 bg-white/5 border border-white/10 rounded-t-lg h-[40%] transition-all hover:bg-white/20"></div>
                        <div class="flex-1 bg-accent-blue/30 border border-accent-blue/50 rounded-t-lg h-[60%] shadow-lg"></div>
                        <div class="flex-1 bg-white/5 border border-white/10 rounded-t-lg h-[45%]"></div>
                        <div class="flex-1 bg-accent-purple/30 border border-accent-purple/50 rounded-t-lg h-[85%] shadow-xl"></div>
                        <div class="flex-1 bg-white/5 border border-white/10 rounded-t-lg h-[50%]"></div>
                        <div class="flex-1 bg-accent-blue/40 border border-accent-blue/50 rounded-t-lg h-[75%] shadow-2xl"></div>
                    </div>
                    <div class="p-6 glass-dark border border-white/10 rounded-2xl flex items-center gap-6 shadow-inner">
                        <span class="text-4xl text-glow">💡</span>
                        <p class="text-sm font-bold uppercase tracking-widest text-white/60 leading-relaxed">Screen time reduced by 22%. Your recovery is optimizing.</p>
                    </div>
                </div>
                
                <!-- Floating Elements -->
                <div class="absolute -top-10 -right-10 glass px-6 py-4 font-bold uppercase text-[10px] tracking-widest rounded-2xl border border-white/20 shadow-2xl transform rotate-6 hover:rotate-0 transition-all cursor-pointer backdrop-blur-xl">
                    <span class="text-2xl mr-3">🌬️</span> BREATHE DEEP
                </div>
                <div class="absolute -bottom-10 -left-10 glass-dark px-6 py-4 font-bold uppercase text-[10px] tracking-widest rounded-2xl border border-white/10 shadow-2xl transform -rotate-3 hover:rotate-0 transition-all cursor-pointer text-white/50">
                    <span class="text-2xl mr-3">📊</span> SLEEP DEBT: 0.5H
                </div>
            </div>
        </main>

        <!-- Features Section -->
        <section id="features" class="container mx-auto px-6 py-24 border-t border-white/10 relative z-10">
            <div class="text-center mb-20 space-y-4">
                <h2 class="text-5xl lg:text-6xl font-black uppercase tracking-tighter italic text-glow">Premium <span class="text-accent-purple">Features</span></h2>
                <p class="text-white/50 font-bold uppercase tracking-widest text-sm">Everything you need to optimize your recovery</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass p-10 rounded-[30px] hover:bg-white/10 transition-all duration-300 group cursor-pointer border border-white/10">
                    <div class="w-16 h-16 rounded-2xl bg-accent-blue/20 border border-accent-blue/30 flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform shadow-lg">
                        🧠
                    </div>
                    <h3 class="text-2xl font-bold uppercase tracking-widest mb-4">Neuro-Rest Analytics</h3>
                    <p class="text-white/60 leading-relaxed text-sm font-medium">Deep dive into your REM cycles, light sleep, and deep sleep phases with AI-driven precision.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="glass p-10 rounded-[30px] hover:bg-white/10 transition-all duration-300 group cursor-pointer border border-white/10 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-accent-purple/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-16 h-16 rounded-2xl bg-accent-purple/20 border border-accent-purple/30 flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform relative z-10 shadow-lg">
                        🧘‍♂️
                    </div>
                    <h3 class="text-2xl font-bold uppercase tracking-widest mb-4 relative z-10">AI Therapy Chatbot</h3>
                    <p class="text-white/60 leading-relaxed text-sm font-medium relative z-10">Personalized pre-sleep routines and cognitive behavioral therapy techniques to calm your mind.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass p-10 rounded-[30px] hover:bg-white/10 transition-all duration-300 group cursor-pointer border border-white/10">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform shadow-lg">
                        📖
                    </div>
                    <h3 class="text-2xl font-bold uppercase tracking-widest mb-4">Dream Journaling</h3>
                    <p class="text-white/60 leading-relaxed text-sm font-medium">Log your dreams and waking thoughts. Our AI analyzes patterns to improve your overall well-being.</p>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="border-y border-white/10 bg-white/5 backdrop-blur-md py-16 relative z-10">
            <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-10 text-center">
                <div class="group">
                    <p class="text-5xl font-black text-glow mb-2 group-hover:text-accent-blue transition-colors">98%</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/50">Sleep Quality Improved</p>
                </div>
                <div class="group">
                    <p class="text-5xl font-black text-glow mb-2 group-hover:text-accent-purple transition-colors">1M+</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/50">Nights Analyzed</p>
                </div>
                <div class="group">
                    <p class="text-5xl font-black text-glow mb-2 group-hover:text-accent-blue transition-colors">45m</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/50">Extra Deep Sleep</p>
                </div>
                <div class="group">
                    <p class="text-5xl font-black text-glow mb-2 group-hover:text-accent-purple transition-colors">4.9/5</p>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/50">App Store Rating</p>
                </div>
            </div>
        </section>

        <!-- How it works -->
        <section class="container mx-auto px-6 py-24 relative z-10">
            <div class="text-center mb-20 space-y-4">
                <h2 class="text-5xl lg:text-6xl font-black uppercase tracking-tighter italic text-glow">How It <span class="text-accent-blue">Works</span></h2>
                <p class="text-white/50 font-bold uppercase tracking-widest text-sm">Three steps to optimal performance</p>
            </div>
            
            <div class="flex flex-col md:flex-row gap-12 relative">
                <!-- Connecting Line (hidden on mobile) -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-accent-blue/0 via-white/20 to-accent-purple/0 -translate-y-1/2 z-0"></div>
                
                <div class="flex-1 text-center relative z-10">
                    <div class="w-24 h-24 mx-auto bg-black/60 glass border border-white/20 rounded-full flex items-center justify-center text-2xl font-black italic mb-6 shadow-[0_0_30px_rgba(59,130,246,0.3)]">01</div>
                    <h3 class="text-xl font-bold uppercase tracking-widest mb-3 text-accent-blue">Track</h3>
                    <p class="text-white/60 text-sm leading-relaxed px-4">Simply sleep with your device nearby. Our non-intrusive AI monitors your micro-movements and breathing.</p>
                </div>
                
                <div class="flex-1 text-center relative z-10">
                    <div class="w-24 h-24 mx-auto bg-black/60 glass border border-white/20 rounded-full flex items-center justify-center text-2xl font-black italic mb-6 shadow-[0_0_30px_rgba(255,255,255,0.2)]">02</div>
                    <h3 class="text-xl font-bold uppercase tracking-widest mb-3 text-white">Analyze</h3>
                    <p class="text-white/60 text-sm leading-relaxed px-4">Wake up to a beautifully designed dashboard highlighting your sleep debt and recovery metrics.</p>
                </div>
                
                <div class="flex-1 text-center relative z-10">
                    <div class="w-24 h-24 mx-auto bg-black/60 glass border border-white/20 rounded-full flex items-center justify-center text-2xl font-black italic mb-6 shadow-[0_0_30px_rgba(139,92,246,0.3)]">03</div>
                    <h3 class="text-xl font-bold uppercase tracking-widest mb-3 text-accent-purple">Optimize</h3>
                    <p class="text-white/60 text-sm leading-relaxed px-4">Follow custom-generated protocols and AI therapy sessions to crush your day with peak energy.</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="container mx-auto px-6 py-32 text-center relative z-10">
            <div class="absolute top-1/2 left-1/2 w-[600px] h-[600px] bg-accent-purple/20 blur-[150px] rounded-full -translate-y-1/2 -translate-x-1/2 -z-10"></div>
            <h2 class="text-5xl lg:text-7xl font-black uppercase tracking-tighter italic mb-8">Ready to <span class="text-accent-blue text-glow">Transform?</span></h2>
            <p class="text-xl font-medium text-white/60 mb-12 max-w-2xl mx-auto leading-relaxed uppercase tracking-widest">
                Join thousands of elite performers who have already optimized their recovery.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a href="{{ route('register') }}" class="inline-block bg-white text-black px-12 py-5 rounded-2xl font-black text-lg uppercase shadow-[0_0_40px_rgba(255,255,255,0.3)] hover:scale-105 transition-all text-center tracking-widest border border-white">
                    START FREE TRIAL
                </a>
                <a href="#features" class="inline-block glass px-12 py-5 rounded-2xl font-black text-lg uppercase hover:bg-white/10 transition-all text-center tracking-widest border border-white/20">
                    SEE PRICING
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-white/10 py-12 bg-black/40 backdrop-blur-lg relative z-20 mt-auto">
            <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-2xl font-bold tracking-tight flex items-center gap-3 italic">
                    <img src="/logo.png" alt="Logo" class="w-8 h-8 rounded-lg glass border border-white/20" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMDAgMTAwIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0icmdiYSgyNTUsIDI1NSwgMjU1LCAwLjEpIi8+PC9zdmc+'">
                    <span class="text-glow text-white/80">Poduko Ra</span>
                </div>
                <div class="flex gap-8 text-[10px] font-bold uppercase tracking-[0.2em] text-white/40">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-white transition-colors">Contact Us</a>
                </div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/30">
                    &copy; {{ date('Y') }} Poduko Ra. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
</body>
</html>
