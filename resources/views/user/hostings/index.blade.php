<x-app-layout>
    <div class="space-y-10">
        <!-- Banner/Breadcrumb -->
        <div class="bg-white p-8 md:p-12 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 font-heading tracking-tight uppercase">My Service Portfolios</h2>
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mt-1 italic">Total {{ $hostings->total() }} Instance Aktif Dalam Jaringan</p>
            </div>
            <a href="{{ route('order.index') }}" class="bg-brand-blue text-white px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-2xl shadow-blue-500/20 hover:scale-105 active:scale-95 transition-all">
                <i class="fas fa-plus mr-2"></i> Deploy New Node
            </a>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @forelse($hostings as $hosting)
            <div class="group bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-2xl hover:shadow-slate-200/50 transition-all flex flex-col">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                    <div class="p-4 bg-white text-brand-blue rounded-2xl group-hover:bg-brand-blue group-hover:text-white transition-all shadow-sm border border-slate-100">
                        <i class="fas fa-microchip text-xl"></i>
                    </div>
                    @php
                        $statusStyles = [
                            'pending' => 'bg-orange-50 text-orange-600 border-orange-100',
                            'active' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            'suspended' => 'bg-rose-50 text-rose-600 border-rose-100',
                        ];
                        $st = $statusStyles[$hosting->status] ?? 'bg-slate-50 text-slate-400 border-slate-100';
                    @endphp
                    <span class="px-4 py-2 rounded-full text-[9px] font-black tracking-widest uppercase border {{ $st }}">
                        {{ $hosting->status }}
                    </span>
                </div>
                
                <div class="p-8 flex flex-col flex-1">
                    <h3 class="text-xl font-black text-slate-800 mb-1 font-heading group-hover:text-brand-blue transition-colors">{{ $hosting->domain_input }}</h3>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-8">{{ $hosting->package->name }} &bull; Enterprise Plan</p>
                    
                    <div class="space-y-4 mb-auto">
                        <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-50 group-hover:border-blue-50 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-check text-[10px] text-slate-300 mr-3"></i>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Provisioned</span>
                            </div>
                            <span class="text-[11px] font-black text-slate-700 italic">{{ $hosting->start_date ? \Carbon\Carbon::parse($hosting->start_date)->format('d M Y') : 'Waiting...' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-50 group-hover:border-blue-50 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-hourglass-half text-[10px] text-slate-300 mr-3"></i>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Renewal</span>
                            </div>
                            <span class="text-[11px] font-black text-slate-700 italic">{{ $hosting->expired_date ? \Carbon\Carbon::parse($hosting->expired_date)->format('d M Y') : 'Waiting...' }}</span>
                        </div>
                    </div>

                    <div class="mt-10">
                        @if($hosting->status === 'active')
                        <a href="{{ route('hostings.show', $hosting) }}" class="flex items-center justify-center w-full bg-slate-800 text-white font-black text-[10px] uppercase tracking-[0.2em] py-5 rounded-2xl hover:bg-brand-blue hover:scale-105 active:scale-95 shadow-xl shadow-slate-200/50 transition-all">
                            Manage Credentials <i class="fas fa-chevron-right ml-3 text-[8px]"></i>
                        </a>
                        @elseif($hosting->status === 'pending')
                        <div class="flex items-center justify-center space-x-3 bg-orange-50/50 border border-orange-100 py-4 rounded-2xl text-orange-500 italic">
                            <span class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></span>
                            <span class="text-[10px] font-black uppercase tracking-widest">Menunggu Aktivasi</span>
                        </div>
                        @else
                        <div class="flex items-center justify-center space-x-3 bg-rose-50/50 border border-rose-100 py-4 rounded-2xl text-rose-500 italic">
                            <i class="fas fa-exclamation-triangle text-xs mr-2"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Service Suspended</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full p-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100">
                <div class="w-32 h-32 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-8 text-slate-200">
                    <i class="fas fa-inbox text-5xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-2 font-heading uppercase tracking-tight">Belum Ada Node Aktif</h3>
                <p class="text-slate-400 text-sm font-medium mb-10 max-w-sm mx-auto">Anda belum memiliki layanan hosting yang terdaftar. Ayo mulai dengan paket unggulan kami.</p>
                <a href="{{ route('order.index') }}" class="bg-brand-blue text-white px-12 py-5 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-2xl shadow-blue-500/30 hover:scale-105 transition-all inline-block">
                    Jelajahi Paket Cloud
                </a>
            </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $hostings->links() }}
        </div>
    </div>
</x-app-layout>
