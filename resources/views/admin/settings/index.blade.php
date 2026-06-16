@extends('layouts.admin')

@section('header', 'System Configuration')

@section('content')
<div class="max-w-5xl mx-auto px-2 pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">System Settings</h2>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase tracking-widest">Global Variables & Branding</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <form action="{{ route('admin.settings.update', $setting) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="p-10 md:p-16 space-y-12">
                <!-- Branding Section -->
                <section>
                    <div class="flex items-center space-x-4 mb-8">
                        <div class="w-10 h-10 bg-blue-50 text-brand-blue rounded-xl flex items-center justify-center font-black">
                            <i class="fas fa-paint-brush text-xs"></i>
                        </div>
                        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Identitas & Branding</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pl-14">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Nama Website</label>
                            <input type="text" name="site_name" value="{{ $setting->site_name }}" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-bold text-slate-700 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Logo Perusahaan</label>
                            <div class="flex items-center space-x-6">
                                @if($setting->logo)
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 p-2 flex items-center justify-center border border-slate-200">
                                        <img src="{{ asset('storage/' . $setting->logo) }}" class="max-w-full max-h-full object-contain">
                                    </div>
                                @endif
                                <input type="file" name="logo" class="flex-1 text-[10px] text-slate-400 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-slate-100 file:text-slate-600 hover:file:bg-brand-blue hover:file:text-white transition-all cursor-pointer">
                            </div>
                        </div>
                    </div>
                </section>

                <hr class="border-slate-50">

                <!-- Contact & Access Section -->
                <section>
                    <div class="flex items-center space-x-4 mb-8">
                        <div class="w-10 h-10 bg-purple-50 text-purple-500 rounded-xl flex items-center justify-center font-black">
                            <i class="fas fa-link text-xs"></i>
                        </div>
                        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Kontak & Akses Panel</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pl-14">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Email Support</label>
                            <input type="email" name="email" value="{{ $setting->email }}" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-bold text-slate-700 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Nomor WhatsApp (62812...)</label>
                            <input type="text" name="whatsapp_number" value="{{ $setting->whatsapp_number }}" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-black text-slate-700 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">cPanel Login URL</label>
                            <input type="url" name="cpanel_link" value="{{ $setting->cpanel_link }}" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-mono text-xs text-slate-500 shadow-sm" placeholder="https://cpanel.domain.com">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">phpMyAdmin/Database Access URL</label>
                            <input type="url" name="phpmyadmin_link" value="{{ $setting->phpmyadmin_link }}" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-mono text-xs text-slate-500 shadow-sm" placeholder="https://pma.domain.com">
                        </div>
                    </div>
                </section>

                <hr class="border-slate-50">

                <!-- Address & Messaging -->
                <section>
                    <div class="flex items-center space-x-4 mb-8">
                        <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center font-black">
                            <i class="fas fa-comment-dots text-xs"></i>
                        </div>
                        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Pesan & Alamat</h3>
                    </div>

                    <div class="space-y-8 pl-14">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">WhatsApp Welcome Message</label>
                            <textarea name="whatsapp_message" rows="3" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 shadow-sm" required>{{ $setting->whatsapp_message }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Alamat Perusahaan</label>
                            <textarea name="address" rows="3" class="w-full px-6 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 shadow-sm" required>{{ $setting->address }}</textarea>
                        </div>
                    </div>
                </section>
            </div>

            <div class="p-10 bg-slate-50/50 border-t border-slate-50 text-right flex justify-between items-center">
                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest pl-6">Last Updated: <span class="text-slate-400">{{ $setting->updated_at->format('d M Y, H:i') }}</span></p>
                <button type="submit" class="bg-brand-blue text-white px-12 py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-2xl shadow-blue-500/20 hover:scale-105 active:scale-95 transition-all">
                    SIMPAN PERUBAHAN
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
