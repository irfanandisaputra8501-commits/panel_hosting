@extends('layouts.admin')

@section('header', 'Manage Hostings')

@section('content')
<div x-data="{ 
    openModal: false, 
    hostingData: {},
    selectedItems: [],
    selectAll: false,
    
    toggleAll() {
        this.selectAll = !this.selectAll;
        const checkboxes = document.querySelectorAll('.row-checkbox');
        if (this.selectAll) {
            this.selectedItems = Array.from(checkboxes).map(el => el.value);
        } else {
            this.selectedItems = [];
        }
    },

    viewHosting(hosting) {
        this.hostingData = hosting;
        this.openModal = true;
    }
}">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 px-2">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Hosting Accounts</h2>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase tracking-widest">Active Services & Credentials</p>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        
        <!-- Navigation & Actions Bar -->
        <div class="p-8 border-b border-slate-50 flex flex-col xl:flex-row justify-between items-center gap-8 bg-slate-50/30">
            <div class="flex flex-wrap items-center gap-6 w-full xl:w-auto">
                <!-- Search Bar -->
                <form action="{{ route('admin.hostings.index') }}" method="GET" class="relative group flex-1 md:flex-none">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari domain atau user..." 
                    class="pl-12 pr-6 py-3.5 bg-white border border-slate-100 rounded-2xl focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-bold text-slate-600 text-xs w-full md:w-80 shadow-sm">
                </form>

                <!-- Bulk Action Indicator -->
                <div x-show="selectedItems.length > 0" 
                     x-transition:enter="transition ease-out duration-300"
                     class="flex items-center space-x-3 pl-6 border-l-2 border-brand-blue/20">
                    <div class="bg-brand-blue/10 text-brand-blue px-4 py-2 rounded-xl border border-brand-blue/20">
                        <span class="text-[10px] font-black uppercase tracking-widest"><span x-text="selectedItems.length"></span> Terpilih</span>
                    </div>

                    <form id="bulk-suspend-hostings" action="{{ route('admin.hostings.bulk-suspend') }}" method="POST" class="inline">
                        @csrf
                        <template x-for="id in selectedItems" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <button type="button" @click="confirmDelete('bulk-suspend-hostings', 'Semua hosting yang terpilih akan disuspend!')" class="bg-red-500 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:scale-105 transition-all shadow-lg shadow-red-500/20">
                            Suspend Massal
                        </button>
                    </form>

                    <button @click="selectedItems = []; selectAll = false" class="text-slate-400 hover:text-slate-600 text-[10px] font-black uppercase tracking-widest px-3">
                        Batal
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-6 w-full xl:w-auto justify-between xl:justify-end border-t xl:border-t-0 pt-6 xl:pt-0 border-slate-100">
                <!-- Data Counter -->
                <div class="hidden sm:block">
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Showing <span class="text-slate-700 font-black">{{ $hostings->firstItem() ?? 0 }} - {{ $hostings->lastItem() ?? 0 }}</span> of <span class="text-slate-700 font-black">{{ $hostings->total() }}</span></p>
                </div>

                <!-- Per Page Selector -->
                <div class="flex items-center bg-white border border-slate-100 rounded-2xl px-5 py-2 shadow-sm border-b-2 border-b-slate-100">
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest mr-4">Display:</span>
                    <select onchange="window.location.href = '{{ route('admin.hostings.index') }}?per_page=' + this.value + '&search={{ urlencode($search) }}'" 
                            class="bg-transparent border-none text-[12px] font-black text-slate-700 focus:ring-0 cursor-pointer p-0 pr-4">
                        @foreach([10, 25, 50, 100] as $count)
                            <option value="{{ $count }}" {{ $perPage == $count ? 'selected' : '' }}>{{ $count }} Data</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/80 text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-6 w-10">
                            <input type="checkbox" @click="toggleAll()" :checked="selectAll" class="rounded-md border-slate-200 text-brand-blue focus:ring-brand-blue/20 w-5 h-5 transition-all cursor-pointer">
                        </th>
                        <th class="px-8 py-6">User</th>
                        <th class="px-8 py-6">Package</th>
                        <th class="px-8 py-6">Domain</th>
                        <th class="px-8 py-6">Status</th>
                        <th class="px-8 py-6">Invoice</th>
                        <th class="px-8 py-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($hostings as $hosting)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6 text-xs w-10 border-b border-slate-50">
                            <input type="checkbox" x-model="selectedItems" value="{{ $hosting->id }}" class="row-checkbox rounded-md border-slate-200 text-brand-blue focus:ring-brand-blue/20 w-5 h-5 cursor-pointer">
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            <div class="font-black text-slate-800 text-[13px]">{{ $hosting->user->name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $hosting->user->email }}</div>
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50 text-slate-600 font-bold text-[13px] italic">{{ $hosting->package->name }}</td>
                        <td class="px-8 py-6 border-b border-slate-50 font-mono text-[11px] text-brand-blue font-black uppercase tracking-widest">{{ $hosting->domain_input }}</td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                                    'active' => 'bg-green-50 text-green-600 border-green-100',
                                    'suspended' => 'bg-red-50 text-red-600 border-red-100',
                                ];
                            @endphp
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $statusColors[$hosting->status] ?? 'bg-slate-50 text-slate-400 border-slate-100' }}">
                                {{ $hosting->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            @if($hosting->invoice)
                                <div class="text-[11px] font-black text-slate-700 italic">#{{ $hosting->invoice->invoice_number }}</div>
                                <span class="text-[9px] font-black uppercase tracking-widest {{ $hosting->invoice->status === 'paid' ? 'text-green-500' : 'text-orange-500' }}">
                                    {{ $hosting->invoice->status }}
                                </span>
                            @else
                                <span class="text-slate-300 italic text-[11px]">N/A</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            <div class="flex items-center justify-center space-x-3">
                                @if($hosting->status === 'pending')
                                    @if($hosting->invoice && $hosting->invoice->status === 'paid')
                                        <form id="activate-hosting-{{ $hosting->id }}" action="{{ route('admin.hostings.activate', $hosting) }}" method="POST">
                                            @csrf
                                            <button type="button" @click="confirmDelete('activate-hosting-{{ $hosting->id }}', 'Hosting ini akan segera diaktifkan!')" class="bg-brand-blue text-white px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:scale-110 active:scale-90 transition-all shadow-lg shadow-blue-500/20">
                                                ACTIVATE
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-300 text-[10px] font-black uppercase tracking-widest italic tracking-tight">WAITING PAYMENT</span>
                                    @endif
                                @else
                                    <button @click="viewHosting({{ json_encode($hosting->load('user', 'package')) }})" class="w-10 h-10 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:bg-slate-200 hover:text-slate-600 transition-all group-hover:scale-110 active:scale-90">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <form id="suspend-hosting-{{ $hosting->id }}" action="{{ route('admin.hostings.suspend', $hosting) }}" method="POST">
                                        @csrf
                                        <button type="button" @click="confirmDelete('suspend-hosting-{{ $hosting->id }}', 'Status akun hosting ini akan diubah!')" class="w-10 h-10 {{ $hosting->status === 'suspended' ? 'bg-green-50 text-green-500 hover:bg-green-500 hover:text-white' : 'bg-red-50 text-red-500 hover:bg-red-500 hover:text-white' }} rounded-xl flex items-center justify-center transition-all shadow-sm group-hover:scale-110 active:scale-90">
                                            <i class="fas {{ $hosting->status === 'suspended' ? 'fa-play text-xs' : 'fa-pause text-xs' }}"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-12 text-center text-slate-400 font-bold">Tidak ada data ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-50">
            {{ $hostings->links() }}
        </div>
    </div>

    <!-- View Modal -->
    <div x-show="openModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm px-4 flex items-center justify-center"
         x-cloak>
        
        <div @click.away="openModal = false" 
             x-show="openModal"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95"
             class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-white/20">
            
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Detail Akun Hosting</h3>
                    <p class="text-slate-400 text-[11px] font-bold mt-1 uppercase" x-text="hostingData.domain_input"></p>
                </div>
                <button @click="openModal = false" class="text-slate-300 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="p-10 space-y-8 max-h-[70vh] overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Hosting Credentials -->
                    <div class="space-y-6">
                        <h4 class="text-[10px] font-black text-brand-blue uppercase tracking-widest border-b border-blue-50 pb-2 italic">AKSES HOSTING</h4>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Username</label>
                            <input type="text" readonly :value="hostingData.hosting_username" class="w-full bg-slate-50 border-none rounded-2xl text-[13px] font-black text-slate-800 p-4 italic">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Password</label>
                            <input type="text" readonly :value="hostingData.hosting_password" class="w-full bg-slate-50 border-none rounded-2xl text-[13px] font-black text-slate-800 p-4 italic">
                        </div>
                    </div>

                    <!-- Database Credentials -->
                    <div class="space-y-6">
                        <h4 class="text-[10px] font-black text-purple-500 uppercase tracking-widest border-b border-purple-50 pb-2 italic">AKSES DATABASE</h4>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">DB Name</label>
                            <input type="text" readonly :value="hostingData.db_name" class="w-full bg-slate-50 border-none rounded-2xl text-[13px] font-black text-slate-800 p-4 italic">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">DB User</label>
                            <input type="text" readonly :value="hostingData.db_username" class="w-full bg-slate-50 border-none rounded-2xl text-[13px] font-black text-slate-800 p-4 italic">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">DB Pass</label>
                            <input type="text" readonly :value="hostingData.db_password" class="w-full bg-slate-50 border-none rounded-2xl text-[13px] font-black text-slate-800 p-4 italic">
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50/80 rounded-3xl p-8 border border-slate-100 grid grid-cols-2 gap-6 b-2 border-b-slate-100">
                    <div>
                        <span class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Paket Layanan</span>
                        <span class="text-sm font-black text-slate-800 uppercase italic tracking-tight" x-text="hostingData.package ? hostingData.package.name : ''"></span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Pemilik Akun</span>
                        <span class="text-sm font-black text-slate-800 uppercase italic tracking-tight" x-text="hostingData.user ? hostingData.user.name : ''"></span>
                    </div>
                </div>
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button @click="openModal = false" class="bg-brand-blue text-white px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-2xl shadow-blue-500/20 hover:scale-105 transition-all">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
