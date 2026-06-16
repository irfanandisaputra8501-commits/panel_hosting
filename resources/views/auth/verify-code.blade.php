<x-guest-layout>
    <x-slot name="title">Verifikasi Email</x-slot>
    <x-slot name="slot_subtitle">
        Masukkan 6 digit kode yang dikirim ke email <b>{{ Auth::user()->email }}</b>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-2xl text-green-600 text-sm font-bold flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-6 text-sm text-slate-600 leading-relaxed">
        Terima kasih telah bergabung dengan <b>IrfanHosting</b>! Silakan masukkan kode verifikasi 6-digit untuk mengaktifkan akun Anda.
    </div>

    <form method="POST" action="{{ route('verification.verify-code') }}" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label for="code" class="font-bold text-slate-400 uppercase text-[10px] tracking-widest ml-1">Kode Verifikasi</label>
            <input id="code" type="text" name="code" required autofocus placeholder="000000" maxlength="6"
            class="w-full px-5 py-5 bg-slate-50 border border-slate-100 rounded-3xl focus:border-brand-blue focus:bg-white transition-all outline-none text-3xl font-black tracking-[0.4em] text-center text-slate-800 placeholder:text-slate-200">
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-4 bg-brand-blue text-white font-bold rounded-2xl shadow-lg shadow-brand-blue/20 hover:brightness-110 active:scale-95 transition-all text-sm uppercase tracking-widest">
                Verifikasi Akun
            </button>
        </div>
    </form>

    <div class="mt-10 flex flex-col items-center space-y-6">
        <div class="text-xs font-medium text-slate-400">
            Tidak menerima kode? 
            <form method="POST" action="{{ route('verification.resend-code') }}" class="inline">
                @csrf
                <button type="submit" class="text-brand-blue font-bold hover:underline">Kirim Ulang Kode</button>
            </form>
        </div>

        <div class="w-full border-t border-slate-50 pt-6">
            <form method="POST" action="{{ route('logout') }}" class="text-center">
                @csrf
                <button type="submit" class="text-[10px] font-black text-slate-300 hover:text-red-500 uppercase tracking-[0.2em] transition-colors">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar & Ganti Akun
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
