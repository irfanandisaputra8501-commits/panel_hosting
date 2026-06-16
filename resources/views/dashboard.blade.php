<x-app-layout>
    <div class="space-y-12">
        <!-- Welcome Header -->
        <div class="relative bg-brand-dark rounded-[3rem] p-10 lg:p-16 text-white overflow-hidden shadow-2xl shadow-slate-900/20">
            <div class="relative z-10 max-w-3xl">
                <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full mb-8 border border-white/10">
                    <span class="w-2 h-2 bg-brand-green rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-100">Portal Pelanggan Aktif</span>
                </div>
                <h1 class="text-4xl lg:text-6xl font-black font-heading mb-6 leading-tight tracking-tight">
                    Hello, <span class="text-brand-blue">{{ explode(' ', auth()->user()->name)[0] }}</span>. <br>Your infrastructure is ready.
                </h1>
                <p class="text-blue-100/60 text-lg font-medium leading-relaxed mb-10 max-w-xl">
                    Pantau kinerja server, kelola domain, dan lunasi tagihan Anda dalam satu dashboard terintegrasi yang didukung teknologi cloud modern.
                </p>
                <div class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('order.index') }}" class="bg-brand-blue text-white px-10 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:scale-105 active:scale-95 shadow-2xl shadow-blue-500/40 transition-all">
                        Launch New Service
                    </a>
                    <a href="{{ route('hostings.index') }}" class="px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-white border border-white/20 hover:bg-white/10 transition-all">
                        View Active Nodes
                    </a>
                </div>
            </div>
            <!-- Decorative Elements -->
            <div class="absolute right-[-10%] top-[-10%] w-[60%] h-[120%] opacity-20 pointer-events-none float-element">
                <svg viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-blue-400 fill-current">
                    <path d="M850.5,595Q840,690,767.5,750T616,810Q537,810,463.5,758T282,706Q174,654,166,552T228,409.5Q298,318,367.5,232.5T512.5,147Q633,147,700,248.5T810,409.5Q877,510,850.5,595Z" />
                </svg>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group bg-white p-10 rounded-[2.5rem] border border-slate-100 flex items-center shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-bl-[100px] -mr-8 -mt-8 transition-all group-hover:scale-110"></div>
                <div class="h-16 w-16 bg-blue-50 text-brand-blue rounded-3xl flex items-center justify-center text-2xl relative z-10 transition-transform group-hover:rotate-12">
                    <i class="fas fa-server"></i>
                </div>
                <div class="ml-8 relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2">Active Services</p>
                    <p class="text-4xl font-black text-slate-800 font-heading">{{ $stats['active_hostings'] }}</p>
                </div>
            </div>
            
            <div class="group bg-white p-10 rounded-[2.5rem] border border-slate-100 flex items-center shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-orange-50/50 rounded-bl-[100px] -mr-8 -mt-8 transition-all group-hover:scale-110"></div>
                <div class="h-16 w-16 bg-orange-50 text-orange-500 rounded-3xl flex items-center justify-center text-2xl relative z-10 transition-transform group-hover:rotate-12">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="ml-8 relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2">Deployments</p>
                    <p class="text-4xl font-black text-slate-800 font-heading">{{ $stats['pending_hostings'] }}</p>
                </div>
            </div>

            <div class="group bg-white p-10 rounded-[2.5rem] border border-slate-100 flex items-center shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-50/50 rounded-bl-[100px] -mr-8 -mt-8 transition-all group-hover:scale-110"></div>
                <div class="h-16 w-16 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center text-2xl relative z-10 transition-transform group-hover:rotate-12">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="ml-8 relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2">Open Invoices</p>
                    <p class="text-4xl font-black text-slate-800 font-heading">{{ $stats['unpaid_invoices'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Recent Hostings -->
            <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                <div class="p-10 pb-6 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="text-xl font-black text-slate-800 font-heading uppercase tracking-tight">Active Infrastructure</h3>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Status dan kesehatan layanan</p>
                    </div>
                    <a href="{{ route('hostings.index') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100 text-slate-400 hover:text-brand-blue hover:scale-110 transition-all">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="p-6 pt-2 flex-1">
                    @forelse($recentHostings as $hosting)
                    <div class="p-6 rounded-[2rem] hover:bg-slate-50 transition-all flex items-center justify-between group cursor-pointer">
                        <div class="flex items-center">
                            <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center group-hover:bg-brand-blue group-hover:text-white transition-all shadow-sm">
                                <i class="fas fa-globe text-xl"></i>
                            </div>
                            <div class="ml-6">
                                <p class="font-black text-slate-800 text-[13px] mb-0.5 tracking-tight group-hover:text-brand-blue transition-colors">{{ $hosting->domain_input }}</p>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $hosting->package->name }} &bull; SSD Node</p>
                            </div>
                        </div>
                        <div class="text-right">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-orange-50 text-orange-600 border-orange-100',
                                    'active' => 'bg-green-50 text-green-600 border-green-100',
                                    'suspended' => 'bg-red-50 text-red-600 border-red-100',
                                ];
                                $st = $statusColors[$hosting->status] ?? 'bg-slate-50 text-slate-400 border-slate-100';
                            @endphp
                            <span class="px-4 py-2 rounded-full text-[9px] font-black tracking-[0.15em] border {{ $st }} uppercase">
                                {{ $hosting->status }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="p-16 text-center">
                        <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-slate-200 text-3xl">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <p class="text-slate-400 text-xs font-black uppercase tracking-widest">No active nodes found</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Invoices -->
            <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                <div class="p-10 pb-6 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="text-xl font-black text-slate-800 font-heading uppercase tracking-tight">Financial Summary</h3>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Riwayat pembayaran & tagihan</p>
                    </div>
                    <a href="{{ route('invoices.index') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100 text-slate-400 hover:text-brand-blue hover:scale-110 transition-all">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="p-6 pt-2 flex-1">
                    @forelse($recentInvoices as $invoice)
                    <div class="p-6 rounded-[2rem] hover:bg-slate-50 transition-all flex items-center justify-between group cursor-pointer">
                        <div class="flex items-center">
                            <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center group-hover:bg-brand-blue group-hover:text-white transition-all shadow-sm">
                                <i class="fas fa-receipt text-xl"></i>
                            </div>
                            <div class="ml-6">
                                <p class="font-black text-slate-800 text-[13px] mb-0.5 tracking-tight group-hover:text-brand-blue transition-colors">#{{ $invoice->invoice_number }}</p>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $invoice->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-800 text-[13px] mb-2">Rp{{ number_format($invoice->amount, 0, ',', '.') }}</p>
                            @php
                                $invStatus = [
                                    'pending' => 'text-orange-500',
                                    'paid' => 'text-green-500',
                                    'waiting_verification' => 'text-blue-500',
                                    'expired' => 'text-red-500',
                                ];
                                $color = $invStatus[$invoice->status] ?? 'text-slate-400';
                            @endphp
                            <span class="text-[9px] font-black tracking-widest uppercase {{ $color }}">
                                {{ str_replace('_', ' ', $invoice->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="p-16 text-center">
                        <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-slate-200 text-3xl">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <p class="text-slate-400 text-xs font-black uppercase tracking-widest">No transaction history</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
