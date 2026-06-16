<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $siteSetting->site_name ?? 'IrfanHosting' }} Admin</title>
        @if($siteSetting && $siteSetting->logo)
            <link rel="icon" type="image/png" href="{{ asset('storage/' . $siteSetting->logo) }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: '#2563eb',
                            brand: {
                                blue: '#3b82f6',
                                green: '#22c55e',
                            }
                        },
                        fontFamily: {
                            sans: ['Nunito', 'sans-serif'],
                        },
                    }
                }
            }

            // SweetAlert Configuration
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            function confirmDelete(formId, message = 'Data yang dihapus tidak dapat dikembalikan!') {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    borderRadius: '1.5rem',
                    customClass: {
                        popup: 'rounded-[1.5rem] font-sans',
                        title: 'font-black uppercase tracking-tight text-slate-800',
                        confirmButton: 'rounded-xl font-black text-[10px] uppercase tracking-widest px-6 py-3',
                        cancelButton: 'rounded-xl font-black text-[10px] uppercase tracking-widest px-6 py-3'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(formId).submit();
                    }
                })
                return false;
            }
        </script>
        <style>
            [x-cloak] { display: none !important; }
            .sidebar-link-active {
                background-color: rgba(37, 99, 235, 0.1);
                border-right: 4px solid #2563eb;
                color: #2563eb;
            }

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
                width: 35px;
                height: 35px;
                background-color: #2563eb;
                border-radius: 50%;
                animation: sk-scaleout 1.0s infinite ease-in-out;
            }
            @keyframes sk-scaleout {
                0% { transform: scale(0); } 
                100% { transform: scale(1.0); opacity: 0; }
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
    <body class="font-sans antialiased bg-gray-50 loading">
        <!-- Page Loader -->
        <div id="page-loader">
            <div class="flex flex-col items-center">
                <div class="loader-pulse"></div>
                <p class="mt-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Loading ....</p>
            </div>
        </div>

        <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true }">
            <!-- Sidebar -->
            <div :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-white shadow-lg transition-all duration-300 ease-in-out flex flex-col">
                <div class="p-6 flex items-center justify-between">
                    <h1 class="text-xl font-bold text-primary" x-show="sidebarOpen">{{ $siteSetting->site_name ?? 'IrfanHosting' }} Admin</h1>
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-primary transition-colors">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                
                <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.dashboard') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-tachometer-alt w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.packages.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.packages.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-box w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Hosting Packages</span>
                    </a>
                    <a href="{{ route('admin.hostings.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.hostings.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-server w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Hostings</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.users.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-users w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Users</span>
                    </a>
                    <a href="{{ route('admin.support.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.support.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-comments w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Support Chat</span>
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.payments.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-check-double w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Verifikasi</span>
                    </a>
                    <a href="{{ route('admin.payment-methods.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.payment-methods.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-credit-card w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Payment Methods</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 transition-colors {{ request()->routeIs('admin.settings.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                        <i class="fas fa-cog w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen">Settings</span>
                    </a>
                </nav>
                
                <div class="p-4 border-t">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full p-3 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                            <i class="fas fa-sign-out-alt w-6"></i>
                            <span class="ml-3" x-show="sidebarOpen">{{ __('Log Out') }}</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <header class="bg-white shadow-sm p-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <h2 class="text-lg font-semibold text-gray-800">@yield('header')</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">{{ auth()->user()->name }}</span>
                        <div class="h-8 w-8 rounded-full bg-primary text-white flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-6">
                    @yield('content')
                </main>
            </div>
        </div>
        


        <script>
            // Handle Page Loader
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    document.body.classList.remove('loading');
                }, 300);
            });

            window.addEventListener('beforeunload', () => {
                document.body.classList.add('loading');
            });

            @if (session('success'))
                Toast.fire({
                    icon: 'success',
                    title: '{{ session('success') }}'
                });
            @endif

            @if (session('error'))
                Toast.fire({
                    icon: 'error',
                    title: '{{ session('error') }}'
                });
            @endif
        </script>
    </body>
</html>
