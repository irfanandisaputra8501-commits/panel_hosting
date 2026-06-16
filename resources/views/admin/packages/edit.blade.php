@extends('layouts.admin')

@section('header', 'Edit Hosting Package')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50">
            <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Edit Paket: {{ $package->name }}</h3>
            <p class="text-slate-400 text-xs font-medium mt-1">Sesuaikan kembali penyimpanan dan harga berjenjang.</p>
        </div>

        <form action="{{ route('admin.packages.update', $package) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-10 space-y-10">
                <!-- Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Nama Paket</label>
                        <input type="text" name="name" value="{{ $package->name }}" required class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Bandwidth / Traffic</label>
                        <input type="text" name="bandwidth" value="{{ $package->bandwidth }}" required class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800">
                    </div>
                </div>

                <!-- Storage Config -->
                <div class="p-8 bg-blue-50/50 rounded-[2rem] border border-blue-100/50">
                    <h4 class="text-[10px] font-black text-brand-blue uppercase tracking-[0.2em] mb-6">Konfigurasi Penyimpanan</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Kapasitas</label>
                            <input type="number" name="storage" value="{{ $package->storage }}" required class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Satuan</label>
                            <select name="storage_unit" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800">
                                <option value="MB" {{ $package->storage_unit == 'MB' ? 'selected' : '' }}>MegaByte (MB)</option>
                                <option value="GB" {{ $package->storage_unit == 'GB' ? 'selected' : '' }}>GigaByte (GB)</option>
                                <option value="TB" {{ $package->storage_unit == 'TB' ? 'selected' : '' }}>TeraByte (TB)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing Config -->
                <div class="p-8 bg-slate-50 rounded-[2rem] border border-slate-100">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Harga Berjenjang (Flexi-Billing)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Harga Per Bulan (Bulanan)</label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-300">Rp</span>
                                <input type="number" name="price_monthly" value="{{ $package->price_monthly }}" required class="w-full pl-16 pr-6 py-4 rounded-2xl border border-slate-100 bg-white focus:border-brand-blue outline-none transition-all font-black text-slate-800">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Harga Per Tahun (12 Bulan)</label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-300">Rp</span>
                                <input type="number" name="price_yearly" value="{{ $package->price_yearly }}" required class="w-full pl-16 pr-6 py-4 rounded-2xl border border-slate-100 bg-white focus:border-brand-blue outline-none transition-all font-black text-slate-800">
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Deskripsi Fitur</label>
                    <textarea name="description" rows="4" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-medium text-slate-600">{{ $package->description }}</textarea>
                </div>
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end space-x-4">
                <a href="{{ route('admin.packages.index') }}" class="px-8 py-4 text-slate-400 font-black text-[10px] uppercase tracking-widest hover:text-slate-600">Batal</a>
                <button type="submit" class="bg-brand-blue text-white px-12 py-4 rounded-[1.2rem] font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 transition-all">
                    Update Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
