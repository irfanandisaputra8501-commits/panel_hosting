@extends('layouts.admin')

@section('header', 'Hosting Packages')

@section('content')
<div x-data="{ 
    openModal: false, 
    isEdit: false, 
    isView: false,
    formUrl: '', 
    packageData: {
        id: '',
        name: '',
        bandwidth: '',
        storage: '',
        storage_unit: 'GB',
        price_monthly: '',
        price_yearly: '',
        description: ''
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

    resetForm() {
        this.packageData = {
            id: '',
            name: '',
            bandwidth: '',
            storage: '',
            storage_unit: 'GB',
            price_monthly: '',
            price_yearly: '',
            description: ''
        };
    },
    
    addPackage() {
        this.isEdit = false;
        this.isView = false;
        this.title = 'Tambah Paket Hosting';
        this.formUrl = '{{ route('admin.packages.store') }}';
        this.resetForm();
        this.openModal = true;
    },
    
    editPackage(pkg) {
        this.isEdit = true;
        this.isView = false;
        this.title = 'Edit Paket Hosting';
        this.formUrl = `/admin/packages/${pkg.id}`;
        this.packageData = { ...pkg };
        this.openModal = true;
    },

    viewPackage(pkg) {
        this.isEdit = false;
        this.isView = true;
        this.title = 'Detail Paket Hosting';
        this.packageData = { ...pkg };
        this.openModal = true;
    }
}">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 px-2">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase">Cloud Packages</h2>
            <p class="text-slate-400 text-xs font-bold mt-1 uppercase tracking-widest">Management & Tiered Pricing</p>
        </div>
        <button @click="addPackage()" class="bg-brand-blue text-white px-8 py-4 rounded-2xl text-[11px] font-black uppercase tracking-[0.2em] shadow-2xl shadow-blue-500/30 hover:scale-105 active:scale-95 transition-all flex items-center">
            <i class="fas fa-plus mr-3 text-xs"></i>
            Tambah Paket
        </button>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        
        <!-- Navigation & Actions Bar -->
        <div class="p-8 border-b border-slate-50 flex flex-col xl:flex-row justify-between items-center gap-8 bg-slate-50/30">
            <div class="flex flex-wrap items-center gap-6 w-full xl:w-auto">
                <!-- Search Bar -->
                <form action="{{ route('admin.packages.index') }}" method="GET" class="relative group flex-1 md:flex-none">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari paket layanan..." 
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

                    <form id="bulk-delete-form" action="{{ route('admin.packages.bulk-destroy') }}" method="POST" class="inline">
                        @csrf
                        <template x-for="id in selectedItems" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <button type="button" @click="confirmDelete('bulk-delete-form', 'Semua paket yang terpilih akan dihapus!')" class="bg-red-500 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:scale-105 transition-all shadow-lg shadow-red-500/20">
                            <i class="fas fa-trash-alt mr-2"></i> Hapus Massal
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
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">Showing <span class="text-slate-700 font-black">{{ $packages->firstItem() ?? 0 }} - {{ $packages->lastItem() ?? 0 }}</span> of <span class="text-slate-700 font-black">{{ $packages->total() }}</span></p>
                </div>

                <!-- Per Page Selector -->
                <div class="flex items-center bg-white border border-slate-100 rounded-2xl px-5 py-2 shadow-sm border-b-2 border-b-slate-100">
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest mr-4">Display:</span>
                    <select onchange="window.location.href = '{{ route('admin.packages.index') }}?per_page=' + this.value + '&search={{ urlencode($search) }}'" 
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
                        <th class="px-8 py-6">Detail Paket</th>
                        <th class="px-8 py-6">Penyimpanan</th>
                        <th class="px-8 py-6">Harga Bulanan</th>
                        <th class="px-8 py-6">Harga Tahunan</th>
                        <th class="px-8 py-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($packages as $package)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6">
                            <input type="checkbox" x-model="selectedItems" value="{{ $package->id }}" class="row-checkbox rounded-md border-slate-200 text-brand-blue focus:ring-brand-blue/20 w-5 h-5 cursor-pointer">
                        </td>
                        <td class="px-8 py-6">
                            <div class="font-black text-slate-800 text-base italic">{{ $package->name }}</div>
                            <div class="text-[11px] font-bold text-slate-400 uppercase mt-1 tracking-widest">BW: {{ $package->bandwidth }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="bg-blue-50 text-brand-blue px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">
                                {{ $package->storage }} {{ $package->storage_unit }}
                            </span>
                        </td>
                        <td class="px-8 py-6 font-black text-slate-700 italic text-[13px]">
                            Rp {{ number_format($package->price_monthly, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="font-black text-brand-green italic text-[13px]">Rp {{ number_format($package->price_yearly, 0, ',', '.') }}</div>
                            <div class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mt-1">Hemat Rp {{ number_format(($package->price_monthly * 12) - $package->price_yearly, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center space-x-2">
                                <button @click="viewPackage({{ json_encode($package) }})" class="w-10 h-10 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:bg-slate-200 hover:text-slate-600 transition-all group-hover:scale-110 active:scale-90 font-black">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button @click="editPackage({{ json_encode($package) }})" class="w-10 h-10 bg-blue-50 text-brand-blue rounded-xl flex items-center justify-center hover:bg-brand-blue hover:text-white transition-all shadow-sm group-hover:scale-110 active:scale-90 font-black">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form id="delete-package-{{ $package->id }}" action="{{ route('admin.packages.destroy', $package) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="confirmDelete('delete-package-{{ $package->id }}')" class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm group-hover:scale-110 active:scale-90 font-black">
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

        <!-- Custom Pagination -->
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-50">
            {{ $packages->links() }}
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
             class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-white/20">
            
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight" x-text="title"></h3>
                    <p class="text-slate-400 text-xs font-medium mt-1" x-text="isView ? 'Melihat detail informasi paket.' : 'Isi detail paket hosting di bawah ini.'"></p>
                </div>
                <button @click="openModal = false" class="text-slate-300 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form :action="formUrl" method="POST">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="p-10 space-y-8 max-h-[65vh] overflow-y-auto custom-scrollbar">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Nama Paket</label>
                            <input type="text" name="name" x-model="packageData.name" :readonly="isView" required class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Bandwidth</label>
                            <input type="text" name="bandwidth" x-model="packageData.bandwidth" :readonly="isView" required class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                        </div>
                    </div>

                    <!-- Storage Config -->
                    <div class="p-6 bg-blue-50/50 rounded-3xl border border-blue-100/50 grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Kapasitas</label>
                            <input type="number" name="storage" x-model="packageData.storage" :readonly="isView" required class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Satuan</label>
                            <select name="storage_unit" x-model="packageData.storage_unit" :disabled="isView" class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                                <option value="MB">MB</option>
                                <option value="GB">GB</option>
                                <option value="TB">TB</option>
                            </select>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Harga Bulanan</label>
                            <div class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 font-black text-slate-300 text-xs">Rp</span>
                                <input type="number" name="price_monthly" x-model="packageData.price_monthly" :readonly="isView" required class="w-full pl-12 pr-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-black text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Harga Tahunan</label>
                            <div class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 font-black text-slate-300 text-xs">Rp</span>
                                <input type="number" name="price_yearly" x-model="packageData.price_yearly" :readonly="isView" required class="w-full pl-12 pr-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-black text-slate-800 text-[13px]" :class="isView ? 'opacity-70 cursor-default' : ''">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Deskripsi (Opsional)</label>
                        <textarea name="description" x-model="packageData.description" :readonly="isView" rows="3" class="w-full px-5 py-3.5 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:border-brand-blue outline-none transition-all font-medium text-slate-600 text-sm" :class="isView ? 'opacity-70 cursor-default' : ''" placeholder="Masukkan detail fitur..."></textarea>
                    </div>
                </div>

                <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end space-x-4">
                    <button type="button" @click="openModal = false" class="px-6 py-3 text-slate-400 font-black text-[10px] uppercase tracking-widest hover:text-slate-600 transition-colors">
                        <span x-text="isView ? 'Tutup' : 'Batal'"></span>
                    </button>
                    <button x-show="!isView" type="submit" class="bg-brand-blue text-white px-10 py-3.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 transition-all">
                        <span x-text="isEdit ? 'Update Paket' : 'Simpan Paket'"></span>
                    </button>
                    <button x-show="isView" type="button" @click="editPackage(packageData)" class="bg-brand-blue text-white px-10 py-3.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 transition-all">
                        Edit Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>
@endsection
