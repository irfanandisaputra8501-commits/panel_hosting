<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $siteSetting->site_name ?? 'IrfanHosting' }} - Authentication</title>
        @if($siteSetting && $siteSetting->logo)
            <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteSetting->logo) }}">
        @endif

        <!-- Fonts: Outfit & Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
        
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
            .auth-bg {
                background: radial-gradient(circle at top right, #1e293b, #0f172a);
            }
            .glass-panel {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.1);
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
            @keyframes floating {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
                100% { transform: translateY(0px); }
            }
        </style>
    </head>
    <body class="font-sans text-slate-800 antialiased loading overflow-x-hidden">
        <!-- Page Loader Overlay -->
        <div id="page-loader">
            <div class="flex flex-col items-center">
                <div class="loader-pulse"></div>
                <p class="mt-4 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 animate-pulse">Loading ....</p>
            </div>
        </div>

        <div class="min-h-screen flex flex-col md:flex-row overflow-hidden italic">
            <!-- Left Side: Branding -->
            <div class="hidden md:flex md:w-[40%] lg:w-[45%] auth-bg p-12 lg:p-20 flex-col justify-between text-white relative">
                <div class="z-10 relative">
                    <div class="mb-16">
                        <a href="/" class="text-2xl font-black font-heading tracking-tight flex items-center transition-transform hover:scale-105 active:scale-95 duration-300">
                            @if($siteSetting && $siteSetting->logo)
                                <img src="{{ asset('storage/' . $siteSetting->logo) }}" class="h-10 w-auto mr-4">
                            @else
                                <div class="w-10 h-10 bg-brand-blue rounded-xl flex items-center justify-center text-white mr-4 shadow-lg">
                                    <i class="fas fa-bolt text-xl"></i>
                                </div>
                            @endif
                            <span class="uppercase tracking-tighter">{{ $siteSetting->site_name ?? 'IrfanHosting' }}</span>
                        </a>
                    </div>
                    
                    <h1 class="text-4xl lg:text-6xl font-black font-heading leading-[1.1] mb-8 tracking-tight uppercase">
                        Unlocking <br><span class="text-brand-blue">Cloud</span> <br>Potentials.
                    </h1>
                    <p class="text-lg text-blue-100/60 font-medium max-w-sm leading-relaxed mb-16 italic">
                        Infrastruktur masa depan untuk skala bisnis tanpa batas. Masuk dan mulai manajemen node Anda sekarang.
                    </p>

                    <div class="glass-panel p-8 rounded-[2.5rem] max-w-xs shadow-2xl transition-transform hover:translate-y-[-5px]">
                        <div class="flex items-center space-x-5">
                            <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-2xl text-brand-blue border border-white/10">
                                <i class="fas fa-microchip"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-sm uppercase tracking-widest text-white italic">Deployment Ready</h4>
                                <p class="text-[10px] font-black uppercase tracking-widest text-blue-100/40 mt-1">Litespeed Enterprise</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Text -->
                <div class="z-10 text-[10px] font-black text-blue-100/30 uppercase tracking-[0.4em] italic">
                    &copy; {{ date('Y') }} {{ $siteSetting->site_name ?? 'IrfanHosting' }} &bull; Enterprise Infrastructure
                </div>

                <!-- Decoration -->
                <div class="absolute bottom-[-10%] right-[-10%] w-[500px] lg:w-[700px] opacity-10 pointer-events-none float-element">
                    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="w-full h-full fill-blue-400">
                        <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="0.1" fill="none" />
                        <path d="M50 10 L50 90 M10 50 L90 50" stroke="currentColor" stroke-width="0.1" />
                    </svg>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="flex-1 flex flex-col justify-center bg-white relative">
                <div class="max-w-md w-full mx-auto px-8 py-16 lg:px-12 relative z-10">
                    <!-- Mobile Logo -->
                    <div class="mb-12 block md:hidden text-center">
                        <a href="/" class="inline-flex flex-col items-center">
                            @if($siteSetting && $siteSetting->logo)
                                <img src="{{ asset('storage/' . $siteSetting->logo) }}" class="h-12 w-auto mb-4">
                            @else
                                <div class="w-12 h-12 bg-brand-blue rounded-xl flex items-center justify-center text-white mb-4 shadow-lg">
                                    <i class="fas fa-bolt text-2xl"></i>
                                </div>
                            @endif
                            <span class="text-2xl font-black font-heading tracking-tight text-slate-800 uppercase">{{ $siteSetting->site_name ?? 'IrfanHosting' }}</span>
                        </a>
                    </div>
                    
                    <div class="mb-12">
                        <h2 class="text-3xl font-black text-slate-800 font-heading tracking-tight uppercase mb-3">{{ $title ?? 'Access Portal' }}</h2>
                        <div class="text-[11px] font-black uppercase tracking-widest text-slate-400 italic">
                            {{ $slot_subtitle ?? 'Silakan lengkapi kredensial Anda.' }}
                        </div>
                    </div>

                    <div class="auth-form-container">
                        {{ $slot }}
                    </div>
                    
                    <div class="mt-20 pt-10 border-t border-slate-50 flex justify-between items-center text-[10px] font-black text-slate-300 uppercase tracking-[0.3em] italic">
                        <span class="flex items-center"><i class="fas fa-shield-alt mr-2 text-brand-blue/30"></i> DDoS Filtered</span>
                        <span class="flex items-center"><i class="fas fa-fingerprint mr-2 text-brand-blue/30"></i> Secure Session</span>
                    </div>
                </div>
            </div>
        </div>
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
        </script>
    </body>
</html>
