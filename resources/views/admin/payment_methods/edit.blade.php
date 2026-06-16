@extends('layouts.admin')

@section('header', 'Edit Payment Method')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.payment-methods.update', $method) }}" method="POST" enctype="multipart/form-data" x-data="{ type: '{{ $method->type }}' }">
            @csrf
            @method('PUT')
            <div class="p-8 space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Method Name</label>
                    <input type="text" name="name" value="{{ $method->name }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary outline-none" required>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Type</label>
                    <select name="type" x-model="type" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                        <option value="transfer" {{ $method->type === 'transfer' ? 'selected' : '' }}>Bank Transfer (Manual)</option>
                        <option value="qris" {{ $method->type === 'qris' ? 'selected' : '' }}>QRIS (Automated)</option>
                    </select>
                </div>

                <template x-if="type === 'transfer'">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Account Name</label>
                            <input type="text" name="account_name" value="{{ $method->account_name }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Account Number</label>
                            <input type="text" name="account_number" value="{{ $method->account_number }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                        </div>
                    </div>
                </template>

                <template x-if="type === 'qris'">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">QRIS Image (As backup image)</label>
                            @if($method->qris_image)
                                <img src="{{ asset('storage/' . $method->qris_image) }}" class="h-32 mb-4 rounded-lg">
                            @endif
                            <input type="file" name="qris_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-primary hover:file:bg-blue-100">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">QRIS String (Raw Data for Dynamic Amount)</label>
                            <textarea name="qris_string" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary outline-none text-xs font-mono" placeholder="000201010211...">{{ $method->qris_string }}</textarea>
                            <p class="mt-2 text-xs text-gray-500 italic">Format: 000201010211... (Dapatkan dari aplikasi pembuat QRIS atau scan QRIS statis Anda)</p>
                        </div>
                    </div>
                </template>

                <div>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $method->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>
            </div>
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end space-x-4">
                <a href="{{ route('admin.payment-methods.index') }}" class="px-6 py-3 text-gray-600 font-bold hover:text-gray-800 transition-colors">Cancel</a>
                <button type="submit" class="bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition-colors shadow-lg shadow-blue-100">
                    Update Method
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
