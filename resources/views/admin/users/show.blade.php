@extends('layouts.dashboard')

@section('title', $user->name.' - User Details - AGS')

@section('page-header', 'User Details')
@section('page-description', 'Complete information and activity for '.$user->name)

@section('content')
<div class="space-y-8">
    <!-- Header with Navigation and Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.users.index') }}" class="p-2 hover:bg-gray-100 rounded-xl transition-all">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="text-gray-600 mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ $user->email }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-medium hover:from-amber-600 hover:to-amber-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit User
            </a>
            <button onclick="window.history.back()" 
                    class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </button>
        </div>
    </div>

    <!-- User Status Banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="p-4 bg-white/20 rounded-2xl">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="text-white">
                    <p class="text-sm font-medium text-indigo-200 mb-1">Account Status</p>
                    <div class="flex items-center space-x-4">
                        @if($user->is_active)
                            <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                Active Account
                            </span>
                        @else
                            <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white">
                                <span class="w-2 h-2 bg-red-400 rounded-full mr-2"></span>
                                Inactive Account
                            </span>
                        @endif
                        <span class="text-white/60">|</span>
                        <span class="text-white">Member since {{ $user->created_at->format('F d, Y') }}</span>
                    </div>
                </div>
            </div>
            <div class="hidden md:block text-right">
                <p class="text-3xl font-bold text-white">#{{ $user->id }}</p>
                <p class="text-indigo-200 text-sm">User ID</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - User Info (2/3 width) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Personal Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Personal Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Full Name</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Email Address</p>
                                <p class="text-lg font-semibold text-gray-900 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $user->email }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Phone Number</p>
                                <p class="text-lg font-semibold text-gray-900 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $user->phone ?? 'Not provided' }}
                                </p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">User Role</p>
                                <div>
                                    <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium 
                                        @switch($user->role->name)
                                            @case('admin') bg-purple-100 text-purple-700 @break
                                            @case('manager') bg-blue-100 text-blue-700 @break
                                            @case('mechanic') bg-green-100 text-green-700 @break
                                            @case('secretary') bg-amber-100 text-amber-700 @break
                                            @default bg-gray-100 text-gray-700
                                        @endswitch">
                                        <span class="w-2 h-2 rounded-full mr-2 
                                            @switch($user->role->name)
                                                @case('admin') bg-purple-500 @break
                                                @case('manager') bg-blue-500 @break
                                                @case('mechanic') bg-green-500 @break
                                                @case('secretary') bg-amber-500 @break
                                                @default bg-gray-500
                                            @endswitch">
                                        </span>
                                        {{ ucwords(str_replace('_', ' ', $user->role->name)) }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Account Created</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $user->created_at->format('F d, Y') }}</p>
                                <p class="text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                            </div>
                            @if($user->email_verified_at)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Email Verified</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $user->email_verified_at->format('F d, Y') }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    @if($user->bio || $user->notes)
                    <div class="mt-6 p-4 bg-indigo-50 rounded-xl border border-indigo-200">
                        <p class="text-sm font-medium text-indigo-800 mb-2">Additional Notes</p>
                        <p class="text-sm text-indigo-700">{{ $user->bio ?? $user->notes ?? 'No additional notes' }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Activity Timeline Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Recent Activity
                        </h2>
                        <span class="text-sm text-gray-500">Last 30 days</span>
                    </div>
                </div>
                
                <div class="p-6">
                    @php
                        $activities = [
                            ['type' => 'login', 'description' => 'Logged into system', 'time' => $user->last_login_at ?? now()->subDays(2), 'icon' => 'login'],
                            ['type' => 'job_card', 'description' => 'Created job card #JC-2024-001', 'time' => now()->subDays(3), 'icon' => 'job'],
                            ['type' => 'invoice', 'description' => 'Generated invoice #INV-2024-001', 'time' => now()->subDays(4), 'icon' => 'invoice'],
                            ['type' => 'customer', 'description' => 'Added new customer', 'time' => now()->subDays(5), 'icon' => 'customer'],
                            ['type' => 'appointment', 'description' => 'Scheduled appointment', 'time' => now()->subDays(6), 'icon' => 'appointment'],
                        ];
                    @endphp
                    
                    <div class="space-y-4">
                        @foreach($activities as $activity)
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center
                                        @if($activity['icon'] == 'login') bg-green-100
                                        @elseif($activity['icon'] == 'job') bg-blue-100
                                        @elseif($activity['icon'] == 'invoice') bg-purple-100
                                        @elseif($activity['icon'] == 'customer') bg-amber-100
                                        @else bg-gray-100
                                        @endif">
                                        @if($activity['icon'] == 'login')
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                            </svg>
                                        @elseif($activity['icon'] == 'job')
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                        @elseif($activity['icon'] == 'invoice')
                                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">{{ $activity['description'] }}</p>
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-4 text-center">
                        <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">View all activity →</a>
                    </div>
                </div>
            </div>

            <!-- Associated Records Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        Associated Records
                    </h2>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-blue-600">{{ $user->jobCards?->count() ?? 0 }}</p>
                            <p class="text-xs text-blue-700 mt-1">Job Cards</p>
                            <a href="#" class="text-xs text-blue-600 hover:text-blue-800 mt-2 inline-block">View all →</a>
                        </div>
                        
                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-green-600">{{ $user->invoices?->count() ?? 0 }}</p>
                            <p class="text-xs text-green-700 mt-1">Invoices</p>
                            <a href="#" class="text-xs text-green-600 hover:text-green-800 mt-2 inline-block">View all →</a>
                        </div>
                        
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-purple-600">{{ $user->appointments?->count() ?? 0 }}</p>
                            <p class="text-xs text-purple-700 mt-1">Appointments</p>
                            <a href="#" class="text-xs text-purple-600 hover:text-purple-800 mt-2 inline-block">View all →</a>
                        </div>
                        
                        <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-amber-600">{{ $user->customers?->count() ?? 0 }}</p>
                            <p class="text-xs text-amber-700 mt-1">Customers</p>
                            <a href="#" class="text-xs text-amber-600 hover:text-amber-800 mt-2 inline-block">View all →</a>
                        </div>
                        
                        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-red-600">{{ $user->quotes?->count() ?? 0 }}</p>
                            <p class="text-xs text-red-700 mt-1">Quotes</p>
                            <a href="#" class="text-xs text-red-600 hover:text-red-800 mt-2 inline-block">View all →</a>
                        </div>
                        
                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-4 text-center">
                            <p class="text-2xl font-bold text-indigo-600">{{ $user->payments?->count() ?? 0 }}</p>
                            <p class="text-xs text-indigo-700 mt-1">Payments</p>
                            <a href="#" class="text-xs text-indigo-600 hover:text-indigo-800 mt-2 inline-block">View all →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Additional Info & Actions (1/3 width) -->
        <div class="space-y-8">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-indigo-500 to-indigo-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profile Overview
                    </h2>
                </div>
                <div class="p-6 text-center">
                    <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl mx-auto flex items-center justify-center shadow-xl mb-4">
                        <span class="text-3xl font-bold text-white">{{ substr($user->name, 0, 2) }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ ucwords(str_replace('_', ' ', $user->role->name)) }}</p>
                    
                    <div class="mt-4 flex justify-center space-x-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            <span class="w-1.5 h-1.5 {{ $user->is_active ? 'bg-green-500' : 'bg-red-500' }} rounded-full mr-1.5"></span>
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $user->created_at->format('M Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Login Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        Login Information
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Last Login</p>
                        @if($user->last_login_at)
                            <p class="text-base font-semibold text-gray-900">{{ $user->last_login_at->format('F d, Y H:i A') }}</p>
                            <p class="text-sm text-gray-500">{{ $user->last_login_at->diffForHumans() }}</p>
                        @else
                            <p class="text-base text-gray-500">Never logged in</p>
                        @endif
                    </div>
                    
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Last IP Address</p>
                        <p class="text-base font-semibold text-gray-900">{{ $user->last_ip ?? 'Not recorded' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Login Count</p>
                        <p class="text-base font-semibold text-gray-900">{{ $user->login_count ?? 0 }} logins</p>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-4">
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Account Created</p>
                        <p class="text-base font-semibold text-gray-900">{{ $user->created_at->format('F d, Y H:i A') }}</p>
                        <p class="text-sm text-gray-500">by {{ $user->creator->name ?? 'System' }}</p>
                    </div>
                    
                    @if($user->updated_at != $user->created_at)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Last Updated</p>
                        <p class="text-base font-semibold text-gray-900">{{ $user->updated_at->format('F d, Y H:i A') }}</p>
                        <p class="text-sm text-gray-500">{{ $user->updated_at->diffForHumans() }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-amber-500 to-amber-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Actions
                    </h2>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="flex items-center p-3 hover:bg-amber-50 rounded-xl transition-all group">
                        <div class="p-2 bg-amber-100 rounded-lg group-hover:bg-amber-200 transition-all">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Edit User Information</span>
                        <svg class="w-4 h-4 ml-auto text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    
                    <button onclick="toggleUserStatus({{ $user->id }})"
                            class="w-full flex items-center p-3 hover:bg-{{ $user->is_active ? 'yellow' : 'green' }}-50 rounded-xl transition-all group">
                        <div class="p-2 bg-{{ $user->is_active ? 'yellow' : 'green' }}-100 rounded-lg group-hover:bg-{{ $user->is_active ? 'yellow' : 'green' }}-200 transition-all">
                            @if($user->is_active)
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">
                            {{ $user->is_active ? 'Deactivate User' : 'Activate User' }}
                        </span>
                    </button>
                    
                    <a href="#" class="flex items-center p-3 hover:bg-blue-50 rounded-xl transition-all group">
                        <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-all">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">View Schedule</span>
                        <svg class="w-4 h-4 ml-auto text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    
                    <a href="#" class="flex items-center p-3 hover:bg-purple-50 rounded-xl transition-all group">
                        <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-all">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Send Message</span>
                        <svg class="w-4 h-4 ml-auto text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    
                    <div class="border-t border-gray-200 my-3"></div>
                    
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full flex items-center p-3 hover:bg-red-50 rounded-xl transition-all group">
                            <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-all">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-red-600">Delete User Account</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Permissions Card (for Admin/Manager only) -->
            @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'manager')
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200 p-6">
                <h4 class="text-sm font-semibold text-indigo-800 mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Role Permissions
                </h4>
                <div class="space-y-2 text-sm text-indigo-700">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Full access based on role
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Can manage assigned records
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Limited to role permissions
                    </div>
                </div>
                <a href="#" class="mt-3 inline-block text-xs text-indigo-600 hover:text-indigo-800 font-medium">Manage Permissions →</a>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
    // Toggle user status modal
    function toggleUserStatus(userId) {
        document.getElementById('toggleStatusModal').classList.remove('hidden');
        document.getElementById('toggleStatusModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeToggleModal() {
        document.getElementById('toggleStatusModal').classList.add('hidden');
        document.getElementById('toggleStatusModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.getElementById('toggleStatusModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeToggleModal();
        }
    });

    // Handle escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeToggleModal();
        }
    });

    // Activity timeline toggle
    function showMoreActivity() {
        // Implement AJAX call to load more activity
        console.log('Loading more activity...');
    }

    // Quick action tooltips
    document.querySelectorAll('[title]').forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            // Custom tooltip implementation if needed
        });
    });
</script>
@endsection

@section('extra-css')
<style>
    /* Modal animation */
    #toggleStatusModal {
        transition: opacity 0.3s ease;
    }
    
    #toggleStatusModal .bg-white {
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
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    /* Pulse animation for status */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* Timeline styles */
    .timeline-item:last-child .timeline-line {
        display: none;
    }
</style>
@endsection