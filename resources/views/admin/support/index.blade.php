@extends('layouts.admin')

@section('content')
<div class="space-y-8" x-data="{ 
    conversations: [],
    fetchList() {
        fetch('{{ route('admin.support.index') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => {
                this.conversations = data;
            });
    }
}" x-init="fetchList(); setInterval(() => fetchList(), 5000);">
    
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Support Center</h2>
            <p class="text-slate-500 font-medium italic">Kelola bantuan langsung dan percakapan dengan pengguna.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Conversations List -->
        <div class="lg:col-span-1 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col h-[700px]">
            <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Active Conversations</h3>
            </div>
            <div class="flex-1 overflow-y-auto">
                <template x-for="convo in conversations" :key="convo.id">
                    <a :href="'/admin/support/' + convo.id" class="block p-6 hover:bg-slate-50 transition-all border-b border-slate-50"
                       :class="'{{ request()->route('conversation')->id ?? 0 }}' == convo.id ? 'bg-blue-50/50 border-l-4 border-l-brand-blue' : ''">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-brand-blue font-black shadow-sm" x-text="convo.user.name.substring(0, 1).toUpperCase()">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline">
                                    <h4 class="font-black text-slate-800 truncate text-sm" x-text="convo.user.name"></h4>
                                    <span class="text-[8px] font-bold text-slate-400 uppercase" x-text="convo.time_ago"></span>
                                </div>
                                <p class="text-[10px] text-slate-500 truncate mt-1 flex justify-between items-center">
                                    <span x-text="convo.last_message || 'No messages'"></span>
                                    <template x-if="convo.unread_count > 0">
                                        <span class="bg-brand-blue text-white text-[8px] px-1.5 py-0.5 rounded-full font-black ml-2" x-text="convo.unread_count"></span>
                                    </template>
                                </p>
                            </div>
                        </div>
                    </a>
                </template>
                
                <div x-show="conversations.length == 0" class="p-20 text-center">
                    <i class="fas fa-comments text-4xl text-slate-100 mb-4"></i>
                    <p class="text-xs font-bold text-slate-300 uppercase tracking-widest">No active chats</p>
                </div>
            </div>
        </div>

        <!-- Chat Area Placeholder -->
        <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col items-center justify-center text-center p-20">
            <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center text-slate-200 text-3xl mb-8">
                <i class="fas fa-headset"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tight mb-4">Support Dashboard</h3>
            <p class="text-slate-400 text-sm font-medium max-w-sm leading-relaxed italic">
                Pilih percakapan dari daftar di samping untuk mulai membantu pengguna secara langsung melalui aplikasi.
            </p>
        </div>
    </div>
</div>
@endsection
