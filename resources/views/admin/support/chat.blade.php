@extends('layouts.admin')

@section('content')
<div class="space-y-8" x-data="{ 
    messages: [], 
    conversations: [],
    newMessage: '',
    loading: false,
    fetchList() {
        fetch('{{ route('admin.support.index') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => {
                this.conversations = data;
            });
    },
    fetchMessages() {
        fetch('{{ route('chat.messages') }}?user_id={{ $conversation->user_id }}')
            .then(res => res.json())
            .then(data => {
                const hadNew = data.length > this.messages.length;
                this.messages = data;
                if(hadNew) this.$nextTick(() => { this.scrollToBottom() });
            });
    },
    sendMessage() {
        if (!this.newMessage.trim()) return;
        this.loading = true;
        fetch('{{ route('admin.support.send') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ 
                message: this.newMessage,
                user_id: {{ $conversation->user_id }}
            })
        })
        .then(res => res.json())
        .then(data => {
            this.newMessage = '';
            this.fetchMessages();
            this.fetchList();
            this.loading = false;
        });
    },
    scrollToBottom() {
        const container = this.$refs.chatContainer;
        if (container) container.scrollTop = container.scrollHeight;
    }
}" x-init="fetchList(); fetchMessages(); setInterval(() => { fetchMessages(); fetchList(); }, 3000);">
    
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Support Room</h2>
            <p class="text-slate-500 font-medium italic">Balas pesan dari {{ $conversation->user->name }} secara real-time.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Conversations List (Real-time) -->
        <div class="lg:col-span-1 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col h-[700px]">
            <div class="p-8 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Conversations</h3>
                <a href="{{ route('admin.support.index') }}" class="text-[10px] font-black text-brand-blue uppercase">Full View</a>
            </div>
            <div class="flex-1 overflow-y-auto">
                <template x-for="convo in conversations" :key="convo.id">
                    <a :href="'/admin/support/' + convo.id" class="block p-4 hover:bg-slate-50 transition-all border-b border-slate-50"
                       :class="'{{ $conversation->id }}' == convo.id ? 'bg-blue-50/50 border-l-4 border-l-brand-blue' : ''">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white rounded-xl border border-slate-100 flex items-center justify-center text-brand-blue font-black shadow-sm text-xs" x-text="convo.user.name.substring(0, 1).toUpperCase()">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline">
                                    <h4 class="font-black text-slate-800 truncate text-[11px]" x-text="convo.user.name"></h4>
                                    <span class="text-[7px] font-bold text-slate-400 uppercase" x-text="convo.time_ago"></span>
                                </div>
                                <p class="text-[9px] text-slate-500 truncate flex justify-between items-center">
                                    <span x-text="convo.last_message || '...'"></span>
                                    <template x-if="convo.unread_count > 0 && convo.id != '{{ $conversation->id }}'">
                                        <span class="bg-brand-blue text-white text-[7px] px-1 py-0.5 rounded-full font-black ml-2" x-text="convo.unread_count"></span>
                                    </template>
                                </p>
                            </div>
                        </div>
                    </a>
                </template>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col h-[700px]">
            <!-- Header -->
            <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/20">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-brand-blue text-white rounded-xl flex items-center justify-center font-black shadow-lg shadow-blue-500/20">
                        {{ strtoupper(substr($conversation->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm">{{ $conversation->user->name }}</h4>
                        <p class="text-[10px] font-bold text-brand-green uppercase mt-0.5">Active Session</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <div class="w-2 h-2 bg-brand-green rounded-full animate-pulse"></div>
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Real-time Enabled</span>
                </div>
            </div>

            <!-- Messages -->
            <div class="flex-1 overflow-y-auto p-10 space-y-6 bg-slate-50/20" x-ref="chatContainer">
                <template x-for="msg in messages" :key="msg.id">
                    <div class="flex" :class="msg.sender.role === 'admin' ? 'justify-end' : 'justify-start'">
                        <div class="max-w-[70%] p-5 rounded-3xl text-sm transition-all" 
                             :class="msg.sender.role === 'admin' ? 'bg-brand-blue text-white rounded-br-none shadow-xl shadow-blue-500/10' : 'bg-white text-slate-700 rounded-bl-none border border-slate-100 shadow-sm'">
                            <p class="font-medium leading-relaxed" x-text="msg.message"></p>
                            <span class="block text-[8px] mt-2 opacity-50 font-black uppercase" x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Input -->
            <div class="p-8 border-t border-slate-100">
                <form @submit.prevent="sendMessage" class="flex space-x-4">
                    <input type="text" x-model="newMessage" placeholder="Ketik balasan untuk {{ $conversation->user->name }}..." 
                           class="flex-1 bg-slate-100 border-none rounded-2xl px-8 py-5 text-sm font-black outline-none focus:ring-4 focus:ring-brand-blue/10 transition-all placeholder:text-slate-300">
                    <button type="submit" :disabled="loading" class="bg-slate-900 text-white px-10 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-slate-900/10 hover:bg-brand-blue hover:shadow-blue-500/20 active:scale-95 transition-all disabled:opacity-50">
                        <span x-show="!loading">Send Message</span>
                        <i class="fas fa-circle-notch animate-spin" x-show="loading"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
