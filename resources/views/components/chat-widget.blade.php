@php
    $setting = \App\Models\Setting::first();
    $wa_number = $setting->whatsapp_number ?? '628123456789';
    $wa_message = $setting->whatsapp_message ?? 'Halo IrfanHosting, saya ingin bertanya tentang paket hosting.';
@endphp

<div x-data="{ 
    open: false, 
    messages: [], 
    newMessage: '',
    loading: false,
    fetchMessages() {
        @auth
        fetch('/chat/messages')
            .then(res => res.json())
            .then(data => {
                this.messages = data;
                this.$nextTick(() => { this.scrollToBottom() });
            });
        @endauth
    },
    sendMessage() {
        @auth
        if (!this.newMessage.trim()) return;
        this.loading = true;
        fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: this.newMessage })
        })
        .then(res => res.json())
        .then(data => {
            this.newMessage = '';
            this.fetchMessages();
            this.loading = false;
        });
        @else
        window.location.href = '{{ route('login') }}';
        @endauth
    },
    scrollToBottom() {
        const container = this.$refs.chatContainer;
        if (container) container.scrollTop = container.scrollHeight;
    }
}" x-init="@auth setInterval(() => { if(open) fetchMessages() }, 5000); fetchMessages(); @endauth">
    
    <!-- Floating Button Container -->
    <div class="fixed bottom-6 right-6 flex flex-col space-y-4 z-50">
        <!-- Live Chat Button -->
        <button @click="open = !open; if(open) fetchMessages()" 
           class="bg-brand-blue text-white w-14 h-14 rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-transform group relative order-1">
            <i class="fas" :class="open ? 'fa-times' : 'fa-comments text-2xl'"></i>
            <span class="absolute right-16 bg-white text-gray-800 px-3 py-1 rounded shadow-lg text-sm font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Live Chat Support
            </span>
        </button>

        <!-- WhatsApp Button -->
        <a href="https://wa.me/{{ $wa_number }}?text={{ urlencode($wa_message) }}" target="_blank"
           class="bg-[#25D366] text-white w-14 h-14 rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-transform group relative order-2">
            <i class="fab fa-whatsapp text-3xl"></i>
            <span class="absolute right-16 bg-white text-gray-800 px-3 py-1 rounded shadow-lg text-sm font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                WhatsApp
            </span>
        </a>
    </div>

    <!-- Chat Window -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90 translate-y-10"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-90 translate-y-10"
         class="fixed bottom-24 right-6 w-96 max-w-[calc(100vw-3rem)] bg-white rounded-[2rem] shadow-2xl border border-slate-100 overflow-hidden z-50 flex flex-col h-[500px]"
         @click.away="open = false" x-cloak>
        
        <!-- Header -->
        <div class="bg-brand-blue p-6 text-white flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-headset"></i>
                </div>
                <div>
                    <h5 class="font-black text-xs uppercase tracking-widest">Support Chat</h5>
                    <p class="text-[9px] font-bold text-blue-100 uppercase mt-0.5">Admin is online</p>
                </div>
            </div>
            <button @click="open = false" class="opacity-50 hover:opacity-100 transition-opacity">
                <i class="fas fa-times"></i>
            </button>
        </div>

        @auth
        <!-- Messages Area (Authenticated) -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50/50" x-ref="chatContainer">
            <template x-for="msg in messages" :key="msg.id">
                <div class="flex" :class="msg.sender.role === 'admin' ? 'justify-start' : 'justify-end'">
                    <div class="max-w-[80%] p-4 rounded-3xl text-xs" 
                         :class="msg.sender.role === 'admin' ? 'bg-white text-slate-700 rounded-bl-none shadow-sm' : 'bg-brand-blue text-white rounded-br-none shadow-md'">
                        <p x-text="msg.message"></p>
                        <span class="block text-[8px] mt-2 opacity-50 font-bold" x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                    </div>
                </div>
            </template>
            <div x-show="messages.length == 0" class="h-full flex flex-col items-center justify-center text-center opacity-30">
                <i class="fas fa-comments text-4xl mb-4"></i>
                <p class="text-[10px] font-black uppercase tracking-widest">No messages yet. <br>Say hi to Admin!</p>
            </div>
        </div>
        @else
        <!-- Guest View -->
        <div class="flex-1 flex flex-col items-center justify-center p-10 text-center space-y-6">
            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl text-slate-200">
                <i class="fas fa-lock"></i>
            </div>
            <div>
                <h6 class="text-sm font-black text-slate-800 uppercase tracking-tight">Login Diperlukan</h6>
                <p class="text-[10px] text-slate-400 font-medium italic mt-2 leading-relaxed">
                    Silakan login terlebih dahulu untuk memulai percakapan langsung dengan Admin kami.
                </p>
            </div>
            <a href="{{ route('login') }}" class="w-full py-4 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-blue transition-colors">
                Login Sekarang
            </a>
        </div>
        @endauth

        @auth
        <!-- Input Area -->
        <div class="p-4 bg-white border-t border-slate-100">
            <form @submit.prevent="sendMessage" class="flex items-center space-x-2">
                <input type="text" x-model="newMessage" placeholder="Type message..." 
                       class="flex-1 bg-slate-50 border-none rounded-2xl px-5 py-3 text-xs font-bold outline-none focus:ring-2 focus:ring-brand-blue/20 transition-all">
                <button type="submit" :disabled="loading" class="w-10 h-10 bg-brand-blue text-white rounded-2xl flex items-center justify-center hover:scale-105 active:scale-95 transition-all disabled:opacity-50">
                    <i class="fas fa-paper-plane" x-show="!loading"></i>
                    <i class="fas fa-circle-notch animate-spin" x-show="loading"></i>
                </button>
            </form>
        </div>
        @endauth
    </div>
</div>
