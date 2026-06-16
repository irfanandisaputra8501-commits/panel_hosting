@extends('layouts.admin')

@section('header', 'Payment Verifications')

@section('content')
<div x-data="{ 
    openModal: false, 
    proofUrl: '',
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

    viewProof(url) {
        this.proofUrl = url;
        this.openModal = true;
    }
}">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 px-2">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Payment Approval</h2>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase tracking-widest">Verification & Proof Validation</p>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        
        <!-- Navigation & Actions Bar -->
        <div class="p-8 border-b border-slate-50 flex flex-col xl:flex-row justify-between items-center gap-8 bg-slate-50/30">
            <div class="flex flex-wrap items-center gap-6 w-full xl:w-auto">
                <!-- Search Bar -->
                <form action="{{ route('admin.payments.index') }}" method="GET" class="relative group flex-1 md:flex-none">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari invoice atau user..." 
                    class="pl-12 pr-6 py-3.5 bg-white border border-slate-100 rounded-2xl focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-bold text-slate-600 text-xs w-full md:w-80 shadow-sm">
                </form>

                <!-- Bulk Action Indicator -->
                <div x-show="selectedItems.length > 0" 
                     x-transition:enter="transition ease-out duration-300"
                     class="flex items-center space-x-3 pl-6 border-l-2 border-brand-blue/20">
                    <div class="bg-brand-blue/10 text-brand-blue px-4 py-2 rounded-xl border border-brand-blue/20">
                        <span class="text-[10px] font-black uppercase tracking-widest"><span x-text="selectedItems.length"></span> Terpilih</span>
                    </div>

                    <form id="bulk-verify-payments" action="{{ route('admin.payments.bulk-verify') }}" method="POST" class="inline">
                        @csrf
                        <template x-for="id in selectedItems" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <input type="hidden" name="status" value="completed">
                        <button type="button" @click="confirmDelete('bulk-verify-payments', 'Semua pembayaran terpilih akan diverifikasi!')" class="bg-brand-green text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:scale-105 transition-all shadow-lg shadow-green-500/10">
                            Verify Selected
                        </button>
                    </form>

                    <form id="bulk-reject-payments" action="{{ route('admin.payments.bulk-verify') }}" method="POST" class="inline">
                        @csrf
                        <template x-for="id in selectedItems" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <input type="hidden" name="status" value="failed">
                        <button type="button" @click="confirmDelete('bulk-reject-payments', 'Semua pembayaran terpilih akan ditolak!')" class="bg-red-500 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:scale-105 transition-all shadow-lg shadow-red-500/20">
                            Reject Selected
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
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Showing <span class="text-slate-700 font-black">{{ $payments->firstItem() ?? 0 }} - {{ $payments->lastItem() ?? 0 }}</span> of <span class="text-slate-700 font-black">{{ $payments->total() }}</span></p>
                </div>

                <!-- Per Page Selector -->
                <div class="flex items-center bg-white border border-slate-100 rounded-2xl px-5 py-2 shadow-sm border-b-2 border-b-slate-100">
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest mr-4">Display:</span>
                    <select onchange="window.location.href = '{{ route('admin.payments.index') }}?per_page=' + this.value + '&search={{ urlencode($search) }}'" 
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
                        <th class="px-8 py-6">Invoice #</th>
                        <th class="px-8 py-6">User</th>
                        <th class="px-8 py-6">Amount</th>
                        <th class="px-8 py-6">Proof</th>
                        <th class="px-8 py-6">Status</th>
                        <th class="px-8 py-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6 text-xs w-10 border-b border-slate-50">
                            <input type="checkbox" x-model="selectedItems" value="{{ $payment->id }}" class="row-checkbox rounded-md border-slate-200 text-brand-blue focus:ring-brand-blue/20 w-5 h-5 cursor-pointer">
                        </td>
                        <td class="px-8 py-6 font-black text-slate-800 tracking-tight border-b border-slate-50">#{{ $payment->invoice->invoice_number }}</td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            <div class="font-bold text-slate-700 text-[13px] italic">{{ $payment->invoice->user->name }}</div>
                        </td>
                        <td class="px-8 py-6 font-black text-brand-green italic border-b border-slate-50 text-[13px]">
                            Rp {{ number_format($payment->invoice->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            @if($payment->proof)
                                <button @click="viewProof('{{ asset('storage/' . $payment->proof) }}')" class="text-brand-blue hover:scale-110 active:scale-95 flex items-center font-black text-[10px] uppercase tracking-widest transition-all">
                                    <i class="fas fa-image mr-2 text-sm"></i> View Proof
                                </button>
                            @else
                                <span class="text-slate-300 text-[10px] font-bold uppercase tracking-widest italic font-mono">No proof</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                                    'completed' => 'bg-green-50 text-green-600 border-green-100',
                                    'failed' => 'bg-red-50 text-red-600 border-red-100',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $statusColors[$payment->status] ?? 'bg-slate-50 text-slate-400 border-slate-100' }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            <div class="flex items-center justify-center space-x-2">
                                @if($payment->status === 'pending')
                                <form id="approve-payment-{{ $payment->id }}" action="{{ route('admin.payments.verify', $payment) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="button" @click="confirmDelete('approve-payment-{{ $payment->id }}', 'Pembayaran akan diverifikasi!')" class="bg-brand-green text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:scale-110 shadow-lg shadow-green-500/10 transition-all">
                                        APPROVE
                                    </button>
                                </form>
                                <form id="reject-payment-{{ $payment->id }}" action="{{ route('admin.payments.verify', $payment) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="failed">
                                    <button type="button" @click="confirmDelete('reject-payment-{{ $payment->id }}', 'Pembayaran akan ditolak!')" class="bg-red-500 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:scale-110 shadow-lg shadow-red-500/10 transition-all">
                                        REJECT
                                    </button>
                                </form>
                                @else
                                <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest italic font-mono">{{ $payment->updated_at->format('d M y H:i') }}</span>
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
            {{ $payments->links() }}
        </div>
    </div>

    <!-- Proof Modal -->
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
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-[2.5rem] shadow-2xl max-w-2xl w-full overflow-hidden border border-white/20">
            
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Bukti Pembayaran</h3>
                <button @click="openModal = false" class="text-slate-300 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="p-8 flex justify-center bg-slate-200/20">
                <img :src="proofUrl" class="max-w-full max-h-[70vh] rounded-2xl shadow-2xl border-4 border-white">
            </div>

            <div class="p-8 bg-white border-t border-slate-50 flex justify-end">
                <button @click="openModal = false" class="bg-brand-blue text-white px-12 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-2xl shadow-blue-500/20 hover:scale-105 transition-all">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
