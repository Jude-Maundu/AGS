@extends('layouts.dashboard')

@section('title', 'Invoices - AGS')

@section('page-header', 'Invoices')
@section('page-description', 'Manage customer invoices and payments')

@section('content')
<div class="space-y-8">
    <!-- Success Message -->
    @if (session('success'))
        <div class="p-4 bg-purple-50 border border-purple-200 rounded-xl text-purple-800 flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Invoices Table Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">All Invoices</h2>
                        <p class="text-purple-100 text-sm mt-1">{{ $invoices->total() }} total invoices</p>
                    </div>
                </div>
                <a href="{{ route('admin.invoices.create') }}" class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm hover:bg-white/30 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Invoice
                </a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="px-8 py-6 bg-purple-50 border-b border-purple-200">
            <div class="relative">
                <input type="text" 
                       placeholder="Search by invoice number, customer name, or status..."
                       class="w-full pl-10 pr-4 py-3 border border-purple-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white transition-all">
                <svg class="absolute left-3 top-3.5 w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Invoice Number</th>
                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Customer</th>
                        <th class="px-8 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Amount</th>
                        <th class="px-8 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Balance Due</th>
                        <th class="px-8 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-8 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-8 py-4">
                                <span class="inline-flex items-center px-3 py-1.5 bg-purple-100 text-purple-800 rounded-lg font-medium text-sm">
                                    {{ $invoice->invoice_number }}
                                </span>
                            </td>
                            <td class="px-8 py-4">
                                <p class="font-medium text-gray-900">{{ $invoice->customer?->first_name }} {{ $invoice->customer?->last_name }}</p>
                                <p class="text-sm text-gray-500">ID: #{{ $invoice->customer_id }}</p>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <p class="font-bold text-gray-900">Ksh {{ number_format($invoice->total_amount, 2) }}</p>
                                <p class="text-xs text-gray-500">Paid: Ksh {{ number_format($invoice->paid_amount ?? 0, 2) }}</p>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <div class="flex items-center justify-center">
                                    @if($invoice->balance_due <= 0)
                                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-lg text-sm font-semibold">
                                            Paid
                                        </span>
                                    @else
                                        <span class="px-4 py-2 bg-red-100 text-red-800 rounded-lg text-sm font-semibold">
                                            Ksh {{ number_format($invoice->balance_due, 0) }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <span class="inline-flex items-center px-3 py-1.5 {{ 
                                    $invoice->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                    ($invoice->status == 'overdue' ? 'bg-red-100 text-red-800' : 
                                    ($invoice->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) 
                                }} rounded-lg text-xs font-semibold uppercase tracking-wider">
                                    {{ $invoice->status }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.invoices.show', $invoice) }}" 
                                       title="View"
                                       class="p-2 text-purple-600 hover:bg-purple-100 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if($invoice->balance_due > 0)
                                        <a href="{{ route('admin.payments.create') }}?invoice_id={{ $invoice->id }}" 
                                           title="Collect Payment"
                                           class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.invoices.edit', $invoice) }}" 
                                       title="Edit"
                                       class="p-2 text-yellow-600 hover:bg-yellow-100 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this invoice?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                title="Delete"
                                                class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-gray-500 font-medium">No invoices found</p>
                                    <p class="text-gray-400 text-sm">Create your first invoice to get started</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($invoices->hasPages())
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-200">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Invoices</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $invoices->total() }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">Ksh {{ number_format($invoices->sum('total_amount'), 0) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-yellow-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Pending Payment</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">Ksh {{ number_format($invoices->where('status', '!=', 'paid')->sum('balance_due'), 0) }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-xl">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-red-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Overdue Invoices</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $invoices->where('status', 'overdue')->count() }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-xl">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2M6.343 3.665c.886-.887 2.318-.887 3.203 0l9.759 9.759c.886.886.886 2.318 0 3.203l-9.759 9.759c-.886.887-2.317.887-3.203 0L3.14 16.168c-.887-.886-.887-2.317 0-3.203L6.343 3.665z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
