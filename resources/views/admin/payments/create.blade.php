@extends('layouts.dashboard')

@section('title', 'Record New Payment - AGS')

@section('page-header', 'Record New Payment')
@section('page-description', 'Process and record a customer payment')

@section('content')
<div class="space-y-8">
    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Payment Information</h2>
                        <p class="text-emerald-100 text-sm mt-1">Enter payment details and method</p>
                    </div>
                </div>
                <div class="hidden md:block">
                    <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm hover:bg-white/30 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Payments
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-8">
            <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-8" x-data="paymentForm()" x-init="init()">
                @csrf

                <!-- Invoice Selection with Quick Summary -->
                <div class="bg-emerald-50 rounded-xl p-6 border border-emerald-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Invoice Selection
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Invoice Select -->
                        <div class="md:col-span-2">
                            <label for="invoice_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Select Invoice <span class="text-red-500">*</span>
                            </label>
                            <div class="relative" x-data="{ open: false, search: '' }">
                                <div class="relative">
                                    <input type="text" 
                                           x-model="search"
                                           @focus="open = true"
                                           @click.away="open = false"
                                           @keydown.escape="open = false"
                                           placeholder="Search by invoice number or customer..."
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all">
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
                                            <div @click="selectInvoice({{ $invoice->id }}, '{{ $invoice->invoice_number }}', {{ $invoice->balance_due }}, '{{ $invoice->customer->user->name ?? $invoice->customer->first_name ?? "Customer" }}'); open = false; search = '{{ $invoice->invoice_number }} - {{ $invoice->customer->user->name ?? $invoice->customer->first_name ?? "Customer" }}'" 
                                                 class="px-4 py-3 hover:bg-emerald-50 cursor-pointer transition-colors">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <p class="font-medium text-gray-900">#{{ $invoice->invoice_number }}</p>
                                                        <p class="text-sm text-gray-500">{{ $invoice->customer->user->name ?? $invoice->customer->first_name . ' ' . $invoice->customer->last_name }}</p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-sm font-semibold text-gray-900">Ksh {{ number_format($invoice->total_amount, 2) }}</p>
                                                        <p class="text-xs {{ $invoice->balance_due > 0 ? 'text-red-500' : 'text-green-500' }}">
                                                            Due: Ksh {{ number_format($invoice->balance_due, 2) }}
                                                        </p>
                                                    </div>
                                                </div>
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

                        <!-- Invoice Summary (shown when invoice selected) -->
                        <div x-show="selectedInvoiceId" x-transition class="md:col-span-2 bg-white rounded-xl p-4 border border-emerald-200 mt-4">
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
                                    <p class="text-xs text-gray-500">Total Amount</p>
                                    <p class="text-sm font-semibold text-gray-900" x-text="'Ksh ' + selectedInvoiceTotal.toFixed(2)"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Balance Due</p>
                                    <p class="text-sm font-semibold" :class="selectedBalanceDue > 0 ? 'text-red-600' : 'text-green-600'" x-text="'Ksh ' + selectedBalanceDue.toFixed(2)"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Details Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('amount') border-red-500 @enderror">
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
                                        class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent appearance-none bg-white @error('payment_method') border-red-500 @enderror">
                                    <option value="">Select Method</option>
                                    <option value="cash">💰 Cash</option>
                                    <option value="card">💳 Card</option>
                                    <option value="bank_transfer">🏦 Bank Transfer</option>
                                    <option value="mpesa">📱 M-Pesa</option>
                                    <option value="cheque">📄 Cheque</option>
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
                                       value="{{ now()->format('Y-m-d') }}" 
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('paid_at') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('paid_at')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Transaction ID / Reference -->
                        <div>
                            <label for="transaction_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Transaction ID / Reference
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="transaction_id" 
                                       id="transaction_id" 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('transaction_id') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                            </div>
                            @error('transaction_id')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Conditional Fields based on Payment Method -->
                
                <!-- M-Pesa Fields -->
                <div x-show="paymentMethod === 'mpesa'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        M-Pesa STK Push
                    </h3>
                    
                    <!-- Phone Number Input -->
                    <div class="mb-6">
                        <label for="mpesa_phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" 
                               id="mpesa_phone" 
                               x-model="mpesaPhone"
                               placeholder="0712345678"
                               pattern="^(254|\+254|0)7[0-9]{8}$"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all">
                        <p class="text-xs text-gray-500 mt-2">Enter your M-Pesa registered phone number (07xxxxxxxx)</p>
                    </div>

                    <!-- Status Messages -->
                    <div x-show="mpesaStatus === 'idle'" x-transition class="mb-6 p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                        <p class="text-sm text-emerald-800">Ready to send STK Push. Click the button below to proceed.</p>
                    </div>

                    <div x-show="mpesaStatus === 'sending'" x-transition class="mb-6 p-4 bg-blue-50 rounded-xl border border-blue-200 flex items-center space-x-3">
                        <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span class="text-sm text-blue-800">Sending STK Push to your phone...</span>
                    </div>

                    <div x-show="mpesaStatus === 'waiting'" x-transition class="mb-6 p-4 bg-purple-50 rounded-xl border border-purple-200">
                        <div class="flex items-start space-x-3">
                            <svg class="animate-pulse h-5 w-5 text-purple-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-purple-900">STK Push Sent!</p>
                                <p class="text-xs text-purple-700 mt-1">Please check your phone for the M-Pesa popup and enter your PIN to complete the payment.</p>
                            </div>
                        </div>
                    </div>

                    <div x-show="mpesaStatus === 'completed'" x-transition class="mb-6 p-4 bg-green-50 rounded-xl border border-green-200 flex items-center space-x-3">
                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-green-900">Payment Completed!</p>
                            <p x-show="mpesaCode" class="text-xs text-green-700 mt-1">M-Pesa Code: <span x-text="mpesaCode" class="font-mono font-semibold"></span></p>
                        </div>
                    </div>

                    <div x-show="mpesaStatus === 'processing'" x-transition class="mb-6 p-4 bg-yellow-50 rounded-xl border border-yellow-200 flex items-center space-x-3">
                        <svg class="h-5 w-5 text-yellow-600 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-yellow-900">Processing Payment...</p>
                            <p class="text-xs text-yellow-700 mt-1">Payment confirmed, recording transaction...</p>
                        </div>
                    </div>

                    <div x-show="mpesaStatus === 'failed'" x-transition class="mb-6 p-4 bg-red-50 rounded-xl border-2 border-red-400">
                        <div class="flex items-start space-x-3">
                            <svg class="h-6 w-6 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-red-900">Payment Failed or Cancelled</p>
                                <p x-show="mpesaError" x-text="mpesaError" class="text-sm text-red-700 mt-2 font-medium"></p>
                                <p class="text-sm text-red-600 mt-2">Click the button below to try again or select a different invoice.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Send STK Push Button -->
                    <div class="flex space-x-3">
                        <button type="button"
                                @click="sendStkPush()"
                                x-show="mpesaStatus === 'idle'"
                                x-transition
                                :disabled="!mpesaPhone || !selectedInvoiceId"
                                class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-xl font-medium hover:from-emerald-600 hover:to-emerald-700 transition-all transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            Send STK Push
                        </button>

                        <button type="button"
                                @click="resetMpesaFlow()"
                                x-show="mpesaStatus !== 'idle' && mpesaStatus !== 'sending' && mpesaStatus !== 'waiting'"
                                x-transition
                                class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Try Again
                        </button>
                    </div>

                    <!-- Hidden input to store M-Pesa code when payment succeeds -->
                    <input type="hidden" name="mpesa_code" x-model="mpesaCode">
                </div>

                <!-- Card Fields -->
                <div x-show="paymentMethod === 'card'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Card Details
                    </h3>
                    
                    <div>
                        <label for="card_last_four" class="block text-sm font-medium text-gray-700 mb-2">Card Last 4 Digits</label>
                        <input type="text" 
                               name="card_last_four" 
                               id="card_last_four" 
                               maxlength="4"
                               placeholder="1234"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('card_last_four') border-red-500 @enderror">
                        @error('card_last_four')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Cheque Fields -->
                <div x-show="paymentMethod === 'cheque'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                   placeholder="e.g., Equity Bank"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('bank_name') border-red-500 @enderror">
                            @error('bank_name')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cheque_number" class="block text-sm font-medium text-gray-700 mb-2">Cheque Number</label>
                            <input type="text" 
                                   name="cheque_number" 
                                   id="cheque_number" 
                                   placeholder="e.g., 123456"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('cheque_number') border-red-500 @enderror">
                            @error('cheque_number')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer Fields -->
                <div x-show="paymentMethod === 'bank_transfer'" x-transition class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4-9 4-9-4z"/>
                        </svg>
                        Bank Transfer Details
                    </h3>
                    
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700 mb-2">Reference Number</label>
                        <input type="text" 
                               name="reference" 
                               id="reference" 
                               placeholder="e.g., TRF123456"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('reference') border-red-500 @enderror">
                        @error('reference')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Additional Notes
                    </h3>
                    
                    <textarea name="notes" 
                              id="notes" 
                              rows="3" 
                              placeholder="Enter any additional payment notes or comments..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all @error('notes') border-red-500 @enderror"></textarea>
                    @error('notes')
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
                    <!-- Regular Payment Button (non M-Pesa) -->
                    <button type="submit"
                            x-show="paymentMethod !== 'mpesa' || mpesaStatus === 'completed'"
                            :disabled="!selectedInvoiceId"
                            class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-xl font-medium hover:from-emerald-600 hover:to-emerald-700 transition-all transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span x-show="paymentMethod !== 'mpesa'">Record Payment</span>
                        <span x-show="paymentMethod === 'mpesa' && mpesaStatus === 'completed' && paymentRecorded">Complete Payment</span>
                    </button>
                    
                    <!-- M-Pesa Initial Send Button -->
                    <button type="button"
                            x-show="paymentMethod === 'mpesa' && (mpesaStatus === 'idle' || mpesaStatus === 'sending')"
                            @click="sendStkPush()"
                            :disabled="!mpesaPhone || !selectedInvoiceId"
                            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl font-medium hover:from-orange-600 hover:to-orange-700 transition-all transform hover:scale-105 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span x-show="mpesaStatus === 'idle'">Send STK Push</span>
                        <span x-show="mpesaStatus === 'sending'">Sending...</span>
                    </button>
                    
                    <!-- M-Pesa Waiting/Retry Button -->
                    <button type="button"
                            x-show="paymentMethod === 'mpesa' && (mpesaStatus === 'waiting' || mpesaStatus === 'failed')"
                            @click="mpesaStatus === 'failed' ? (resetMpesaFlow(), sendStkPush()) : null"
                            :disabled="mpesaStatus === 'waiting'"
                            class="px-8 py-3 rounded-xl font-medium transition-all transform shadow-lg inline-flex items-center disabled:cursor-wait"
                            :class="mpesaStatus === 'waiting' ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 hover:scale-105 disabled:opacity-75' : 'bg-gradient-to-r from-red-500 to-red-600 text-white hover:from-red-600 hover:to-red-700 hover:scale-105 disabled:opacity-50 disabled:hover:scale-100'">
                        <svg x-show="mpesaStatus === 'waiting'" class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <svg x-show="mpesaStatus === 'failed'" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span x-show="mpesaStatus === 'waiting'">Waiting for M-Pesa...</span>
                        <span x-show="mpesaStatus === 'failed'">Try Again</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Tips Card -->
    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl border border-emerald-200 p-6">
        <div class="flex items-start space-x-4">
            <div class="p-2 bg-emerald-200 rounded-lg">
                <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-emerald-800 mb-2">Payment Recording Tips:</h4>
                <ul class="text-sm text-emerald-700 space-y-1">
                    <li>• Select an invoice to see the outstanding balance</li>
                    <li>• Payment amount cannot exceed the invoice balance due</li>
                    <li>• Additional fields appear based on your payment method</li>
                    <li>• Transaction ID helps with payment tracking and reconciliation</li>
                    <li>• You can record partial payments for invoices</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js Component -->
