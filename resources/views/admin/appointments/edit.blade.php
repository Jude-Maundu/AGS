@extends('layouts.dashboard')

@section('title', 'Edit Appointment - AGS')

@section('page-header', 'Edit Appointment')
@section('page-description', 'Update appointment details for #'.$appointment->booking_number)

@section('content')
<div class="space-y-8">
    <!-- Edit Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.appointments.index') }}" class="p-2 bg-white/20 rounded-lg hover:bg-white/30 transition-all">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Edit Appointment</h2>
                        <p class="text-amber-100 text-sm mt-1">Update details for {{ $appointment->booking_number }}</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $appointment->appointment_date?->format('M d, Y') ?? 'N/A' }}
                    </span>
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $appointment->appointment_time }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-8">
            <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST" class="space-y-8" x-data="appointmentEditForm()" x-init="init()">
                @csrf
                @method('PUT')

                <!-- Customer Information (Read-only summary with option to change) -->
                <div class="bg-amber-50 rounded-xl p-6 border border-amber-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Customer Information
                    </h3>
                    
                    <div class="relative" x-data="{ open: false, search: '{{ $appointment->customer->first_name }} {{ $appointment->customer->last_name }}' }">
                        <div class="relative">
                            <input type="text" 
                                   x-model="search"
                                   @focus="open = true"
                                   @click.away="open = false"
                                   @keydown.escape="open = false"
                                   placeholder="Search customer by name, email, or phone..."
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">
                            <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            
                            <!-- Dropdown Results -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute z-50 mt-1 w-full bg-white rounded-xl shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                @foreach($customers as $customer)
                                    <div @click="selectCustomer({{ $customer->id }}, '{{ $customer->first_name }} {{ $customer->last_name }}', {{ json_encode($customer->vehicles) }}); open = false; search = '{{ $customer->first_name }} {{ $customer->last_name }}'" 
                                         class="px-4 py-3 hover:bg-amber-50 cursor-pointer transition-colors {{ $appointment->customer_id == $customer->id ? 'bg-amber-50' : '' }}">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $customer->first_name }} {{ $customer->last_name }}</p>
                                                <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                                            </div>
                                            <p class="text-xs text-gray-400">{{ $customer->phone }}</p>
                                        </div>
                                        @if($appointment->customer_id == $customer->id)
                                            <span class="inline-flex items-center mt-1 text-xs text-amber-600">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Current Customer
                                            </span>
                                        @endif
                                        @if($customer->vehicles->count() > 0)
                                            <p class="text-xs text-gray-500 mt-1">{{ $customer->vehicles->count() }} vehicle(s)</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="customer_id" x-model="selectedCustomerId">
                    
                    @error('customer_id')
                        <p class="text-red-600 text-sm mt-2 flex items-center">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vehicle Selection -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        Vehicle Information
                    </h3>
                    
                    <div x-show="!selectedCustomerId" class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <p>Please select a customer first to view their vehicles</p>
                    </div>
                    
                    <div x-show="selectedCustomerId" x-cloak>
                        <div class="grid grid-cols-1 gap-4">
                            <template x-for="(vehicle, index) in customerVehicles" :key="index">
                                <div @click="selectedVehicleId = vehicle.id" 
                                     class="flex items-center justify-between p-4 border rounded-xl cursor-pointer transition-all"
                                     :class="selectedVehicleId == vehicle.id ? 'border-amber-500 bg-amber-50' : 'border-gray-200 hover:border-amber-300'">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900" x-text="vehicle.registration_number"></p>
                                            <p class="text-sm text-gray-600" x-text="vehicle.make + ' ' + vehicle.model + ' (' + vehicle.year + ')'"></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600" x-text="vehicle.color ? 'Color: ' + vehicle.color : ''"></p>
                                        <p class="text-xs text-gray-500" x-text="vehicle.vin ? 'VIN: ' + vehicle.vin.substring(0, 8) + '...' : ''"></p>
                                    </div>
                                    @if($appointment->vehicle_id == $vehicle->id)
                                        <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                            Current Vehicle
                                        </span>
                                    @endif
                                </div>
                            </template>
                            
                            <div x-show="customerVehicles.length === 0" class="text-center py-6 text-gray-500 border-2 border-dashed border-gray-300 rounded-xl">
                                <p>No vehicles found for this customer</p>
                                <a href="{{ route('admin.vehicles.create') }}" class="text-sm text-amber-600 hover:text-amber-800 font-medium inline-flex items-center mt-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Add Vehicle
                                </a>
                            </div>
                        </div>
                        
                        <input type="hidden" name="vehicle_id" x-model="selectedVehicleId">
                        
                        @error('vehicle_id')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Date and Time Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Schedule
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Date Picker -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Appointment Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="date" 
                                       name="appointment_date" 
                                       x-model="appointmentDate"
                                       @change="checkAvailability"
                                       value="{{ old('appointment_date', $appointment->appointment_date?->format('Y-m-d') ?? '') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('appointment_date') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('appointment_date')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Time Picker -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Appointment Time <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="time" 
                                       name="appointment_time" 
                                       x-model="appointmentTime"
                                       @change="checkAvailability"
                                       value="{{ old('appointment_time', $appointment->appointment_time) }}"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('appointment_time') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            @error('appointment_time')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror

                            <!-- Suggested Time Slots -->
                            <div class="mt-4" x-show="appointmentDate">
                                <p class="text-xs font-medium text-gray-700 mb-2">Available slots:</p>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="slot in availableSlots" :key="slot">
                                        <button type="button"
                                                @click="appointmentTime = slot"
                                                class="px-3 py-1.5 text-sm border rounded-lg transition-all"
                                                :class="appointmentTime === slot ? 'bg-amber-600 text-white border-amber-600' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-amber-50'">
                                            <span x-text="slot"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Estimated Duration -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Estimated Duration (minutes)
                            </label>
                            <div class="relative">
                                <input type="number" 
                                       name="estimated_duration" 
                                       value="{{ old('estimated_duration', $appointment->estimated_duration) }}"
                                       min="15"
                                       step="15"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('estimated_duration') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            @error('estimated_duration')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Service Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Service Type <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="service_type" 
                                       value="{{ old('service_type', $appointment->service_type) }}"
                                       placeholder="e.g., Oil Change, Brake Service"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('service_type') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            @error('service_type')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror

                            <!-- Common Service Types -->
                            <div class="mt-2 flex flex-wrap gap-1">
                                <template x-for="type in commonServiceTypes" :key="type">
                                    <button type="button"
                                            @click="$el.previousElementSibling.value = type"
                                            class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded hover:bg-gray-200">
                                        <span x-text="type"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status and Assignment -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Status & Assignment
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="status" required class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white @error('status') border-red-500 @enderror">
                                    <option value="pending" {{ old('status', $appointment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ old('status', $appointment->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            @error('status')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Assign To -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Assign To
                            </label>
                            <div class="relative">
                                <select name="assigned_to" class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white @error('assigned_to') border-red-500 @enderror">
                                    <option value="">Select Technician</option>
                                    @foreach($technicians ?? [] as $tech)
                                        <option value="{{ $tech->id }}" {{ old('assigned_to', $appointment->assigned_to) == $tech->id ? 'selected' : '' }}>
                                            {{ $tech->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            @error('assigned_to')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Description / Notes
                    </h3>
                    
                    <textarea name="description" 
                              rows="4" 
                              placeholder="Enter any additional details about the service required..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('description') border-red-500 @enderror">{{ old('description', $appointment->description) }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Appointment History -->
                <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Appointment History
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium text-gray-900">{{ $appointment->created_at->format('F d, Y H:i A') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium text-gray-900">{{ $appointment->updated_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @if($appointment->completed_at)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Completed:</span>
                            <span class="font-medium text-green-600">{{ $appointment->completed_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
                        @if($appointment->cancelled_at)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Cancelled:</span>
                            <span class="font-medium text-red-600">{{ $appointment->cancelled_at->format('F d, Y H:i A') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Availability Warning -->
                <div x-show="availabilityMessage" x-transition class="bg-yellow-50 border-l-4 border-yellow-400 rounded-xl p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700" x-text="availabilityMessage"></p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.appointments.index') }}" 
                       class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-xl font-medium hover:from-amber-600 hover:to-amber-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Update Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Danger Zone (Admin only) -->
    @if(auth()->user()->role->name === 'admin')
    <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-2xl border border-red-200 p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-start space-x-4">
                <div class="p-2 bg-red-200 rounded-lg">
                    <svg class="w-5 h-5 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-red-800 mb-1">Danger Zone</h4>
                    <p class="text-sm text-red-700 mb-3">Permanently delete this appointment. This action cannot be undone.</p>
                    <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all text-sm font-medium">
                            Delete Appointment
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-xs text-red-600">
                Booking #: {{ $appointment->booking_number }}
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Tips Card -->
    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 rounded-2xl border border-amber-200 p-6">
        <div class="flex items-start space-x-4">
            <div class="p-2 bg-amber-200 rounded-lg">
                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-amber-800 mb-2">Editing Tips:</h4>
                <ul class="text-sm text-amber-700 space-y-1">
                    <li>• Changing customer will update available vehicles</li>
                    <li>• Current vehicle is highlighted with a badge</li>
                    <li>• Check availability before confirming new time slots</li>
                    <li>• Status changes may trigger notifications to customer</li>
                    <li>• Assignment to technician affects workload view</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js Component -->
<script>
    function appointmentEditForm() {
        return {
            selectedCustomerId: '{{ $appointment->customer_id }}',
            selectedCustomerName: '{{ $appointment->customer->first_name }} {{ $appointment->customer->last_name }}',
            customerVehicles: {!! json_encode($appointment->customer->vehicles) !!},
            selectedVehicleId: '{{ $appointment->vehicle_id }}',
            appointmentDate: '{{ $appointment->appointment_date?->format('Y-m-d') ?? '' }}',
            appointmentTime: '{{ $appointment->appointment_time ?? '' }}',
            availabilityMessage: '',
            commonServiceTypes: ['Oil Change', 'Brake Service', 'Tire Rotation', 'Engine Diagnostic', 'AC Service', 'Wheel Alignment', 'Battery Replacement', 'General Maintenance'],
            availableSlots: ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00'],
            
            selectCustomer(id, name, vehicles) {
                this.selectedCustomerId = id;
                this.selectedCustomerName = name;
                this.customerVehicles = vehicles;
                this.selectedVehicleId = '';
            },
            
            checkAvailability() {
                if (this.appointmentDate && this.appointmentTime) {
                    // Simulate checking availability
                    // In a real app, you'd make an AJAX call to check server
                    const random = Math.random();
                    if (random < 0.3) {
                        this.availabilityMessage = 'This time slot might be busy. Consider selecting another time.';
                    } else {
                        this.availabilityMessage = '';
                    }
                }
            },
            
            init() {
                console.log('Appointment edit form initialized');
            }
        }
    }
</script>
@endsection

@section('extra-css')
<style>
    /* Custom styles for number inputs */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input[type="number"] {
        -moz-appearance: textfield;
    }
    
    /* Conditional field animations */
    [x-show] {
        transition: all 0.3s ease;
    }
    
    [x-cloak] {
        display: none !important;
    }
    
    /* Loading state for form submission */
    form.submitting button[type="submit"] {
        opacity: 0.7;
        cursor: not-allowed;
        position: relative;
        padding-left: 2.5rem;
    }
    
    form.submitting button[type="submit"]::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 1rem;
        height: 1rem;
        border: 2px solid white;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        to { transform: translateY(-50%) rotate(360deg); }
    }
    
    /* Vehicle selection card hover */
    .border {
        transition: all 0.2s ease;
    }
    
    .border:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    /* Current vehicle badge */
    .current-badge {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }
</style>
@endsection

@section('extra-js')
<script>
    // Add loading state on form submission
    document.querySelector('form').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            this.classList.add('submitting');
            submitBtn.disabled = true;
        }
    });

    // Warn before leaving if form is dirty
    let formDirty = false;
    const form = document.querySelector('form');
    const formInputs = form.querySelectorAll('input, select, textarea');
    
    formInputs.forEach(input => {
        input.addEventListener('change', () => {
            formDirty = true;
        });
        input.addEventListener('input', () => {
            formDirty = true;
        });
    });

    window.addEventListener('beforeunload', function(e) {
        if (formDirty) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });

    // Clear dirty flag on form submission
    form.addEventListener('submit', function() {
        formDirty = false;
    });

    // Set min date to today
    const dateInput = document.querySelector('input[name="appointment_date"]');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }

    // Status change confirmation
    const statusSelect = document.querySelector('select[name="status"]');
    if (statusSelect) {
        statusSelect.addEventListener('change', function(e) {
            const originalValue = '{{ $appointment->status }}';
            if (this.value === 'completed' && originalValue !== 'completed') {
                if (!confirm('Marking this appointment as completed will close it. Continue?')) {
                    this.value = originalValue;
                }
            } else if (this.value === 'cancelled' && originalValue !== 'cancelled') {
                if (!confirm('Are you sure you want to cancel this appointment?')) {
                    this.value = originalValue;
                }
            }
        });
    }
</script>
@endsection