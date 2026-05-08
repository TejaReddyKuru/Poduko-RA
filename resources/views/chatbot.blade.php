<x-app-layout>
    <div class="py-6 min-h-screen text-white">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="glass border border-white/10 shadow-2xl flex flex-col h-[800px] relative rounded-[40px] overflow-hidden">
                
                <!-- Chat Header / Mode Selector -->
                <div class="p-8 border-b border-white/10 flex flex-col md:flex-row items-center justify-between gap-6 bg-white/5 backdrop-blur-xl">
                    <div class="flex items-center space-x-5">
                        <div id="mode-icon" class="p-4 glass border border-white/20 rounded-2xl shadow-xl text-white">
                            <i data-lucide="brain-circuit" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-white uppercase tracking-tight italic text-glow" id="mode-title">Therapy Mode</h3>
                            <p class="text-xs font-medium text-white/50 uppercase tracking-[0.2em]" id="mode-desc">Your mental health companion.</p>
                        </div>
                    </div>
                    
                    <div class="flex bg-black/40 p-1.5 border border-white/10 rounded-2xl">
                        <button onclick="setMode('therapy')" id="btn-therapy" class="px-6 py-2.5 font-bold uppercase text-xs tracking-widest transition-all duration-300 rounded-xl bg-white/10 text-white border border-white/20 shadow-lg">
                            Therapy
                        </button>
                        <button onclick="setMode('fitness')" id="btn-fitness" class="px-6 py-2.5 font-bold uppercase text-xs tracking-widest transition-all duration-300 text-white/40 hover:text-white">
                            Fitness
                        </button>
                    </div>
                </div>

                <!-- Chat Messages Area -->
                <div id="chat-container" class="flex-1 overflow-y-auto p-8 space-y-8 bg-black/10 custom-scrollbar">
                    <!-- Welcome Message -->
                    <div class="flex items-start space-x-4 bot-msg">
                        <div class="flex-shrink-0 w-12 h-12 glass border border-white/20 rounded-xl flex items-center justify-center text-white font-black shadow-lg">AI</div>
                        <div class="glass-card p-6 border border-white/10 rounded-2xl max-w-[85%] text-white font-medium text-lg leading-relaxed shadow-xl">
                            Hello! I'm your AI wellness companion. Ready to optimize your recovery or explore your mindfulness today?
                        </div>
                    </div>
                </div>

                <!-- Typing Indicator -->
                <div id="typing-indicator" class="hidden px-8 py-4 bg-white/5 border-t border-white/10 backdrop-blur-sm">
                    <div class="flex items-center space-x-4 text-white/50 font-bold uppercase italic text-xs tracking-widest">
                        <div class="flex space-x-2">
                            <div class="w-2.5 h-2.5 bg-accent-blue rounded-full animate-bounce"></div>
                            <div class="w-2.5 h-2.5 bg-accent-purple rounded-full animate-bounce [animation-delay:0.2s]"></div>
                            <div class="w-2.5 h-2.5 bg-accent-blue rounded-full animate-bounce [animation-delay:0.4s]"></div>
                        </div>
                        <span>Processing neural insights...</span>
                    </div>
                </div>

                <!-- Chat Input Area -->
                <div class="p-8 border-t border-white/10 bg-white/5 backdrop-blur-xl">
                    <form id="chat-form" class="relative flex gap-4">
                        <input type="text" id="message-input" autocomplete="off" placeholder="SHARE YOUR THOUGHTS..." 
                               class="flex-1 bg-black/50 border border-white/10 text-white font-medium py-5 px-8 rounded-2xl focus:ring-2 focus:ring-accent-blue focus:outline-none transition-all text-xl placeholder-white/20">
                        <button type="submit" class="bg-accent-blue/20 border border-accent-blue/30 text-white px-10 rounded-2xl font-bold uppercase text-lg hover:bg-accent-blue/40 transition-all flex items-center gap-3 shadow-[0_0_20px_rgba(59,130,246,0.2)]">
                            <i data-lucide="send" class="w-6 h-6"></i>
                            <span class="tracking-widest">SEND</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .user-msg { flex-direction: row-reverse; }
        .user-msg .content { 
            background: rgba(139, 92, 246, 0.1); 
            color: white; 
            border: 1px solid rgba(139, 92, 246, 0.3); 
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.1);
        }
        .user-msg .avatar { margin-left: 1rem; margin-right: 0; background: rgba(59, 130, 246, 0.2); }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
    </style>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        let currentMode = 'therapy';
        let chatHistory = [];
        const chatContainer = document.getElementById('chat-container');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const typingIndicator = document.getElementById('typing-indicator');

        function setMode(mode) {
            currentMode = mode;
            const title = document.getElementById('mode-title');
            const desc = document.getElementById('mode-desc');
            const iconDiv = document.getElementById('mode-icon');
            const btnTherapy = document.getElementById('btn-therapy');
            const btnFitness = document.getElementById('btn-fitness');

            if (mode === 'therapy') {
                title.innerText = 'Therapy Mode';
                desc.innerText = 'Your mental health companion.';
                iconDiv.innerHTML = '<i data-lucide="brain-circuit" class="w-8 h-8"></i>';
                btnTherapy.className = 'px-6 py-2.5 font-bold uppercase text-xs tracking-widest transition-all duration-300 rounded-xl bg-white/10 text-white border border-white/20 shadow-lg';
                btnFitness.className = 'px-6 py-2.5 font-bold uppercase text-xs tracking-widest transition-all duration-300 text-white/40 hover:text-white';
            } else {
                title.innerText = 'Fitness Coach';
                desc.innerText = 'High-energy training expert.';
                iconDiv.innerHTML = '<i data-lucide="dumbbell" class="w-8 h-8"></i>';
                btnFitness.className = 'px-6 py-2.5 font-bold uppercase text-xs tracking-widest transition-all duration-300 rounded-xl bg-white/10 text-white border border-white/20 shadow-lg';
                btnTherapy.className = 'px-6 py-2.5 font-bold uppercase text-xs tracking-widest transition-all duration-300 text-white/40 hover:text-white';
            }
            lucide.createIcons();
            
            appendMessage('bot', `Switched to **${mode.toUpperCase()}** mode. How can I help you with your ${mode} journey?`);
        }

        function appendMessage(role, text) {
            const msgDiv = document.createElement('div');
            msgDiv.className = `flex items-start space-x-4 animate-fade-in ${role === 'user' ? 'user-msg' : ''}`;
            
            const avatarHtml = role === 'user' 
                ? '<div class="avatar flex-shrink-0 w-12 h-12 glass border border-white/20 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">ME</div>'
                : `<div class="avatar flex-shrink-0 w-12 h-12 glass border border-white/20 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">AI</div>`;
            
            const contentHtml = `<div class="content p-6 border border-white/10 rounded-2xl max-w-[85%] font-medium text-lg leading-relaxed ${role === 'user' ? '' : 'glass-card text-white shadow-xl'}">
                ${text.replace(/\n/g, '<br>')}
            </div>`;

            msgDiv.innerHTML = role === 'user' ? contentHtml + avatarHtml : avatarHtml + contentHtml;
            chatContainer.appendChild(msgDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            appendMessage('user', message);
            messageInput.value = '';
            typingIndicator.classList.remove('hidden');
            chatContainer.scrollTop = chatContainer.scrollHeight;

            try {
                const response = await fetch('{{ route("chatbot.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: message,
                        mode: currentMode,
                        history: chatHistory
                    })
                });

                const data = await response.json();
                typingIndicator.classList.add('hidden');

                if (data.reply) {
                    appendMessage('bot', data.reply);
                    chatHistory.push({ role: 'user', content: message });
                    chatHistory.push({ role: 'assistant', content: data.reply });
                    
                    if (chatHistory.length > 20) chatHistory = chatHistory.slice(-20);
                } else {
                    const errorMsg = data.error || 'Unknown error occurred.';
                    appendMessage('bot', `**Error:** ${errorMsg}`);
                }
            } catch (error) {
                typingIndicator.classList.add('hidden');
                appendMessage('bot', '**Network Error:** Could not reach the AI core. Please check your connection.');
            }
        });
    </script>
</x-app-layout>
