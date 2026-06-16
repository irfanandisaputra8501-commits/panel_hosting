@extends('layouts.admin')

@section('header', 'Tambah User')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-slate-400 text-xs font-bold uppercase tracking-widest hover:text-brand-blue transition-colors flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke List
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="p-10 border-b border-slate-50 bg-slate-50/30">
            <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Create New Account</h3>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase tracking-widest">Informasi Dasar Pengguna Baru</p>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-10 space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                            <i class="fas fa-user text-xs"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                        class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 text-sm shadow-sm" placeholder="John Doe">
                    </div>
                    @error('name') <p class="text-xs text-red-500 font-bold mt-2 ml-1 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Alamat Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                            <i class="fas fa-envelope text-xs"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                        class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 text-sm shadow-sm" placeholder="email@example.com">
                    </div>
                    @error('email') <p class="text-xs text-red-500 font-bold mt-2 ml-1 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                            <i class="fas fa-lock text-xs"></i>
                        </div>
                        <input type="password" name="password" required 
                        class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 text-sm shadow-sm" placeholder="••••••••">
                    </div>
                    @error('password') <p class="text-xs text-red-500 font-bold mt-2 ml-1 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Account Role</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                            <i class="fas fa-shield-alt text-xs"></i>
                        </div>
                        <select name="role" required class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 text-sm shadow-sm appearance-none">
                            <option value="user">User / Client</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-10 flex justify-end">
                <button type="submit" class="bg-brand-blue text-white px-12 py-5 rounded-2xl text-[11px] font-black uppercase tracking-[0.2em] shadow-2xl shadow-blue-500/30 hover:scale-105 active:scale-95 transition-all">
                    Simpan User Baru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
