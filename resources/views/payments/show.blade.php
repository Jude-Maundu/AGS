@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <!-- Header with Back Navigation -->
    <div class="max-w-7xl mx-auto mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.invoices.show', $invoice) }}" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Invoice
                </a>
                <span class="text-gray-300">|</span>
                <span class="text-sm text-gray-500">Payment Page</span>
            </div>
            <div class="flex space-x-3">
                @if(auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'manager', 'secretary', 'service_advisor', 'cashier']))
                <a href="{{ route('payment.reminders', $invoice) }}" 
                   class="inline-flex items-center px-4 py-2 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition-colors text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    Payment Reminders
                </a>
                @endif
                <a href="{{ route('payment.history', $invoice) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Payment History
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Invoice Summary (2/3 width on large screens) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Invoice Summary Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Card Header -->
                    <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-semibold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Invoice Summary
                            </h2>
                            <span class="px-3 py-1 bg-white/20 rounded-full text-white text-sm font-medium">
                                #{{ $invoice->invoice_number }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="p-6">
                        <!-- Key Figures -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4">
                                <p class="text-sm text-blue-600 font-medium mb-1">Total Amount</p>
                                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($invoice->total_amount, 2) }}</p>
                                <p class="text-xs text-blue-500 mt-1">Invoice total</p>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4">
                                <p class="text-sm text-green-600 font-medium mb-1">Paid Amount</p>
                                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($invoice->paid_amount ?? 0, 2) }}</p>
                                <p class="text-xs text-green-500 mt-1">Total paid</p>
                            </div>
                            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-4">
                                <p class="text-sm text-red-600 font-medium mb-1">Balance Due</p>
                                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($invoice->balance_due, 2) }}</p>
                                <p class="text-xs text-red-500 mt-1">Remaining balance</p>
                            </div>
                        </div>

                        <!-- Invoice Details Grid -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Issue Date</p>
                                <p class="font-medium text-gray-900">{{ $invoice->issue_date->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Due Date</p>
                                <p class="font-medium text-gray-900">{{ $invoice->due_date?->format('M d, Y') ?? 'Not set' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Payment Terms</p>
                                <p class="font-medium text-gray-900">{{ $invoice->payment_terms ?? 'Standard' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Status</p>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($invoice->status === 'paid') bg-green-100 text-green-800
                                        @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Customer & Vehicle Info -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Customer Details -->
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 mb-2">Customer Information</h4>
                                        <p class="text-sm font-semibold text-gray-900">{{ $invoice->customer->name }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $invoice->customer->phone }}</p>
                                        <p class="text-xs text-gray-500">{{ $invoice->customer->email }}</p>
                                    </div>
                                </div>
                                
                                <!-- Vehicle Details -->
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 mb-2">Vehicle Information</h4>
                                        <p class="text-sm font-semibold text-gray-900">{{ $invoice->jobCard->vehicle->registration_number ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500">{{ $invoice->jobCard->vehicle->make ?? '' }} {{ $invoice->jobCard->vehicle->model ?? '' }}</p>
                                        <p class="text-xs text-gray-500">{{ $invoice->jobCard->service_type ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Payments (if any) -->
                @if($invoice->payments->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Recent Payments
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @foreach($invoice->payments->take(3) as $payment)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full 
                                    @if($payment->status === 'completed') bg-green-100
                                    @elseif($payment->status === 'pending') bg-yellow-100
                                    @else bg-gray-100 @endif
                                    flex items-center justify-center">
                                    @if($payment->payment_method === 'mpesa')
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    @else
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ ucfirst($payment->payment_method) }} Payment
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $payment->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900">Ksh {{ number_format($payment->amount, 2) }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                    @if($payment->status === 'completed') bg-green-100 text-green-800
                                    @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Payment Methods (1/3 width on large screens) -->
            <div class="lg:col-span-1 space-y-6">
                <!-- M-Pesa Payment Card -->
                @if($mpesaConfigured)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                    <div class="px-6 py-4 bg-gradient-to-r from-green-600 to-green-700">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-white">M-Pesa Payment</h3>
                                <p class="text-xs text-green-100">Pay via mobile money</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <form id="mpesaForm" class="space-y-5">
                            @csrf
                            
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <input type="tel" 
                                           id="phone_number" 
                                           name="phone_number"
                                           placeholder="0712345678"
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                           required>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Enter your M-Pesa registered phone number</p>
                            </div>

                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                                    Amount to Pay
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 font-medium">Ksh</span>
                                    </div>
                                    <input type="number" 
                                           id="amount" 
                                           name="amount"
                                           step="0.01"
                                           min="1"
                                           max="{{ $invoice->balance_due }}"
                                           value="{{ $invoice->balance_due }}"
                                           class="w-full pl-14 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                           required>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Max: Ksh {{ number_format($invoice->balance_due, 2) }}</p>
                            </div>

                            <button type="submit" 
                                    id="mpesaBtn"
                                    class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold py-4 rounded-xl hover:from-green-700 hover:to-green-800 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2 shadow-lg">
                                <span id="mpesaBtnText">Send Payment Prompt</span>
                                <span id="mpesaBtnLoader" class="hidden">
                                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>

                            <div id="mpesaStatus" class="hidden rounded-xl text-sm p-4"></div>

                            <div class="flex items-center justify-between text-xs text-gray-500 border-t border-gray-200 pt-4">
                                <span>Transaction fee applies</span>
                                <span>Secure payment</span>
                            </div>
                        </form>
                    </div>
                </div>
                @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div>
                            <h4 class="text-sm font-semibold text-yellow-800 mb-1">M-Pesa Unavailable</h4>
                            <p class="text-sm text-yellow-700">Mobile money payments are currently not configured. Please contact the administrator.</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Manual Payment Card (Admin/Secretary Only) -->
                @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'secretary')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-purple-600 to-purple-700">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-white">Record Cash Payment</h3>
                                <p class="text-xs text-purple-100">Staff only</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <form id="manualPaymentForm" class="space-y-5">
                            @csrf
                            
                            <div>
                                <label for="manual_amount" class="block text-sm font-medium text-gray-700 mb-2">
                                    Amount
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 font-medium">Ksh</span>
                                    </div>
                                    <input type="number" 
                                           id="manual_amount" 
                                           name="amount"
                                           step="0.01"
                                           min="1"
                                           max="{{ $invoice->balance_due }}"
                                           value="{{ $invoice->balance_due }}"
                                           class="w-full pl-14 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                                           required>
                                </div>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                    Notes (Optional)
                                </label>
                                <textarea name="notes" 
                                          id="notes"
                                          rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                                          placeholder="e.g., Cash received at counter"></textarea>
                            </div>

                            <button type="submit" 
                                    id="submitCashBtn"
                                    class="w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white font-semibold py-4 rounded-xl hover:from-purple-700 hover:to-purple-800 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2 shadow-lg">
                                <span id="btnText">Record Cash Payment</span>
                                <span id="btnLoader" class="hidden">
                                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>

                            <div id="manualStatus" class="hidden rounded-xl text-sm p-4"></div>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receiptModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div id="receiptContent" class="bg-white p-6">
                <!-- Receipt content will be inserted here -->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // M-Pesa Payment Form
    const mpesaForm = document.getElementById('mpesaForm');
    if (mpesaForm) {
        mpesaForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('mpesaBtn');
            const btnText = document.getElementById('mpesaBtnText');
            const btnLoader = document.getElementById('mpesaBtnLoader');
            const statusDiv = document.getElementById('mpesaStatus');
            
            // Show loading state
            btn.disabled = true;
            btnText.textContent = 'Sending...';
            btnLoader.classList.remove('hidden');
            statusDiv.classList.add('hidden');
            
            try {
                const response = await fetch('{{ route("payment.initiate-mpesa", $invoice) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        phone_number: document.getElementById('phone_number').value,
                        amount: parseFloat(document.getElementById('amount').value)
                    })
                });
                
                const data = await response.json();
                
                // Hide loading state
                btnLoader.classList.add('hidden');
                
                if (data.success) {
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-green-800">STK Prompt Sent!</p>
                                <p class="text-xs text-green-600 mt-1">Please check your phone and enter PIN</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-green-50 border border-green-200';
                    statusDiv.classList.remove('hidden');
                    
                    // Poll for payment status
                    checkPaymentStatus(data.payment_id);
                } else {
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-red-800">Failed</p>
                                <p class="text-xs text-red-600 mt-1">${data.message}</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-red-50 border border-red-200';
                    statusDiv.classList.remove('hidden');
                    
                    btn.disabled = false;
                    btnText.textContent = 'Send Payment Prompt';
                }
            } catch (error) {
                btnLoader.classList.add('hidden');
                statusDiv.innerHTML = `
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-red-800">Error</p>
                            <p class="text-xs text-red-600 mt-1">${error.message}</p>
                        </div>
                    </div>
                `;
                statusDiv.className = 'rounded-xl text-sm p-4 bg-red-50 border border-red-200';
                statusDiv.classList.remove('hidden');
                
                btn.disabled = false;
                btnText.textContent = 'Send Payment Prompt';
            }
        });
    }

    // Manual Payment Form
    const manualForm = document.getElementById('manualPaymentForm');
    if (manualForm) {
        manualForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('submitCashBtn');
            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');
            const statusDiv = document.getElementById('manualStatus');
            
            // Show loading state
            btn.disabled = true;
            btnText.textContent = 'Processing...';
            btnLoader.classList.remove('hidden');
            statusDiv.classList.add('hidden');
            
            try {
                const response = await fetch('{{ route("payment.record-manual", $invoice) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        amount: parseFloat(document.getElementById('manual_amount').value),
                        payment_method: 'cash',
                        notes: document.getElementById('notes').value || null
                    })
                });
                
                const data = await response.json();
                
                // Hide loading state
                btnLoader.classList.add('hidden');
                
                if (data.success) {
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-green-800">Payment Recorded!</p>
                                <p class="text-xs text-green-600 mt-1">Transaction ID: ${data.payment?.id || 'N/A'}</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-green-50 border border-green-200';
                    statusDiv.classList.remove('hidden');
                    
                    // Hide the form and show receipt
                    manualForm.style.opacity = '0.5';
                    manualForm.style.pointerEvents = 'none';
                    
                    // Show receipt in modal
                    showReceiptInModal(data.payment);
                } else {
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-red-800">Payment Failed</p>
                                <p class="text-xs text-red-600 mt-1">${data.message}</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-red-50 border border-red-200';
                    statusDiv.classList.remove('hidden');
                    
                    btn.disabled = false;
                    btnText.textContent = 'Record Cash Payment';
                }
            } catch (error) {
                btnLoader.classList.add('hidden');
                statusDiv.innerHTML = `
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-red-800">Error</p>
                            <p class="text-xs text-red-600 mt-1">${error.message}</p>
                        </div>
                    </div>
                `;
                statusDiv.className = 'rounded-xl text-sm p-4 bg-red-50 border border-red-200';
                statusDiv.classList.remove('hidden');
                
                btn.disabled = false;
                btnText.textContent = 'Record Cash Payment';
            }
        });
    }

    function showReceiptInModal(payment) {
        const modal = document.getElementById('receiptModal');
        const receiptContent = document.getElementById('receiptContent');
        
        receiptContent.innerHTML = `
            <div class="bg-white">
                <div class="text-center border-b border-gray-200 pb-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">AGS GARAGE</h2>
                    <p class="text-sm text-gray-600 mt-1">Payment Receipt</p>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Receipt ID:</span>
                        <span class="font-medium text-gray-900">#${payment.id}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Invoice:</span>
                        <span class="font-medium text-gray-900">${payment.invoice?.invoice_number || 'N/A'}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Date:</span>
                        <span class="font-medium text-gray-900">${new Date().toLocaleDateString()}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Time:</span>
                        <span class="font-medium text-gray-900">${new Date().toLocaleTimeString()}</span>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700">Amount Paid:</span>
                        <span class="text-2xl font-bold text-green-600">Ksh ${parseFloat(payment.amount).toFixed(2)}</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500 mt-2">
                        <span>Payment Method:</span>
                        <span class="uppercase font-medium">${payment.payment_method || 'CASH'}</span>
                    </div>
                </div>
                
                <div class="text-center text-xs text-gray-500 pt-6 border-t border-gray-200">
                    <p>Thank you for your payment!</p>
                    <p class="mt-2">Please keep this receipt for your records</p>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button onclick="window.print()" class="flex-1 bg-blue-600 text-white font-semibold py-3 rounded-xl hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
                    <button onclick="location.reload()" class="flex-1 bg-gray-600 text-white font-semibold py-3 rounded-xl hover:bg-gray-700 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        `;
        
        modal.classList.remove('hidden');
    }

    function checkPaymentStatus(paymentId) {
        const checkInterval = setInterval(async () => {
            try {
                const response = await fetch(`/payments/${paymentId}/check-status`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                const statusDiv = document.getElementById('mpesaStatus');
                
                if (data.success) {
                    clearInterval(checkInterval);
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-green-800">Payment Successful!</p>
                                <p class="text-xs text-green-600 mt-1">Redirecting...</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-green-50 border border-green-200';
                    
                    setTimeout(() => location.reload(), 2000);
                } else if (data.status === 'pending') {
                    // Update status message
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="animate-spin h-5 w-5 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-yellow-800">Waiting for payment...</p>
                                <p class="text-xs text-yellow-600 mt-1">Please check your phone</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-yellow-50 border border-yellow-200';
                } else {
                    clearInterval(checkInterval);
                    statusDiv.innerHTML = `
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-red-800">Payment Failed</p>
                                <p class="text-xs text-red-600 mt-1">Transaction cancelled or failed</p>
                            </div>
                        </div>
                    `;
                    statusDiv.className = 'rounded-xl text-sm p-4 bg-red-50 border border-red-200';
                    
                    document.getElementById('mpesaBtn').disabled = false;
                    document.getElementById('mpesaBtnText').textContent = 'Send Payment Prompt';
                }
            } catch (error) {
                clearInterval(checkInterval);
            }
        }, 3000);
    }
});
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endsection