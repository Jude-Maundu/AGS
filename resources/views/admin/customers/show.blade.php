@extends('layouts.dashboard')
@section('title', 'Customer Details - AGS')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $customer->first_name }} {{ $customer->last_name }}</h1>
            <p class="text-gray-600">Customer Details</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="px-6 py-3 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700">
                Edit
            </a>
            <a href="{{ route('admin.customers.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-400">
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Personal Information</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="text-lg font-medium text-gray-900">{{ $customer->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Phone</p>
                            <p class="text-lg font-medium text-gray-900">{{ $customer->phone }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">Address</p>
                            <p class="text-lg font-medium text-gray-900">{{ $customer->address ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">City</p>
                            <p class="text-lg font-medium text-gray-900">{{ $customer->city ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Postal Code</p>
                            <p class="text-lg font-medium text-gray-900">{{ $customer->postal_code ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Type</p>
                            <p class="text-lg font-medium">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">
                                    {{ ucfirst($customer->customer_type) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this customer?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-center bg-red-600 text-white rounded-lg font-medium hover:bg-red-700">
                        Delete Customer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
