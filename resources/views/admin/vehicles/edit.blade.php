@extends('layouts.dashboard')

@section('title', 'Edit Vehicle - AGS')

@section('page-header', 'Edit Vehicle')
@section('page-description', 'Update vehicle information and details')

@section('content')
<div class="space-y-8">
    <!-- Edit Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Edit Vehicle Information</h2>
                        <p class="text-amber-100 text-sm mt-1">Update the details for {{ $vehicle->make }} {{ $vehicle->model }}</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <!-- Status Badge -->
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Vehicle ID: {{ $vehicle->id }}
                    </span>
                    <span class="inline-flex items-center px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Added: {{ $vehicle->created_at->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="p-8">
            <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" class="space-y-8" x-data="vehicleEditForm()">
                @csrf
                @method('PUT')

                <!-- Customer Information Section (Read-only summary) -->
                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Customer Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Customer Select -->
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Select Customer <span class="text-red-500">*</span>
                            </label>
                            <div class="relative" x-data="{ open: false, search: '{{ $vehicle->customer->first_name }} {{ $vehicle->customer->last_name }}' }">
                                <div class="relative">
                                    <input type="text" 
                                           x-model="search"
                                           @focus="open = true"
                                           @click.away="open = false"
                                           @keydown.escape="open = false"
                                           placeholder="Search customer by name or phone..."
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
                                            <div @click="document.getElementById('customer_id_{{ $customer->id }}').click(); open = false; search = '{{ $customer->first_name }} {{ $customer->last_name }}'" 
                                                 class="px-4 py-3 hover:bg-amber-50 cursor-pointer transition-colors {{ $vehicle->customer_id == $customer->id ? 'bg-amber-50' : '' }}">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <p class="font-medium text-gray-900">{{ $customer->first_name }} {{ $customer->last_name }}</p>
                                                        <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                                                    </div>
                                                    <p class="text-xs text-gray-400">{{ $customer->phone }}</p>
                                                </div>
                                                @if($vehicle->customer_id == $customer->id)
                                                    <span class="inline-flex items-center mt-1 text-xs text-amber-600">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Current Owner
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hidden Select -->
                            <select name="customer_id" id="customer_select" class="hidden">
                                @foreach($customers as $customer)
                                    <option id="customer_id_{{ $customer->id }}" value="{{ $customer->id }}" {{ old('customer_id', $vehicle->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->first_name }} {{ $customer->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('customer_id')
                                <p class="text-red-600 text-sm mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Vehicle Details Section -->
                <div class="border border-gray-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        Vehicle Details
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Registration Number -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Registration Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="registration_number" 
                                       value="{{ old('registration_number', $vehicle->registration_number) }}" 
                                       required 
                                       placeholder="e.g., KXX 123A"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('registration_number') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                </svg>
                            </div>
                            @error('registration_number')
                                <p class="text-red-600 text-sm mt-2 flex items-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Make and Model -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Make <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="make" 
                                       value="{{ old('make', $vehicle->make) }}" 
                                       required 
                                       placeholder="e.g., Toyota"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('make') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                </svg>
                            </div>
                            @error('make')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Model <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="model" 
                                       value="{{ old('model', $vehicle->model) }}" 
                                       required 
                                       placeholder="e.g., Corolla"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('model') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                                </svg>
                            </div>
                            @error('model')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Year and Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Year <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="year" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white @error('year') border-red-500 @enderror">
                                    <option value="">Select Year</option>
                                    @for($y = date('Y'); $y >= date('Y')-30; $y--)
                                        <option value="{{ $y }}" {{ old('year', $vehicle->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            @error('year')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vehicle Type <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="vehicle_type" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent appearance-none bg-white @error('vehicle_type') border-red-500 @enderror">
                                    <option value="">Select Type</option>
                                    <option value="sedan" {{ old('vehicle_type', $vehicle->vehicle_type) == 'sedan' ? 'selected' : '' }}>Sedan</option>
                                    <option value="suv" {{ old('vehicle_type', $vehicle->vehicle_type) == 'suv' ? 'selected' : '' }}>SUV</option>
                                    <option value="hatchback" {{ old('vehicle_type', $vehicle->vehicle_type) == 'hatchback' ? 'selected' : '' }}>Hatchback</option>
                                    <option value="truck" {{ old('vehicle_type', $vehicle->vehicle_type) == 'truck' ? 'selected' : '' }}>Truck</option>
                                    <option value="van" {{ old('vehicle_type', $vehicle->vehicle_type) == 'van' ? 'selected' : '' }}>Van</option>
                                    <option value="motorcycle" {{ old('vehicle_type', $vehicle->vehicle_type) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                    <option value="other" {{ old('vehicle_type', $vehicle->vehicle_type) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <svg class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            @error('vehicle_type')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Color and VIN -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Color
                            </label>
                            <div class="relative" x-data="{ color: '{{ old('color', $vehicle->color) }}' }">
                                <input type="text" 
                                       x-model="color"
                                       name="color" 
                                       placeholder="e.g., Silver"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('color') border-red-500 @enderror">
                                <div class="absolute left-3 top-3.5 flex items-center space-x-1">
                                    <div class="w-5 h-5 rounded-full border border-gray-300" :style="{ backgroundColor: color || '#9CA3AF' }"></div>
                                </div>
                            </div>
                            @error('color')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                VIN (Vehicle Identification Number)
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="vin" 
                                       value="{{ old('vin', $vehicle->vin) }}" 
                                       placeholder="17-character VIN"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('vin') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                </svg>
                            </div>
                            @error('vin')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mileage -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Mileage (km)
                            </label>
                            <div class="relative">
                                <input type="number" 
                                       name="mileage" 
                                       value="{{ old('mileage', $vehicle->mileage) }}" 
                                       placeholder="e.g., 50000"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all @error('mileage') border-red-500 @enderror">
                                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="absolute right-3 top-3.5 text-sm text-gray-500">km</span>
                            </div>
                            @error('mileage')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Additional Notes -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Additional Notes
                            </label>
                            <textarea name="notes" 
                                      rows="3" 
                                      placeholder="Any additional information about the vehicle (special modifications, known issues, etc.)"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all">{{ old('notes', $vehicle->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Service History Section (Read-only summary) -->
                @if($vehicle->jobCards && $vehicle->jobCards->count() > 0)
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Service History
                    </h3>
                    
                    <div class="space-y-3">
                        @foreach($vehicle->jobCards->take(3) as $jobCard)
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Job #{{ $jobCard->job_number }}</p>
                                <p class="text-xs text-gray-600">{{ $jobCard->created_at->format('M d, Y') }}</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                @if($jobCard->status == 'completed') bg-green-100 text-green-700
                                @elseif($jobCard->status == 'in-progress') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($jobCard->status) }}
                            </span>
                        </div>
                        @endforeach
                        
                        @if($vehicle->jobCards->count() > 3)
                        <a href="{{ route('admin.jobcards.index', ['vehicle' => $vehicle->id]) }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium inline-flex items-center">
                            View all {{ $vehicle->jobCards->count() }} service records
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.vehicles.index') }}" 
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
                        Update Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Danger Zone Card (for admins/managers only) -->
    @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'manager')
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
                    <p class="text-sm text-red-700 mb-3">Permanently delete this vehicle and all associated records. This action cannot be undone.</p>
                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this vehicle? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all text-sm font-medium">
                            Delete Vehicle
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-xs text-red-600">
                Vehicle ID: {{ $vehicle->id }}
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
                <h4 class="text-sm font-semibold text-amber-800 mb-1">Editing Tips:</h4>
                <ul class="text-sm text-amber-700 space-y-1">
                    <li>• Registration number format: e.g., KXX 123A (Kenyan plates preferred)</li>
                    <li>• VIN is typically 17 characters long and unique to each vehicle</li>
                    <li>• Changing customer will update ownership history</li>
                    <li>• Service records are preserved when updating vehicle details</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js Component -->
<script>
    function vehicleEditForm() {
        return {
            init() {
                // Set initial search value
                const selectedOption = document.querySelector('#customer_select option:checked');
                if (selectedOption) {
                    // Search is already set from x-data
                }
            }
        }
    }
</script>
@endsection

@section('extra-css')
<style>
    /* Custom styles for form elements */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input[type="number"] {
        -moz-appearance: textfield;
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

    /* Highlight current customer */
    .current-customer-badge {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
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

    // VIN validation helper
    const vinInput = document.querySelector('input[name="vin"]');
    if (vinInput) {
        vinInput.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        });
    }

    // Registration number formatting
    const regInput = document.querySelector('input[name="registration_number"]');
    if (regInput) {
        regInput.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase();
        });
    }

    // Auto-save draft functionality
    let formData = {};
    const form = document.querySelector('form');
    
    function saveDraft() {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        localStorage.setItem('vehicleEditFormDraft_{{ $vehicle->id }}', JSON.stringify(data));
    }

    // Auto-save every 30 seconds (optional for edit form)
    // setInterval(saveDraft, 30000);

    // Check for draft on page load
    window.addEventListener('load', function() {
        const draftKey = 'vehicleEditFormDraft_{{ $vehicle->id }}';
        const draft = localStorage.getItem(draftKey);
        if (draft) {
            const data = JSON.parse(draft);
            const hasChanges = Object.keys(data).some(key => {
                const input = document.querySelector(`[name="${key}"]`);
                return input && input.value != data[key];
            });
            
            if (hasChanges && confirm('You have unsaved changes. Would you like to restore them?')) {
                Object.keys(data).forEach(key => {
                    const input = document.querySelector(`[name="${key}"]`);
                    if (input) {
                        input.value = data[key];
                    }
                });
            }
        }
    });

    // Clear draft on successful submission
    form.addEventListener('submit', function() {
        localStorage.removeItem('vehicleEditFormDraft_{{ $vehicle->id }}');
    });

    // Warn before leaving if form is dirty
    let formDirty = false;
    form.addEventListener('input', function() {
        formDirty = true;
    });

    window.addEventListener('beforeunload', function(e) {
        if (formDirty) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
</script>
@endsection