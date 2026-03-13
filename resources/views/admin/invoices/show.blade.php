@extends('layouts.dashboard')
@section('title', 'Invoice Details - AGS')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $invoice->invoice_number }}</h1>
            <p class="text-gray-600">{{ $invoice->issue_date->format('M d, Y') }}</p>
        </div>
        <div class="flex gap-3">
            @if($invoice->balance_due > 0)
            <a href="{{ route('payment.show', $invoice) }}" class="px-6 py-3 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 flex items-center gap-2">
                <i class="bi bi-credit-card"></i> Collect Payment
            </a>
            @endif
            <a href="{{ route('admin.invoices.edit', $invoice) }}" class="px-6 py-3 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700">
                Edit
            </a>
            <a href="{{ route('admin.invoices.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-400">
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Invoice Information</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Customer</p>
                        <p class="text-lg font-medium text-gray-900">{{ $invoice->customer->first_name }} {{ $invoice->customer->last_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="text-lg font-medium">
                            <span class="px-3 py-1 {{ $invoice->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full">{{ ucfirst($invoice->status) }}</span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Subtotal</p>
                        <p class="text-lg font-medium text-gray-900">Ksh {{ number_format($invoice->subtotal, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tax</p>
                        <p class="text-lg font-medium text-gray-900">Ksh {{ number_format($invoice->tax_amount, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Amount</p>
                        <p class="text-lg font-bold text-gray-900">Ksh {{ number_format($invoice->total_amount, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Balance Due</p>
                        <p class="text-lg font-bold {{ $invoice->balance_due > 0 ? 'text-red-600' : 'text-green-600' }}">Ksh {{ number_format($invoice->balance_due, 0) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-center bg-red-600 text-white rounded-lg font-medium hover:bg-red-700">
                        Delete Invoice
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
