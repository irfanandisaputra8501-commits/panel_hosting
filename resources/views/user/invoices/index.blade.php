<x-app-layout>
    <div class="space-y-10">
        <!-- Header -->
        <div class="bg-white p-8 md:p-12 rounded-[3.5rem] border border-slate-100 shadow-sm flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 font-heading tracking-tight uppercase">Billing History</h2>
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mt-1 italic">Daftar Tagihan & Status Transaksi Terpusat</p>
            </div>
            <div class="flex items-center space-x-4 bg-slate-50 px-6 py-3 rounded-2xl border border-slate-100">
                <i class="fas fa-file-invoice-dollar text-slate-300"></i>
                <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">{{ $invoices->total() }} Total Invoices</span>
            </div>
        </div>

        <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden shadow-2xl shadow-slate-200/20">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50 text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] border-b border-slate-100">
                        <tr>
                            <th class="px-10 py-6">Reference #</th>
                            <th class="px-10 py-6">Billing Date</th>
                            <th class="px-10 py-6">Grand Total</th>
                            <th class="px-10 py-6 text-center">Status</th>
                            <th class="px-10 py-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($invoices as $invoice)
                        <tr class="hover:bg-slate-50/50 transition-all group">
                            <td class="px-10 py-8">
                                <div class="font-black text-slate-800 text-[13px] tracking-tight group-hover:text-brand-blue transition-colors">#{{ $invoice->invoice_number }}</div>
                                <div class="text-[9px] font-bold text-slate-300 uppercase tracking-widest mt-1 italic">IrfanHosting-Cloud</div>
                            </td>
                            <td class="px-10 py-8 text-slate-500 text-[12px] font-bold italic">
                                {{ $invoice->created_at->format('d M, Y') }}
                            </td>
                            <td class="px-10 py-8">
                                <div class="font-black text-slate-800 text-[14px] italic">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-10 py-8">
                                <div class="flex justify-center">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-orange-50 text-orange-600 border-orange-100',
                                            'paid' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'waiting_verification' => 'bg-blue-50 text-brand-blue border-blue-100',
                                            'expired' => 'bg-rose-50 text-rose-600 border-rose-100',
                                        ];
                                        $st = $statusColors[$invoice->status] ?? 'bg-slate-50 text-slate-400 border-slate-100';
                                    @endphp
                                    <span class="px-5 py-2 rounded-full text-[9px] font-black tracking-widest border {{ $st }} uppercase flex items-center">
                                        {{ str_replace('_', ' ', $invoice->status) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-10 py-8 text-right">
                                <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex items-center bg-slate-800 text-white px-6 py-2.5 rounded-xl font-black text-[9px] uppercase tracking-widest hover:bg-brand-blue hover:scale-105 transition-all shadow-xl shadow-slate-200/50">
                                    Manage <i class="fas fa-chevron-right ml-2 text-[7px]"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-10 py-20 text-center">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-slate-200">
                                    <i class="fas fa-file-invoice text-3xl"></i>
                                </div>
                                <p class="text-slate-400 text-[11px] font-black uppercase tracking-[0.2em]">No invoices found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-8 border-t border-slate-50 bg-slate-50/20">
                {{ $invoices->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
