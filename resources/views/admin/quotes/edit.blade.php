@extends('layouts.dashboard')

@section('title', 'Edit Quote - AGS')

@section('page-header', 'Edit Quote')
@section('page-description', 'Update quote details and line items for '.$quote->quote_number)

@section('content')
<div class="space-y-8">
    <!-- Edit Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Edit Quote</h2>
                        <p class="text-amber-100 text-sm mt-1">Update details for {{ $quote->quote_number }}</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Quote ID: {{ $quote->id }}
                    </span>
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Created: {{ $quote->created_at->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-8">
            <form action="{{ route('admin.quotes.update', $quote) }}" method="POST" class="space-y-8" x-data="quoteEditForm({{ json_encode([
                'items' => ($quote->items ?? collect([]))->map(function($item) {
                    return [
                        'description' => $item->description,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total' => $item->total
                    ];
                })->toArray()
            ]) }})">
                @csrf
                @method('PUT')

                <!-- Customer Information Section -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Customer Information
                    </h3>
                    
                    <div class="relative" x-data="{ open: false, search: '{{ $quote->customer->first_name }} {{ $quote->customer->last_name }}' }">
                        <div class="relative">
                            <input type="text" 
                                   x-model="search"
                                   @focus="open = true"
                                   @click.away="open = false"
                                   @keydown.escape="open = false"
                                   placeholder="Search customer by name, email, or phone..."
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
                                @foreach($customers as $customer)
                                    <div @click="document.getElementById('customer_id_{{ $customer->id }}').click(); open = false; search = '{{ $customer->first_name }} {{ $customer->last_name }}'" 
                                         class="px-4 py-3 hover:bg-amber-50 cursor-pointer transition-colors {{ $quote->customer_id == $customer->id ? 'bg-amber-50' : '' }}">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $customer->first_name }} {{ $customer->last_name }}</p>
                                                <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                                            </div>
                                            <p class="text-xs text-gray-400">{{ $customer->phone }}</p>
                                        </div>
                                        @if($quote->customer_id == $customer->id)
                                            <span class="inline-flex items-center mt-1 text-xs text-amber-600">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Current Customer
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hidden Select -->
                    <select name="customer_id" id="customer_select" class="hidden">
                        @foreach($customers as $customer)
                            <option id="customer_id_{{ $customer->id }}" value="{{ $customer->id }}" {{ old('customer_id', $quote->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }}
                            </option>
                        @endforeach
                    </select>
                    
                    @error('customer_id')
                        <p class="text-red-600 text-sm mt-2 flex items-center">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quote Information Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Quote Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Quote Number <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   name="quote_number" 
                                   value="{{ old('quote_number', $quote->quote_number) }}" 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('quote_number') border-red-500 @enderror">
                            <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                        </div>
                        @error('quote_number')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="status" required class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white @error('status') border-red-500 @enderror">
                                <option value="draft" {{ old('status', $quote->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="pending" {{ old('status', $quote->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $quote->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $quote->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        @error('status')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Issue Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Issue Date <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" 
                                   name="issue_date" 
                                   value="{{ old('issue_date', $quote->issue_date?->format('Y-m-d')) }}" 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('issue_date') border-red-500 @enderror">
                            <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @error('issue_date')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Valid Until -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Valid Until <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" 
                                   name="valid_until" 
                                   value="{{ old('valid_until', $quote->valid_until?->format('Y-m-d')) }}" 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('valid_until') border-red-500 @enderror">
                            <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @error('valid_until')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Line Items Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        Line Items
                    </h3>
                    
                    <div class="space-y-4">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="grid grid-cols-12 gap-4 items-center bg-gray-50 p-4 rounded-xl hover:bg-amber-50/50 transition-all">
                                <div class="col-span-5">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                                    <input type="text" 
                                           x-model="item.description"
                                           :name="'items['+index+'][description]'"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                           required>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Quantity</label>
                                    <input type="number" 
                                           x-model="item.quantity"
                                           @input="calculateItemTotal(index)"
                                           :name="'items['+index+'][quantity]'"
                                           min="1"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                           required>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Unit Price</label>
                                    <input type="number" 
                                           x-model="item.unit_price"
                                           @input="calculateItemTotal(index)"
                                           :name="'items['+index+'][unit_price]'"
                                           min="0"
                                           step="0.01"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                           required>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Total</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-sm text-gray-500">Ksh</span>
                                        <input type="number" 
                                               x-model="item.total"
                                               :name="'items['+index+'][total]'"
                                               readonly
                                               class="w-full pl-12 pr-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700">
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <button type="button" 
                                            @click="removeItem(index)"
                                            class="mt-6 p-2 text-red-600 hover:bg-red-100 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                        
                        <button type="button" 
                                @click="addItem"
                                class="w-full py-3 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 hover:border-amber-500 hover:text-amber-500 transition-all flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Line Item
                        </button>
                    </div>

                    <!-- Summary Section -->
                    <div class="mt-6 p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl">
                        <div class="flex justify-end">
                            <div class="w-72 space-y-3">
                                <div class="flex justify-between py-2">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-semibold text-gray-900" x-text="'Ksh ' + subtotal.toFixed(2)"></span>
                                </div>
                                <div class="flex justify-between py-2 border-t border-gray-200">
                                    <span class="text-gray-600">Tax (16%):</span>
                                    <span class="font-semibold text-gray-900" x-text="'Ksh ' + taxAmount.toFixed(2)"></span>
                                </div>
                                <div class="flex justify-between py-2 border-t-2 border-gray-300 text-lg font-bold">
                                    <span class="text-gray-900">Total:</span>
                                    <span class="text-amber-600" x-text="'Ksh ' + totalAmount.toFixed(2)"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Inputs for Calculated Fields -->
                    <input type="hidden" name="subtotal" x-model="subtotal">
                    <input type="hidden" name="tax_amount" x-model="taxAmount">
                    <input type="hidden" name="total_amount" x-model="totalAmount">
                </div>

                <!-- Quote History Section -->
                <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Quote History
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium text-gray-900">{{ $quote->created_at->format('F d, Y H:i A') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium text-gray-900">{{ $quote->updated_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @if($quote->approved_at)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Approved:</span>
                            <span class="font-medium text-green-600">{{ $quote->approved_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
                        @if($quote->rejected_at)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Rejected:</span>
                            <span class="font-medium text-red-600">{{ $quote->rejected_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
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
                              rows="4" 
                              placeholder="Enter any additional notes, terms, or conditions for this quote..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('notes') border-red-500 @enderror">{{ old('notes', $quote->notes) }}</textarea>
                    @error('notes')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.quotes.index') }}" 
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
                        Update Quote
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-amber-500 to-amber-600">
            <h2 class="text-lg font-bold text-white flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Quick Actions
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="#" class="flex items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-all group">
                    <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-all mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Convert to Invoice</p>
                        <p class="text-xs text-gray-500">Create invoice from quote</p>
                    </div>
                </a>
                
                <a href="#" class="flex items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-all group">
                    <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-all mr-3">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Send to Customer</p>
                        <p class="text-xs text-gray-500">Email quote to customer</p>
                    </div>
                </a>
                
                <a href="#" class="flex items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition-all group">
                    <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-all mr-3">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Print Quote</p>
                        <p class="text-xs text-gray-500">Download or print PDF</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Danger Zone (Admin/Manager only) -->
    @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'manager')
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
                    <p class="text-sm text-red-700 mb-3">Permanently delete this quote. This action cannot be undone.</p>
                    <form action="{{ route('admin.quotes.destroy', $quote) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this quote? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all text-sm font-medium">
                            Delete Quote
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-xs text-red-600">
                Quote ID: {{ $quote->id }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Alpine.js Component -->
<script>
    function quoteEditForm(initialData) {
        return {
            items: initialData.items || [{
                description: '',
                quantity: 1,
                unit_price: 0,
                total: 0
            }],
            
            addItem() {
                this.items.push({
                    description: '',
                    quantity: 1,
                    unit_price: 0,
                    total: 0
                });
            },
            
            removeItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                } else {
                    alert('You must have at least one line item');
                }
            },
            
            calculateItemTotal(index) {
                const item = this.items[index];
                item.total = (parseFloat(item.quantity) || 0) * (parseFloat(item.unit_price) || 0);
            },
            
            get subtotal() {
                return this.items.reduce((sum, item) => sum + (parseFloat(item.total) || 0), 0);
            },
            
            get taxAmount() {
                return this.subtotal * 0.16; // 16% VAT
            },
            
            get totalAmount() {
                return this.subtotal + this.taxAmount;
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
    
    /* Line item row animation */
    .grid-cols-12 {
        transition: all 0.3s ease;
    }
    
    .grid-cols-12:hover {
        background-color: #fef3c7;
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

    // Auto-format currency inputs
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });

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

    // Quote approval/rejection actions
    const statusSelect = document.querySelector('select[name="status"]');
    if (statusSelect) {
        statusSelect.addEventListener('change', function(e) {
            if (this.value === 'approved') {
                if (!confirm('Are you sure you want to approve this quote? This will mark it as approved.')) {
                    this.value = '{{ $quote->status }}';
                }
            } else if (this.value === 'rejected') {
                if (!confirm('Are you sure you want to reject this quote? This will mark it as rejected.')) {
                    this.value = '{{ $quote->status }}';
                }
            }
        });
    }
</script>
@endsection