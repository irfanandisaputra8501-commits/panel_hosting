@extends('layouts.admin')

@section('header', 'Hosting Detail: ' . $hosting->domain_input)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-8 border-b border-gray-50 bg-gray-50 flex justify-between items-center">
            <div>
                <h3 class="text-2xl font-black text-gray-800">{{ $hosting->domain_input }}</h3>
                <p class="text-gray-500 font-medium">{{ $hosting->user->name }} - {{ $hosting->package->name }}</p>
            </div>
            <div class="text-right">
                <span class="px-4 py-1 rounded-full text-xs font-black uppercase {{ $hosting->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $hosting->status }}
                </span>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Hosting Access -->
                <div>
                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">AKSES HOSTING</h4>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Username</label>
                            <input type="text" readonly value="{{ $hosting->hosting_username }}" class="w-full bg-gray-50 border-none rounded-lg text-sm font-bold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Password</label>
                            <input type="text" readonly value="{{ $hosting->hosting_password }}" class="w-full bg-gray-50 border-none rounded-lg text-sm font-bold text-gray-800">
                        </div>
                    </div>
                </div>

                <!-- Database Access -->
                <div>
                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">AKSES DATABASE</h4>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">DB Name</label>
                            <input type="text" readonly value="{{ $hosting->db_name }}" class="w-full bg-gray-50 border-none rounded-lg text-sm font-bold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">DB User</label>
                            <input type="text" readonly value="{{ $hosting->db_username }}" class="w-full bg-gray-50 border-none rounded-lg text-sm font-bold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">DB Password</label>
                            <input type="text" readonly value="{{ $hosting->db_password }}" class="w-full bg-gray-50 border-none rounded-lg text-sm font-bold text-gray-800">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
            <a href="{{ route('admin.hostings.index') }}" class="text-gray-600 font-bold hover:text-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
            @if($hosting->status === 'active')
            <form action="{{ route('admin.hostings.suspend', $hosting) }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-600 transition-colors">
                    SUSPEND ACCOUNT
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
