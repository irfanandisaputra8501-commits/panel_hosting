@extends('layouts.admin')

@section('header', 'Payment Methods')

@section('content')
<div x-data="{ 
    openModal: false, 
    isEdit: false, 
    isView: false,
    formUrl: '', 
    methodData: {
        id: '',
        name: '',
        type: 'transfer',
        account_name: '',
        account_number: '',
        qris_string: '',
        qris_image: '',
        is_active: 1
    },
    title: '',
    selectedItems: [],
    selectAll: false,
    
    toggleAll() {
        this.selectAll = !this.selectAll;
        const checkboxes = document.querySelectorAll('.row-checkbox');
        if (this.selectAll) {
            this.selectedItems = Array.from(checkboxes).map(el => el.value);
        } else {
            this.selectedItems = [];
        }
    },

    addMethod() {
        this.isEdit = false;
        this.isView = false;
        this.title = 'Tambah Metode Pembayaran';
        this.formUrl = '{{ route('admin.payment-methods.store') }}';
        this.methodData = {
            id: '',
            name: '',
            type: 'transfer',
            account_name: '',
            account_number: '',
            qris_string: '',
            qris_image: '',
            is_active: 1
        };
        this.openModal = true;
    },
    
    editMethod(method) {
        this.isEdit = true;
        this.isView = false;
        this.title = 'Edit Metode Pembayaran';
        this.formUrl = `/admin/payment-methods/${method.id}`;
        this.methodData = { ...method };
        this.openModal = true;
    },

    viewMethod(method) {
        this.isEdit = false;
        this.isView = true;
        this.title = 'Detail Metode Pembayaran';
        this.methodData = { ...method };
        this.openModal = true;
    }
}">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 px-2">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Payment Methods</h2>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase tracking-widest">Bank Transfer & Digital QRIS</p>
        </div>
        <button @click="addMethod()" class="bg-brand-blue text-white px-8 py-4 rounded-2xl text-[11px] font-black uppercase tracking-[0.2em] shadow-2xl shadow-blue-500/30 hover:scale-105 active:scale-95 transition-all flex items-center">
            <i class="fas fa-plus mr-3 text-xs"></i>
            Tambah Metode
        </button>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        
        <!-- Navigation & Actions Bar -->
        <div class="p-8 border-b border-slate-50 flex flex-col xl:flex-row justify-between items-center gap-8 bg-slate-50/30">
            <div class="flex flex-wrap items-center gap-6 w-full xl:w-auto">
                <!-- Search Bar -->
                <form action="{{ route('admin.payment-methods.index') }}" method="GET" class="relative group flex-1 md:flex-none">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama bank atau pemilik..." 
                    class="pl-12 pr-6 py-3.5 bg-white border border-slate-100 rounded-2xl focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/5 outline-none transition-all font-bold text-slate-600 text-xs w-full md:w-80 shadow-sm">
                </form>

                <!-- Bulk Action Indicator -->
                <div x-show="selectedItems.length > 0" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="flex items-center space-x-3 pl-6 border-l-2 border-brand-blue/20">
                    <div class="bg-brand-blue/10 text-brand-blue px-4 py-2 rounded-xl border border-brand-blue/20">
                        <span class="text-[10px] font-black uppercase tracking-widest"><span x-text="selectedItems.length"></span> Terpilih</span>
                    </div>

                    <form id="bulk-delete-methods" action="{{ route('admin.payment-methods.bulk-destroy') }}" method="POST" class="inline">
                        @csrf
                        <template x-for="id in selectedItems" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <button type="button" @click="confirmDelete('bulk-delete-methods', 'Semua metode yang terpilih akan dihapus!')" class="bg-red-500 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:scale-105 transition-all shadow-lg shadow-red-500/20">
                            Hapus Massal
                        </button>
                    </form>

                    <button @click="selectedItems = []; selectAll = false" class="text-slate-400 hover:text-slate-600 text-[10px] font-black uppercase tracking-widest px-3">
                        Batal
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-6 w-full xl:w-auto justify-between xl:justify-end border-t xl:border-t-0 pt-6 xl:pt-0 border-slate-100">
                <!-- Data Counter -->
                <div class="hidden sm:block">
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Showing <span class="text-slate-700 font-black">{{ $methods->firstItem() ?? 0 }} - {{ $methods->lastItem() ?? 0 }}</span> of <span class="text-slate-700 font-black">{{ $methods->total() }}</span></p>
                </div>

                <!-- Per Page Selector -->
                <div class="flex items-center bg-white border border-slate-100 rounded-2xl px-5 py-2 shadow-sm border-b-2 border-b-slate-100">
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest mr-4">Display:</span>
                    <select onchange="window.location.href = '{{ route('admin.payment-methods.index') }}?per_page=' + this.value + '&search={{ urlencode($search) }}'" 
                            class="bg-transparent border-none text-[12px] font-black text-slate-700 focus:ring-0 cursor-pointer p-0 pr-4">
                        @foreach([10, 25, 50, 100] as $count)
                            <option value="{{ $count }}" {{ $perPage == $count ? 'selected' : '' }}>{{ $count }} Data</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/80 text-slate-400 text-[10px] uppercase font-black tracking-[0.2em] border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-6 w-10">
                            <input type="checkbox" @click="toggleAll()" :checked="selectAll" class="rounded-md border-slate-200 text-brand-blue focus:ring-brand-blue/20 w-5 h-5 transition-all cursor-pointer">
                        </th>
                        <th class="px-8 py-6">Nama Metode</th>
                        <th class="px-8 py-6">Tipe</th>
                        <th class="px-8 py-6">Detail Rekening</th>
                        <th class="px-8 py-6">Status</th>
                        <th class="px-8 py-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($methods as $method)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6 text-xs w-10">
                            <input type="checkbox" x-model="selectedItems" value="{{ $method->id }}" class="row-checkbox rounded-md border-slate-200 text-brand-blue focus:ring-brand-blue/20 w-5 h-5 cursor-pointer">
                        </td>
                        <td class="px-8 py-6 font-black text-slate-800">{{ $method->name }}</td>
                        <td class="px-8 py-6">
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $method->type === 'transfer' ? 'bg-blue-50 text-brand-blue border border-blue-100' : 'bg-purple-50 text-purple-600 border border-purple-100' }}">
                                {{ $method->type }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-slate-600 text-[13px]">
                            @if($method->type === 'transfer')
                                <div class="font-black text-slate-700 italic tracking-tight">{{ $method->account_number }}</div>
                                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ $method->account_name }}</div>
                            @else
                                <span class="italic text-slate-400 font-bold text-[11px] uppercase">QRIS Digital</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 border-b border-slate-50">
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $method->is_active ? 'bg-green-50 text-green-600 border border-green-100' : 'bg-slate-50 text-slate-400 border border-slate-100' }}">
                                {{ $method->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center space-x-2">
                                <button @click="viewMethod({{ json_encode($method) }})" class="w-10 h-10 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:bg-slate-200 hover:text-slate-600 transition-all group-hover:scale-110 active:scale-90">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button @click="editMethod({{ json_encode($method) }})" class="w-10 h-10 bg-blue-50 text-brand-blue rounded-xl flex items-center justify-center hover:bg-brand-blue hover:text-white transition-all shadow-sm group-hover:scale-110 active:scale-90">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form id="delete-method-{{ $method->id }}" action="{{ route('admin.payment-methods.destroy', $method) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="confirmDelete('delete-method-{{ $method->id }}')" class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm group-hover:scale-110 active:scale-90">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-12 text-center text-slate-400 font-bold">Tidak ada data ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-50">
            {{ $methods->links() }}
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div x-show="openModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm px-4 flex items-center justify-center"
         x-cloak>
        
        <!-- Modal Content -->
        <div @click.away="openModal = false" 
             x-show="openModal"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95"
             class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-xl overflow-hidden border border-white/20">
            
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight" x-text="title"></h3>
                    <p class="text-slate-400 text-xs font-medium mt-1" x-text="isView ? 'Melihat detail metode pembayaran.' : 'Isi detail metode pembayaran.'"></p>
                </div>
                <button @click="openModal = false" class="text-slate-300 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form :action="formUrl" method="POST" enctype="multipart/form-data">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="p-10 space-y-6 max-h-[65vh] overflow-y-auto custom-scrollbar">
                    <!-- Type Selection -->
                    <div class="grid grid-cols-2 gap-4 p-2 bg-slate-100 rounded-[1.5rem]" x-show="!isView">
                        <button type="button" @click="methodData.type = 'transfer'" 
                                :class="methodData.type === 'transfer' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500'" 
                                class="py-3 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">
                            Bank Transfer
                        </button>
                        <button type="button" @click="methodData.type = 'qris'" 
                                :class="methodData.type === 'qris' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500'" 
                                class="py-3 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">
                            QRIS Digital
                        </button>
                        <input type="hidden" name="type" :value="methodData.type">
                    </div>

                    <div x-show="isView" class="mb-4">
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 text-slate-500" x-text="methodData.type"></span>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Nama Bank / Metode</label>
                        <input type="text" name="name" x-model="methodData.name" :readonly="isView" required class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                    </div>

                    <div x-show="methodData.type === 'transfer'" x-transition class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Atas Nama</label>
                                <input type="text" name="account_name" x-model="methodData.account_name" :readonly="isView" :required="methodData.type === 'transfer'" class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Nomor Rekening</label>
                                <input type="text" name="account_number" x-model="methodData.account_number" :readonly="isView" :required="methodData.type === 'transfer'" class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                            </div>
                        </div>
                    </div>

                    <div x-show="methodData.type === 'qris'" x-transition class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">QRIS String (Data Mentah)</label>
                            <textarea name="qris_string" x-model="methodData.qris_string" :readonly="isView" rows="2" class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-mono text-xs" :class="isView ? 'opacity-70 cursor-default' : ''"></textarea>
                        </div>
                        <div x-show="!isView">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Upload QRIS Baru (Opsional)</label>
                            <input type="file" name="qris_image" class="w-full text-[10px] text-slate-400 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-slate-100 file:text-slate-600 hover:file:bg-brand-blue hover:file:text-white transition-all cursor-pointer text-[13px]">
                        </div>
                        <div x-show="isView && methodData.qris_image" class="mt-4">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Preview QRIS</label>
                            <img :src="'/storage/' + methodData.qris_image" class="w-48 h-48 rounded-xl border border-slate-100 shadow-sm mx-auto">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-50" x-show="!isView">
                        <label class="inline-flex items-center cursor-pointer group">
                            <input type="checkbox" name="is_active" value="1" x-model="methodData.is_active" class="sr-only peer">
                            <div class="relative w-11 h-6 bg-slate-100 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-blue"></div>
                            <span class="ms-3 text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Metode Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end space-x-4">
                    <button type="button" @click="openModal = false" class="px-6 py-3 text-slate-400 font-black text-[10px] uppercase tracking-widest hover:text-slate-600 transition-colors">
                        <span x-text="isView ? 'Tutup' : 'Batal'"></span>
                    </button>
                    <button x-show="!isView" type="submit" class="bg-brand-blue text-white px-10 py-3.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 transition-all">
                        <span x-text="isEdit ? 'Update Metode' : 'Simpan Metode'"></span>
                    </button>
                    <button x-show="isView" type="button" @click="editMethod(methodData)" class="bg-brand-blue text-white px-10 py-3.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 transition-all">
                        Edit Metode
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
