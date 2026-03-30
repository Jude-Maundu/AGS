@extends('layouts.dashboard')

@section('title', 'Secretary Dashboard - AGS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="space-y-8">
        <!-- Header with Welcome and Quick Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Secretary Dashboard</h1>
                <p class="text-gray-600 mt-2 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ now()->format('l, F j, Y') }}
                </p>
            </div>
            <div class="mt-4 md:mt-0 flex gap-3">
                <button class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    New Appointment
                </button>
                <button class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-all transform hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Create Invoice
                </button>
            </div>
        </div>

        <!-- Welcome Message -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <h2 class="text-2xl font-bold mb-2">Good {{ now()->format('A') == 'AM' ? 'Morning' : 'Afternoon' }}, {{ auth()->user()->name }}! 👋</h2>
                    <p class="text-blue-100">You have {{ $stats['appointments_today'] }} appointments scheduled for today and {{ $stats['pending_quotes'] }} pending quotes to process.</p>
                </div>
                <div class="hidden md:block">
                    <svg class="w-24 h-24 text-white opacity-20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- KPI Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Today's Appointments -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Today</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Today's Appointments</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['appointments_today'] }}</p>
                <div class="mt-2 flex items-center text-xs text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                    {{ $stats['confirmed_appointments'] }} confirmed
                </div>
            </div>

            <!-- Pending Quotes -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-cyan-600 bg-cyan-100 px-2 py-1 rounded-full">Awaiting Approval</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Pending Quotes</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_quotes'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Total value: Ksh {{ number_format($pendingQuotesTotal ?? 0, 0) }}</p>
            </div>

            <!-- Pending Invoices -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Unpaid</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Pending Invoices</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_invoices'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Value: Ksh {{ number_format($pendingInvoicesTotal ?? 0, 0) }}</p>
            </div>

            <!-- Monthly Revenue -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+{{ $stats['revenue_growth'] ?? 12 }}%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">This Month Revenue</p>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($stats['this_month_revenue'], 0) }}</p>
                <p class="text-xs text-gray-500 mt-2">↑ {{ $stats['revenue_increase'] ?? 8 }}% from last month</p>
            </div>

            <!-- Total Customers -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">Total</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Total Customers</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_customers'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['new_customers_this_month'] ?? 0 }} new this month</p>
            </div>

            <!-- Confirmed Appointments -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">Confirmed</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Confirmed Appointments</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['confirmed_appointments'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['appointments_today'] }} total today</p>
            </div>

            <!-- Overdue Invoices -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-red-600 bg-red-100 px-2 py-1 rounded-full">Urgent</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Overdue Invoices</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['overdue_invoices'] }}</p>
                <p class="text-xs text-red-600 mt-2">Requires immediate attention</p>
            </div>

            <!-- Monthly Payments -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-orange-600 bg-orange-100 px-2 py-1 rounded-full">This Month</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Payments Received</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['this_month_payments'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Avg. {{ round($stats['this_month_revenue'] / max($stats['this_month_payments'], 1), 0) }} per payment</p>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Today's Appointments Table (Left Column - 2/3 width) -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Today's Appointments
                        </h2>
                        <span class="px-3 py-1 bg-white/20 rounded-full text-white text-sm">{{ $stats['appointments_today'] }} appointments</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Booking #</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Time</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($todayAppointments as $appt)
                                    <tr class="hover:bg-blue-50 transition-colors">
                                        <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ $appt['booking_number'] }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-600">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                                    <span class="text-xs font-bold text-blue-600">{{ substr($appt['customer']['user']['name'], 0, 2) }}</span>
                                                </div>
                                                {{ $appt['customer']['user']['name'] }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-600">{{ $appt['vehicle']['make'] }} {{ $appt['vehicle']['model'] }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt['appointment_time'])->format('H:i') }}</td>
                                        <td class="px-4 py-4 text-sm">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                                @if($appt['status'] == 'pending') bg-yellow-100 text-yellow-700
                                                @elseif($appt['status'] == 'confirmed') bg-blue-100 text-blue-700
                                                @elseif($appt['status'] == 'in-progress') bg-purple-100 text-purple-700
                                                @elseif($appt['status'] == 'completed') bg-green-100 text-green-700
                                                @elseif($appt['status'] == 'cancelled') bg-red-100 text-red-700
                                                @else bg-gray-100 text-gray-700 @endif">
                                                {{ ucfirst($appt['status']) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-sm">
                                            <button class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                                View
                                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <p class="text-gray-500 font-medium">No appointments scheduled for today</p>
                                            <p class="text-gray-400 text-sm mt-1">Click the button above to create a new appointment</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar (1/3 width) -->
            <div class="space-y-6">
                <!-- Quick Stats Cards -->
                <div class="grid grid-cols-1 gap-6">
                    <!-- Pending Quotes Card -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-cyan-500 to-cyan-600">
                            <h3 class="font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Pending Quotes
                            </h3>
                        </div>
                        <div class="p-4">
                            <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
                                @forelse($pendingQuotes as $quote)
                                    <div class="p-3 bg-gradient-to-r from-cyan-50 to-blue-50 border-l-4 border-cyan-500 rounded-lg hover:shadow-md transition-all">
                                        <div class="flex items-center justify-between mb-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $quote['quote_number'] }}</p>
                                            <span class="text-xs text-cyan-600 bg-cyan-100 px-2 py-1 rounded-full">Pending</span>
                                        </div>
                                        <p class="text-xs text-gray-600">{{ $quote['customer']['user']['name'] }}</p>
                                        <div class="flex items-center justify-between mt-2">
                                            <p class="text-sm font-bold text-cyan-600">Ksh {{ number_format($quote['total_amount'], 0) }}</p>
                                            <button class="text-xs text-blue-600 hover:text-blue-800">Convert to Invoice →</button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-6">
                                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-gray-500 text-sm">No pending quotes</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Overdue Invoices Alert -->
                    @if($stats['overdue_invoices'] > 0)
                    <div class="bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl shadow-lg p-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="text-lg font-bold text-white mb-2">Overdue Invoices Alert</h3>
                                <p class="text-red-100 text-sm mb-4">You have {{ $stats['overdue_invoices'] }} overdue invoices requiring immediate attention.</p>
                                <a href="#" class="inline-block bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Review Overdue Invoices
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Payment Collection -->
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-bold text-white mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Quick Payment Collection
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-green-100 text-sm mb-1">Pending Invoices</p>
                                <p class="text-3xl font-bold text-white">{{ $stats['pending_invoices'] ?? 0 }}</p>
                                <p class="text-green-200 text-xs mt-1">Invoices awaiting payment</p>
                            </div>
                            <div class="border-t border-green-400 pt-3">
                                <p class="text-green-100 text-sm mb-1">Total Outstanding</p>
                                <p class="text-2xl font-bold text-white">Ksh {{ number_format($pendingInvoicesTotal ?? 0, 0) }}</p>
                            </div>
                            <a href="{{ route('admin.invoices.index') }}" class="block w-full bg-white text-green-600 text-center font-semibold py-3 rounded-xl hover:bg-green-50 transition-all transform hover:scale-105 mt-4">
                                Collect Payments →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Appointment Status Chart -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Appointment Status Distribution
                </h2>
                <div class="h-80">
                    <canvas id="appointmentStatusChart"></canvas>
                </div>
            </div>

            <!-- Invoice Status Chart -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Invoice Status Distribution
                </h2>
                <div class="h-80">
                    <canvas id="invoiceStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Trends Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Daily Appointments Trend -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Daily Appointments Trend
                    </h2>
                    <span class="text-sm text-gray-500">Last 30 days</span>
                </div>
                <div class="h-80">
                    <canvas id="dailyAppointmentsChart"></canvas>
                </div>
            </div>

            <!-- Daily Revenue Trend -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Daily Revenue Trend
                    </h2>
                    <span class="text-sm text-gray-500">Last 30 days</span>
                </div>
                <div class="h-80">
                    <canvas id="dailyRevenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Upcoming Appointments Section -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-purple-600 to-indigo-600">
                <h2 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Upcoming Appointments
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto pr-2">
                    @forelse($upcomingAppointments as $appt)
                        <div class="group border border-gray-200 rounded-xl p-4 hover:shadow-lg transition-all hover:border-purple-300">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-sm font-bold text-purple-600">{{ substr($appt['customer']['user']['name'], 0, 2) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $appt['customer']['user']['name'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $appt['vehicle']['registration_number'] }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($appt['status'] == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($appt['status'] == 'confirmed') bg-blue-100 text-blue-700
                                    @else bg-purple-100 text-purple-700 @endif">
                                    {{ ucfirst($appt['status']) }}
                                </span>
                            </div>
                            <div class="space-y-2 text-sm">
                                <p class="text-gray-600 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                    {{ $appt['vehicle']['make'] }} {{ $appt['vehicle']['model'] }}
                                </p>
                                <p class="text-gray-600 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($appt['appointment_date'])->format('M d, Y H:i') }}
                                </p>
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-100 flex justify-end gap-2">
                                <button class="text-xs text-blue-600 hover:text-blue-800 font-medium">Reschedule</button>
                                <button class="text-xs text-green-600 hover:text-green-800 font-medium">Confirm</button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-8">
                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-gray-500">No upcoming appointments</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Appointment Status Chart
    const appointmentStatusCtx = document.getElementById('appointmentStatusChart').getContext('2d');
    new Chart(appointmentStatusCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(@json($charts['appointment_status'])),
            datasets: [{
                data: Object.values(@json($charts['appointment_status'])),
                backgroundColor: [
                    '#FBBF24',
                    '#3B82F6',
                    '#10B981',
                    '#8B5CF6',
                    '#EF4444',
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                    }
                }
            },
            cutout: '70%',
        }
    });

    // Invoice Status Chart
    const invoiceStatusCtx = document.getElementById('invoiceStatusChart').getContext('2d');
    new Chart(invoiceStatusCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(@json($charts['invoice_status'])),
            datasets: [{
                label: 'Count',
                data: Object.values(@json($charts['invoice_status'])),
                backgroundColor: [
                    '#3B82F6',
                    '#8B5CF6',
                    '#FBBF24',
                    '#10B981',
                    '#EF4444',
                    '#6B7280',
                ],
                borderRadius: 8,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Count: ${context.parsed.y}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)',
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Daily Appointments Chart
    const dailyAppointmentsCtx = document.getElementById('dailyAppointmentsChart').getContext('2d');
    new Chart(dailyAppointmentsCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_appointments'])),
            datasets: [{
                label: 'Appointments',
                data: @json(array_values($charts['daily_appointments'])),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Appointments: ${context.parsed.y}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)',
                    },
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Daily Revenue Chart
    const dailyRevenueCtx = document.getElementById('dailyRevenueChart').getContext('2d');
    new Chart(dailyRevenueCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_revenue'])),
            datasets: [{
                label: 'Revenue',
                data: @json(array_values($charts['daily_revenue'])),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#10B981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Ksh ${context.parsed.y.toLocaleString()}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)',
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Ksh ' + value.toLocaleString();
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<style>
    /* Custom animations */
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bg-gradient-to-br, .bg-gradient-to-r {
        animation: slideIn 0.5s ease-out;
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

    /* Hover effects */
    .group:hover .group-hover\:opacity-100 {
        opacity: 1;
    }

    /* Table styles */
    table {
        border-collapse: separate;
        border-spacing: 0;
    }

    th {
        font-weight: 600;
        letter-spacing: 0.05em;
    }

    tr:hover td {
        background-color: #f0f9ff;
    }
</style>
@endsection