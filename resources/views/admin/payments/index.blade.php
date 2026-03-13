@extends('layouts.dashboard')

@section('title', 'Payment Management - AGS')

@section('page-header', 'Payment Management')
@section('page-description', 'Manage and track all payment records')

@section('content')
<div class="space-y-8">
    <!-- Header with Stats and Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-emerald-100 rounded-xl">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Payments</h1>
                <p class="text-gray-600 mt-1">Total {{ $payments->total() }} payment records</p>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3">
            <button class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition-all inline-flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-3-3m3 3l3-3"/>
                </svg>
                Export
            </button>
            <a href="{{ route('admin.payments.create') }}" 
               class="px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl font-medium hover:from-emerald-700 hover:to-emerald-800 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Record Payment
            </a>
        </div>
    </div>

    @if ($payments->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-xl p-16 text-center">
            <div class="w-24 h-24 bg-emerald-100 rounded-2xl mx-auto flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">No payments yet</h3>
            <p class="text-gray-600 mb-8 max-w-md mx-auto">Start by recording your first payment. Payments can be linked to invoices and tracked in real-time.</p>
            <a href="{{ route('admin.payments.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl font-medium hover:from-emerald-700 hover:to-emerald-800 transition-all transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Record Your First Payment
            </a>
        </div>
    @else
        <!-- Filters and Search -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex flex-col lg:flex-row gap-4">
                <div class="flex-1 relative">
                    <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" 
                           placeholder="Search payments by invoice, customer, or transaction ID..." 
                           class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                           id="searchInput">
                </div>
                <div class="flex gap-3">
                    <select class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-white" id="methodFilter">
                        <option value="">All Methods</option>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="mpesa">M-Pesa</option>
                        <option value="cheque">Cheque</option>
                    </select>
                    <select class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-white" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                    <button onclick="resetFilters()" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all">
                        Reset Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-3 bg-emerald-100 rounded-xl">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">Total</span>
                </div>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($totalAmount ?? $payments->sum('amount'), 2) }}</p>
                <p class="text-sm text-gray-600">Total Payments Received</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-3 bg-blue-100 rounded-xl">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-gray-900">{{ $completedCount ?? $payments->where('status', 'completed')->count() }}</p>
                <p class="text-sm text-gray-600">Completed Payments</p>
                <p class="text-xs text-emerald-600 mt-1">Ksh {{ number_format($completedAmount ?? $payments->where('status', 'completed')->sum('amount'), 2) }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-3 bg-amber-100 rounded-xl">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-amber-600 bg-amber-100 px-2 py-1 rounded-full">{{ $pendingCount ?? $payments->where('status', 'pending')->count() }} pending</span>
                </div>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($pendingAmount ?? $payments->where('status', 'pending')->sum('amount'), 2) }}</p>
                <p class="text-sm text-gray-600">Pending Payments</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-3 bg-purple-100 rounded-xl">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded-full">{{ $methodCount ?? 5 }} methods</span>
                </div>
                <p class="text-2xl font-bold text-gray-900">{{ $todayCount ?? $payments->where('payment_date', '>=', now()->startOfDay())->count() }}</p>
                <p class="text-sm text-gray-600">Today's Payments</p>
                <p class="text-xs text-emerald-600 mt-1">Ksh {{ number_format($todayAmount ?? $payments->where('payment_date', '>=', now()->startOfDay())->sum('amount'), 2) }}</p>
            </div>
        </div>

        <!-- Payments Table Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Table Header with View Options -->
            <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span class="text-sm font-medium text-gray-700">Payment Records</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="p-2 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>
                        <button class="p-2 text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M3 18h18M3 6h18"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-gray-100 to-gray-50 border-y border-gray-200">
                            <th class="px-6 py-4 text-left">
                                <div class="flex items-center space-x-2">
                                    <input type="checkbox" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" id="selectAll">
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Method</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Transaction ID</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($payments as $payment)
                            <tr class="hover:bg-gradient-to-r hover:from-emerald-50/50 hover:to-teal-50/50 transition-all group">
                                <td class="px-6 py-4">
                                    <input type="checkbox" class="row-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-gray-900">{{ $payment->payment_date?->format('M d, Y') ?? 'N/A' }}</p>
                                            <p class="text-xs text-gray-500">{{ $payment->payment_date?->format('h:i A') ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.invoices.show', $payment->invoice) }}" class="text-sm font-semibold text-gray-900 hover:text-emerald-600 transition-colors">
                                        #{{ $payment->invoice->invoice_number }}
                                    </a>
                                    <p class="text-xs text-gray-500">ID: INV-{{ str_pad($payment->invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                                            <span class="text-xs font-bold text-emerald-600">{{ substr($payment->customer->first_name, 0, 1) }}{{ substr($payment->customer->last_name, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-2">
                                            <p class="text-sm font-medium text-gray-900">{{ $payment->customer->first_name }} {{ $payment->customer->last_name }}</p>
                                            <p class="text-xs text-gray-500">{{ $payment->customer->phone }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-emerald-600">Ksh {{ number_format($payment->amount, 2) }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $methodIcons = [
                                            'cash' => '💰',
                                            'card' => '💳',
                                            'bank_transfer' => '🏦',
                                            'mpesa' => '📱',
                                            'cheque' => '📄',
                                        ];
                                        $methodColors = [
                                            'cash' => 'bg-gray-100 text-gray-700',
                                            'card' => 'bg-blue-100 text-blue-700',
                                            'bank_transfer' => 'bg-purple-100 text-purple-700',
                                            'mpesa' => 'bg-green-100 text-green-700',
                                            'cheque' => 'bg-amber-100 text-amber-700',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $methodColors[$payment->payment_method] ?? 'bg-gray-100 text-gray-700' }}">
                                        <span class="mr-1">{{ $methodIcons[$payment->payment_method] ?? '💵' }}</span>
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                        @if($payment->status === 'completed')
                                            bg-green-100 text-green-700
                                        @elseif($payment->status === 'pending')
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-red-100 text-red-700
                                        @endif">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                            @if($payment->status === 'completed') bg-green-500
                                            @elseif($payment->status === 'pending') bg-yellow-500
                                            @else bg-red-500
                                            @endif">
                                        </span>
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-mono text-gray-900">{{ $payment->transaction_id ?? 'N/A' }}</p>
                                    @if($payment->mpesa_code)
                                        <p class="text-xs text-gray-500">{{ $payment->mpesa_code }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.payments.show', $payment) }}" 
                                           class="p-2 text-emerald-600 hover:bg-emerald-100 rounded-lg transition-all" 
                                           title="View Details">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.payments.edit', $payment) }}" 
                                           class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition-all"
                                           title="Edit Payment">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <button onclick="downloadReceipt({{ $payment->id }})"
                                                class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-all"
                                                title="Download Receipt">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v3a2 2 0 002 2h14a2 2 0 002-2v-3"/>
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this payment? This action cannot be undone.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" 
                                                    class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-all"
                                                    title="Delete Payment">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Table Footer with Pagination and Info -->
            <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        Showing <span class="font-medium">{{ $payments->firstItem() ?? 0 }}</span>
                        to <span class="font-medium">{{ $payments->lastItem() ?? 0 }}</span>
                        of <span class="font-medium">{{ $payments->total() }}</span> payments
                    </p>
                    <div class="flex items-center space-x-2">
                        <select class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500" onchange="changePerPage(this.value)">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per page</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                        </select>
                        {{ $payments->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Bar -->
        <div id="bulkActionsBar" class="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-white rounded-2xl shadow-2xl border border-gray-200 p-4 hidden items-center gap-4 z-50">
            <span class="text-sm font-medium text-gray-700" id="selectedCount">0</span>
            <span class="text-sm text-gray-600">payments selected</span>
            <div class="w-px h-6 bg-gray-200"></div>
            <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium">Bulk Export</button>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Bulk Status Update</button>
            <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">Bulk Delete</button>
            <button onclick="hideBulkActions()" class="p-2 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif
</div>

<!-- Quick Tips Card (shown when records exist) -->
@if(!$payments->isEmpty())
<div class="mt-8 bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl border border-emerald-200 p-6">
    <div class="flex items-start space-x-4">
        <div class="p-2 bg-emerald-200 rounded-lg">
            <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h4 class="text-sm font-semibold text-emerald-800 mb-2">Payment Management Tips:</h4>
            <ul class="text-sm text-emerald-700 space-y-1">
                <li>• Click on invoice numbers to view full invoice details</li>
                <li>• Use filters to find payments by method or status</li>
                <li>• Download receipts for customer records</li>
                <li>• Bulk actions available for multiple payment management</li>
                <li>• Export data for external reporting and reconciliation</li>
            </ul>
        </div>
    </div>
</div>
@endif
@endsection

@section('extra-js')
<script>
    // Search functionality
    document.getElementById('searchInput')?.addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const tableRows = document.querySelectorAll('tbody tr:not(.no-results)');
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
        
        checkNoResults();
    });

    // Filter functionality
    document.getElementById('methodFilter')?.addEventListener('change', filterTable);
    document.getElementById('statusFilter')?.addEventListener('change', filterTable);

    function filterTable() {
        const methodFilter = document.getElementById('methodFilter').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
        const tableRows = document.querySelectorAll('tbody tr:not(.no-results)');
        
        tableRows.forEach(row => {
            const methodCell = row.querySelector('td:nth-child(6) span').textContent.toLowerCase();
            const statusCell = row.querySelector('td:nth-child(7) span').textContent.toLowerCase();
            
            let showRow = true;
            
            if (methodFilter && !methodCell.includes(methodFilter.replace('_', ' '))) {
                showRow = false;
            }
            
            if (statusFilter && !statusCell.includes(statusFilter)) {
                showRow = false;
            }
            
            row.style.display = showRow ? '' : 'none';
        });
        
        checkNoResults();
    }

    function checkNoResults() {
        const tableRows = document.querySelectorAll('tbody tr:not(.no-results)');
        const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
        
        let noResultsRow = document.querySelector('.no-results');
        
        if (visibleRows.length === 0) {
            if (!noResultsRow) {
                const tbody = document.querySelector('tbody');
                const tr = document.createElement('tr');
                tr.className = 'no-results';
                tr.innerHTML = '<td colspan="9" class="px-6 py-12 text-center text-gray-500">No payments match your filters</td>';
                tbody.appendChild(tr);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('methodFilter').value = '';
        document.getElementById('statusFilter').value = '';
        
        document.querySelectorAll('tbody tr').forEach(row => {
            row.style.display = '';
        });
        
        const noResultsRow = document.querySelector('.no-results');
        if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    // Select all functionality
    document.getElementById('selectAll')?.addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = e.target.checked;
        });
        updateBulkActionsBar();
    });

    document.querySelectorAll('.row-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActionsBar);
    });

    function updateBulkActionsBar() {
        const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
        const bulkBar = document.getElementById('bulkActionsBar');
        
        if (checkedCount > 0) {
            document.getElementById('selectedCount').textContent = checkedCount;
            bulkBar.classList.remove('hidden');
            bulkBar.classList.add('flex');
        } else {
            bulkBar.classList.add('hidden');
            bulkBar.classList.remove('flex');
            document.getElementById('selectAll').checked = false;
        }
    }

    function hideBulkActions() {
        document.getElementById('bulkActionsBar').classList.add('hidden');
        document.getElementById('bulkActionsBar').classList.remove('flex');
        document.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
    }

    // Change per page
    function changePerPage(value) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        window.location.href = url.toString();
    }

    // Download receipt
    function downloadReceipt(paymentId) {
        window.location.href = `/admin/payments/${paymentId}/download-receipt`;
    }

    // Export functionality
    document.querySelector('button:contains("Export")')?.addEventListener('click', function() {
        alert('Export feature coming soon!');
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchInput')?.focus();
        }
        
        if (e.key === 'Escape' && document.getElementById('searchInput') === document.activeElement) {
            resetFilters();
        }
    });
</script>
@endsection

@section('extra-css')
<style>
    /* Table row hover effects */
    tbody tr {
        transition: all 0.3s ease;
    }
    
    tbody tr:hover {
        background: linear-gradient(to right, rgba(16, 185, 129, 0.05), rgba(20, 184, 166, 0.05));
    }
    
    /* Action buttons */
    .action-btn {
        transition: all 0.2s ease;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    /* Bulk actions bar animation */
    #bulkActionsBar {
        animation: slideUp 0.3s ease;
    }
    
    @keyframes slideUp {
        from {
            transform: translate(-50%, 100%);
            opacity: 0;
        }
        to {
            transform: translate(-50%, 0);
            opacity: 1;
        }
    }
    
    /* Custom checkbox styling */
    input[type="checkbox"] {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    input[type="checkbox"]:checked {
        background-color: #10b981;
        border-color: #10b981;
    }
    
    /* Loading skeleton animation */
    .skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>
@endsection