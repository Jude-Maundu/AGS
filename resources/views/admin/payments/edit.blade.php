@extends('layouts.dashboard')

@section('title', 'Edit Payment - AGS')

@section('page-header', 'Edit Payment')
@section('page-description', 'Update payment details for transaction #'.$payment->id)

@section('content')
<div class="space-y-8">
    <!-- Edit Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.payments.index') }}" class="p-2 bg-white/20 rounded-lg hover:bg-white/30 transition-all">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Edit Payment</h2>
                        <p class="text-amber-100 text-sm mt-1">Update details for payment #{{ $payment->id }}</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Received: {{ $payment->payment_date?->format('M d, Y') ?? 'N/A' }}
                    </span>
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Amount: Ksh {{ number_format($payment->amount, 2) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-8">
            <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="space-y-8" x-data="paymentEditForm()" x-init="init()">
                @csrf
                @method('PUT')

                <!-- Invoice Selection with Summary -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Invoice Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Invoice Select -->
                        <div class="md:col-span-2">
                            <label for="invoice_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Select Invoice <span class="text-red-500">*</span>
                            </label>
                            <div class="relative" x-data="{ open: false, search: '{{ $payment->invoice->invoice_number }} - {{ $payment->customer->first_name }} {{ $payment->customer->last_name }}' }">
                                <div class="relative">
                                    <input type="text" 
                                           x-model="search"
                                           @focus="open = true"
                                           @click.away="open = false"
                                           @keydown.escape="open = false"
                                           placeholder="Search by invoice number or customer..."
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                                    <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    
                                    <!-- Dropdown Results -->
                                    <div x-show="open" 
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute z-50 mt-1 w-full bg-white rounded-xl shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                        @foreach ($invoices as $invoice)
                                            <div @click="selectInvoice({{ $invoice->id }}, '{{ $invoice->invoice_number }}', {{ $invoice->balance_due }}, '{{ $invoice->customer->first_name }} {{ $invoice->customer->last_name }}'); open = false; search = '{{ $invoice->invoice_number }} - {{ $invoice->customer->first_name }} {{ $invoice->customer->last_name }}'" 
                                                 class="px-4 py-3 hover:bg-amber-50 cursor-pointer transition-colors {{ $payment->invoice_id == $invoice->id ? 'bg-amber-50' : '' }}">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <p class="font-medium text-gray-900">#{{ $invoice->invoice_number }}</p>
                                                        <p class="text-sm text-gray-500">{{ $invoice->customer->first_name }} {{ $invoice->customer->last_name }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-sm font-semibold text-gray-900">Ksh {{ number_format($invoice->total, 2) }}</p>
                                                        <p class="text-xs {{ $invoice->balance_due > 0 ? 'text-red-500' : 'text-green-500' }}">
                                                            Due: Ksh {{ number_format($invoice->balance_due, 2) }}
                                                        </p>
                                                    </div>
                                                </div>
                                                @if($payment->invoice_id == $invoice->id)
                                                    <span class="inline-flex items-center mt-1 text-xs text-amber-600">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Current Invoice
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" name="invoice_id" x-model="selectedInvoiceId">
                            
                            @error('invoice_id')
                                <p class="text-red-600 text-sm mt-2 flex items-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Invoice Summary -->
                        <div x-show="selectedInvoiceId" x-transition class="md:col-span-2 bg-white rounded-xl p-4 border border-amber-200 mt-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500">Invoice Number</p>
                                    <p class="text-sm font-semibold text-gray-900" x-text="selectedInvoiceNumber"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Customer</p>
                                    <p class="text-sm font-semibold text-gray-900" x-text="selectedCustomerName"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Balance Due</p>
                                    <p class="text-sm font-semibold" :class="selectedBalanceDue > 0 ? 'text-red-600' : 'text-green-600'" x-text="'Ksh ' + selectedBalanceDue.toFixed(2)"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Payment Amount</p>
                                    <p class="text-sm font-semibold text-amber-600" x-text="'Ksh ' + amount.toFixed(2)"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Details Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Payment Details
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Amount -->
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                                Amount <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-gray-500 font-medium">Ksh</span>
                                <input type="number" 
                                       name="amount" 
                                       id="amount" 
                                       x-model="amount"
                                       :max="selectedBalanceDue"
                                       step="0.01" 
                                       required
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('amount') border-red-500 @enderror">
                            </div>
                            <p x-show="selectedBalanceDue > 0" class="text-xs text-gray-500 mt-2" x-text="'Maximum: Ksh ' + selectedBalanceDue.toFixed(2)"></p>
                            @error('amount')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                                Payment Method <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="payment_method" 
                                        id="payment_method" 
                                        x-model="paymentMethod"
                                        @change="updatePaymentFields"
                                        required 
                                        class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white @error('payment_method') border-red-500 @enderror">
                                    <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>💰 Cash</option>
                                    <option value="card" {{ $payment->payment_method == 'card' ? 'selected' : '' }}>💳 Card</option>
                                    <option value="bank_transfer" {{ $payment->payment_method == 'bank_transfer' ? 'selected' : '' }}>🏦 Bank Transfer</option>
                                    <option value="mpesa" {{ $payment->payment_method == 'mpesa' ? 'selected' : '' }}>📱 M-Pesa</option>
                                    <option value="cheque" {{ $payment->payment_method == 'cheque' ? 'selected' : '' }}>📄 Cheque</option>
                                </select>
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            @error('payment_method')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Date -->
                        <div>
                            <label for="paid_at" class="block text-sm font-medium text-gray-700 mb-2">
                                Payment Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="date" 
                                       name="paid_at" 
                                       id="paid_at" 
                                       value="{{ $payment->payment_date?->format('Y-m-d') ?? '' }}" 
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('paid_at') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('paid_at')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Transaction ID -->
                        <div>
                            <label for="transaction_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Transaction ID
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="transaction_id" 
                                       id="transaction_id" 
                                       value="{{ $payment->transaction_id }}"
                                       placeholder="e.g., TRX123456"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('transaction_id') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                            </div>
                            @error('transaction_id')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reference -->
                        <div>
                            <label for="reference" class="block text-sm font-medium text-gray-700 mb-2">
                                Reference
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="reference" 
                                       id="reference" 
                                       value="{{ $payment->reference_number }}"
                                       placeholder="e.g., INV-2024-001"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('reference') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                            </div>
                            @error('reference')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Conditional Fields based on Payment Method -->
                
                <!-- M-Pesa Fields -->
                <div x-show="paymentMethod === 'mpesa'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        M-Pesa Details
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="mpesa_code" class="block text-sm font-medium text-gray-700 mb-2">M-Pesa Transaction Code</label>
                            <input type="text" 
                                   name="mpesa_code" 
                                   id="mpesa_code" 
                                   value="{{ $payment->mpesa_code }}"
                                   placeholder="e.g., QW123456"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('mpesa_code') border-red-500 @enderror">
                            @error('mpesa_code')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="mpesa_phone" class="block text-sm font-medium text-gray-700 mb-2">M-Pesa Phone Number</label>
                            <input type="text" 
                                   name="mpesa_phone" 
                                   id="mpesa_phone" 
                                   value="{{ $payment->mpesa_phone }}"
                                   placeholder="0712345678"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('mpesa_phone') border-red-500 @enderror">
                            @error('mpesa_phone')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Card Fields -->
                <div x-show="paymentMethod === 'card'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Card Details
                    </h3>
                    
                    <div>
                        <label for="card_last_four" class="block text-sm font-medium text-gray-700 mb-2">Card Last 4 Digits</label>
                        <input type="text" 
                               name="card_last_four" 
                               id="card_last_four" 
                               value="{{ $payment->card_last_four }}"
                               maxlength="4"
                               placeholder="1234"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('card_last_four') border-red-500 @enderror">
                        @error('card_last_four')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Cheque Fields -->
                <div x-show="paymentMethod === 'cheque'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        Cheque Details
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
                            <input type="text" 
                                   name="bank_name" 
                                   id="bank_name" 
                                   value="{{ $payment->bank_name }}"
                                   placeholder="e.g., Equity Bank"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('bank_name') border-red-500 @enderror">
                            @error('bank_name')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cheque_number" class="block text-sm font-medium text-gray-700 mb-2">Cheque Number</label>
                            <input type="text" 
                                   name="cheque_number" 
                                   id="cheque_number" 
                                   value="{{ $payment->cheque_number }}"
                                   placeholder="e.g., 123456"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('cheque_number') border-red-500 @enderror">
                            @error('cheque_number')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer Fields -->
                <div x-show="paymentMethod === 'bank_transfer'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4-9 4-9-4z"/>
                        </svg>
                        Bank Transfer Details
                    </h3>
                    
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700 mb-2">Reference Number</label>
                        <input type="text" 
                               name="reference" 
                               id="reference" 
                               value="{{ $payment->reference_number }}"
                               placeholder="e.g., TRF123456"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('reference') border-red-500 @enderror">
                        @error('reference')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Additional Notes
                    </h3>
                    
                    <textarea name="notes" 
                              id="notes" 
                              rows="4" 
                              placeholder="Enter any additional payment notes or comments..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('notes') border-red-500 @enderror">{{ $payment->notes }}</textarea>
                    @error('notes')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Payment Status Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Payment Status
                    </h3>
                    
                    <div class="flex items-center space-x-6">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="radio" 
                                   name="status" 
                                   value="completed" 
                                   {{ $payment->status == 'completed' ? 'checked' : '' }}
                                   class="w-5 h-5 text-amber-600 border-gray-300 focus:ring-amber-500">
                            <span class="text-sm font-medium text-gray-700">Completed</span>
                        </label>
                        
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="radio" 
                                   name="status" 
                                   value="pending" 
                                   {{ $payment->status == 'pending' ? 'checked' : '' }}
                                   class="w-5 h-5 text-amber-600 border-gray-300 focus:ring-amber-500">
                            <span class="text-sm font-medium text-gray-700">Pending</span>
                        </label>
                        
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="radio" 
                                   name="status" 
                                   value="failed" 
                                   {{ $payment->status == 'failed' ? 'checked' : '' }}
                                   class="w-5 h-5 text-amber-600 border-gray-300 focus:ring-amber-500">
                            <span class="text-sm font-medium text-gray-700">Failed</span>
                        </label>
                    </div>
                    @error('status')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.payments.index') }}" 
                       class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-medium hover:from-amber-600 hover:to-amber-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Update Payment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Danger Zone (Admin only) -->
    @if(auth()->user()->role->name === 'admin')
    <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-2xl border border-red-200 p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-start space-x-4">
                <div class="p-2 bg-red-200 rounded-lg">
                    <svg class="w-5 h-5 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-red-800 mb-1">Danger Zone</h4>
                    <p class="text-sm text-red-700 mb-3">Permanently delete this payment record. This action cannot be undone.</p>
                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this payment? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all text-sm font-medium">
                            Delete Payment
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-xs text-red-600">
                Payment ID: {{ $payment->id }}
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Tips Card -->
    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 rounded-2xl border border-amber-200 p-6">
        <div class="flex items-start space-x-4">
            <div class="p-2 bg-amber-200 rounded-lg">
                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-amber-800 mb-2">Payment Update Tips:</h4>
                <ul class="text-sm text-amber-700 space-y-1">
                    <li>• Changing the invoice will update the payment association</li>
                    <li>• Payment amount cannot exceed the invoice balance due</li>
                    <li>• Additional fields appear based on payment method</li>
                    <li>• Status changes affect invoice payment tracking</li>
                    <li>• Transaction ID helps with payment reconciliation</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js Component -->
<script>
    function paymentEditForm() {
        return {
            selectedInvoiceId: '{{ $payment->invoice_id }}',
            selectedInvoiceNumber: '{{ $payment->invoice->invoice_number }}',
            selectedCustomerName: '{{ $payment->customer->first_name }} {{ $payment->customer->last_name }}',
            selectedBalanceDue: {{ $payment->invoice->balance_due }},
            amount: {{ $payment->amount }},
            paymentMethod: '{{ $payment->payment_method }}',
            
            selectInvoice(id, number, balanceDue, customerName) {
                this.selectedInvoiceId = id;
                this.selectedInvoiceNumber = number;
                this.selectedCustomerName = customerName;
                this.selectedBalanceDue = balanceDue;
            },
            
            updatePaymentFields() {
                // This method is called when payment method changes
                console.log('Payment method changed to:', this.paymentMethod);
            },
            
            init() {
                // Initialize with current values
                console.log('Payment edit form initialized');
            }
        }
    }
</script>
@endsection

@section('extra-css')
<style>
    /* Custom styles for number inputs */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input[type="number"] {
        -moz-appearance: textfield;
    }
    
    /* Conditional field animations */
    [x-show] {
        transition: all 0.3s ease;
    }
    
    /* Loading state for form submission */
    form.submitting button[type="submit"] {
        opacity: 0.7;
        cursor: not-allowed;
        position: relative;
        padding-left: 2.5rem;
    }
    
    form.submitting button[type="submit"]::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 1rem;
        height: 1rem;
        border: 2px solid white;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        to { transform: translateY(-50%) rotate(360deg); }
    }
    
    /* Radio button styling */
    input[type="radio"] {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    input[type="radio"]:checked {
        background-color: #f59e0b;
        border-color: #f59e0b;
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('extra-js')
<script>
    // Add loading state on form submission
    document.querySelector('form').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            this.classList.add('submitting');
            submitBtn.disabled = true;
        }
    });

    // Validate amount against balance due
    document.addEventListener('alpine:init', () => {
        Alpine.effect(() => {
            const amount = Alpine.store('payment')?.amount;
            const balanceDue = Alpine.store('payment')?.selectedBalanceDue;
            
            if (amount && balanceDue && amount > balanceDue) {
                alert('Payment amount cannot exceed the invoice balance due');
                Alpine.store('payment').amount = balanceDue;
            }
        });
    });

    // Format phone number for M-Pesa
    const mpesaPhone = document.getElementById('mpesa_phone');
    if (mpesaPhone) {
        mpesaPhone.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.length <= 3) {
                    value = value;
                } else if (value.length <= 6) {
                    value = value.slice(0, 3) + ' ' + value.slice(3);
                } else {
                    value = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 10);
                }
                e.target.value = value;
            }
        });
    }

    // Warn before leaving if form is dirty
    let formDirty = false;
    const form = document.querySelector('form');
    const formInputs = form.querySelectorAll('input, select, textarea');
    
    formInputs.forEach(input => {
        input.addEventListener('change', () => {
            formDirty = true;
        });
        input.addEventListener('input', () => {
            formDirty = true;
        });
    });

    window.addEventListener('beforeunload', function(e) {
        if (formDirty) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

    // Clear dirty flag on form submission
    form.addEventListener('submit', function() {
        formDirty = false;
    });

    // Card last four validation
    const cardLastFour = document.getElementById('card_last_four');
    if (cardLastFour) {
        cardLastFour.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').slice(0, 4);
        });
    }

    // Cheque number validation
    const chequeNumber = document.getElementById('cheque_number');
    if (chequeNumber) {
        chequeNumber.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
</script>
@endsection