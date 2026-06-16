<x-guest-layout>
    <x-slot name="title">Daftar Akun</x-slot>
    <x-slot name="slot_subtitle">
        Sudah menjadi member? <a href="{{ route('login') }}" class="text-brand-blue font-black hover:underline italic">Masuk Di Sini</a>
    </x-slot>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                    <i class="fas fa-id-badge"></i>
                </div>
                <x-text-input id="name" class="block mt-1 w-full pl-14" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                    <i class="fas fa-envelope"></i>
                </div>
                <x-text-input id="email" class="block mt-1 w-full pl-14" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@company.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Kata Sandi')" />
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                        <i class="fas fa-lock"></i>
                    </div>
                    <x-text-input id="password" class="block mt-1 w-full pl-14 text-xs" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi')" />
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <x-text-input id="password_confirmation" class="block mt-1 w-full pl-14 text-xs" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="space-y-6 pt-6">
            <x-primary-button>
                {{ __('Buat Akun Baru') }}
            </x-primary-button>

            <div class="relative flex items-center justify-center py-2">
                <div class="w-full border-t border-slate-50"></div>
                <span class="absolute px-4 bg-white text-[9px] font-black text-slate-300 uppercase tracking-[0.3em]">Atau Daftar Dengan</span>
            </div>

            <a href="{{ route('google.login') }}" class="w-full py-5 bg-white border border-slate-100 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] flex items-center justify-center hover:bg-slate-50 hover:border-slate-200 active:scale-95 transition-all shadow-sm">
                <svg class="w-5 h-5 mr-4" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Google Account
            </a>
        </div>
    </form>
</x-guest-layout>
