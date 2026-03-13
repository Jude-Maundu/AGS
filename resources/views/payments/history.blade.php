@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-700 font-medium mb-4 inline-block">
                ← Back to Invoice
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Payment History</h1>
            <p class="text-gray-600 mt-2">Invoice #{{ $invoice->invoice_number }}</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600 mb-1">Total Amount</p>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($invoice->total_amount, 2) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600 mb-1">Total Paid</p>
                <p class="text-2xl font-bold text-green-600">Ksh {{ number_format($invoice->total_amount - $invoice->balance_due, 2) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-600 mb-1">Balance Due</p>
                <p class="text-2xl font-bold @if($invoice->balance_due <= 0) text-green-600 @else text-red-600 @endif">
                    Ksh {{ number_format($invoice->balance_due, 2) }}
                </p>
            </div>
        </div>

        <!-- Payment Table -->
        @if($payments->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Payment Records</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Amount</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Method</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Reference</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $payment->paid_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-green-600">
                                Ksh {{ number_format(abs($payment->amount), 2) }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium @if($payment->payment_method === 'mpesa') bg-green-100 text-green-800 @elseif($payment->payment_method === 'bank') bg-blue-100 text-blue-800 @elseif($payment->payment_method === 'cash') bg-yellow-100 text-yellow-800 @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $payment->reference ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('payment.receipt', $payment) }}" class="text-blue-600 hover:text-blue-700 hover:underline">
                                    Receipt
                                </a>
                                @if(auth()->user()->role->name === 'admin' && $payment->payment_method === 'mpesa')
                                <button type="button" 
                                        onclick="initiateRefund({{ $payment->id }})"
                                        class="ml-3 text-red-600 hover:text-red-700 hover:underline">
                                    Refund
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-600 text-lg">No payments recorded yet</p>
            <a href="{{ route('payment.show', $invoice) }}" class="text-blue-600 hover:text-blue-700 font-medium mt-4 inline-block">
                Make a Payment →
            </a>
        </div>
        @endif

        <!-- Invoice Details -->
        <div class="mt-12 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Invoice Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-4">Invoice Information</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Invoice Number:</dt>
                            <dd class="font-medium text-gray-900">{{ $invoice->invoice_number }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Issue Date:</dt>
                            <dd class="font-medium text-gray-900">{{ $invoice->issue_date->format('M d, Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Due Date:</dt>
                            <dd class="font-medium text-gray-900">{{ $invoice->due_date->format('M d, Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Status:</dt>
                            <dd>
                                <span class="px-2 py-1 rounded-full text-xs font-medium @if($invoice->status === 'paid') bg-green-100 text-green-800 @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-800 @elseif($invoice->status === 'overdue') bg-red-100 text-red-800 @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-4">Customer Information</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Customer:</dt>
                            <dd class="font-medium text-gray-900">{{ $invoice->customer->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Phone:</dt>
                            <dd class="font-medium text-gray-900">{{ $invoice->customer->phone }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Email:</dt>
                            <dd class="font-medium text-gray-900">{{ $invoice->customer->email }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Vehicle:</dt>
                            <dd class="font-medium text-gray-900">
                                @if($invoice->jobCard && $invoice->jobCard->vehicle)
                                    {{ $invoice->jobCard->vehicle->make }} {{ $invoice->jobCard->vehicle->model }}
                                    ({{ $invoice->jobCard->vehicle->registration_number }})
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function initiateRefund(paymentId) {
    if (!confirm('Are you sure you want to initiate a refund for this M-Pesa payment?')) {
        return;
    }

    fetch(`/payments/${paymentId}/refund`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Refund initiated successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => alert('An error occurred: ' + error.message));
}
</script>
@endsection
