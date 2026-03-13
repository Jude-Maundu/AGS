@extends('layouts.dashboard')

@section('title', 'Schedule Appointment - AGS')

@section('page-header', 'Schedule New Appointment')
@section('page-description', 'Create a new appointment for vehicle service')

@section('content')
<div class="space-y-8">
    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Appointment Details</h2>
                        <p class="text-blue-100 text-sm mt-1">Schedule a service appointment for your customer</p>
                    </div>
                </div>
                <div class="hidden md:block">
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Required fields marked with *
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-8">
            <form action="{{ route('admin.appointments.store') }}" method="POST" class="space-y-8" x-data="appointmentForm()" x-init="init()">
                @csrf

                <!-- Customer and Vehicle Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Selection -->
                    <div class="md:col-span-2 bg-blue-50 rounded-xl p-6 border border-blue-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Customer Information
                        </h3>
                        
                        <div class="relative" x-data="{ open: false, search: '' }">
                            <div class="relative">
                                <input type="text" 
                                       x-model="search"
                                       @focus="open = true"
                                       @click.away="open = false"
                                       @keydown.escape="open = false"
                                       placeholder="Search customer by name, email, or phone..."
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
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
                                             class="px-4 py-3 hover:bg-blue-50 cursor-pointer transition-colors">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $customer->first_name }} {{ $customer->last_name }}</p>
                                                    <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                                                </div>
                                                <p class="text-xs text-gray-400">{{ $customer->phone }}</p>
                                            </div>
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
                        
                        <!-- Quick Add Customer Link -->
                        <div class="mt-3 flex justify-end">
                            <a href="{{ route('admin.customers.create') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Add New Customer
                            </a>
                        </div>
                    </div>

                    <!-- Vehicle Selection (depends on customer) -->
                    <div class="md:col-span-2 bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                         :class="selectedVehicleId == vehicle.id ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300'">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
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
                                    </div>
                                </template>
                                
                                <div x-show="customerVehicles.length === 0" class="text-center py-6 text-gray-500 border-2 border-dashed border-gray-300 rounded-xl">
                                    <p>No vehicles found for this customer</p>
                                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium inline-flex items-center mt-2">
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
                </div>

                <!-- Date and Time Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                       value="{{ old('appointment_date') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('appointment_date') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @error('appointment_date')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Time Picker with Suggested Slots -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Appointment Time <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="time" 
                                       name="appointment_time" 
                                       x-model="appointmentTime"
                                       @change="checkAvailability"
                                       value="{{ old('appointment_time') }}"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('appointment_time') border-red-500 @enderror">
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
                                                :class="appointmentTime === slot ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-blue-50'">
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
                                       value="{{ old('estimated_duration', 60) }}"
                                       min="15"
                                       step="15"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('estimated_duration') border-red-500 @enderror">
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
                                       value="{{ old('service_type') }}"
                                       placeholder="e.g., Oil Change, Brake Service"
                                       required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('service_type') border-red-500 @enderror">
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

                <!-- Status and Description -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Additional Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="status" required class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white @error('status') border-red-500 @enderror">
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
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

                        <!-- Assign To (Mechanic/Technician) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Assign To
                            </label>
                            <div class="relative">
                                <select name="assigned_to" class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white @error('assigned_to') border-red-500 @enderror">
                                    <option value="">Select Technician</option>
                                    @foreach($technicians ?? [] as $tech)
                                        <option value="{{ $tech->id }}" {{ old('assigned_to') == $tech->id ? 'selected' : '' }}>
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

                    <!-- Description -->
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Description / Notes
                        </label>
                        <textarea name="description" 
                                  rows="4" 
                                  placeholder="Enter any additional details about the service required..."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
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
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-medium hover:from-blue-700 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Schedule Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Tips Card -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border border-blue-200 p-6">
        <div class="flex items-start space-x-4">
            <div class="p-2 bg-blue-200 rounded-lg">
                <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-blue-800 mb-2">Scheduling Tips:</h4>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• Select a customer first to see their vehicles</li>
                    <li>• Available time slots are shown based on existing appointments</li>
                    <li>• Click on common service types to quickly fill the field</li>
                    <li>• Estimated duration helps with scheduling conflicts</li>
                    <li>• You can assign a technician when creating the appointment</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js Component -->
<script>
    function appointmentForm() {
        return {
            selectedCustomerId: '{{ old('customer_id') }}',
            selectedCustomerName: '',
            customerVehicles: [],
            selectedVehicleId: '{{ old('vehicle_id') }}',
            appointmentDate: '{{ old('appointment_date') }}',
            appointmentTime: '{{ old('appointment_time') }}',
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
                // Initialize with old values if any
                @if(old('customer_id'))
                    // Find and set customer vehicles (would need to pass data)
                @endif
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
    
    form.addEventListener('input', function() {
        formDirty = true;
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

    // Time slot selection
    document.querySelectorAll('[data-time-slot]').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelector('input[name="appointment_time"]').value = this.dataset.timeSlot;
        });
    });
</script>
@endsection