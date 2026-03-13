@extends('layouts.dashboard')
@section('title', 'Part Details - AGS')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $part->part_name }}</h1>
            <p class="text-gray-600">{{ $part->part_code }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.parts.edit', $part) }}" class="px-6 py-3 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700">
                Edit
            </a>
            <a href="{{ route('admin.parts.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-400">
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Part Information</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Category</p>
                        <p class="text-lg font-medium text-gray-900">{{ $part->category->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Supplier</p>
                        <p class="text-lg font-medium text-gray-900">{{ $part->supplier->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Unit Cost</p>
                        <p class="text-lg font-medium text-gray-900">Ksh {{ number_format($part->unit_cost, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Selling Price</p>
                        <p class="text-lg font-medium text-gray-900">Ksh {{ number_format($part->selling_price, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Stock Quantity</p>
                        <p class="text-lg font-medium {{ $part->stock_quantity <= $part->minimum_stock ? 'text-red-600' : 'text-green-600' }}">
                            {{ $part->stock_quantity }} {{ $part->unit_of_measurement }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Minimum Stock</p>
                        <p class="text-lg font-medium text-gray-900">{{ $part->minimum_stock }} {{ $part->unit_of_measurement }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <form action="{{ route('admin.parts.destroy', $part) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-center bg-red-600 text-white rounded-lg font-medium hover:bg-red-700">
                        Delete Part
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
