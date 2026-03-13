@extends('layouts.dashboard')

@section('title', 'Payment Details - AGS')

@section('page-header', 'Payment Details')
@section('page-description', 'Complete information for payment transaction')

@section('content')
<div class="space-y-8">
    <!-- Header with Navigation and Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.payments.index') }}" class="p-2 hover:bg-gray-100 rounded-xl transition-all">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Payment Details</h1>
                <p class="text-gray-600 mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                    </svg>
                    Transaction ID: {{ $payment->transaction_id ?? 'N/A' }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <button onclick="window.print()"
                    class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition-all inline-flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print Receipt
            </button>
            <a href="{{ route('admin.payments.edit', $payment) }}" 
               class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-medium hover:from-amber-600 hover:to-amber-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Payment
            </a>
        </div>
    </div>

    <!-- Payment Status Banner -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="p-4 bg-white/20 rounded-2xl">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="text-white">
                    <p class="text-sm font-medium text-emerald-200 mb-1">Payment Status</p>
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white">
                            <span class="w-2 h-2 {{ $payment->status === 'completed' ? 'bg-green-400' : 'bg-yellow-400' }} rounded-full mr-2 animate-pulse"></span>
                            {{ ucfirst($payment->status) }}
                        </span>
                        <span class="text-white/60">|</span>
                        <span class="text-white">Received on {{ $payment->payment_date?->format('F d, Y \a\t H:i') ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
            <div class="hidden md:block text-right">
                <p class="text-3xl font-bold text-white">Ksh {{ number_format($payment->amount, 2) }}</p>
                <p class="text-emerald-200 text-sm">Payment Amount</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Payment Details (2/3 width) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Payment Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Payment Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Payment Date & Time</p>
                                <p class="text-base font-semibold text-gray-900">{{ $payment->payment_date?->format('F d, Y H:i A') ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $payment->payment_date?->diffForHumans() ?? '' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Amount</p>
                                <p class="text-2xl font-bold text-emerald-600">Ksh {{ number_format($payment->amount, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Payment Method</p>
                                <div class="flex items-center">
                                    @php
                                        $methodIcons = [
                                            'cash' => '💰',
                                            'card' => '💳',
                                            'bank_transfer' => '🏦',
                                            'mpesa' => '📱',
                                            'cheque' => '📄',
                                        ];
                                    @endphp
                                    <span class="text-2xl mr-2">{{ $methodIcons[$payment->payment_method] ?? '💵' }}</span>
                                    <span class="text-base font-semibold text-gray-900 capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Status</p>
                                <div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                        @if($payment->status === 'completed')
                                            bg-green-100 text-green-700
                                        @elseif($payment->status === 'pending')
                                            bg-yellow-100 text-yellow-700
                                        @elseif($payment->status === 'failed')
                                            bg-red-100 text-red-700
                                        @else
                                            bg-gray-100 text-gray-700
                                        @endif">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                            @if($payment->status === 'completed') bg-green-500
                                            @elseif($payment->status === 'pending') bg-yellow-500
                                            @elseif($payment->status === 'failed') bg-red-500
                                            @else bg-gray-500
                                            @endif">
                                        </span>
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            </div>
                            @if($payment->transaction_id)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Transaction ID</p>
                                <p class="text-base font-semibold text-gray-900 font-mono">{{ $payment->transaction_id }}</p>
                            </div>
                            @endif
                            @if($payment->reference_number)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Reference</p>
                                <p class="text-base font-semibold text-gray-900">{{ $payment->reference_number }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Recorded By</p>
                                <p class="text-base font-semibold text-gray-900">{{ $payment->user->name ?? 'System' }}</p>
                                <p class="text-xs text-gray-500">{{ $payment->created_at->format('F d, Y H:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Invoice Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900">
                                <a href="{{ route('admin.invoices.show', $payment->invoice) }}" class="hover:text-emerald-600 transition-colors">
                                    #{{ $payment->invoice->invoice_number }}
                                </a>
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div>
                                    <p class="text-xs text-gray-500">Invoice Total</p>
                                    <p class="text-sm font-semibold text-gray-900">Ksh {{ number_format($payment->invoice->total, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Invoice Status</p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($payment->invoice->status === 'paid')
                                            bg-green-100 text-green-700
                                        @elseif($payment->invoice->status === 'partial')
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-gray-100 text-gray-700
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $payment->invoice->status)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Balance Due</p>
                                    <p class="text-sm font-semibold {{ $payment->invoice->balance_due > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        Ksh {{ number_format($payment->invoice->balance_due, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Customer Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-2xl font-bold text-white">{{ substr($payment->customer->first_name, 0, 1) }}{{ substr($payment->customer->last_name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900">
                                <a href="{{ route('admin.customers.show', $payment->customer) }}" class="hover:text-emerald-600 transition-colors">
                                    {{ $payment->customer->first_name }} {{ $payment->customer->last_name }}
                                </a>
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $payment->customer->email }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $payment->customer->phone ?? 'No phone' }}
                                </div>
                                @if($payment->customer->address)
                                <div class="flex items-center text-gray-600 md:col-span-2">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $payment->customer->address }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method Details Card (for specific methods) -->
            @if($payment->mpesa_code || $payment->mpesa_phone || $payment->card_last_four || $payment->bank_name || $payment->cheque_number)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }} Details
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($payment->mpesa_code)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">M-Pesa Transaction Code</p>
                            <p class="text-base font-semibold text-gray-900 font-mono">{{ $payment->mpesa_code }}</p>
                        </div>
                        @endif

                        @if($payment->mpesa_phone)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">M-Pesa Phone Number</p>
                            <p class="text-base font-semibold text-gray-900">{{ $payment->mpesa_phone }}</p>
                        </div>
                        @endif

                        @if($payment->card_last_four)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Card Number</p>
                            <p class="text-base font-semibold text-gray-900 font-mono">**** **** **** {{ $payment->card_last_four }}</p>
                        </div>
                        @endif

                        @if($payment->bank_name)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Bank Name</p>
                            <p class="text-base font-semibold text-gray-900">{{ $payment->bank_name }}</p>
                        </div>
                        @endif

                        @if($payment->cheque_number)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Cheque Number</p>
                            <p class="text-base font-semibold text-gray-900">{{ $payment->cheque_number }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Notes Card -->
            @if($payment->notes)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Notes
                    </h2>
                </div>
                <div class="p-6">
                    <p class="text-gray-700 whitespace-pre-line">{{ $payment->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column - Actions & Summary (1/3 width) -->
        <div class="space-y-8">
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Actions
                    </h2>
                </div>
                <div class="p-6 space-y-3">
                    <button onclick="downloadReceipt()"
                            class="w-full flex items-center p-3 hover:bg-emerald-50 rounded-xl transition-all group">
                        <div class="p-2 bg-emerald-100 rounded-lg group-hover:bg-emerald-200 transition-all">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v3a2 2 0 002 2h14a2 2 0 002-2v-3"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Download Receipt</span>
                    </button>
                    

                    <div class="border-t border-gray-200 my-3"></div>
                    
                    <a href="{{ route('admin.payments.edit', $payment) }}" 
                       class="w-full flex items-center p-3 hover:bg-amber-50 rounded-xl transition-all group">
                        <div class="p-2 bg-amber-100 rounded-lg group-hover:bg-amber-200 transition-all">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Edit Payment</span>
                    </a>
                    
                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this payment? This action cannot be undone.');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full flex items-center p-3 hover:bg-red-50 rounded-xl transition-all group">
                            <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-all">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-red-600">Delete Payment</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Payment Summary Card -->
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-6 border border-emerald-200">
                <h3 class="text-sm font-semibold text-emerald-800 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Payment Summary
                </h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-emerald-200">
                        <span class="text-emerald-700">Payment ID:</span>
                        <span class="font-semibold text-emerald-900">#{{ $payment->id }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-emerald-200">
                        <span class="text-emerald-700">Invoice Number:</span>
                        <span class="font-semibold text-emerald-900">{{ $payment->invoice->invoice_number }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-emerald-200">
                        <span class="text-emerald-700">Amount Paid:</span>
                        <span class="font-semibold text-emerald-900">Ksh {{ number_format($payment->amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-emerald-200">
                        <span class="text-emerald-700">Payment Method:</span>
                        <span class="font-semibold text-emerald-900 capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-emerald-700">Status:</span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                            @if($payment->status === 'completed') bg-green-100 text-green-700
                            @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700
                            @endif">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t-2 border-emerald-200">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-emerald-700">Invoice Balance:</span>
                            <span class="font-bold {{ $payment->invoice->balance_due > 0 ? 'text-red-600' : 'text-green-600' }}">
                                Ksh {{ number_format($payment->invoice->balance_due, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Receipt Preview Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>
                        </svg>
                        Receipt Preview
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl p-4 border border-gray-200">
                        <div class="text-center mb-3">
                            <p class="text-xs font-semibold text-gray-700">AGS GARAGE</p>
                            <p class="text-xs text-gray-500">Payment Receipt</p>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Receipt No:</span>
                                <span class="font-medium text-gray-900">#{{ $payment->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date:</span>
                                <span class="font-medium text-gray-900">{{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Amount:</span>
                                <span class="font-medium text-emerald-600">Ksh {{ number_format($payment->amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Method:</span>
                                <span class="font-medium text-gray-900 capitalize">{{ $payment->payment_method }}</span>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-t border-gray-200 text-center">
                            <p class="text-xs text-gray-500">Thank you for your payment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>


    // Download Receipt
    function downloadReceipt() {
        window.location.href = '{{ route("admin.payments.download-receipt", $payment) }}';
    }



    // Print functionality
    window.print = function() {
        window.print();
    };
</script>
@endsection

@section('extra-css')
<style>

    /* Print styles */
    @media print {
        body * {
            visibility: hidden;
        }
        .bg-white, .bg-white * {
            visibility: visible;
        }
        .bg-white {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    /* Pulse animation for status */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>
@endsection