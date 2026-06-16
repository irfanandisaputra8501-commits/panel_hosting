<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $siteSetting->site_name ?? 'IrfanHosting' }} - Best Premium Web Hosting</title>
        @if($siteSetting && $siteSetting->logo)
            <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteSetting->logo) }}">
        @endif

        <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
        
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                blue: '#3b82f6',
                                dark: '#0f172a',
                                green: '#10b981',
                            },
                        },
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                            heading: ['Outfit', 'sans-serif'],
                        },
                    }
                }
            }
        </script>
        <style>
            .glass-nav {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            }
            .hero-gradient {
                background: radial-gradient(circle at top right, #1e293b, #0f172a);
            }
            .float-element {
                animation: floating 6s ease-in-out infinite;
            }
            @keyframes floating {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
                100% { transform: translateY(0px); }
            }
        </style>
    </head>
    <body class="antialiased bg-white text-slate-700 selection:bg-brand-blue selection:text-white" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 50)">
        
        <!-- Navigation -->
        <nav :class="scrolled ? 'glass-nav py-4 shadow-xl shadow-slate-200/20' : 'py-8'" 
             class="fixed top-0 w-full z-50 transition-all duration-500"
             x-data="{ mobileMenu: false }">
            <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-left">
                <a href="/" class="text-xl md:text-2xl font-black font-heading tracking-tight flex items-center transition-all duration-300" :class="scrolled ? 'text-slate-800' : 'text-white hover:text-brand-blue'">
                    @if($siteSetting && $siteSetting->logo)
                        <img src="{{ asset('storage/' . $siteSetting->logo) }}" class="h-8 md:h-10 w-auto mr-3 transition-all duration-300">
                    @else
                        <div class="w-8 h-8 md:w-10 md:h-10 bg-brand-blue rounded-xl flex items-center justify-center text-white mr-3 shadow-lg">
                            <i class="fas fa-bolt text-lg md:text-xl"></i>
                        </div>
                    @endif
                    <span class="uppercase tracking-tighter">{{ $siteSetting->site_name ?? 'IrfanHosting' }}</span>
                </a>
                
                <!-- Desktop Links -->
                <div class="hidden lg:flex space-x-12 font-black text-[11px] uppercase tracking-widest transition-colors" :class="scrolled ? 'text-slate-500' : 'text-white/70'">
                    <a href="#" class="hover:text-brand-blue transition-colors">Solutions</a>
                    <a href="#pricing" class="hover:text-brand-blue transition-colors">Pricing</a>
                    <a href="#features" class="hover:text-brand-blue transition-colors">Technology</a>
                    <a href="#faq" class="hover:text-brand-blue transition-colors">Support</a>
                </div>

                <div class="flex items-center space-x-4 md:space-x-6">
                    <div class="hidden sm:flex items-center space-x-6">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-brand-blue text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg hover:scale-105 active:scale-95 transition-all">
                                Portal
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="font-black text-[10px] uppercase tracking-widest transition-colors" :class="scrolled ? 'text-slate-800' : 'text-white'">Sign In</a>
                            <a href="{{ route('register') }}" class="px-6 py-3 bg-white text-slate-900 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg hover:scale-105 active:scale-95 transition-all" :class="scrolled && 'bg-slate-900 text-white shadow-slate-900/20'">
                                Start
                            </a>
                        @endauth
                    </div>
                    
                    <!-- Mobile Menu Toggle -->
                    <button @click="mobileMenu = !mobileMenu" class="lg:hidden text-2xl focus:outline-none" :class="scrolled ? 'text-slate-800' : 'text-white'">
                        <i class="fas" :class="mobileMenu ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenu" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="lg:hidden bg-white border-t border-slate-100 shadow-2xl absolute w-full top-full left-0 p-8 space-y-6 flex flex-col font-black text-[12px] uppercase tracking-[0.2em] text-slate-800">
                <a @click="mobileMenu = false" href="#" class="hover:text-brand-blue">Solutions</a>
                <a @click="mobileMenu = false" href="#pricing" class="hover:text-brand-blue">Pricing</a>
                <a @click="mobileMenu = false" href="#features" class="hover:text-brand-blue">Technology</a>
                <a @click="mobileMenu = false" href="#faq" class="hover:text-brand-blue">Support</a>
                <div class="pt-6 border-t border-slate-100 flex flex-col space-y-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full py-4 bg-brand-blue text-white rounded-2xl text-center">Portal Client</a>
                    @else
                        <a href="{{ route('login') }}" class="w-full py-4 bg-slate-50 text-slate-800 rounded-2xl text-center">Sign In</a>
                        <a href="{{ route('register') }}" class="w-full py-4 bg-slate-900 text-white rounded-2xl text-center">Get Started</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="hero-gradient pt-40 md:pt-56 pb-24 md:pb-48 relative overflow-hidden">
            <!-- Background Decorations -->
            <div class="absolute top-[-20%] right-[-10%] w-[60%] h-[120%] opacity-10 pointer-events-none float-element hidden md:block">
                <svg viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-blue-400 fill-current">
                    <path d="M850.5,595Q840,690,767.5,750T616,810Q537,810,463.5,758T282,706Q174,654,166,552T228,409.5Q298,318,367.5,232.5T512.5,147Q633,147,700,248.5T810,409.5Q877,510,850.5,595Z" />
                </svg>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 items-center relative z-10 gap-12 lg:gap-16 text-left">
                <div data-aos="fade-right">
                    <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full mb-8 border border-white/10">
                        <span class="w-2 h-2 bg-brand-green rounded-full animate-pulse"></span>
                        <span class="text-[9px] md:text-[10px] font-black uppercase tracking-[0.2em] text-blue-100 italic">Next Gen Infrastructure</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black text-white font-heading mb-6 md:mb-8 leading-[1.1] tracking-tight">
                        Power Your <span class="text-brand-blue">Vision</span> With Cloud Speed.
                    </h1>
                    <p class="text-base md:text-lg text-blue-100/60 font-medium mb-10 md:mb-12 leading-relaxed max-w-lg">
                        Layanan web hosting premium dengan teknologi NVMe SSD tercepat. Dapatkan reliabilitas tanpa batas untuk kehadiran digital Anda.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 sm:gap-6">
                        <a href="#pricing" class="px-10 py-5 bg-brand-blue text-white rounded-[2rem] font-black text-[12px] uppercase tracking-[0.2em] shadow-2xl shadow-blue-500/40 hover:scale-105 transition-all text-center">
                            Explore Plans
                        </a>
                        <a href="https://wa.me/{{ $siteSetting->whatsapp_number ?? '' }}" class="px-10 py-5 bg-white/5 border border-white/10 text-white rounded-[2rem] font-black text-[12px] uppercase tracking-[0.2em] hover:bg-white/10 transition-all text-center">
                            Talk to Expert
                        </a>
                    </div>

                    <div class="mt-12 md:mt-16 flex flex-wrap items-center gap-8 md:gap-12 opacity-40">
                        <div class="flex flex-col">
                            <span class="text-2xl md:text-3xl font-black text-white italic">99.9%</span>
                            <span class="text-[9px] font-black uppercase tracking-widest text-blue-100">Uptime SLA</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl md:text-3xl font-black text-white italic">24/7</span>
                            <span class="text-[9px] font-black uppercase tracking-widest text-blue-100">Expert Support</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl md:text-3xl font-black text-white italic">30+</span>
                            <span class="text-[9px] font-black uppercase tracking-widest text-blue-100">Nodes</span>
                        </div>
                    </div>
                </div>
                
                <div class="relative hidden md:block" data-aos="fade-left">
                    <img src="{{ asset('assets/img/hero_custom.png') }}" class="w-full float-element drop-shadow-[0_20px_50px_rgba(59,130,246,0.3)]">
                </div>
            </div>
        </header>

        <!-- Features -->
        <section id="features" class="py-20 md:py-32 bg-slate-50/50 text-left">
            <div class="max-w-7xl mx-auto px-6 mb-16 md:mb-20">
                <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-brand-blue mb-4">Core Technology</h2>
                <h3 class="text-3xl md:text-5xl font-black text-slate-900 font-heading tracking-tight uppercase leading-tight">Built for Unmatched <br class="hidden md:block">Performance.</h3>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
                <div class="group bg-white p-8 md:p-12 rounded-[2.5rem] md:rounded-[3.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-slate-200/50 transition-all text-left" data-aos="fade-up">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-blue-50 text-brand-blue rounded-2xl md:rounded-3xl flex items-center justify-center text-2xl md:text-3xl mb-8 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h4 class="text-lg md:text-xl font-black text-slate-800 mb-4 font-heading uppercase">Pure NVMe SSD</h4>
                    <p class="text-sm font-medium text-slate-500 leading-relaxed">Storage tercepat di dunia untuk akses database dan konten website instan tanpa jeda.</p>
                </div>
                
                <div class="group bg-white p-8 md:p-12 rounded-[2.5rem] md:rounded-[3.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-slate-200/50 transition-all text-left" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-emerald-50 text-brand-green rounded-2xl md:rounded-3xl flex items-center justify-center text-2xl md:text-3xl mb-8 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h4 class="text-lg md:text-xl font-black text-slate-800 mb-4 font-heading uppercase">Enterprise Security</h4>
                    <p class="text-sm font-medium text-slate-500 leading-relaxed">Proteksi DDoS lapis ganda dan sertifikasi SSL otomatis untuk setiap domain yang Anda miliki.</p>
                </div>

                <div class="group bg-white p-8 md:p-12 rounded-[2.5rem] md:rounded-[3.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-slate-200/50 transition-all text-left sm:col-span-2 lg:col-span-1" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-amber-50 text-amber-500 rounded-2xl md:rounded-3xl flex items-center justify-center text-2xl md:text-3xl mb-8 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4 class="text-lg md:text-xl font-black text-slate-800 mb-4 font-heading uppercase">Expert Support</h4>
                    <p class="text-sm font-medium text-slate-500 leading-relaxed">Tim teknis berdedikasi yang siap membantu optimasi web Anda selama 24 jam penuh setiap hari.</p>
                </div>
            </div>
        </section>

        <!-- Pricing -->
        <section id="pricing" class="py-32 bg-white relative overflow-hidden" x-data="{ isAnnual: false }">
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8 text-center md:text-left">
                    <div>
                        <h2 class="text-4xl md:text-6xl font-black text-slate-900 font-heading tracking-tight uppercase leading-tight mb-4">Precision Engineering, <br><span class="text-brand-blue">Adaptive Pricing.</span></h2>
                        <p class="text-slate-500 font-medium text-lg italic">Pilih paket infrastruktur yang sesuai dengan skala bisnis Anda.</p>
                    </div>
                    
                    <!-- Toggle Switch -->
                    <div class="flex items-center space-x-4 bg-slate-50 p-2 rounded-2xl border border-slate-100 shadow-sm">
                        <button @click="isAnnual = false" :class="!isAnnual ? 'bg-white text-brand-blue shadow-sm' : 'text-slate-400'" class="px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">Monthly</button>
                        <button @click="isAnnual = true" :class="isAnnual ? 'bg-white text-brand-blue shadow-sm' : 'text-slate-400'" class="px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">Yearly <span class="ml-1 text-brand-green">-20%</span></button>
                    </div>
                </div>

                <!-- Pricing Grid - 4 Columns Horizontal -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $packages = \App\Models\HostingPackage::all();
                    @endphp
                    @foreach($packages as $package)
                    <div class="group relative bg-white border border-slate-100 rounded-[3rem] p-8 hover:shadow-[0_30px_80px_rgba(15,23,42,0.1)] transition-all duration-500 hover:-translate-y-4 shadow-sm" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        @if($loop->index == 1)
                            <div class="absolute top-0 right-0 p-6">
                                <span class="bg-brand-blue text-white text-[8px] font-black tracking-widest px-4 py-1.5 rounded-full shadow-lg shadow-blue-500/20 uppercase">Popular</span>
                            </div>
                        @endif
                        
                        <div class="mb-8">
                            <h4 class="text-lg font-black text-slate-800 font-heading uppercase tracking-tight mb-6">{{ $package->name }}</h4>
                            <div class="flex flex-col">
                                <div class="flex items-center space-x-2">
                                    <span class="text-2xl font-black text-slate-900 tracking-tight italic" x-text="isAnnual ? 'Rp {{ number_format($package->price_yearly, 0, ',', '.') }}' : 'Rp {{ number_format($package->price_monthly, 0, ',', '.') }}'"></span>
                                    <span class="text-slate-400 text-[9px] font-black uppercase tracking-widest italic" x-text="isAnnual ? '/ Yr' : '/ Mo'"></span>
                                </div>
                                <template x-if="isAnnual">
                                    <p class="text-[8px] font-black text-brand-green uppercase tracking-widest mt-1">Special Rate</p>
                                </template>
                            </div>
                        </div>

                        <div class="space-y-4 mb-8 border-t border-slate-100 pt-6">
                            <div class="flex items-center text-[11px] font-bold text-slate-600 transition-colors group-hover:text-slate-800">
                                <i class="fas fa-hdd text-brand-blue mr-3 w-3 text-center opacity-40"></i>
                                {{ $package->storage }} {{ $package->storage_unit }}
                            </div>
                            <div class="flex items-center text-[11px] font-bold text-slate-600">
                                <i class="fas fa-bolt text-brand-blue mr-3 w-3 text-center opacity-40"></i>
                                {{ $package->bandwidth }} BW
                            </div>
                            <div class="flex items-center text-[10px] font-bold text-slate-600">
                                <i class="fas fa-shield text-brand-green mr-3 w-3 text-center opacity-40"></i>
                                Free SSL
                            </div>
                            <div class="flex items-center text-[10px] font-bold text-slate-600">
                                <i class="fas fa-headset text-brand-blue mr-3 w-3 text-center opacity-40"></i>
                                24/7 Support
                            </div>
                        </div>

                        <a href="{{ route('order.index') }}" class="block w-full py-4 rounded-xl text-center font-black text-[9px] uppercase tracking-[0.3em] transition-all bg-slate-900 text-white shadow-xl shadow-slate-900/10 hover:bg-brand-blue hover:shadow-blue-500/20 active:scale-95">
                            Order Now
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Side Pattern -->
            <div class="absolute bottom-0 left-[-10%] w-[40%] h-[60%] opacity-5 pointer-events-none">
                <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="w-full h-full fill-slate-900">
                    <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="0.5" fill="none" />
                    <circle cx="50" cy="50" r="30" stroke="currentColor" stroke-width="0.5" fill="none" />
                </svg>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="py-32 bg-slate-900 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
                <h2 class="text-4xl md:text-6xl font-black text-white font-heading tracking-tight uppercase leading-tight mb-20 italic">Global Trust, <br>Vetted Results.</h2>
                
                <div class="grid md:grid-cols-2 gap-12 text-left">
                    <div class="bg-white/5 backdrop-blur-xl p-12 rounded-[3.5rem] border border-white/10 relative" data-aos="fade-up">
                        <div class="text-brand-blue text-6xl opacity-10 absolute top-10 right-10 leading-none">"</div>
                        <div class="flex text-amber-400 mb-8 space-x-1">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-xl font-medium text-blue-100/70 mb-10 leading-relaxed italic">"Performa server yang sangat konsisten untuk toko online saya. Supportnya sangat cepat membantu saat ada kendala setup."</p>
                        <div class="flex items-center space-x-5">
                            <div class="w-14 h-14 bg-brand-blue rounded-2xl flex items-center justify-center font-black text-white text-xl">A</div>
                            <div>
                                <h5 class="text-white font-black text-lg">Andrian Putra</h5>
                                <p class="text-[10px] font-black uppercase tracking-widest text-blue-100/40">E-Commerce Founder</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white/5 backdrop-blur-xl p-12 rounded-[3.5rem] border border-white/10 relative" data-aos="fade-up" data-aos-delay="200">
                        <div class="text-brand-blue text-6xl opacity-10 absolute top-10 right-10 leading-none">"</div>
                        <div class="flex text-amber-400 mb-8 space-x-1">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-xl font-medium text-blue-100/70 mb-10 leading-relaxed italic">"Migrasi dari provider lama ke IrfanHosting berjalan tanpa downtime sama sekali. Tim support mereka benar-benar pro."</p>
                        <div class="flex items-center space-x-5">
                            <div class="w-14 h-14 bg-brand-green rounded-2xl flex items-center justify-center font-black text-white text-xl">S</div>
                            <div>
                                <h5 class="text-white font-black text-lg">Siti Aminah</h5>
                                <p class="text-[10px] font-black uppercase tracking-widest text-blue-100/40">News Portal Admin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter & Footer -->
        <footer class="bg-slate-900 pt-20 md:pt-32 pb-16 text-white border-t border-white/5 text-left">
            <div class="max-w-7xl mx-auto px-6 text-left">
                <!-- Newsletter -->
                <div class="flex flex-col lg:flex-row items-center justify-between mb-20 md:mb-32 bg-white p-8 sm:p-12 lg:p-20 rounded-[2.5rem] md:rounded-[4rem] shadow-2xl relative overflow-hidden" data-aos="zoom-in">
                    <div class="absolute right-0 top-0 w-64 h-64 bg-slate-50 rounded-bl-full pointer-events-none opacity-50"></div>
                    <div class="mb-10 lg:mb-0 relative z-10 text-center lg:text-left">
                        <h3 class="text-2xl md:text-4xl font-black text-slate-800 font-heading uppercase tracking-tight mb-4">Stay Synchronized.</h3>
                        <p class="text-slate-500 font-medium text-base md:text-lg italic text-left">Update teknologi terbaru dan promo eksklusif.</p>
                    </div>
                    <div class="w-full lg:w-auto relative z-10">
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row bg-slate-100 p-2 rounded-3xl sm:rounded-[2rem] border border-slate-200">
                            @csrf
                            <input type="email" name="email" placeholder="Your best email" required class="bg-transparent px-6 py-4 outline-none text-slate-800 font-black text-sm flex-1">
                            <button type="submit" class="bg-slate-900 text-white px-8 py-4 rounded-2xl sm:rounded-[1.5rem] font-black text-[10px] uppercase tracking-widest shadow-xl shadow-slate-900/20 hover:scale-105 transition-all w-full sm:w-auto mt-2 sm:mt-0 text-center">Join Us</button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-12 md:gap-20 mb-32">
                    <div class="md:col-span-1">
                        <div class="flex items-center space-x-3 mb-10">
                            <div class="w-10 h-10 bg-brand-blue rounded-xl flex items-center justify-center text-white font-black">I</div>
                            <span class="text-2xl font-black font-heading tracking-tighter uppercase">{{ $siteSetting->site_name ?? 'IrfanHosting' }}</span>
                        </div>
                        <p class="text-blue-100/50 font-medium leading-relaxed mb-10 italic text-sm">
                            Menghadirkan masa depan cloud hosting di Indonesia dengan performa tanpa kompromi.
                        </p>
                        <div class="flex space-x-6">
                            <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white/50 hover:bg-brand-blue hover:text-white transition-all"><i class="fab fa-facebook-f text-sm"></i></a>
                            <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white/50 hover:bg-brand-blue hover:text-white transition-all"><i class="fab fa-twitter text-sm"></i></a>
                            <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white/50 hover:bg-brand-blue hover:text-white transition-all"><i class="fab fa-instagram text-sm"></i></a>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-black text-[10px] uppercase tracking-[0.3em] text-white/40 mb-10">Infrastructure</h4>
                        <ul class="space-y-6 text-sm font-bold text-blue-100/60 uppercase tracking-widest">
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Cloud Hosting</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">NVMe VPS</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Domain Hub</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">SLL Certificates</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-black text-[10px] uppercase tracking-[0.3em] text-white/40 mb-10">Company</h4>
                        <ul class="space-y-6 text-sm font-bold text-blue-100/60 uppercase tracking-widest">
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">About Data</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Security SLA</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Legal Policy</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Careers</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-black text-[10px] uppercase tracking-[0.3em] text-white/40 mb-10">Support</h4>
                        <ul class="space-y-6 text-sm font-bold text-blue-100/60 uppercase tracking-widest">
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Status Page</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Documentation</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Contact Dev</a></li>
                            <li><a href="#" class="hover:text-brand-blue transition-colors italic">Abuse Report</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="pt-16 border-t border-white/5 flex flex-col md:flex-row justify-between items-center text-[10px] font-black uppercase tracking-[0.4em] text-white/20">
                    <p>&copy; {{ date('Y') }} {{ $siteSetting->site_name ?? 'IrfanHosting' }} &bull; Enterprise Class Infrastructure</p>
                    <div class="flex items-center space-x-10 mt-10 md:mt-0 grayscale opacity-30 invert">
                         <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-3">
                         <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-5">
                         <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-3">
                    </div>
                </div>
            </div>
        </footer>

        <x-chat-widget />

        <script>
            AOS.init({
                once: true,
                duration: 1000,
                offset: 50,
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#0f172a',
                    borderRadius: '2rem'
                });
            @endif

            @if($errors->has('email'))
                Swal.fire({
                    icon: 'error',
                    title: 'Opps...',
                    text: '{{ $errors->first('email') }}',
                    confirmButtonColor: '#0f172a',
                    borderRadius: '2rem'
                });
            @endif
        </script>
    </body>
</html>
