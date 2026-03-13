@extends('layouts.dashboard')

@section('title', $quote->quote_number.' - Quote Details - AGS')

@section('page-header', 'Quote Details')
@section('page-description', 'Complete information for quote '.$quote->quote_number)

@section('content')
<div class="space-y-8">
    <!-- Header with Navigation and Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.quotes.index') }}" class="p-2 hover:bg-gray-100 rounded-xl transition-all">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $quote->quote_number }}</h1>
                <p class="text-gray-600 mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Issued: {{ $quote->created_at?->format('F d, Y') ?? 'N/A' }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <button onclick="window.print()"
                    class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition-all inline-flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
            </button>
            <a href="{{ route('admin.quotes.edit', $quote) }}" 
               class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-medium hover:from-amber-600 hover:to-amber-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Quote
            </a>
        </div>
    </div>

    <!-- Quote Status Banner -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="p-4 bg-white/20 rounded-2xl">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="text-white">
                    <p class="text-sm font-medium text-purple-200 mb-1">Quote Status</p>
                    <div class="flex items-center space-x-4">
                        @php
                            $statusColors = [
                                'draft' => 'bg-gray-400',
                                'pending' => 'bg-yellow-400',
                                'approved' => 'bg-green-400',
                                'rejected' => 'bg-red-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white">
                            <span class="w-2 h-2 {{ $statusColors[$quote->status] }} rounded-full mr-2 animate-pulse"></span>
                            {{ ucfirst($quote->status) }}
                        </span>
                        <span class="text-white/60">|</span>
                        <span class="text-white">Valid until {{ $quote->valid_until?->format('F d, Y') ?? 'N/A' }}</span>
                        @if($quote->valid_until?->isPast())
                            <span class="inline-flex items-center px-3 py-1 bg-red-500/30 rounded-lg text-white text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Expired
                            </span>
                        @elseif(($quote->valid_until?->diffInDays(now()) ?? 999) <= 7)
                            <span class="inline-flex items-center px-3 py-1 bg-yellow-500/30 rounded-lg text-white text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Expires soon
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="hidden md:block text-right">
                <p class="text-3xl font-bold text-white">Ksh {{ number_format($quote->total_amount, 2) }}</p>
                <p class="text-purple-200 text-sm">Total Amount</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Quote Details (2/3 width) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Customer Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Customer Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-2xl font-bold text-white">{{ substr($quote->customer->first_name, 0, 1) }}{{ substr($quote->customer->last_name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900">{{ $quote->customer->first_name }} {{ $quote->customer->last_name }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $quote->customer->email }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $quote->customer->phone ?? 'No phone' }}
                                </div>
                                @if($quote->customer->address)
                                <div class="flex items-center text-gray-600 md:col-span-2">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $quote->customer->address }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Line Items Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            Line Items
                        </h2>
                        <span class="text-sm text-gray-500">{{ $quote->quoteLineItems?->count() ?? 0 }} items</span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="pb-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                                    <th class="pb-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantity</th>
                                    <th class="pb-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Unit Price</th>
                                    <th class="pb-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($quote->quoteLineItems as $item)
                                <tr>
                                    <td class="py-4 text-sm text-gray-900">{{ $item->description }}</td>
                                    <td class="py-4 text-sm text-gray-900 text-right">{{ $item->quantity }}</td>
                                    <td class="py-4 text-sm text-gray-900 text-right">Ksh {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="py-4 text-sm font-medium text-gray-900 text-right">Ksh {{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-t-2 border-gray-300">
                                <tr>
                                    <td colspan="3" class="pt-4 text-right text-sm font-semibold text-gray-700">Subtotal:</td>
                                    <td class="pt-4 text-right text-sm font-semibold text-gray-900">Ksh {{ number_format($quote->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="pt-2 text-right text-sm font-semibold text-gray-700">Tax (16%):</td>
                                    <td class="pt-2 text-right text-sm font-semibold text-gray-900">Ksh {{ number_format($quote->tax_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="pt-2 text-right text-base font-bold text-gray-900">Total:</td>
                                    <td class="pt-2 text-right text-xl font-bold text-purple-600">Ksh {{ number_format($quote->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notes Card -->
            @if($quote->notes)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Notes
                    </h2>
                </div>
                <div class="p-6">
                    <p class="text-gray-700 whitespace-pre-line">{{ $quote->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Quote History Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Quote History
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium text-gray-900">{{ $quote->created_at?->format('F d, Y H:i A') ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium text-gray-900">{{ $quote->updated_at?->format('F d, Y H:i A') ?? 'N/A' }}</span>
                        </div>
                        @if($quote->approved_at)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Approved:</span>
                            <span class="font-medium text-green-600">{{ $quote->approved_at?->format('F d, Y H:i A') ?? 'N/A' }}</span>
                        </div>
                        @endif
                        @if($quote->rejected_at)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Rejected:</span>
                            <span class="font-medium text-red-600">{{ $quote->rejected_at?->format('F d, Y H:i A') ?? 'N/A' }}</span>
                        </div>
                        @endif
                        <div class="flex items-center justify-between py-2">
                            <span class="text-gray-600">Valid Until:</span>
                            <span class="font-medium text-gray-900">{{ $quote->valid_until?->format('F d, Y') ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Actions & Status (1/3 width) -->
        <div class="space-y-8">
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-purple-500 to-purple-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Actions
                    </h2>
                </div>
                <div class="p-6 space-y-3">
                    <button onclick="convertToInvoice()"
                            class="w-full flex items-center p-3 hover:bg-green-50 rounded-xl transition-all group">
                        <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-all">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Convert to Invoice</span>
                    </button>
                    
                    <button onclick="sendToCustomer()"
                            class="w-full flex items-center p-3 hover:bg-blue-50 rounded-xl transition-all group">
                        <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-all">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Email to Customer</span>
                    </button>
                    
                    <button onclick="downloadPDF()"
                            class="w-full flex items-center p-3 hover:bg-purple-50 rounded-xl transition-all group">
                        <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-all">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v3a2 2 0 002 2h14a2 2 0 002-2v-3"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Download PDF</span>
                    </button>
                    
                    <div class="border-t border-gray-200 my-3"></div>
                    
                    <!-- Status Update Actions -->
                    @if($quote->status !== 'approved')
                    <button onclick="updateStatus('approved')"
                            class="w-full flex items-center p-3 hover:bg-green-50 rounded-xl transition-all group">
                        <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-all">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Approve Quote</span>
                    </button>
                    @endif
                    
                    @if($quote->status !== 'rejected')
                    <button onclick="updateStatus('rejected')"
                            class="w-full flex items-center p-3 hover:bg-red-50 rounded-xl transition-all group">
                        <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-all">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Reject Quote</span>
                    </button>
                    @endif
                    
                    <div class="border-t border-gray-200 my-3"></div>
                    
                    <a href="{{ route('admin.quotes.edit', $quote) }}" 
                       class="w-full flex items-center p-3 hover:bg-amber-50 rounded-xl transition-all group">
                        <div class="p-2 bg-amber-100 rounded-lg group-hover:bg-amber-200 transition-all">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Edit Quote</span>
                    </a>
                    
                    <form action="{{ route('admin.quotes.destroy', $quote) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this quote? This action cannot be undone.');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full flex items-center p-3 hover:bg-red-50 rounded-xl transition-all group">
                            <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-all">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-red-600">Delete Quote</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quote Summary Card -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border border-purple-200">
                <h3 class="text-sm font-semibold text-purple-800 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Quote Summary
                </h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-purple-200">
                        <span class="text-purple-700">Subtotal:</span>
                        <span class="font-semibold text-purple-900">Ksh {{ number_format($quote->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-purple-200">
                        <span class="text-purple-700">Tax (16%):</span>
                        <span class="font-semibold text-purple-900">Ksh {{ number_format($quote->tax_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-lg font-bold">
                        <span class="text-purple-800">Total:</span>
                        <span class="text-purple-600">Ksh {{ number_format($quote->total_amount, 2) }}</span>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t-2 border-purple-200">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-purple-700">Items:</span>
                            <span class="font-semibold text-purple-900">{{ $quote->quoteLineItems?->count() ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm mt-2">
                            <span class="text-purple-700">Valid For:</span>
                            <span class="font-semibold text-purple-900">{{ $quote->valid_until ? now()->diffInDays($quote->valid_until) : 'N/A' }} days</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Documents Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Related Documents
                    </h2>
                </div>
                <div class="p-6">
                    @if($quote->invoice)
                    <a href="{{ route('admin.invoices.show', $quote->invoice) }}" class="flex items-center p-3 bg-green-50 rounded-xl hover:bg-green-100 transition-all">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $quote->invoice->invoice_number }}</p>
                            <p class="text-xs text-gray-500">Invoice generated from this quote</p>
                        </div>
                    </a>
                    @else
                    <p class="text-sm text-gray-500 text-center py-4">No related documents found</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Convert to Invoice Modal -->
<div id="convertModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Convert to Invoice</h3>
            <button onclick="closeConvertModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <p class="text-sm text-gray-600 mb-4">
            Are you sure you want to convert this quote to an invoice? This will create a new invoice based on this quote.
        </p>
        
        <form action="{{ route('admin.quotes.convert-to-invoice', $quote) }}" method="POST">
            @csrf
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeConvertModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Convert to Invoice</button>
            </div>
        </form>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900" id="statusModalTitle">Update Status</h3>
            <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <p class="text-sm text-gray-600 mb-4" id="statusModalMessage"></p>
        
        <form id="statusForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeStatusModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 text-white rounded-lg" id="statusModalConfirm">Confirm</button>
            </div>
        </form>
    </div>
</div>

<!-- Email Modal -->
<div id="emailModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Send Quote to Customer</h3>
            <button onclick="closeEmailModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form action="{{ route('admin.quotes.send-email', $quote) }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">To</label>
                    <input type="email" value="{{ $quote->customer->email }}" readonly class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <input type="text" name="subject" value="Quote {{ $quote->quote_number }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message (Optional)</label>
                    <textarea name="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Add a personal message..."></textarea>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeEmailModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Send Email</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    // Convert to Invoice Modal
    function convertToInvoice() {
        document.getElementById('convertModal').classList.remove('hidden');
        document.getElementById('convertModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeConvertModal() {
        document.getElementById('convertModal').classList.add('hidden');
        document.getElementById('convertModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Status Update Modal
    function updateStatus(status) {
        const modal = document.getElementById('statusModal');
        const title = document.getElementById('statusModalTitle');
        const message = document.getElementById('statusModalMessage');
        const form = document.getElementById('statusForm');
        const confirmBtn = document.getElementById('statusModalConfirm');
        
        if (status === 'approved') {
            title.textContent = 'Approve Quote';
            message.textContent = 'Are you sure you want to approve this quote? This will mark it as approved and cannot be undone.';
            confirmBtn.className = 'px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700';
            confirmBtn.textContent = 'Approve Quote';
            form.action = '{{ route("admin.quotes.approve", $quote) }}';
        } else {
            title.textContent = 'Reject Quote';
            message.textContent = 'Are you sure you want to reject this quote? This will mark it as rejected and cannot be undone.';
            confirmBtn.className = 'px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700';
            confirmBtn.textContent = 'Reject Quote';
            form.action = '{{ route("admin.quotes.reject", $quote) }}';
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
        document.getElementById('statusModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Email Modal
    function sendToCustomer() {
        document.getElementById('emailModal').classList.remove('hidden');
        document.getElementById('emailModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeEmailModal() {
        document.getElementById('emailModal').classList.add('hidden');
        document.getElementById('emailModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Download PDF
    function downloadPDF() {
        window.location.href = '{{ route("admin.quotes.download-pdf", $quote) }}';
    }

    // Close modals when clicking outside
    document.getElementById('convertModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeConvertModal();
        }
    });

    document.getElementById('statusModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStatusModal();
        }
    });

    document.getElementById('emailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEmailModal();
        }
    });

    // Handle escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeConvertModal();
            closeStatusModal();
            closeEmailModal();
        }
    });

    // Print functionality
    window.print = function() {
        window.print();
    };
</script>
@endsection

@section('extra-css')
<style>
    /* Modal animations */
    #convertModal, #statusModal, #emailModal {
        transition: opacity 0.3s ease;
    }
    
    #convertModal .bg-white, #statusModal .bg-white, #emailModal .bg-white {
        animation: modalSlideIn 0.3s ease;
    }
    
    @keyframes modalSlideIn {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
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