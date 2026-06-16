<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $siteSetting->site_name ?? 'IrfanHosting' }} - Portal Pelanggan</title>
        @if($siteSetting && $siteSetting->logo)
            <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteSetting->logo) }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                blue: '#3b82f6',
                                dark: '#0f172a',
                                green: '#10b981',
                                light: '#f8fafc',
                                border: '#f1f5f9',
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
            [x-cloak] { display: none !important; }
            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
            
            .sidebar-link.active {
                background: linear-gradient(to right, #eff6ff, #ffffff);
                color: #3b82f6;
            }
            .sidebar-link.active i {
                color: #3b82f6;
            }
            
            .glass-card {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.4);
            }

            @keyframes subtle-float {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-5px); }
                100% { transform: translateY(0px); }
            }
            .float-element { animation: subtle-float 4s ease-in-out infinite; }

            /* Page Loader Styles */
            #page-loader {
                position: fixed;
                inset: 0;
                background: white;
                z-index: 9999;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: opacity 0.5s ease, visibility 0.5s ease;
            }
            .loader-pulse {
                width: 40px;
                height: 40px;
                background-color: #3b82f6;
                border-radius: 12px;
                animation: sk-pulse 1.2s infinite ease-in-out;
            }
            @keyframes sk-pulse {
                0% { transform: scale(0); opacity: 0.8; }
                100% { transform: scale(1.5); opacity: 0; }
            }
            body.loading #page-loader {
                opacity: 1;
                visibility: visible;
            }
            body:not(.loading) #page-loader {
                opacity: 0;
                visibility: hidden;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-600 bg-[#fbfcfd] loading" x-data="{ sidebarOpen: false }">
        
        <!-- Page Loader Overlay -->
        <div id="page-loader">
            <div class="flex flex-col items-center">
                <div class="loader-pulse"></div>
                <p class="mt-4 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 animate-pulse">Loading ....</p>
            </div>
        </div>

        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-100 transition-transform duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] lg:translate-x-0 lg:static lg:inset-0 shadow-2xl shadow-slate-200/20">
                <div class="flex flex-col h-full">
                    <!-- Brand Section -->
                    <div class="p-8 flex items-center justify-between">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                            @if($siteSetting && $siteSetting->logo)
                                <div class="bg-blue-50 p-2 rounded-2xl group-hover:scale-110 transition-transform">
                                    <img src="{{ asset('storage/' . $siteSetting->logo) }}" class="h-6 w-auto">
                                </div>
                            @endif
                            <span class="text-xl font-black font-heading tracking-tight text-slate-800 leading-none">{{ $siteSetting->site_name ?? 'IrfanHosting' }}</span>
                        </a>
                        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 px-6 py-4 space-y-1.5 overflow-y-auto">
                        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center px-5 py-3.5 rounded-2xl font-bold text-[13px] text-slate-400 hover:text-slate-900 group transition-all">
                            <i class="fas fa-th-large w-5 mr-4 text-slate-300 group-hover:text-brand-blue transition-colors"></i> Dashboard
                        </a>
                        <a href="{{ route('hostings.index') }}" class="sidebar-link {{ request()->routeIs('hostings.*') ? 'active' : '' }} flex items-center px-5 py-3.5 rounded-2xl font-bold text-[13px] text-slate-400 hover:text-slate-900 group transition-all">
                            <i class="fas fa-server w-5 mr-4 text-slate-300 group-hover:text-brand-blue transition-colors"></i> Hosting Saya
                        </a>
                        <a href="{{ route('invoices.index') }}" class="sidebar-link {{ request()->routeIs('invoices.*') ? 'active' : '' }} flex items-center px-5 py-3.5 rounded-2xl font-bold text-[13px] text-slate-400 hover:text-slate-900 group transition-all">
                            <i class="fas fa-file-invoice-dollar w-5 mr-4 text-slate-300 group-hover:text-brand-blue transition-colors"></i> Penagihan
                        </a>
                        <a href="{{ route('order.index') }}" class="sidebar-link {{ request()->routeIs('order.*') ? 'active' : '' }} flex items-center px-5 py-3.5 rounded-2xl font-bold text-[13px] text-slate-400 hover:text-slate-900 group transition-all">
                            <i class="fas fa-shopping-cart w-5 mr-4 text-slate-300 group-hover:text-brand-blue transition-colors"></i> Pesan Baru
                        </a>
                        
                        <div class="pt-8 pb-3 px-5 uppercase text-[9px] font-black tracking-[0.2em] text-slate-300">Setelan Akun</div>
                        
                        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }} flex items-center px-5 py-3.5 rounded-2xl font-bold text-[13px] text-slate-400 hover:text-slate-900 group transition-all">
                            <i class="fas fa-user-circle w-5 mr-4 text-slate-300 group-hover:text-brand-blue transition-colors"></i> Profil Saya
                        </a>
                    </nav>

                    <!-- User Section at bottom -->
                    <div class="p-6">
                        <div class="bg-slate-50 rounded-3xl p-5 mb-4 group hover:bg-slate-100 transition-colors cursor-pointer">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-2xl bg-white flex items-center justify-center font-black text-brand-blue shadow-sm text-sm border border-slate-100 mr-3">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[12px] font-black text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Active Client</p>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-5 py-3.5 rounded-2xl font-black text-[11px] uppercase tracking-widest text-red-400 hover:bg-red-50 hover:text-red-500 transition-all">
                                <i class="fas fa-sign-out-alt w-5 mr-3"></i> Keluar Portal
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content Container -->
            <div class="flex-1 flex flex-col overflow-hidden relative">
                <!-- Topbar -->
                <header class="h-24 bg-transparent flex items-center justify-between px-8 lg:px-12 relative z-10">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden w-12 h-12 bg-white flex items-center justify-center text-slate-500 mr-4 rounded-2xl shadow-sm border border-slate-50">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div class="flex flex-col">
                            <h2 class="text-xl font-black text-slate-800 font-heading tracking-tight uppercase">
                                @if(request()->routeIs('dashboard')) Dashboard @endif
                                @if(request()->routeIs('hostings.*')) Services @endif
                                @if(request()->routeIs('invoices.*')) Bill & Payments @endif
                                @if(request()->routeIs('order.*')) New Order @endif
                                @if(request()->routeIs('profile.*')) Account @endif
                            </h2>
                            <p class="text-[10px] font-black text-brand-blue uppercase tracking-[0.25em] mt-0.5">
                                @if(request()->routeIs('dashboard')) Aktivitas Terbaru @endif
                                @if(request()->routeIs('hostings.*')) Cloud Hosting Saya @endif
                                @if(request()->routeIs('invoices.*')) Riwayat Transaksi @endif
                                @if(request()->routeIs('order.*')) Kustomisasi Paket @endif
                                @if(request()->routeIs('profile.*')) Informasi Profil @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-6">
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-black text-slate-800">{{ auth()->user()->name }}</span>
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Pelanggan Terdaftar</span>
                        </div>
                        <div class="w-12 h-12 bg-white rounded-2xl border border-slate-100 shadow-xl shadow-slate-200/20 flex items-center justify-center text-brand-blue font-black overflow-hidden ring-4 ring-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-8 lg:p-12 pt-4">
                    <div class="max-w-[1400px] mx-auto min-h-screen">
                        {{ $slot }}
                    </div>
                    
                    <footer class="mt-24 py-12 border-t border-slate-100 text-center">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.3em] mb-4">
                            &copy; {{ date('Y') }} {{ $siteSetting->site_name ?? 'IrfanHosting' }} &bull; Enterprise Cloud Solution
                        </p>
                        <div class="flex justify-center items-center space-x-6 text-[10px] font-black text-slate-300 uppercase tracking-widest opacity-50">
                            <span class="flex items-center"><i class="fas fa-bolt mr-2 text-brand-blue"></i> Litespeed</span>
                            <span class="flex items-center"><i class="fas fa-shield-alt mr-2 text-brand-blue"></i> SSL Security</span>
                            <span class="flex items-center"><i class="fas fa-headset mr-2 text-brand-blue"></i> 24/7 Support</span>
                        </div>
                    </footer>
                </main>
            </div>
        </div>

        <x-chat-widget />

        <script>
            // Handle Page Loader visibility
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    document.body.classList.remove('loading');
                }, 300);
            });

            // Show loader on navigation
            window.addEventListener('beforeunload', () => {
                document.body.classList.add('loading');
            });

            // Optional: Show loader on link clicks (excluding hashes and target="_blank")
            document.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', (e) => {
                    const href = link.getAttribute('href');
                    if (href && !href.startsWith('#') && !link.hasAttribute('target') && !e.ctrlKey && !e.metaKey) {
                        // The beforeunload will handle the display
                    }
                });
            });
        </script>
    </body>
</html>
