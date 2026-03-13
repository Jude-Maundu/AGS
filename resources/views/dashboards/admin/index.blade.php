@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - AGS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="space-y-8">
        <!-- Header with Date and Quick Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Overview</h1>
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
                <form action="{{ route('admin.dashboard.reset-data') }}" method="POST" class="inline" onsubmit="return confirm('⚠️ WARNING! This will delete ALL data except the admin user. Are you absolutely sure? Click OK to continue or Cancel to stop.')">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all transform hover:scale-105 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Reset Data
                    </button>
                </form>
            </div>
        </div>

        <!-- Welcome Message -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <h2 class="text-2xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h2>
                    <p class="text-blue-100">Here's what's happening in your workshop today. You have {{ $stats['appointments_today'] }} appointments scheduled.</p>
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
            <!-- Total Users -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+12%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Total Users</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                <p class="text-xs text-gray-500 mt-2">↑ 8 from last month</p>
            </div>

            <!-- Total Vehicles -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+5%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Total Vehicles</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_vehicles'] }}</p>
                <p class="text-xs text-gray-500 mt-2">↑ 15 new this month</p>
            </div>

            <!-- Active Appointments -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Today: {{ $stats['appointments_today'] }}</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Active Appointments</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_appointments'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['appointments_today'] }} scheduled for today</p>
            </div>

            <!-- Monthly Revenue -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+23%</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">This Month Revenue</p>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($stats['this_month_revenue'], 0) }}</p>
                <p class="text-xs text-gray-500 mt-2">↑ 23% from last month</p>
            </div>

            <!-- Today's Appointments -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">Today</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Today's Appointments</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['appointments_today'] }}</p>
                <div class="mt-2 flex items-center text-xs text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                    {{ $stats['appointments_confirmed_today'] ?? 0 }} confirmed
                </div>
            </div>

            <!-- Active Job Cards -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-orange-600 bg-orange-100 px-2 py-1 rounded-full">{{ $stats['job_cards_in_progress'] ?? 0 }} in progress</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Active Job Cards</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['active_job_cards'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['job_cards_completed_today'] ?? 0 }} completed today</p>
            </div>

            <!-- Pending Payments -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-red-600 bg-red-100 px-2 py-1 rounded-full">{{ $stats['overdue_payments'] ?? 0 }} overdue</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Pending Payments</p>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($stats['pending_payments'], 0) }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['payments_due_today'] ?? 0 }} payments due today</p>
            </div>

            <!-- Low Stock Parts -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Reorder soon</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Low Stock Parts</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['low_stock_parts'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['critical_stock'] ?? 0 }} need immediate reorder</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Revenue Chart with Tabs -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-900">Revenue Analytics</h2>
                    <div class="flex gap-2">
                        <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded-lg">Monthly</button>
                        <button class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">Weekly</button>
                        <button class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">Daily</button>
                    </div>
                </div>
                <div class="h-80">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Appointment Status Chart -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Appointment Distribution</h2>
                <div class="h-80">
                    <canvas id="appointmentStatusChart"></canvas>
                </div>
            </div>

            <!-- Job Card Status -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Job Card Status</h2>
                <div class="h-80">
                    <canvas id="jobCardChart"></canvas>
                </div>
            </div>

            <!-- Daily Appointments Trend -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Appointments Trend (Last 30 Days)</h2>
                <div class="h-80">
                    <canvas id="appointmentsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activities with Tabs -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900">Recent Activities</h2>
                <div class="flex gap-2">
                    <button class="tab-btn active px-4 py-2 text-sm font-medium rounded-lg" data-tab="invoices">Invoices</button>
                    <button class="tab-btn px-4 py-2 text-sm font-medium rounded-lg" data-tab="jobs">Job Cards</button>
                    <button class="tab-btn px-4 py-2 text-sm font-medium rounded-lg" data-tab="appointments">Appointments</button>
                </div>
            </div>

            <!-- Invoices Tab -->
            <div class="tab-content active" id="invoices-tab">
                <div class="space-y-4">
                    @forelse($recentActivities['recent_invoices'] as $invoice)
                        <div class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-xl transition-colors border-l-4 border-blue-500 bg-white shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $invoice->invoice_number }}</p>
                                    <p class="text-sm text-gray-600">{{ $invoice->customer->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $invoice->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-900">Ksh {{ number_format($invoice->total_amount, 0) }}</p>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($invoice->status === 'paid') bg-green-100 text-green-700
                                    @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No recent invoices</p>
                    @endforelse
                </div>
            </div>

            <!-- Jobs Tab -->
            <div class="tab-content hidden" id="jobs-tab">
                <div class="space-y-4">
                    @forelse($recentActivities['recent_job_cards'] as $job)
                        <div class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-xl transition-colors border-l-4 border-orange-500 bg-white shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $job->job_number }}</p>
                                    <p class="text-sm text-gray-600">{{ $job->vehicle->make }} {{ $job->vehicle->model }}</p>
                                    <p class="text-xs text-gray-500">{{ $job->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                @switch($job->status)
                                    @case('open') bg-blue-100 text-blue-700 @break
                                    @case('in-progress') bg-yellow-100 text-yellow-700 @break
                                    @case('completed') bg-green-100 text-green-700 @break
                                    @default bg-gray-100 text-gray-700
                                @endswitch">
                                {{ ucfirst(str_replace('-', ' ', $job->status)) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No recent job cards</p>
                    @endforelse
                </div>
            </div>

            <!-- Appointments Tab -->
            <div class="tab-content hidden" id="appointments-tab">
                <div class="space-y-4">
                    @forelse($recentActivities['recent_appointments'] as $appt)
                        <div class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-xl transition-colors border-l-4 border-purple-500 bg-white shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $appt->booking_number }}</p>
                                    <p class="text-sm text-gray-600">{{ $appt->customer->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $appt->appointment_date->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                @switch($appt->status)
                                    @case('pending') bg-yellow-100 text-yellow-700 @break
                                    @case('confirmed') bg-blue-100 text-blue-700 @break
                                    @case('completed') bg-green-100 text-green-700 @break
                                    @case('cancelled') bg-red-100 text-red-700 @break
                                    @default bg-gray-100 text-gray-700
                                @endswitch">
                                {{ ucfirst($appt->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No recent appointments</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Performers Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Top Technicians -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Top Performing Technicians
                </h2>
                <div class="space-y-4">
                    @forelse($topMetrics['top_technicians'] as $index => $tech)
                        <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                            <div class="flex items-center justify-center w-10 h-10 
                                @if($index == 0) bg-yellow-100 text-yellow-600
                                @elseif($index == 1) bg-gray-100 text-gray-600
                                @elseif($index == 2) bg-orange-100 text-orange-600
                                @else bg-blue-50 text-blue-600
                                @endif rounded-xl font-bold">
                                #{{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="font-medium text-gray-900">{{ $tech->name }}</p>
                                    <p class="font-bold text-gray-900">{{ $tech->job_cards_as_technician_count }}</p>
                                </div>
                                <p class="text-sm text-gray-600">{{ $tech->email }}</p>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($tech->job_cards_as_technician_count / 20) * 100, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No data available</p>
                    @endforelse
                </div>
            </div>

            <!-- Most Serviced Vehicles -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Most Serviced Vehicles
                </h2>
                <div class="space-y-4">
                    @forelse($topMetrics['most_serviced_vehicles'] as $index => $vehicle)
                        <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition-colors">
                            <div class="flex items-center justify-center w-10 h-10 
                                @if($index == 0) bg-yellow-100 text-yellow-600
                                @elseif($index == 1) bg-gray-100 text-gray-600
                                @elseif($index == 2) bg-orange-100 text-orange-600
                                @else bg-purple-50 text-purple-600
                                @endif rounded-xl font-bold">
                                #{{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="font-medium text-gray-900">{{ $vehicle->make }} {{ $vehicle->model }}</p>
                                    <p class="font-bold text-gray-900">{{ $vehicle->job_cards_count }}</p>
                                </div>
                                <p class="text-sm text-gray-600">{{ $vehicle->registration_number }}</p>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ min(($vehicle->job_cards_count / 15) * 100, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No data available</p>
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
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_revenue'])),
            datasets: [{
                label: 'Revenue (Ksh)',
                data: @json(array_values($charts['daily_revenue'])),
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

    // Job Card Status Chart
    const jobCardCtx = document.getElementById('jobCardChart').getContext('2d');
    new Chart(jobCardCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(@json($charts['job_card_status'])),
            datasets: [{
                data: Object.values(@json($charts['job_card_status'])),
                backgroundColor: [
                    '#3B82F6',
                    '#FBBF24',
                    '#EF4444',
                    '#8B5CF6',
                    '#10B981',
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

    // Appointments Chart
    const appointmentsCtx = document.getElementById('appointmentsChart').getContext('2d');
    new Chart(appointmentsCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_appointments'])),
            datasets: [{
                label: 'Appointments',
                data: @json(array_values($charts['daily_appointments'])),
                borderColor: '#8B5CF6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#8B5CF6',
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

    // Tab functionality
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons and tabs
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('active', 'bg-blue-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-600');
            });
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Add active class to clicked button
            this.classList.remove('bg-gray-100', 'text-gray-600');
            this.classList.add('bg-blue-600', 'text-white');
            
            // Show corresponding tab
            const tabId = this.dataset.tab + '-tab';
            document.getElementById(tabId).classList.remove('hidden');
        });
    });

    // Set initial active tab
    document.querySelector('.tab-btn.active')?.click();
</script>

<style>
    /* Custom animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bg-gradient-to-r {
        animation: fadeIn 0.5s ease-out;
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

    /* Tab transitions */
    .tab-content {
        transition: opacity 0.3s ease;
    }
</style>
@endsection