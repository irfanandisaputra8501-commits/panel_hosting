@extends('layouts.admin')

@section('header', 'Add Payment Method')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50">
            <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Metode Pembayaran Baru</h3>
            <p class="text-slate-400 text-xs font-medium mt-1">Tambahkan rekening bank atau QRIS untuk menerima pembayaran dari pelanggan.</p>
        </div>

        <form action="{{ route('admin.payment-methods.store') }}" method="POST" enctype="multipart/form-data" x-data="{ type: 'transfer', methodName: '' }">
            @csrf
            <div class="p-10 space-y-8">
                
                <!-- Method Selection -->
                <div class="grid grid-cols-2 gap-4 p-2 bg-slate-100 rounded-2xl">
                    <button type="button" @click="type = 'transfer'" :class="type === 'transfer' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500'" class="py-3 rounded-xl font-black text-xs uppercase tracking-widest transition-all">
                        Bank Transfer
                    </button>
                    <button type="button" @click="type = 'qris'" :class="type === 'qris' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500'" class="py-3 rounded-xl font-black text-xs uppercase tracking-widest transition-all">
                        QRIS Digital
                    </button>
                    <input type="hidden" name="type" :value="type">
                </div>

                <!-- Bank Name / Method Name -->
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Nama Bank / Metode</label>
                    <input type="text" name="name" x-model="methodName" required 
                    class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800" placeholder="Contoh: Bank BCA">
                    
                    <div class="mt-4 flex flex-wrap gap-2" x-show="type === 'transfer'">
                        @foreach(['Bank BCA', 'Bank Mandiri', 'Bank BRI', 'Bank BNI', 'Bank Syariah Indonesia (BSI)', 'DANA', 'OVO', 'GoPay'] as $bank)
                        <button type="button" @click="methodName = '{{ $bank }}'" class="text-[10px] font-black text-slate-400 bg-slate-100 hover:bg-brand-blue hover:text-white px-3 py-1.5 rounded-lg transition-all uppercase tracking-widest">{{ $bank }}</button>
                        @endforeach
                    </div>
                </div>

                <template x-if="type === 'transfer'">
                    <div class="space-y-8 animate-in fade-in slide-in-from-top-2 duration-300">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Atas Nama (Pemilik)</label>
                                <input type="text" name="account_name" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800" placeholder="Contoh: IrfanHosting">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Nomor Rekening</label>
                                <input type="text" name="account_number" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800" placeholder="000-000-000">
                            </div>
                        </div>
                    </div>
                </template>

                <template x-if="type === 'qris'">
                    <div class="space-y-8 animate-in fade-in slide-in-from-top-2 duration-300">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">QRIS String (Data Mentah)</label>
                            <textarea name="qris_string" rows="3" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-mono text-xs" placeholder="000201010211..."></textarea>
                            <p class="mt-3 text-[10px] text-slate-400 font-medium italic">* Gunakan teks hasil scan QRIS untuk fitur otomatis.</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Upload Gambar QRIS (Opsional)</label>
                            <input type="file" name="qris_image" class="w-full text-xs text-slate-400 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-slate-100 file:text-slate-600 hover:file:bg-brand-blue hover:file:text-white transition-all cursor-pointer">
                        </div>
                    </div>
                </template>

                <div class="pt-6 border-t border-slate-50">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                        <div class="relative w-11 h-6 bg-slate-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-blue"></div>
                        <span class="ms-3 text-xs font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Aktifkan Metode Ini</span>
                    </label>
                </div>
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end space-x-4">
                <a href="{{ route('admin.payment-methods.index') }}" class="px-8 py-4 text-slate-400 font-black text-[10px] uppercase tracking-widest hover:text-slate-600 transition-all">Batal</a>
                <button type="submit" class="bg-brand-blue text-white px-10 py-4 rounded-[1.2rem] font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 active:scale-95 transition-all">
                    Simpan Metode
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
