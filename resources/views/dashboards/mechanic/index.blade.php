@extends('layouts.dashboard')

@section('title', 'Mechanic Dashboard - AGS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="space-y-8">
        <!-- Header with Welcome and Quick Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Mechanic Dashboard</h1>
                <p class="text-gray-600 mt-2 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ now()->format('l, F j, Y') }} • {{ now()->format('h:i A') }}
                </p>
            </div>
            <div class="mt-4 md:mt-0 flex gap-3">
                <button class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all transform hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Start Shift
                </button>
                <button class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Clock In
                </button>
            </div>
        </div>

        <!-- Today's Status Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <h2 class="text-2xl font-bold mb-2">Good {{ now()->format('A') == 'AM' ? 'Morning' : 'Afternoon' }}, {{ auth()->user()->name }}! 🔧</h2>
                    <p class="text-blue-100">You have {{ $stats['active_job_cards'] }} active jobs and {{ $stats['pending_tasks'] }} pending tasks for today.</p>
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
            <!-- Active Jobs Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Current</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Active Job Cards</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['active_job_cards'] }}</p>
                <div class="mt-2 flex items-center text-xs text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                    {{ $stats['in_progress_jobs'] ?? 0 }} in progress
                </div>
            </div>

            <!-- Completed Today Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">Today</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Completed Today</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_today'] }}</p>
                <p class="text-xs text-gray-500 mt-2">↑ {{ $stats['completed_yesterday'] ?? 0 }} yesterday</p>
            </div>

            <!-- Pending Tasks Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Need attention</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Pending Tasks</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_tasks'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['high_priority_tasks'] ?? 0 }} high priority</p>
            </div>

            <!-- Hours Logged Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Today</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Hours Logged Today</p>
                <p class="text-2xl font-bold text-gray-900">{{ round($stats['total_hours_logged'], 1) }}h</p>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ min(($stats['total_hours_logged'] / 8) * 100, 100) }}%"></div>
                </div>
            </div>

            <!-- Month Completed Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">This Month</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">This Month Completed</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['this_month_completed'] }}</p>
                <p class="text-xs text-gray-500 mt-2">Target: {{ $stats['monthly_target'] ?? 30 }}</p>
            </div>

            <!-- Month Hours Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-cyan-600 bg-cyan-100 px-2 py-1 rounded-full">This Month</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">This Month Hours</p>
                <p class="text-2xl font-bold text-gray-900">{{ round($stats['this_month_hours'], 1) }}h</p>
                <p class="text-xs text-gray-500 mt-2">Avg: {{ round($stats['this_month_hours'] / 20, 1) }}h/day</p>
            </div>

            <!-- Quality Checks Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Pending</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Quality Checks Pending</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['quality_checks_pending'] }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $stats['quality_checks_completed'] ?? 0 }} completed</p>
            </div>

            <!-- Revenue Generated Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all hover:scale-105 hover:shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">This Month</span>
                </div>
                <p class="text-sm text-gray-600 mb-1">Revenue Generated</p>
                <p class="text-2xl font-bold text-gray-900">Ksh {{ number_format($stats['total_revenue_generated'], 0) }}</p>
                <p class="text-xs text-gray-500 mt-2">From {{ $stats['this_month_completed'] }} jobs</p>
            </div>
        </div>

        <!-- Main Work Area Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Active Job Cards (Left Column - 2/3 width) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Active Jobs Header with Filters -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                Active Job Cards
                            </h2>
                            <div class="flex gap-2">
                                <select class="text-sm bg-white/20 text-white border-0 rounded-lg px-3 py-1">
                                    <option class="text-gray-900">All Jobs</option>
                                    <option class="text-gray-900">In Progress</option>
                                    <option class="text-gray-900">Waiting Parts</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2">
                            @forelse($activeJobCards as $job)
                                <div class="group border border-gray-200 rounded-xl p-5 hover:shadow-xl transition-all hover:border-blue-300 bg-white">
                                    <div class="flex items-start justify-between mb-3">
                                        <div>
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="text-lg font-bold text-gray-900">{{ $job['job_number'] }}</span>
                                                <span class="px-2 py-1 rounded-full text-xs font-medium 
                                                    @if($job['status'] == 'open') bg-blue-100 text-blue-700
                                                    @elseif($job['status'] == 'in-progress') bg-yellow-100 text-yellow-700
                                                    @elseif($job['status'] == 'waiting-parts') bg-red-100 text-red-700
                                                    @else bg-gray-100 text-gray-700 @endif">
                                                    {{ ucfirst(str_replace('-', ' ', $job['status'])) }}
                                                </span>
                                                @if($job['priority'] == 'high')
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                                        High Priority
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 flex items-center">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                </svg>
                                                {{ $job['vehicle']['make'] }} {{ $job['vehicle']['model'] }} ({{ $job['vehicle']['registration_number'] }})
                                            </p>
                                            <p class="text-sm text-gray-600 flex items-center mt-1">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                {{ $job['customer']['name'] ?? 'Walk-in Customer' }}
                                            </p>
                                            <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                                                <span class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    Bay: {{ $job['work_bay']['name'] ?? 'Unassigned' }}
                                                </span>
                                                <span class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    Started: {{ $job['start_time'] ? \Carbon\Carbon::parse($job['start_time'])->diffForHumans() : 'Not started' }}
                                                </span>
                                            </div>
                                        </div>
                                        <button class="opacity-0 group-hover:opacity-100 transition-opacity bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">
                                            View Details
                                        </button>
                                    </div>
                                    
                                    <!-- Progress Section -->
                                    <div class="mt-4 pt-4 border-t border-gray-100">
                                        <div class="flex items-center justify-between text-sm mb-2">
                                            <span class="text-gray-600">Progress</span>
                                            <span class="font-medium text-gray-900">{{ $job['progress'] ?? 0 }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $job['progress'] ?? 0 }}%"></div>
                                        </div>
                                        <div class="flex items-center justify-between mt-3 text-xs">
                                            <span class="text-gray-500">Estimated: {{ $job['estimated_hours'] ?? 0 }}h</span>
                                            <span class="text-gray-500">Logged: {{ $job['logged_hours'] ?? 0 }}h</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="text-gray-500 text-lg font-medium">No active job cards</p>
                                    <p class="text-gray-400 text-sm mt-1">You're all caught up! Take a break or check pending tasks.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar (1/3 width) -->
            <div class="space-y-6">
                <!-- Quick Actions Card -->
                <div class="bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <button class="w-full bg-white/20 hover:bg-white/30 text-white rounded-xl px-4 py-3 flex items-center transition-all transform hover:scale-105">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Start Work
                        </button>
                        <button class="w-full bg-white/20 hover:bg-white/30 text-white rounded-xl px-4 py-3 flex items-center transition-all transform hover:scale-105">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                            </svg>
                            Stop Work
                        </button>
                        <button class="w-full bg-white/20 hover:bg-white/30 text-white rounded-xl px-4 py-3 flex items-center transition-all transform hover:scale-105">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            Log Inspection
                        </button>
                        <button class="w-full bg-white/20 hover:bg-white/30 text-white rounded-xl px-4 py-3 flex items-center transition-all transform hover:scale-105">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Request Parts
                        </button>
                    </div>
                </div>

                <!-- Performance Summary Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Performance (This Month)
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600">Jobs Completed</span>
                                <span class="font-bold text-gray-900">{{ $performance['jobs_completed'] }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($performance['jobs_completed'] / 30) * 100, 100) }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600">Avg Time/Job</span>
                                <span class="font-bold text-gray-900">{{ $performance['average_time_per_job'] }}h</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ 100 - min(($performance['average_time_per_job'] / 4) * 100, 100) }}%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between py-2 border-t border-gray-100">
                            <span class="text-gray-600">Quality Pass Rate</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                {{ $performance['quality_pass_rate'] }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-t border-gray-100">
                            <span class="text-gray-600">Total Parts Used</span>
                            <span class="font-bold text-gray-900">{{ $performance['total_parts_used'] }}</span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-t border-gray-100">
                            <span class="text-gray-600">Efficiency Rating</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-700">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                {{ $performance['efficiency_rating'] ?? 'A+' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks and Schedule Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- My Pending Tasks -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-orange-500 to-orange-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        My Pending Tasks
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                        @forelse($myTasks as $task)
                            <div class="group border-l-4 border-orange-500 pl-4 py-3 hover:bg-orange-50 cursor-pointer transition-all rounded-r-lg">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">{{ $task['description'] }}</p>
                                        <p class="text-sm text-gray-600 mt-1 flex items-center">
                                            <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                            {{ $task['job_card']['vehicle']['make'] }} {{ $task['job_card']['vehicle']['model'] }}
                                        </p>
                                        <div class="flex items-center gap-4 mt-2">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                                {{ ucfirst($task['status']) }}
                                            </span>
                                            <span class="text-xs text-gray-500 flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Est: {{ $task['estimated_hours'] }}h
                                            </span>
                                        </div>
                                    </div>
                                    <button class="opacity-0 group-hover:opacity-100 transition-opacity text-orange-600 hover:text-orange-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-gray-500">No pending tasks</p>
                                <p class="text-gray-400 text-sm mt-1">All tasks completed!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Today's Schedule -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-purple-500 to-purple-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Today's Schedule
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                        @forelse($todayJobCards as $job)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-purple-50 transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $job['job_number'] }}</p>
                                        <p class="text-sm text-gray-600">{{ $job['vehicle']['make'] }} {{ $job['vehicle']['model'] }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $job['vehicle']['registration_number'] }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">{{ $job['start_time'] ? \Carbon\Carbon::parse($job['start_time'])->format('H:i') : 'TBD' }}</p>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700 mt-1">
                                        {{ ucfirst(str_replace('-', ' ', $job['status'])) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-gray-500">No jobs scheduled for today</p>
                                <p class="text-gray-400 text-sm mt-1">Check back later for updates</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Job Status Distribution -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Job Status Distribution
                </h2>
                <div class="h-80">
                    <canvas id="jobStatusChart"></canvas>
                </div>
            </div>

            <!-- Daily Hours Chart -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Daily Hours (Last 30 Days)
                </h2>
                <div class="h-80">
                    <canvas id="dailyHoursChart"></canvas>
                </div>
            </div>

            <!-- Daily Jobs Completed -->
            <div class="bg-white rounded-2xl shadow-xl p-6 lg:col-span-2">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Daily Jobs Completed (Last 30 Days)
                </h2>
                <div class="h-80">
                    <canvas id="dailyJobsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Pending Inspections Alert -->
        @if(count($pendingInspections) > 0)
        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl shadow-lg p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-lg font-bold text-white mb-3">Pending Inspections ({{ count($pendingInspections) }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($pendingInspections as $inspection)
                            <div class="bg-white/20 backdrop-blur rounded-lg p-3">
                                <p class="font-medium text-white">{{ $inspection['job_card']['job_number'] }}</p>
                                <p class="text-sm text-yellow-100">{{ $inspection['job_card']['vehicle']['make'] }} {{ $inspection['job_card']['vehicle']['model'] }}</p>
                                <p class="text-xs text-yellow-100 mt-1">Created {{ \Carbon\Carbon::parse($inspection['created_at'])->diffForHumans() }}</p>
                                <button class="mt-2 text-xs text-white bg-white/30 hover:bg-white/40 px-3 py-1 rounded-full transition-colors">
                                    Start Inspection
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@section('extra-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Job Status Chart
    const jobStatusCtx = document.getElementById('jobStatusChart').getContext('2d');
    new Chart(jobStatusCtx, {
        type: 'doughnut',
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

    // Daily Hours Chart
    const dailyHoursCtx = document.getElementById('dailyHoursChart').getContext('2d');
    new Chart(dailyHoursCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_hours'])),
            datasets: [{
                label: 'Hours Worked',
                data: @json(array_values($charts['daily_hours'])),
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
                            return `${context.parsed.y} hours`;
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

    // Daily Jobs Chart
    const dailyJobsCtx = document.getElementById('dailyJobsChart').getContext('2d');
    new Chart(dailyJobsCtx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($charts['daily_jobs'])),
            datasets: [{
                label: 'Jobs Completed',
                data: @json(array_values($charts['daily_jobs'])),
                backgroundColor: '#10B981',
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
                            return `Jobs: ${context.parsed.y}`;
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
</script>

<style>
    /* Custom animations */
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bg-gradient-to-br {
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
</style>
@endsection