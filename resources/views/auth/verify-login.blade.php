<x-guest-layout>
    <x-slot name="title">Verifikasi Keamanan</x-slot>
    <x-slot name="slot_subtitle">
    Kami telah mengirimkan kode 6-digit ke email terdaftar Anda.<br>
    <span class="text-red-600">
        Silahkan cek di folder spam jika kode tidak ditemukan di kotak masuk.
    </span>
</x-slot>
    <form method="POST" action="{{ route('login.verify') }}" class="space-y-8">
        @csrf

        <!-- Verification Code -->
        <div>
            <x-input-label for="code" :value="__('Kode Verifikasi')" />
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <x-text-input id="code" class="block mt-1 w-full pl-14 tracking-[0.8em] font-black text-center text-xl" type="text" name="code" :value="old('code')" required autofocus autocomplete="one-time-code" placeholder="000000" />
            </div>
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="space-y-6 pt-4">
            <x-primary-button>
                {{ __('Verifikasi & Masuk') }}
            </x-primary-button>

            <div class="flex items-center justify-center">
                <button type="submit" form="resend-form" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-brand-blue transition-colors flex items-center">
                    <i class="fas fa-redo-alt mr-2 text-[8px]"></i> Tidak menerima kode? Kirim ulang
                </button>
            </div>
        </div>
    </form>

    <form id="resend-form" method="POST" action="{{ route('login.verify.resend') }}" class="hidden">
        @csrf
    </form>

    @if (session('status'))
        <div class="mt-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl">
            <p class="text-[10px] font-black uppercase tracking-widest text-emerald-600 text-center">
                <i class="fas fa-check-circle mr-2"></i> {{ session('status') }}
            </p>
        </div>
    @endif

    <div class="mt-12 text-center">
        <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-300 hover:text-slate-500 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Login
        </a>
    </div>
</x-guest-layout>
