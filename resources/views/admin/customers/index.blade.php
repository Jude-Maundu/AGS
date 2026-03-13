@extends('layouts.dashboard')

@section('title', 'Customer Management - AGS')

@section('page-header', 'Customer Management')
@section('page-description', 'Manage all customer profiles and contacts')

@section('content')
<div class="space-y-8">
    <!-- Header with Stats and Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-orange-100 rounded-xl">
                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3.5A1.5 1.5 0 012 19.5V5.5A1.5 1.5 0 013.5 4h16.5a1.5 1.5 0 011.5 1.5V19a3 3 0 01-3 3H15"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Customers</h1>
                <p class="text-gray-600 mt-1">Total {{ $customers->total() }} customers in system</p>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3">
            <button class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition-all inline-flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-3-3m3 3l3-3"/>
                </svg>
                Export
            </button>
            <a href="{{ route('admin.customers.create') }}" 
               class="px-6 py-2.5 bg-gradient-to-r from-orange-600 to-orange-700 text-white rounded-xl font-medium hover:from-orange-700 hover:to-orange-800 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM9 19c-4.35 0-8 1.343-8 3v2h16v-2c0-1.657-3.65-3-8-3z"/>
                </svg>
                Add Customer
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="animate-slide-in" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-xl p-4 shadow-md">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-green-600 hover:text-green-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Filters and Search -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative">
                <svg class="absolute left-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" 
                       placeholder="Search by name, email, phone, or city..." 
                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                       id="searchInput">
            </div>
            <div class="flex gap-3">
                <select class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-white" id="typeFilter">
                    <option value="">All Types</option>
                    <option value="individual">Individual</option>
                    <option value="corporate">Corporate</option>
                </select>
                <select class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-white" id="cityFilter">
                    <option value="">All Cities</option>
                    @foreach($cities ?? [] as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
                <button onclick="resetFilters()" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-orange-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Customers</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $customers->total() }}</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-xl">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3.5A1.5 1.5 0 012 19.5V5.5A1.5 1.5 0 013.5 4h16.5a1.5 1.5 0 011.5 1.5V19a3 3 0 01-3 3H15"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">↑ {{ $newCustomersThisMonth ?? 12 }} new this month</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Individuals</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $individualCount ?? $customers->where('customer_type', 'individual')->count() }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-blue-600 mt-2">{{ $activeIndividuals ?? 85 }}% active</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Corporate</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $corporateCount ?? $customers->where('customer_type', 'corporate')->count() }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5.581m0 0H9m5.581 0a2 2 0 100-4 2 2 0 000 4zM9 7h1.5a1 1 0 001-1V4a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1zm0 6h.01M9 17h.01"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-purple-600 mt-2">{{ $corporateWithFleet ?? 42 }} with fleet accounts</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">With Vehicles</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $customersWithVehicles ?? $customers->filter(fn($c) => $c->vehicles->count() > 0)->count() }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-green-600 mt-2">Total {{ $totalVehicles ?? $customers->sum(fn($c) => $c->vehicles->count()) }} vehicles</p>
        </div>
    </div>

    <!-- Customers Table Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Table Header with View Options -->
        <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3.5A1.5 1.5 0 012 19.5V5.5A1.5 1.5 0 013.5 4h16.5a1.5 1.5 0 011.5 1.5V19a3 3 0 01-3 3H15"/>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Customer List</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-gray-500 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </button>
                    <button class="p-2 text-gray-500 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M3 18h18M3 6h18"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-100 to-gray-50 border-y border-gray-200">
                        <th class="px-6 py-4 text-left">
                            <div class="flex items-center space-x-2">
                                <input type="checkbox" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500" id="selectAll">
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Location</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vehicles</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Last Activity</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gradient-to-r hover:from-orange-50/50 hover:to-amber-50/50 transition-all group">
                            <td class="px-6 py-4">
                                <input type="checkbox" class="row-checkbox rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <span class="text-white font-bold text-sm">{{ substr($customer->user->name ?? 'C', 0, 1) }}{{ strlen($customer->user->name ?? 'C') > 1 ? substr(explode(' ', $customer->user->name)[1] ?? '', 0, 1) : '' }}</span>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-bold text-gray-900">{{ $customer->user->name ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500">ID: CUST-{{ str_pad($customer->id, 5, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <p class="text-sm text-gray-900 flex items-center">
                                        <svg class="w-3 h-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <a href="mailto:{{ $customer->user->email ?? 'N/A' }}" class="hover:text-orange-600">{{ $customer->user->email ?? 'N/A' }}</a>
                                    </p>
                                    <p class="text-sm text-gray-900 flex items-center">
                                        <svg class="w-3 h-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <a href="tel:{{ $customer->user->phone ?? 'N/A' }}" class="hover:text-orange-600">{{ $customer->user->phone ?? 'N/A' }}</a>
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                    @if($customer->customer_type == 'individual')
                                        bg-blue-100 text-blue-700
                                    @else
                                        bg-purple-100 text-purple-700
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                        @if($customer->customer_type == 'individual') bg-blue-500 @else bg-purple-500 @endif">
                                    </span>
                                    {{ ucfirst($customer->customer_type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-900">{{ $customer->city ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $customer->state ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <span class="text-sm font-semibold text-gray-900">{{ $customer->vehicles->count() }}</span>
                                    @if($customer->vehicles->count() > 0)
                                        <span class="ml-1 text-xs text-gray-500">vehicles</span>
                                    @endif
                                </div>
                                @if($customer->vehicles->count() > 0)
                                    <p class="text-xs text-gray-500">{{ $customer->vehicles->first()->registration_number ?? '' }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($customer->last_activity)
                                    <p class="text-sm text-gray-900">{{ $customer->last_activity->format('M d, Y') }}</p>
                                    <p class="text-xs text-gray-500">{{ $customer->last_activity->diffForHumans() }}</p>
                                @else
                                    <p class="text-sm text-gray-500">No activity</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.customers.show', $customer) }}" 
                                       class="p-2 text-orange-600 hover:bg-orange-100 rounded-lg transition-all" 
                                       title="View Details">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" 
                                       class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition-all"
                                       title="Edit Customer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button onclick="sendEmail({{ $customer->id }})"
                                            class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-all"
                                            title="Send Email">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-all"
                                                title="Delete Customer">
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
                            <td colspan="8" class="px-6 py-12">
                                <div class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3.5A1.5 1.5 0 012 19.5V5.5A1.5 1.5 0 013.5 4h16.5a1.5 1.5 0 011.5 1.5V19a3 3 0 01-3 3H15"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">No customers found</h3>
                                    <p class="mt-1 text-sm text-gray-500">Get started by adding a new customer.</p>
                                    <div class="mt-6">
                                        <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700">
                                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM9 19c-4.35 0-8 1.343-8 3v2h16v-2c0-1.657-3.65-3-8-3z"/>
                                            </svg>
                                            Add New Customer
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer with Pagination and Info -->
        @if($customers->hasPages() || $customers->total() > 0)
        <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-t border-gray-200">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-medium">{{ $customers->firstItem() ?? 0 }}</span>
                    to <span class="font-medium">{{ $customers->lastItem() ?? 0 }}</span>
                    of <span class="font-medium">{{ $customers->total() }}</span> customers
                </p>
                <div class="flex items-center space-x-2">
                    <select class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-orange-500" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                    {{ $customers->withQueryString()->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Bulk Actions Bar -->
    <div id="bulkActionsBar" class="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-white rounded-2xl shadow-2xl border border-gray-200 p-4 hidden items-center gap-4 z-50">
        <span class="text-sm font-medium text-gray-700" id="selectedCount">0</span>
        <span class="text-sm text-gray-600">customers selected</span>
        <div class="w-px h-6 bg-gray-200"></div>
        <button class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-sm font-medium">Bulk Email</button>
        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Update Type</button>
        <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">Bulk Delete</button>
        <button onclick="hideBulkActions()" class="p-2 text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Quick Tips Card -->
    <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-2xl border border-orange-200 p-6">
        <div class="flex items-start space-x-4">
            <div class="p-2 bg-orange-200 rounded-lg">
                <svg class="w-5 h-5 text-orange-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-orange-800 mb-2">Customer Management Tips:</h4>
                <ul class="text-sm text-orange-700 space-y-1">
                    <li>• Click on customer names to view complete profiles with vehicle history</li>
                    <li>• Use filters to find customers by type or location</li>
                    <li>• Email and phone numbers are clickable for quick communication</li>
                    <li>• Vehicle count shows how many vehicles each customer owns</li>
                    <li>• Last activity helps track customer engagement</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Email Modal -->
<div id="emailModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Send Email to Customer</h3>
            <button onclick="closeEmailModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form id="emailForm" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <input type="text" name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                    <textarea name="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent" required></textarea>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeEmailModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">Send Email</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const tableRows = document.querySelectorAll('tbody tr:not(.no-results)');
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
        
        checkNoResults();
    });

    // Filter functionality
    document.getElementById('typeFilter')?.addEventListener('change', filterTable);
    document.getElementById('cityFilter')?.addEventListener('change', filterTable);

    function filterTable() {
        const typeFilter = document.getElementById('typeFilter').value.toLowerCase();
        const cityFilter = document.getElementById('cityFilter').value.toLowerCase();
        const tableRows = document.querySelectorAll('tbody tr:not(.no-results)');
        
        tableRows.forEach(row => {
            const typeCell = row.querySelector('td:nth-child(4) span').textContent.toLowerCase().trim();
            const cityCell = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
            
            let showRow = true;
            
            if (typeFilter && !typeCell.includes(typeFilter)) {
                showRow = false;
            }
            
            if (cityFilter && !cityCell.includes(cityFilter)) {
                showRow = false;
            }
            
            row.style.display = showRow ? '' : 'none';
        });
        
        checkNoResults();
    }

    function checkNoResults() {
        const tableRows = document.querySelectorAll('tbody tr:not(.no-results)');
        const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
        
        let noResultsRow = document.querySelector('.no-results');
        
        if (visibleRows.length === 0) {
            if (!noResultsRow) {
                const tbody = document.querySelector('tbody');
                const tr = document.createElement('tr');
                tr.className = 'no-results';
                tr.innerHTML = '<td colspan="8" class="px-6 py-12 text-center text-gray-500">No customers match your filters</td>';
                tbody.appendChild(tr);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('typeFilter').value = '';
        document.getElementById('cityFilter').value = '';
        
        document.querySelectorAll('tbody tr').forEach(row => {
            row.style.display = '';
        });
        
        const noResultsRow = document.querySelector('.no-results');
        if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    // Select all functionality
    document.getElementById('selectAll')?.addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = e.target.checked;
        });
        updateBulkActionsBar();
    });

    document.querySelectorAll('.row-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActionsBar);
    });

    function updateBulkActionsBar() {
        const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
        const bulkBar = document.getElementById('bulkActionsBar');
        
        if (checkedCount > 0) {
            document.getElementById('selectedCount').textContent = checkedCount;
            bulkBar.classList.remove('hidden');
            bulkBar.classList.add('flex');
        } else {
            bulkBar.classList.add('hidden');
            bulkBar.classList.remove('flex');
            document.getElementById('selectAll').checked = false;
        }
    }

    function hideBulkActions() {
        document.getElementById('bulkActionsBar').classList.add('hidden');
        document.getElementById('bulkActionsBar').classList.remove('flex');
        document.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
    }

    // Email modal
    function sendEmail(customerId) {
        const modal = document.getElementById('emailModal');
        const form = document.getElementById('emailForm');
        form.action = `/admin/customers/${customerId}/send-email`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeEmailModal() {
        document.getElementById('emailModal').classList.add('hidden');
        document.getElementById('emailModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.getElementById('emailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEmailModal();
        }
    });

    // Handle escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEmailModal();
        }
    });

    // Change per page
    function changePerPage(value) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        window.location.href = url.toString();
    }

    // Export functionality
    document.querySelector('button:contains("Export")')?.addEventListener('click', function() {
        alert('Export feature coming soon!');
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
        
        if (e.key === 'Escape' && document.getElementById('searchInput') === document.activeElement) {
            resetFilters();
        }
    });
</script>

<style>
    /* Table row hover effects */
    tbody tr {
        transition: all 0.3s ease;
    }
    
    tbody tr:hover {
        background: linear-gradient(to right, rgba(249, 115, 22, 0.05), rgba(251, 146, 60, 0.05));
    }
    
    /* Action buttons */
    .action-btn {
        transition: all 0.2s ease;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    /* Bulk actions bar animation */
    #bulkActionsBar {
        animation: slideUp 0.3s ease;
    }
    
    @keyframes slideUp {
        from {
            transform: translate(-50%, 100%);
            opacity: 0;
        }
        to {
            transform: translate(-50%, 0);
            opacity: 1;
        }
    }
    
    /* Modal animation */
    #emailModal {
        transition: opacity 0.3s ease;
    }
    
    #emailModal .bg-white {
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
    
    /* Custom checkbox styling */
    input[type="checkbox"] {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    input[type="checkbox"]:checked {
        background-color: #f97316;
        border-color: #f97316;
    }
    
    /* Animation for success message */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slide-in {
        animation: slideIn 0.3s ease-out;
    }
</style>
@endsection