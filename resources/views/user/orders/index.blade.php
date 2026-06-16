<x-app-layout>
        <div x-data="{ 
            selectedPackage: {{ $packages->first() ? $packages->first()->id : 'null' }},
            durationMonths: 1,
            packages: [
                @foreach($packages as $package)
                {
                    id: {{ $package->id }},
                    name: '{{ $package->name }}',
                    price_monthly: {{ $package->price_monthly ?? 0 }},
                    price_yearly: {{ $package->price_yearly ?? 0 }},
                    storage: '{{ $package->storage }}',
                    storage_unit: '{{ $package->storage_unit }}',
                    bandwidth: '{{ $package->bandwidth }}'
                },
                @endforeach
            ],
            get currentPackage() {
                return this.packages.find(p => p.id == this.selectedPackage);
            },
            get currentPrice() {
                let pkg = this.currentPackage;
                if(!pkg) return 0;
                
                let months = parseInt(this.durationMonths);
                let monthly = pkg.price_monthly;
                let yearly = pkg.price_yearly;

                if (months == 1) return monthly;
                if (months == 12) return yearly;

                let fullMonthlyPrice = monthly * 12;
                if (fullMonthlyPrice <= 0) return monthly * months;
                
                let maxDiscount = 1 - (yearly / fullMonthlyPrice);
                let currentDiscount = maxDiscount * (months - 1) / 11;
                
                return Math.round((monthly * months) * (1 - currentDiscount));
            },
            formatPrice(price) {
                return new Intl.NumberFormat('id-ID').format(price);
            }
        }">
        <!-- Header Section -->
        <div class="mb-12 flex flex-col md:flex-row justify-between items-end gap-6 text-slate-800">
            <div>
                <h1 class="text-4xl font-black mb-2">Konfigurasi Cloud Hosting</h1>
                <p class="text-slate-500 font-medium">Sesuaikan paket penyimpanan dan durasi sewa yang fleksibel.</p>
            </div>
            
            <!-- Duration Selection Slider-like -->
            <div class="bg-white p-6 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 w-full md:w-96">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Durasi Sewa</span>
                    <span class="text-brand-blue font-black text-xl" x-text="durationMonths + ' Bulan'"></span>
                </div>
                <input type="range" x-model="durationMonths" min="1" max="36" step="1" 
                class="w-full h-2 bg-slate-100 rounded-lg appearance-none cursor-pointer accent-brand-blue">
                <div class="flex justify-between mt-2 text-[8px] font-black text-slate-300 uppercase tracking-tighter">
                    <span>1 BLN</span>
                    <span>12 BLN (DISC)</span>
                    <span>36 BLN (MAX)</span>
                </div>
            </div>
        </div>

        <form action="{{ route('order.store') }}" method="POST">
            @csrf
            
            @if ($errors->any())
                <div class="mb-8 p-6 bg-red-50 text-red-600 rounded-2xl border border-red-100 font-bold text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>&bull; {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Hidden field for duration -->
            <input type="hidden" name="duration_months" :value="durationMonths">

            <!-- Packages Selection Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                @foreach($packages as $package)
                <label class="relative cursor-pointer group">
                    <input type="radio" name="package_id" value="{{ $package->id }}" x-model="selectedPackage" class="peer hidden" {{ $loop->first ? 'checked' : '' }}>
                    <div class="h-full bg-white border border-slate-100 p-10 rounded-[3rem] shadow-sm peer-checked:border-brand-blue peer-checked:ring-8 peer-checked:ring-blue-50 transition-all flex flex-col relative overflow-hidden">
                        
                        <div class="flex justify-between items-start mb-10">
                            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-3xl flex items-center justify-center text-3xl group-hover:bg-brand-blue group-hover:text-white transition-all">
                                <i class="fas fa-server"></i>
                            </div>
                            <div class="bg-brand-blue text-white text-[9px] font-black tracking-[0.2em] px-5 py-2 rounded-full opacity-0 peer-checked:opacity-100 transition-all uppercase">Aktifkan</div>
                        </div>

                        <h3 class="text-2xl font-black text-slate-900 mb-6 uppercase tracking-tighter">{{ $package->name }}</h3>
                        
                        <div class="mb-10">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl font-black text-slate-900 leading-none" 
                                    x-text="'Rp ' + formatPrice(Math.round(({{ $package->id }} == selectedPackage ? currentPrice : {{ $package->price_monthly }} * durationMonths) / durationMonths))"></span>
                                    <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest">/Bln</span>
                                </div>
                                <p class="text-[9px] text-brand-green font-black mt-2 uppercase tracking-widest" x-show="durationMonths > 1">
                                    Efektif Disc. <span x-text="Math.round((1 - (({{ $package->id }} == selectedPackage ? currentPrice : {{ $package->price_monthly }} * durationMonths) / ({{ $package->price_monthly }} * durationMonths))) * 100) + '%'"></span>
                                </p>
                            </div>
                        </div>

                        <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 space-y-4">
                            <div class="flex items-center text-[11px] font-black text-slate-700 uppercase tracking-widest">
                                <i class="fas fa-cloud text-brand-blue mr-3 opacity-50"></i>
                                {{ $package->storage }} {{ $package->storage_unit }} SSD Storage
                            </div>
                            <div class="flex items-center text-[11px] font-black text-slate-700 uppercase tracking-widest">
                                <i class="fas fa-tachometer-alt text-brand-blue mr-3 opacity-50"></i>
                                {{ $package->bandwidth }} Bandwidth
                            </div>
                            <div class="flex items-center text-[11px] font-black text-slate-400 uppercase tracking-widest">
                                <i class="fas fa-check-circle text-brand-green mr-3"></i>
                                Free SSL & Backup
                            </div>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            <!-- Configuration & Order Summary -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-24">
                <!-- Website Setup Card -->
                <div class="bg-white p-12 rounded-[3.5rem] border border-slate-100 shadow-sm lg:sticky lg:top-10">
                    <div class="flex items-center space-x-4 mb-10">
                        <div class="w-10 h-10 bg-slate-800 text-white rounded-2xl flex items-center justify-center font-black text-xs">1</div>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight uppercase">Konfigurasi Domain</h3>
                    </div>
                    
                    <div class="space-y-8">
                        <div>
                            <label class="block text-[11px] font-black uppercase tracking-[0.2em] text-slate-300 mb-4 ml-1">Nama Website / Domain</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                                    <i class="fas fa-link"></i>
                                </div>
                                <input type="text" name="domain_input" placeholder="contoh: mysite.com" required
                                class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-100 rounded-3xl focus:bg-white focus:border-brand-blue outline-none transition-all font-black text-slate-800 text-lg">
                            </div>
                            <div class="mt-8 p-6 bg-blue-50 rounded-2xl border border-blue-100 flex items-start">
                                <i class="fas fa-info-circle text-brand-blue mt-1 mr-4"></i>
                                <p class="text-[11px] font-medium text-slate-500 leading-relaxed italic">
                                    Anda bisa menggunakan domain yang sudah teregistrasi di provider manapun untuk dihubungkan ke server IrfanHosting.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment & Summary Card -->
                <div class="bg-slate-900 p-12 rounded-[3.5rem] text-white shadow-2xl shadow-slate-900/20 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-12 opacity-5 scale-150 pointer-events-none">
                        <i class="fas fa-shopping-basket text-9xl"></i>
                    </div>
                    
                    <div class="flex items-center space-x-4 mb-10 relative z-10">
                        <div class="w-10 h-10 bg-white/10 rounded-2xl flex items-center justify-center font-black text-xs">2</div>
                        <h3 class="text-2xl font-black text-white tracking-tight uppercase">Ringkasan Pesanan</h3>
                    </div>

                    <div class="space-y-6 mb-12 relative z-10">
                        <div class="flex justify-between items-center pb-6 border-b border-white/5">
                            <span class="text-[11px] font-black text-white/40 uppercase tracking-widest">Pembayaran</span>
                            <div class="flex flex-wrap gap-3 justify-end items-center">
                                @foreach($paymentMethods as $method)
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="payment_method_id" value="{{ $method->id }}" class="peer hidden" {{ $loop->first ? 'checked' : '' }}>
                                    <div class="relative px-6 py-3 bg-slate-800 border-2 border-slate-700 rounded-xl text-[11px] font-black uppercase tracking-widest text-slate-400 peer-checked:text-white peer-checked:bg-brand-blue peer-checked:border-brand-blue peer-checked:shadow-2xl peer-checked:shadow-blue-500/30 transition-all shadow-sm flex items-center justify-center hover:bg-slate-700">
                                        {{ $method->name }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Total Dynamic Display -->
                        <div class="pt-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                                <div>
                                    <p class="text-[11px] font-black text-white/40 uppercase tracking-widest mb-1 italic">Total yang Harus Dibayar</p>
                                    <div class="flex items-baseline">
                                        <span class="text-4xl font-black tracking-tighter" x-text="'Rp ' + formatPrice(currentPrice)"></span>
                                        <span class="text-white/20 text-[11px] font-black uppercase ml-2 tracking-widest" x-text="'/ ' + durationMonths + ' Bln'"></span>
                                    </div>
                                </div>
                                <div class="text-right" x-show="durationMonths > 1">
                                    <div class="p-3 bg-brand-green/20 text-brand-green rounded-xl text-[10px] font-black inline-block animate-pulse">
                                        HEMAT Rp <span x-text="formatPrice((currentPackage?.price_monthly * durationMonths) - currentPrice)"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-brand-blue text-white py-6 rounded-3xl font-black text-sm uppercase tracking-[0.3em] shadow-xl shadow-blue-500/20 hover:scale-[1.02] active:scale-95 transition-all text-center">
                        Konfirmasi & Bayar Sekarang
                    </button>
                    
                    <p class="text-center mt-8 text-[9px] font-black text-white/30 uppercase tracking-[0.4em]">99.9% Uptime &bull; Instant Activation &bull; Support 24/7</p>
                </div>

        </form>
    </div>
</x-app-layout>
