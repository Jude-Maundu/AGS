@extends('layouts.dashboard')

@section('title', 'Parts & Inventory - AGS')

@section('page-header', 'Parts & Inventory')
@section('page-description', 'Manage inventory and spare parts')

@section('content')
<div class="space-y-8">
    <!-- Success Message -->
    @if (session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Parts Table Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 5.5l8 4m0 0v10M8 15.5v10"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Parts Inventory</h2>
                        <p class="text-blue-100 text-sm mt-1">{{ $parts->total() }} total parts</p>
                    </div>
                </div>
                <a href="{{ route('admin.parts.create') }}" class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm hover:bg-white/30 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Part
                </a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="px-8 py-6 bg-blue-50 border-b border-blue-200">
            <div class="relative">
                <input type="text" 
                       placeholder="Search by part name, code, or category..."
                       class="w-full pl-10 pr-4 py-3 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all">
                <svg class="absolute left-3 top-3.5 w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Part Code</th>
                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Part Name</th>
                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Category</th>
                        <th class="px-8 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Stock</th>
                        <th class="px-8 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Price</th>
                        <th class="px-8 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($parts as $part)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-8 py-4">
                                <span class="inline-flex items-center px-3 py-1.5 bg-blue-100 text-blue-800 rounded-lg font-medium text-sm">
                                    {{ $part->part_code }}
                                </span>
                            </td>
                            <td class="px-8 py-4">
                                <p class="font-medium text-gray-900">{{ $part->part_name }}</p>
                                <p class="text-sm text-gray-500">ID: {{ $part->id }}</p>
                            </td>
                            <td class="px-8 py-4">
                                <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-800 rounded-lg text-sm font-medium">
                                    {{ $part->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <div class="flex items-center justify-center">
                                    <span class="px-4 py-2 {{ $part->stock_quantity <= $part->minimum_stock ? 'bg-red-100 text-red-800' : ($part->stock_quantity < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }} rounded-lg text-sm font-semibold">
                                        {{ $part->stock_quantity }} units
                                    </span>
                                </div>
                                @if($part->stock_quantity <= $part->minimum_stock)
                                    <p class="text-xs text-red-600 mt-1">Below minimum</p>
                                @endif
                            </td>
                            <td class="px-8 py-4 text-right">
                                <p class="font-bold text-gray-900">Ksh {{ number_format($part->selling_price, 2) }}</p>
                                <p class="text-xs text-gray-500">Cost: Ksh {{ number_format($part->cost_price ?? 0, 2) }}</p>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.parts.show', $part) }}" 
                                       title="View"
                                       class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.parts.edit', $part) }}" 
                                       title="Edit"
                                       class="p-2 text-yellow-600 hover:bg-yellow-100 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.parts.destroy', $part) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this part?');">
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 5.5l8 4m0 0v10M8 15.5v10"/>
                                    </svg>
                                    <p class="text-gray-500 font-medium">No parts found</p>
                                    <p class="text-gray-400 text-sm">Add your first part to get started</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($parts->hasPages())
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-200">
                {{ $parts->links() }}
            </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Parts</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $parts->total() }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 5.5l8 4m0 0v10M8 15.5v10"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Stock Value</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">Ksh {{ number_format($parts->sum(fn($p) => $p->stock_quantity * $p->cost_price), 0) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-red-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Low Stock Items</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $parts->where('stock_quantity', '<=', 'minimum_stock')->count() }}</p>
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
