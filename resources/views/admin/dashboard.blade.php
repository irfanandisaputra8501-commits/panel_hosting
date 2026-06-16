@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Card 1 -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-blue-50 text-blue-600">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Total Users</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-50 text-green-600">
                <i class="fas fa-server text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Active Hostings</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['active_hostings'] }}</p>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-yellow-50 text-yellow-600">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Pending</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['pending_hostings'] }}</p>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                <i class="fas fa-money-bill-wave text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Revenue</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">Recent Invoices</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-sm uppercase font-semibold">
                <tr>
                    <th class="px-6 py-4">Invoice #</th>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($stats['recent_invoices'] as $invoice)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $invoice->invoice_number }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $invoice->user->name }}</td>
                    <td class="px-6 py-4 text-gray-800">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'waiting_verification' => 'bg-blue-100 text-blue-800',
                                'expired' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$invoice->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ str_replace('_', ' ', strtoupper($invoice->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm italic">{{ $invoice->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