<script>
    function paymentForm() {
        return {
            selectedInvoiceId: '',
            selectedInvoiceNumber: '',
            selectedCustomerName: '',
            selectedInvoiceTotal: 0,
            selectedBalanceDue: 0,
            amount: 0,
            paymentMethod: '',
            
            // M-Pesa STK Push properties
            mpesaPhone: '',
            mpesaStatus: 'idle', // idle, sending, waiting, completed, failed, processing
            mpesaCode: '',
            mpesaError: '',
            mpesaCheckoutId: '',
            mpesaPollInterval: null,
            paymentRecorded: false,
            
            selectInvoice(id, number, balanceDue, customerName) {
                this.selectedInvoiceId = id;
                this.selectedInvoiceNumber = number;
                this.selectedCustomerName = customerName;
                this.selectedInvoiceTotal = balanceDue; 
                this.selectedBalanceDue = balanceDue;
                this.amount = balanceDue; // Default to full payment
                
                // Fetch full details including customer phone
                this.fetchInvoiceDetails(id);
            },
            
            async fetchInvoiceDetails(invoiceId) {
                try {
                    const response = await fetch(`/admin/payments/${invoiceId}/get-details`);
                    const data = await response.json();
                    
                    if (data.success) {
                        // Auto-fill M-Pesa phone with customer phone
                        this.mpesaPhone = data.customer.phone || '';
                        console.log('Invoice details loaded:', data);
                    }
                } catch (error) {
                    console.error('Error fetching invoice details:', error);
                }
            },
            
            updatePaymentFields() {
                // Reset M-Pesa status when payment method changes
                if (this.paymentMethod !== 'mpesa') {
                    this.resetMpesaFlow();
                }
                console.log('Payment method changed to:', this.paymentMethod);
            },

            async sendStkPush() {
                if (!this.mpesaPhone || !this.selectedInvoiceId) {
                    alert('Please enter phone number and select invoice');
                    return;
                }

                this.mpesaStatus = 'sending';
                this.mpesaError = '';

                try {
                    const response = await fetch('{{ route("api.stk-push") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-API-Key': '{{ config("mpesa.stk_api_key") }}',
                        },
                        body: JSON.stringify({
                            invoice_id: this.selectedInvoiceId,
                            amount: this.amount,
                            phone_number: this.mpesaPhone.replace(/\s/g, ''),
                        }),
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.mpesaCheckoutId = data.checkout_id;
                        this.mpesaStatus = 'waiting';
                        this.startPolling();
                    } else {
                        this.mpesaStatus = 'failed';
                        this.mpesaError = data.message || 'Failed to send STK Push';
                    }
                } catch (error) {
                    this.mpesaStatus = 'failed';
                    this.mpesaError = error.message;
                    console.error('STK Push error:', error);
                }
            },

            startPolling() {
                // Clear any existing polling
                if (this.mpesaPollInterval) {
                    clearInterval(this.mpesaPollInterval);
                }

                // Poll every 2 seconds for up to 2 minutes
                let pollCount = 0;
                this.mpesaPollInterval = setInterval(async () => {
                    pollCount++;
                    if (pollCount > 60) {
                        this.mpesaStatus = 'failed';
                        this.mpesaError = 'Payment request expired. Please try again.';
                        clearInterval(this.mpesaPollInterval);
                        return;
                    }

                    try {
                        const response = await fetch(
                            `/api/stk-status/${this.mpesaCheckoutId}`,
                            {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-API-Key': '{{ config("mpesa.stk_api_key") }}',
                                },
                            }
                        );

                        const data = await response.json();

                        if (data.status === 'completed') {
                            this.mpesaCode = data.mpesa_code;
                            this.paymentRecorded = data.payment_recorded || false;
                            this.mpesaStatus = 'completed';
                            clearInterval(this.mpesaPollInterval);
                            
                            // Check if payment was already recorded by the backend
                            if (this.paymentRecorded) {
                                // Payment already recorded, redirect immediately
                                console.log('Payment recorded by backend, redirecting...');
                                setTimeout(() => {
                                    window.location.href = '{{ route("admin.payments.index") }}';
                                }, 1500);
                            } else {
                                // Payment completed but not yet recorded (waiting for callback)
                                console.log('Payment completed, waiting for callback to record payment...');
                                this.mpesaStatus = 'processing';
                                // Continue polling for a short time to check if callback arrives
                                setTimeout(() => {
                                    if (this.mpesaStatus === 'processing') {
                                        // If still processing, redirect anyway
                                        window.location.href = '{{ route("admin.payments.index") }}';
                                    }
                                }, 5000);
                            }
                        } else if (data.status === 'failed') {
                            this.mpesaStatus = 'failed';
                            this.mpesaError = data.message;
                            clearInterval(this.mpesaPollInterval);
                        }
                    } catch (error) {
                        console.error('Polling error:', error);
                    }
                }, 2000);
            },

            async submitMpesaPayment() {
                try {
                    // Find the form - search for any form with x-data="paymentForm()"
                    let form = document.querySelector('form[x-init="init()"]');
                    
                    // If not found, try alternative selector
                    if (!form) {
                        form = document.querySelector('form[x-data*="paymentForm"]');
                    }
                    
                    // If still not found, just get the first form on the page
                    if (!form) {
                        form = document.querySelector('form');
                    }
                    
                    if (!form) {
                        throw new Error('Payment form not found on page');
                    }
                    
                    console.log('Form found:', form.action);
                    
                    // Set payment_method to mpesa (it's a select)
                    const methodSelect = form.querySelector('select[name="payment_method"]');
                    if (methodSelect) {
                        methodSelect.value = 'mpesa';
                        console.log('Set payment_method to:', methodSelect.value);
                    } else {
                        console.warn('payment_method select not found');
                    }
                    
                    // Set paid_at to current date (today)
                    const paidAtInput = form.querySelector('input[name="paid_at"]');
                    if (paidAtInput) {
                        const now = new Date();
                        const dateStr = now.getFullYear() + '-' + 
                                       String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                                       String(now.getDate()).padStart(2, '0');
                        paidAtInput.value = dateStr;
                        console.log('Set paid_at to:', dateStr);
                    } else {
                        console.warn('paid_at input not found');
                    }
                    
                    // Set mpesa_code from the completed payment
                    const mpesaCodeInput = form.querySelector('input[name="mpesa_code"]');
                    if (mpesaCodeInput && this.mpesaCode) {
                        mpesaCodeInput.value = this.mpesaCode;
                        console.log('Set mpesa_code to:', this.mpesaCode);
                    } else {
                        console.warn('mpesa_code input not found or no code available');
                    }
                    
                    // Ensure amount is set
                    const amountInput = form.querySelector('input[name="amount"]');
                    if (amountInput) {
                        if (!amountInput.value) {
                            amountInput.value = this.amount || this.selectedBalanceDue;
                        }
                        console.log('Amount is set to:', amountInput.value);
                    } else {
                        console.warn('amount input not found');
                    }
                    
                    // Check invoice_id is set
                    const invoiceIdInput = form.querySelector('input[name="invoice_id"]');
                    if (invoiceIdInput) {
                        console.log('Invoice ID is set to:', invoiceIdInput.value);
                    } else {
                        console.warn('invoice_id input not found');
                    }
                    
                    console.log('=== Final Form Data ===');
                    console.log('  Invoice ID:', this.selectedInvoiceId);
                    console.log('  Amount:', amountInput?.value);
                    console.log('  Payment Method:', methodSelect?.value);
                    console.log('  M-Pesa Code:', this.mpesaCode);
                    console.log('  Paid At:', paidAtInput?.value);
                    console.log('  Form Action:', form.action);
                    
                    const formData = new FormData(form);
                    
                    // Log all form data fields
                    console.log('FormData contents:');
                    for (let [key, value] of formData.entries()) {
                        console.log(`  ${key}: ${value}`);
                    }
                    
                    let response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                    });

                    console.log('Payment submission response status:', response.status);

                    // Handle CSRF token expiration
                    if (response.status === 419) {
                        console.log('CSRF token expired, refreshing and retrying...');
                        await this.refreshCsrfToken();
                        
                        // Update the form data with fresh CSRF token
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        if (csrfToken) {
                            formData.set('_token', csrfToken);
                        }
                        
                        // Retry the request
                        response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                        });
                        
                        console.log('Retry response status:', response.status);
                    }

                    if (response.ok) {
                        console.log('Payment recorded successfully, redirecting...');
                        // Redirect to success page
                        window.location.href = '{{ route("admin.payments.index") }}';
                    } else {
                        // Get error details from response
                        const responseText = await response.text();
                        console.error('Payment submission failed:');
                        console.error('Status:', response.status);
                        console.error('First 500 chars of response:');
                        console.error(responseText.substring(0, 500));
                        
                        this.mpesaStatus = 'failed';
                        // Try to extract error message from HTML response
                        if (responseText.includes('The amount field is required')) {
                            this.mpesaError = 'Amount field missing. Please contact support.';
                        } else if (responseText.includes('paid_at')) {
                            this.mpesaError = 'Date field missing. Please try again.';
                        } else {
                            this.mpesaError = 'Failed to record payment. Check browser console for details.';
                        }
                    }
                } catch (error) {
                    console.error('Payment submission exception:', error);
                    this.mpesaStatus = 'failed';
                    this.mpesaError = 'Error: ' + error.message;
                }
            },

            resetMpesaFlow() {
                this.mpesaPhone = '';
                this.mpesaStatus = 'idle';
                this.mpesaCode = '';
                this.mpesaError = '';
                this.mpesaCheckoutId = '';
                this.paymentRecorded = false;
                if (this.mpesaPollInterval) {
                    clearInterval(this.mpesaPollInterval);
                }
            },
            
            // Refresh CSRF token to prevent expiration
            async refreshCsrfToken() {
                try {
                    const response = await fetch('/csrf-token', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                        },
                    });
                    
                    if (response.ok) {
                        const data = await response.json();
                        // Update the CSRF token in the meta tag
                        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        if (csrfMeta && data.csrf_token) {
                            csrfMeta.setAttribute('content', data.csrf_token);
                            console.log('CSRF token refreshed');
                        }
                    }
                } catch (error) {
                    console.error('Failed to refresh CSRF token:', error);
                }
            },
            
            init() {
                // Initialize with pre-selected invoice from URL parameter
                @if($selectedInvoice)
                    this.selectInvoice(
                        {{ $selectedInvoice->id }},
                        '{{ $selectedInvoice->invoice_number }}',
                        {{ $selectedInvoice->balance_due }},
                        '{{ $selectedInvoice->customer->user->name ?? "Customer" }}'
                    );
                @elseif(old('invoice_id'))
                    // Or from form submission recovery
                    const invoices = @json($invoices);
                    const selectedInvoice = invoices.find(inv => inv.id == {{ old('invoice_id') }});
                    if (selectedInvoice) {
                        this.selectInvoice(
                            selectedInvoice.id,
                            selectedInvoice.invoice_number,
                            selectedInvoice.balance_due,
                            selectedInvoice.customer?.user?.name || selectedInvoice.customer?.first_name + ' ' + selectedInvoice.customer?.last_name
                        );
                    }
                @endif
                
                @if(old('payment_method'))
                    this.paymentMethod = '{{ old('payment_method') }}';
                @endif
                
                // Refresh CSRF token every 10 minutes to prevent expiration
                setInterval(() => {
                    this.refreshCsrfToken();
                }, 10 * 60 * 1000); // 10 minutes
                
                // Also refresh on page focus (when user comes back to tab)
                window.addEventListener('focus', () => {
                    this.refreshCsrfToken();
                });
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
    
    form.addEventListener('input', function() {
        formDirty = true;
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
</script>
@endsection