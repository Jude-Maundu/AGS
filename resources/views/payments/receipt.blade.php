@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <!-- Header with Actions -->
    <div class="max-w-3xl mx-auto mb-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('payment.history', $invoice) }}" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Payments
            </a>
            <div class="flex gap-3">
                <button onclick="window.print()" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm hover:shadow">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Print Receipt
                </button>
                <button onclick="downloadAsPDF()" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-sm hover:shadow">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v3a2 2 0 002 2h14a2 2 0 002-2v-3"/>
                    </svg>
                    Download PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Main Receipt Container -->
    <div class="max-w-3xl mx-auto" id="receipt-container">
        <!-- Receipt Paper Effect -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden relative">
            <!-- Decorative Header Strip -->
            <div class="h-2 bg-gradient-to-r from-blue-600 via-purple-600 to-blue-600"></div>
            
            <!-- Watermark Background -->
            <div class="absolute inset-0 opacity-5 pointer-events-none flex items-center justify-center">
                <svg class="w-64 h-64 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>

            <!-- Receipt Content -->
            <div class="relative p-8 md:p-12">
                <!-- Header Section with Logo and Title -->
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">PAYMENT RECEIPT</h1>
                        <p class="text-sm text-gray-500">Official Payment Confirmation</p>
                    </div>
                    <div class="text-right">
                        <div class="bg-blue-50 px-4 py-2 rounded-lg">
                            <span class="text-xs text-blue-600 block">Receipt No.</span>
                            <span class="font-mono font-bold text-gray-900">#{{ substr($payment->id, 0, 8) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Receipt Metadata Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Payment Date</span>
                        <p class="text-lg font-semibold text-gray-900">{{ $payment->paid_at->format('M d, Y') }}</p>
                        <p class="text-sm text-gray-500">{{ $payment->paid_at->format('l') }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Payment Time</span>
                        <p class="text-lg font-semibold text-gray-900">{{ $payment->paid_at->format('h:i A') }}</p>
                        <p class="text-sm text-gray-500">{{ $payment->paid_at->format('H:i') }} hrs</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Payment Status</span>
                        <p class="text-lg font-semibold">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                Completed
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Business Info & Invoice Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <!-- Business Info -->
                    <div class="border border-gray-200 rounded-xl p-5">
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            AGS GARAGE
                        </h3>
                        <div class="space-y-2 text-sm">
                            <p class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                +254 (0)701 234 567
                            </p>
                            <p class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                info@agsgarage.ke
                            </p>
                            <p class="flex items-center text-gray-600">
                                <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Nairobi, Kenya
                            </p>
                        </div>
                    </div>

                    <!-- Invoice Reference -->
                    <div class="border border-gray-200 rounded-xl p-5">
                        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Invoice Details
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Invoice Number:</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $invoice->invoice_number }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Invoice Date:</span>
                                <span class="text-sm text-gray-900">{{ $invoice->issue_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Due Date:</span>
                                <span class="text-sm text-gray-900">{{ $invoice->due_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Status:</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium 
                                    @if($invoice->status === 'paid') bg-green-100 text-green-700
                                    @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Information Card -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-6 mb-8 border border-gray-200">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">Bill To</h3>
                            <p class="text-lg font-bold text-gray-900 mb-2">{{ $invoice->customer->name }}</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $invoice->customer->phone }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $invoice->customer->email }}
                                </div>
                                @if($invoice->jobCard && $invoice->jobCard->vehicle)
                                <div class="flex items-center text-gray-600 md:col-span-2">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                    {{ $invoice->jobCard->vehicle->make }} {{ $invoice->jobCard->vehicle->model }} 
                                    ({{ $invoice->jobCard->vehicle->registration_number }})
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Details Section -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-gray-200">Payment Details</h3>
                    
                    <!-- Payment Method Card -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <span class="text-xs text-gray-500 uppercase tracking-wider block mb-1">Payment Method</span>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full 
                                    @if($payment->payment_method === 'mpesa') bg-green-100
                                    @elseif($payment->payment_method === 'bank') bg-blue-100
                                    @elseif($payment->payment_method === 'cash') bg-purple-100
                                    @else bg-gray-100 @endif
                                    flex items-center justify-center mr-3">
                                    @if($payment->payment_method === 'mpesa')
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    @elseif($payment->payment_method === 'bank')
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4-9 4-9-4z"/>
                                    </svg>
                                    @else
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">
                                        @if($payment->payment_method === 'mpesa')
                                            M-Pesa Mobile Money
                                        @elseif($payment->payment_method === 'bank')
                                            Bank Transfer
                                        @elseif($payment->payment_method === 'cash')
                                            Cash Payment
                                        @else
                                            Cheque
                                        @endif
                                    </p>
                                    @if($payment->reference)
                                    <p class="text-xs text-gray-500">Ref: {{ $payment->reference }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                            <span class="text-xs text-green-700 uppercase tracking-wider block mb-1">Amount Paid</span>
                            <p class="text-3xl font-bold text-green-600">Ksh {{ number_format($payment->amount, 2) }}</p>
                            @if($payment->mpesa_phone)
                            <p class="text-xs text-green-600 mt-1">Phone: {{ $payment->mpesa_phone }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Payment Notes if any -->
                    @if($payment->notes)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <div>
                                <p class="text-xs font-medium text-yellow-800 uppercase">Notes</p>
                                <p class="text-sm text-yellow-700">{{ $payment->notes }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Invoice Summary Table -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b-2 border-gray-200">Invoice Summary</h3>
                    
                    <div class="bg-gray-50 rounded-xl p-6">
                        <div class="space-y-3">
                            @php
                                $subtotal = $invoice->subtotal ?? $invoice->total_amount * (100 / 116);
                                $tax = $invoice->tax_amount ?? ($invoice->total_amount - $subtotal);
                                $previousPayments = $invoice->payments->where('status', 'completed')->sum('amount') - $payment->amount;
                            @endphp
                            
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-medium text-gray-900">Ksh {{ number_format($subtotal, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">VAT (16%):</span>
                                <span class="font-medium text-gray-900">Ksh {{ number_format($tax, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between py-2 border-t border-gray-200">
                                <span class="font-semibold text-gray-900">Invoice Total:</span>
                                <span class="font-bold text-gray-900">Ksh {{ number_format($invoice->total_amount, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Previous Payments:</span>
                                <span class="font-medium text-gray-900">Ksh {{ number_format($previousPayments, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between py-2 border-t border-gray-200">
                                <span class="text-gray-800 font-medium">This Payment:</span>
                                <span class="font-bold text-green-600">Ksh {{ number_format($payment->amount, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between py-3 border-t-2 border-gray-300">
                                <span class="text-lg font-bold text-gray-900">Balance Due:</span>
                                <span class="text-2xl font-bold @if($invoice->balance_due <= 0) text-green-600 @else text-red-600 @endif">
                                    Ksh {{ number_format($invoice->balance_due, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center pt-6 border-t-2 border-gray-200">
                    <div class="mb-4">
                        <p class="text-gray-800 font-medium mb-1">Thank you for choosing AGS GARAGE</p>
                        <p class="text-sm text-gray-500">We appreciate your business and look forward to serving you again</p>
                    </div>
                    
                    <!-- Verification Stamp -->
                    <div class="flex items-center justify-center gap-4 mb-3">
                        <div class="h-8 border-l-2 border-gray-300"></div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span class="text-xs text-gray-500">Digitally Verified</span>
                        </div>
                        <div class="h-8 border-l-2 border-gray-300"></div>
                    </div>
                    
                    <!-- Generated Info -->
                    <p class="text-xs text-gray-400">
                        This is an official payment receipt generated on {{ now()->format('F d, Y \a\t h:i A') }}<br>
                        Please retain this receipt for your records
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include html2pdf for PDF generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function downloadAsPDF() {
    const element = document.getElementById('receipt-container');
    const opt = {
        margin:       0.5,
        filename:     'receipt-{{ substr($payment->id, 0, 8) }}.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, letterRendering: true },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}

// Add print-specific styles
const style = document.createElement('style');
style.innerHTML = `
    @media print {
        body { background: white; }
        .bg-gradient-to-br { background: white; }
        .shadow-xl { box-shadow: none; }
        .mt-8 { display: none; }
        button { display: none; }
        .min-h-screen { padding: 0; }
        #receipt-container { max-width: 100%; margin: 0; }
        .bg-gray-50, .bg-gradient-to-r { background-color: white !important; }
        .border { border-color: #000 !important; }
    }
`;
document.head.appendChild(style);
</script>

<style>
/* Animation for receipt load */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

#receipt-container {
    animation: slideIn 0.5s ease-out;
}

/* Print styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    button, .mt-8 {
        display: none !important;
    }
    
    body {
        background: white;
        padding: 0;
    }
    
    .min-h-screen {
        padding: 20px !important;
        background: white !important;
    }
    
    .shadow-xl {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .bg-gradient-to-br, .bg-gray-50, .bg-blue-50 {
        background: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .text-green-600, .text-blue-600, .text-purple-600 {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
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