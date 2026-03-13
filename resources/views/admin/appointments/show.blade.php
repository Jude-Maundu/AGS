@extends('layouts.dashboard')
@section('title', 'Appointment Details - AGS')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Appointment Details</h1>
            <p class="text-gray-600">{{ $appointment->appointment_date->format('M d, Y') }} at {{ $appointment->appointment_time }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="px-6 py-3 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700">
                Edit
            </a>
            <a href="{{ route('admin.appointments.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-400">
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Appointment Information</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Customer</p>
                            <p class="text-lg font-medium text-gray-900">{{ $appointment->customer->first_name }} {{ $appointment->customer->last_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Vehicle</p>
                            <p class="text-lg font-medium text-gray-900">{{ $appointment->vehicle->registration_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Service Type</p>
                            <p class="text-lg font-medium text-gray-900">{{ $appointment->service_type }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="text-lg font-medium">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">{{ ucfirst($appointment->status) }}</span>
                            </p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">Description</p>
                            <p class="text-lg font-medium text-gray-900">{{ $appointment->description ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-center bg-red-600 text-white rounded-lg font-medium hover:bg-red-700">
                        Delete Appointment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
