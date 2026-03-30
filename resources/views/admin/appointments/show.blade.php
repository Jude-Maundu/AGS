@extends('layouts.dashboard')

@section('title', 'Appointment Details - AGS')

@section('page-header', 'Appointment Details')
@section('page-description', 'Complete information for appointment #'.$appointment->booking_number)

@section('content')
<div class="space-y-8">
    <!-- Header with Navigation and Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.appointments.index') }}" class="p-2 hover:bg-gray-100 rounded-xl transition-all">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Appointment Details</h1>
                <p class="text-gray-600 mt-1 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                    </svg>
                    Booking #: {{ $appointment->booking_number ?? 'N/A' }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <button onclick="window.print()"
                    class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition-all inline-flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
            </button>
            <a href="{{ route('admin.appointments.edit', $appointment) }}" 
               class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-medium hover:from-amber-600 hover:to-amber-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Appointment
            </a>
        </div>
    </div>

    <!-- Appointment Status Banner -->
    <div class="bg-gradient-to-r from-cyan-600 to-cyan-700 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="p-4 bg-white/20 rounded-2xl">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="text-white">
                    <p class="text-sm font-medium text-cyan-200 mb-1">Appointment Status</p>
                    <div class="flex items-center space-x-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-400',
                                'confirmed' => 'bg-blue-400',
                                'completed' => 'bg-green-400',
                                'cancelled' => 'bg-red-400',
                            ];
                            $statusIcons = [
                                'pending' => '⏳',
                                'confirmed' => '✓',
                                'completed' => '✅',
                                'cancelled' => '✗',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white">
                            <span class="w-2 h-2 {{ $statusColors[$appointment->status] ?? 'bg-gray-400' }} rounded-full mr-2 animate-pulse"></span>
                            <span class="mr-1">{{ $statusIcons[$appointment->status] ?? '•' }}</span>
                            {{ ucfirst($appointment->status ?? 'pending') }}
                        </span>
                        <span class="text-white/60">|</span>
                        <span class="text-white">{{ $appointment->appointment_date->format('l, F d, Y') }}</span>
                        <span class="text-white/60">at</span>
                        <span class="text-white">{{ $appointment->appointment_time }}</span>
                    </div>
                </div>
            </div>
            <div class="hidden md:block text-right">
                <p class="text-3xl font-bold text-white">{{ $appointment->estimated_duration ?? '60' }} min</p>
                <p class="text-cyan-200 text-sm">Estimated Duration</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Appointment Details (2/3 width) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Appointment Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Appointment Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Date & Time</p>
                                <p class="text-base font-semibold text-gray-900">{{ $appointment->appointment_date->format('l, F d, Y') }}</p>
                                <p class="text-sm text-cyan-600 font-medium mt-1">{{ $appointment->appointment_time }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Service Type</p>
                                <span class="inline-flex items-center px-3 py-1.5 bg-purple-100 text-purple-700 rounded-lg text-sm font-medium">
                                    {{ $appointment->service_type ?? 'N/A' }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Estimated Duration</p>
                                <p class="text-base font-semibold text-gray-900">{{ $appointment->estimated_duration ?? '60' }} minutes</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Booking Number</p>
                                <p class="text-base font-semibold text-gray-900 font-mono">{{ $appointment->booking_number ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Status</p>
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium
                                    @if($appointment->status == 'completed') bg-green-100 text-green-700
                                    @elseif($appointment->status == 'confirmed') bg-blue-100 text-blue-700
                                    @elseif($appointment->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($appointment->status == 'cancelled') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                        @if($appointment->status == 'completed') bg-green-500
                                        @elseif($appointment->status == 'confirmed') bg-blue-500
                                        @elseif($appointment->status == 'pending') bg-yellow-500
                                        @elseif($appointment->status == 'cancelled') bg-red-500
                                        @else bg-gray-500
                                        @endif">
                                    </span>
                                    {{ ucfirst($appointment->status ?? 'pending') }}
                                </span>
                            </div>
                            @if($appointment->assigned_to)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Assigned To</p>
                                <p class="text-base font-semibold text-gray-900">{{ $appointment->assignedTo->name ?? 'Unassigned' }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($appointment->description)
                    <div class="mt-6 p-4 bg-cyan-50 rounded-xl border border-cyan-200">
                        <p class="text-sm font-medium text-cyan-800 mb-2">Description / Notes</p>
                        <p class="text-sm text-cyan-700">{{ $appointment->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Customer Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Customer Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="text-2xl font-bold text-white">{{ substr($appointment->customer->first_name, 0, 1) }}{{ substr($appointment->customer->last_name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900">
                                <a href="{{ route('admin.customers.show', $appointment->customer) }}" class="hover:text-cyan-600 transition-colors">
                                    {{ $appointment->customer->first_name }} {{ $appointment->customer->last_name }}
                                </a>
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $appointment->customer->email }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $appointment->customer->phone ?? 'No phone' }}
                                </div>
                                @if($appointment->customer->address)
                                <div class="flex items-center text-gray-600 md:col-span-2">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $appointment->customer->address }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle Information Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        Vehicle Information
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900">
                                <a href="{{ route('admin.vehicles.show', $appointment->vehicle) }}" class="hover:text-cyan-600 transition-colors">
                                    {{ $appointment->vehicle->registration_number }}
                                </a>
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div>
                                    <p class="text-xs text-gray-500">Make & Model</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $appointment->vehicle->make }} {{ $appointment->vehicle->model }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Year</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $appointment->vehicle->year }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Color</p>
                                    <p class="text-sm font-semibold text-gray-900 flex items-center">
                                        <span class="w-3 h-3 rounded-full mr-1.5" style="background-color: {{ $appointment->vehicle->color ?? '#gray' }};"></span>
                                        {{ $appointment->vehicle->color ?? 'N/A' }}
                                    </p>
                                </div>
                                @if($appointment->vehicle->vin)
                                <div>
                                    <p class="text-xs text-gray-500">VIN</p>
                                    <p class="text-sm font-semibold text-gray-900 font-mono">{{ $appointment->vehicle->vin }}</p>
                                </div>
                                @endif
                                <div>
                                    <p class="text-xs text-gray-500">Mileage</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ number_format($appointment->vehicle->mileage ?? 0) }} km</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointment History Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Appointment History
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium text-gray-900">{{ $appointment->created_at->format('F d, Y H:i A') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium text-gray-900">{{ $appointment->updated_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @if($appointment->completed_at)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Completed:</span>
                            <span class="font-medium text-green-600">{{ $appointment->completed_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
                        @if($appointment->cancelled_at)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Cancelled:</span>
                            <span class="font-medium text-red-600">{{ $appointment->cancelled_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
                        @if($appointment->confirmed_at)
                        <div class="flex items-center justify-between py-2">
                            <span class="text-gray-600">Confirmed:</span>
                            <span class="font-medium text-blue-600">{{ $appointment->confirmed_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Actions & Status (1/3 width) -->
        <div class="space-y-8">
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-cyan-500 to-cyan-600">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Actions
                    </h2>
                </div>
                <div class="p-6 space-y-3">
                    @if($appointment->status !== 'completed')
                    <button onclick="updateStatus('completed')"
                            class="w-full flex items-center p-3 hover:bg-green-50 rounded-xl transition-all group">
                        <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-all">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Mark as Completed</span>
                    </button>
                    @endif
                    
                    @if($appointment->status !== 'confirmed' && $appointment->status !== 'completed' && $appointment->status !== 'cancelled')
                    <button onclick="updateStatus('confirmed')"
                            class="w-full flex items-center p-3 hover:bg-blue-50 rounded-xl transition-all group">
                        <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-all">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Confirm Appointment</span>
                    </button>
                    @endif
                    
                    @if($appointment->status !== 'cancelled')
                    <button onclick="updateStatus('cancelled')"
                            class="w-full flex items-center p-3 hover:bg-red-50 rounded-xl transition-all group">
                        <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-all">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Cancel Appointment</span>
                    </button>
                    @endif
                    
                    <div class="border-t border-gray-200 my-3"></div>
                    
                    <a href="{{ route('admin.appointments.edit', $appointment) }}" 
                       class="w-full flex items-center p-3 hover:bg-amber-50 rounded-xl transition-all group">
                        <div class="p-2 bg-amber-100 rounded-lg group-hover:bg-amber-200 transition-all">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Edit Appointment</span>
                    </a>
                    
                    <button onclick="sendReminder()"
                            class="w-full flex items-center p-3 hover:bg-purple-50 rounded-xl transition-all group">
                        <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-all">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-900">Send Reminder</span>
                    </button>
                    
                    <div class="border-t border-gray-200 my-3"></div>
                    
                    <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment? This action cannot be undone.');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full flex items-center p-3 hover:bg-red-50 rounded-xl transition-all group">
                            <div class="p-2 bg-red-100 rounded-lg group-hover:bg-red-200 transition-all">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <span class="ml-3 text-sm font-medium text-gray-700 group-hover:text-red-600">Delete Appointment</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Appointment Summary Card -->
            <div class="bg-gradient-to-br from-cyan-50 to-blue-50 rounded-2xl p-6 border border-cyan-200">
                <h3 class="text-sm font-semibold text-cyan-800 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Appointment Summary
                </h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-cyan-200">
                        <span class="text-cyan-700">Booking #:</span>
                        <span class="font-semibold text-cyan-900">{{ $appointment->booking_number ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-cyan-200">
                        <span class="text-cyan-700">Date:</span>
                        <span class="font-semibold text-cyan-900">{{ $appointment->appointment_date->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-cyan-200">
                        <span class="text-cyan-700">Time:</span>
                        <span class="font-semibold text-cyan-900">{{ $appointment->appointment_time }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-cyan-200">
                        <span class="text-cyan-700">Duration:</span>
                        <span class="font-semibold text-cyan-900">{{ $appointment->estimated_duration ?? '60' }} min</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-cyan-700">Service:</span>
                        <span class="font-semibold text-cyan-900">{{ $appointment->service_type ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Related Documents Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Related Documents
                    </h2>
                </div>
                <div class="p-6">
                    @if($appointment->jobCard)
                    <a href="{{ route('admin.jobcards.show', $appointment->jobCard) }}" class="flex items-center p-3 bg-cyan-50 rounded-xl hover:bg-cyan-100 transition-all">
                        <div class="p-2 bg-cyan-100 rounded-lg mr-3">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Job Card #{{ $appointment->jobCard->job_number }}</p>
                            <p class="text-xs text-gray-500">Created from this appointment</p>
                        </div>
                    </a>
                    @else
                    <p class="text-sm text-gray-500 text-center py-4">No related documents found</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900" id="statusModalTitle">Update Status</h3>
            <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <p class="text-sm text-gray-600 mb-4" id="statusModalMessage"></p>
        
        <form id="statusForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-transparent" placeholder="Add any notes about this status change..."></textarea>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeStatusModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700" id="statusModalConfirm">Confirm</button>
            </div>
        </form>
    </div>
</div>

<!-- Reminder Modal -->
<div id="reminderModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900">Send Reminder</h3>
            <button onclick="closeReminderModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form action="{{ route('admin.appointments.send-reminder', $appointment) }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Send To</label>
                    <div class="space-y-2">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="notify_customer" value="1" checked class="rounded border-gray-300 text-cyan-600">
                            <span class="text-sm text-gray-700">Customer ({{ $appointment->customer->email }})</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="notify_technician" value="1" class="rounded border-gray-300 text-cyan-600">
                            <span class="text-sm text-gray-700">Assigned Technician</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reminder Type</label>
                    <select name="reminder_type" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                        <option value="upcoming">Upcoming Appointment</option>
                        <option value="confirmation">Confirmation Request</option>
                        <option value="followup">Follow-up</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Message</label>
                    <textarea name="message" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-transparent" placeholder="Enter any additional message..."></textarea>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeReminderModal()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700">Send Reminder</button>
            </div>
        </form>
    </div>
</div>

<!-- Status Update Script -->
<script>
    // Status Update Modal
    function updateStatus(status) {
        const modal = document.getElementById('statusModal');
        const title = document.getElementById('statusModalTitle');
        const message = document.getElementById('statusModalMessage');
        const confirmBtn = document.getElementById('statusModalConfirm');
        const form = document.getElementById('statusForm');
        
        if (status === 'completed') {
            title.textContent = 'Mark as Completed';
            message.textContent = 'Are you sure you want to mark this appointment as completed? This will close the appointment.';
            confirmBtn.className = 'px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700';
            confirmBtn.textContent = 'Mark Completed';
            form.action = '{{ route("admin.appointments.complete", $appointment) }}';
        } else if (status === 'confirmed') {
            title.textContent = 'Confirm Appointment';
            message.textContent = 'Are you sure you want to confirm this appointment?';
            confirmBtn.className = 'px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700';
            confirmBtn.textContent = 'Confirm Appointment';
            form.action = '{{ route("admin.appointments.confirm", $appointment) }}';
        } else if (status === 'cancelled') {
            title.textContent = 'Cancel Appointment';
            message.textContent = 'Are you sure you want to cancel this appointment? This action can be reversed later.';
            confirmBtn.className = 'px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700';
            confirmBtn.textContent = 'Cancel Appointment';
            form.action = '{{ route("admin.appointments.cancel", $appointment) }}';
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
        document.getElementById('statusModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Reminder Modal
    function sendReminder() {
        document.getElementById('reminderModal').classList.remove('hidden');
        document.getElementById('reminderModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeReminderModal() {
        document.getElementById('reminderModal').classList.add('hidden');
        document.getElementById('reminderModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    // Close modals when clicking outside
    document.getElementById('statusModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStatusModal();
        }
    });

    document.getElementById('reminderModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReminderModal();
        }
    });

    // Handle escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeStatusModal();
            closeReminderModal();
        }
    });

    // Print functionality
    window.print = function() {
        window.print();
    };
</script>

<style>
    /* Modal animations */
    #statusModal, #reminderModal {
        transition: opacity 0.3s ease;
    }
    
    #statusModal .bg-white, #reminderModal .bg-white {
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
    
    /* Print styles */
    @media print {
        body * {
            visibility: hidden;
        }
        .bg-white, .bg-white * {
            visibility: visible;
        }
        .bg-white {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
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
</style>
@endsection