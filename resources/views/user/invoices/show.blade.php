<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Invoice') }} #{{ $invoice->invoice_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Invoice Container -->
            <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                
                <!-- Ribbon Status -->
                <div class="relative">
                    @php
                        $statusMeta = [
                            'pending' => ['color' => 'bg-orange-500', 'text' => 'BELUM BAYAR', 'bg' => 'bg-orange-50'],
                            'paid' => ['color' => 'bg-green-500', 'text' => 'LUNAS', 'bg' => 'bg-green-50'],
                            'waiting_verification' => ['color' => 'bg-blue-500', 'text' => 'DIVERIFIKASI', 'bg' => 'bg-blue-50'],
                            'expired' => ['color' => 'bg-red-500', 'text' => 'KADALUWARSA', 'bg' => 'bg-red-50'],
                        ];
                        $meta = $statusMeta[$invoice->status] ?? $statusMeta['pending'];
                    @endphp
                    <div class="absolute top-8 right-[-35px] rotate-45 {{ $meta['color'] }} text-white text-[10px] font-black py-2 px-12 shadow-lg tracking-[0.3em]">
                        {{ $meta['text'] }}
                    </div>
                </div>

                <!-- Invoice Header -->
                <div class="p-10 lg:p-14 bg-slate-50/50 border-b border-slate-100">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div>
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 bg-brand-blue rounded-xl flex items-center justify-center text-white shadow-xl shadow-blue-500/20">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Invoice</h1>
                            </div>
                            <p class="text-slate-400 font-bold tracking-widest text-[10px] uppercase">Tagihan #{{ $invoice->invoice_number }}</p>
                        </div>
                        <div class="mt-6 md:mt-0 text-left md:text-right">
                            <h4 class="text-[10px] uppercase font-black text-slate-300 tracking-[0.2em] mb-2">Tanggal Tagihan</h4>
                            <p class="font-black text-slate-800 text-lg">{{ $invoice->created_at->format('d F Y') }}</p>
                            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase">{{ $invoice->created_at->format('H:i') }} WIB</p>
                        </div>
                    </div>
                </div>

                <div class="p-10 lg:p-14">
                    <!-- Client & Billing Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">
                        <div class="p-8 bg-slate-50 rounded-[2rem] border border-slate-100/50">
                            <h4 class="text-[10px] uppercase font-black text-slate-300 tracking-[0.2em] mb-6">Pelanggan</h4>
                            <p class="font-black text-slate-800 text-xl mb-2">{{ $invoice->user->name }}</p>
                            <p class="text-slate-500 font-medium text-sm leading-relaxed">{{ $invoice->user->email }}</p>
                        </div>
                        <div class="p-8 bg-red-50/30 rounded-[2rem] border border-red-100/30">
                            <h4 class="text-[10px] uppercase font-black text-red-300 tracking-[0.2em] mb-6 text-red-400">Jatuh Tempo</h4>
                            <p class="font-black text-red-500 text-xl mb-2">{{ $invoice->expired_at ? $invoice->expired_at->format('d F Y') : 'N/A' }}</p>
                            <p class="text-red-400 font-bold text-[10px] uppercase tracking-widest">{{ $invoice->expired_at ? $invoice->expired_at->format('H:i') : 'N/A' }} WIB</p>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="mb-16 overflow-hidden rounded-[2.5rem] border border-slate-100 shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-black tracking-widest">
                                <tr>
                                    <th class="px-10 py-6">Deskripsi Layanan</th>
                                    <th class="px-10 py-6 text-right">Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr>
                                    <td class="px-10 py-10">
                                        <div class="font-black text-slate-800 text-xl mb-3">{{ $invoice->hosting->package->name }}</div>
                                        <div class="flex flex-wrap gap-3">
                                            <span class="text-[10px] font-black text-brand-blue bg-blue-50 px-4 py-2 rounded-full border border-blue-100 uppercase tracking-widest">
                                                <i class="fas fa-globe mr-2"></i>{{ $invoice->hosting->domain_input }}
                                            </span>
                                            <span class="text-[10px] font-black text-slate-400 bg-slate-50 px-4 py-2 rounded-full border border-slate-100 uppercase tracking-widest">
                                                {{ $invoice->hosting->package->storage }} SSD
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-10 py-10 text-right">
                                        <p class="text-2xl font-black text-slate-900 tracking-tighter italic">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-brand-blue/5">
                                <tr>
                                    <td class="px-10 py-8 text-right font-black text-slate-400 text-[10px] tracking-[0.2em] uppercase">Total Ditagihkan</td>
                                    <td class="px-10 py-8 text-right font-black text-brand-blue text-4xl italic tracking-tighter">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Payment Methods Logic -->
                    @if($invoice->status === 'pending')
                    <div class="space-y-12">
                        <!-- Instructions Header -->
                        <div class="flex items-center space-x-6 border-b border-slate-100 pb-8">
                            <div class="w-16 h-16 bg-brand-blue text-white rounded-[1.5rem] flex items-center justify-center text-2xl shadow-2xl shadow-blue-500/20">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Instruksi Pembayaran</h3>
                                <p class="text-slate-400 font-medium text-sm">Silakan pilih dan ikuti petunjuk pembayaran di bawah ini.</p>
                            </div>
                        </div>

                        <!-- Payment Cards -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                            
                            @if($invoice->paymentMethod->type === 'qris')
                            <!-- QRIS Column -->
                            <div class="bg-slate-50 p-10 rounded-[3rem] border border-slate-100 text-center flex flex-col items-center">
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.3em] mb-8">Metode QRIS Spesial</p>
                                @php
                                    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=350x350&data=" . urlencode($qrisData);
                                @endphp
                                <div class="relative group p-4 bg-white rounded-[2rem] shadow-2xl shadow-slate-200">
                                    <img src="{{ $qrUrl }}" alt="QRIS" class="w-64 h-64 sm:w-72 sm:h-72">
                                </div>
                                <div class="mt-8 flex items-center space-x-3">
                                    <span class="w-3 h-3 bg-brand-green rounded-full animate-pulse shadow-lg shadow-green-500/50"></span>
                                    <p class="text-[11px] font-black text-brand-green uppercase tracking-widest">Digital Payment Enabled</p>
                                </div>
                            </div>

                            <!-- Guide Column -->
                            <div class="space-y-6">
                                <div class="bg-white p-8 rounded-[2rem] border border-brand-blue/10 shadow-sm relative overflow-hidden">
                                    <div class="absolute top-0 right-0 p-4 opacity-5">
                                        <i class="fas fa-hand-pointer text-6xl text-brand-blue"></i>
                                    </div>
                                    <p class="text-[10px] font-black text-slate-300 uppercase mb-3">Nominal Bayar</p>
                                    <div class="flex items-center justify-between">
                                        <p class="text-3xl font-black text-brand-blue italic tracking-tighter">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
                                        <button onclick="navigator.clipboard.writeText('{{ $invoice->amount }}'); alert('Nominal disalin!')" 
                                        class="bg-brand-blue text-white w-10 h-10 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20 active:scale-90 transition-all">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="bg-brand-green/5 p-8 rounded-[2rem] border border-brand-green/10">
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 bg-brand-green text-white rounded-xl flex items-center justify-center mr-4 shrink-0 text-sm">
                                            <i class="fas fa-lightbulb"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-brand-green mb-2 uppercase">Tips Cepat</p>
                                            <p class="text-xs font-medium text-slate-500 leading-relaxed">Scan QR di samping dengan Dana/Gojek/M-Banking. Jika nominal tidak muncul otomatis, klik ikon salin di atas dan tempelkan harganya di aplikasi Anda.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @elseif($invoice->paymentMethod->type === 'transfer')
                            <!-- Transfer Column -->
                            <div class="col-span-full grid grid-cols-1 lg:grid-cols-2 gap-10">
                                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
                                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-10">Bank Transfer</p>
                                    <div class="space-y-8">
                                        <div class="flex justify-between items-center pb-6 border-b border-slate-50">
                                            <span class="text-xs font-bold text-slate-400 italic">Nama Bank</span>
                                            <span class="font-black text-slate-800 uppercase tracking-tighter lg:text-xl">{{ $invoice->paymentMethod->name }}</span>
                                        </div>
                                        <div class="flex justify-between items-center pb-6 border-b border-slate-50">
                                            <span class="text-xs font-bold text-slate-400 italic">No. Rekening</span>
                                            <div class="flex items-center">
                                                <span class="font-black text-brand-blue text-2xl tracking-tighter mr-4">{{ $invoice->paymentMethod->account_number }}</span>
                                                <button onclick="navigator.clipboard.writeText('{{ $invoice->paymentMethod->account_number }}'); alert('Rekening disalin!')" 
                                                class="text-slate-300 hover:text-brand-blue transition-colors">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-xs font-bold text-slate-400 italic">Vendor</span>
                                            <span class="font-black text-slate-800 text-lg tracking-tighter">{{ $invoice->paymentMethod->account_name }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-slate-50 p-10 rounded-[3rem] border border-slate-100">
                                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-8">Konfirmasi</p>
                                    <form action="{{ route('payments.store', $invoice) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-center">
                                        @csrf
                                        <label class="block group cursor-pointer">
                                            <div class="w-full py-12 px-6 border-2 border-dashed border-slate-200 rounded-[2rem] bg-white group-hover:border-brand-blue group-hover:bg-blue-50/50 transition-all flex flex-col items-center">
                                                <i class="fas fa-camera-retro text-4xl text-slate-200 mb-4 group-hover:text-brand-blue group-hover:scale-110 transition-all"></i>
                                                <p class="text-sm font-black text-slate-400 group-hover:text-brand-blue uppercase tracking-widest">Unggah Bukti</p>
                                            </div>
                                            <input type="file" name="proof" class="hidden" required onchange="this.previousElementSibling.querySelector('p').innerText = this.files[0].name; this.previousElementSibling.classList.add('bg-green-50/50', 'border-brand-green'); this.previousElementSibling.querySelector('i').className = 'fas fa-check-circle text-4xl text-brand-green'">
                                        </label>
                                        <button type="submit" class="w-full bg-slate-800 text-white py-5 rounded-[1.5rem] font-black text-[11px] uppercase tracking-[0.3em] shadow-2xl shadow-slate-900/10 hover:bg-slate-900 active:scale-95 transition-all">
                                            Kirim Pembayaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    @elseif($invoice->status === 'waiting_verification')
                    <!-- Waiting View -->
                    <div class="bg-brand-blue/5 p-16 rounded-[4rem] border border-brand-blue/10 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-12 opacity-5 scale-150">
                            <i class="fas fa-hourglass-half text-9xl text-brand-blue animate-spin-slow"></i>
                        </div>
                        <div class="w-28 h-28 bg-brand-blue text-white rounded-[2.5rem] flex items-center justify-center mx-auto mb-10 text-4xl shadow-2xl shadow-blue-500/30">
                            <i class="fas fa-search-dollar"></i>
                        </div>
                        <h3 class="text-4xl font-black text-slate-800 mb-6 tracking-tight uppercase">Sistem Memverifikasi</h3>
                        <p class="text-slate-500 font-medium max-w-sm mx-auto leading-loose text-sm italic">"Kami sedang mencocokkan mutasi rekening Anda. Mohon tunggu sejenak, layanan akan segera aktif secara otomatis."</p>
                    </div>

                    @elseif($invoice->status === 'paid')
                    <!-- Success View -->
                    <div class="bg-brand-green/5 p-16 rounded-[4rem] border border-brand-green/10 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-12 opacity-5 scale-150">
                            <i class="fas fa-certificate text-9xl text-brand-green"></i>
                        </div>
                        <div class="w-28 h-28 bg-brand-green text-white rounded-[2.5rem] flex items-center justify-center mx-auto mb-10 text-4xl shadow-2xl shadow-green-500/30">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <h3 class="text-4xl font-black text-slate-800 mb-6 tracking-tight uppercase">Pembayaran Berhasil</h3>
                        <p class="text-slate-500 font-medium max-w-sm mx-auto leading-loose text-sm mb-12">Terima kasih banyak atas kepercayaan Anda. Invoice Anda telah berstatus lunas dan layanan hosting telah aktif.</p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                            <a href="{{ route('hostings.index') }}" class="w-full sm:w-auto px-12 py-5 bg-brand-green text-white font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-2xl shadow-green-500/30 hover:scale-105 active:scale-95 transition-all">
                                Kelola Hosting Sekarang <i class="fas fa-arrow-right ml-3"></i>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="p-10 lg:px-14 bg-slate-50 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center space-y-6 md:space-y-0">
                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.3em]">&copy; {{ date('Y') }} {{ $siteSetting->site_name ?? 'IrfanHosting' }} &bull; Trusted Service</p>
                    <div class="flex items-center space-x-10">
                        <a href="{{ route('invoices.download', $invoice) }}" class="text-brand-blue font-black text-[11px] tracking-[0.1em] flex items-center uppercase group">
                            <i class="fas fa-download mr-3 group-hover:translate-y-1 transition-transform"></i> Download PDF
                        </a>
                        <a href="javascript:window.print()" class="text-slate-400 font-black text-[11px] tracking-[0.1em] flex items-center uppercase hover:text-slate-600 transition-colors">
                            <i class="fas fa-print mr-3"></i> Cetak Dokumen
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 8s linear infinite;
        }
    </style>
</x-app-layout>
