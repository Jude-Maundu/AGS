@extends('layouts.dashboard')
@section('title', 'Edit Job Card - AGS')
@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Edit Job Card</h1>
        <p class="text-gray-600">Update work order details</p>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('admin.jobcards.update', $jobCard) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Job Number *</label>
                    <input type="text" name="job_number" value="{{ old('job_number', $jobCard->job_number) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('job_number') border-red-500 @enderror">
                    @error('job_number')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Vehicle *</label>
                    <select name="vehicle_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('vehicle_id') border-red-500 @enderror">
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $jobCard->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Appointment</label>
                    <select name="appointment_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('appointment_id') border-red-500 @enderror">
                        <option value="">Select Appointment</option>
                        @foreach($appointments as $appointment)
                            <option value="{{ $appointment->id }}" {{ old('appointment_id', $jobCard->appointment_id) == $appointment->id ? 'selected' : '' }}>
                                {{ $appointment->id }} - {{ $appointment->vehicle->registration_number ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                    @error('appointment_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Work Bay</label>
                    <select name="work_bay_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('work_bay_id') border-red-500 @enderror">
                        <option value="">Select Work Bay</option>
                        @foreach($workBays as $bay)
                            <option value="{{ $bay->id }}" {{ old('work_bay_id', $jobCard->work_bay_id) == $bay->id ? 'selected' : '' }}>
                                {{ $bay->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('work_bay_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                        <option value="">Select Status</option>
                        <option value="open" {{ old('status', $jobCard->status) == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in-progress" {{ old('status', $jobCard->status) == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="waiting-parts" {{ old('status', $jobCard->status) == 'waiting-parts' ? 'selected' : '' }}>Waiting Parts</option>
                        <option value="quality-check" {{ old('status', $jobCard->status) == 'quality-check' ? 'selected' : '' }}>Quality Check</option>
                        <option value="completed" {{ old('status', $jobCard->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Hours</label>
                    <input type="number" name="total_hours" value="{{ old('total_hours', $jobCard->total_hours) }}" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('total_hours') border-red-500 @enderror">
                    @error('total_hours')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Customer Complaint</label>
                    <textarea name="customer_complaint" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('customer_complaint') border-red-500 @enderror">{{ old('customer_complaint', $jobCard->customer_complaint) }}</textarea>
                    @error('customer_complaint')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Diagnosis</label>
                    <textarea name="diagnosis" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('diagnosis') border-red-500 @enderror">{{ old('diagnosis', $jobCard->diagnosis) }}</textarea>
                    @error('diagnosis')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Technician Notes</label>
                    <textarea name="technician_notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('technician_notes') border-red-500 @enderror">{{ old('technician_notes', $jobCard->technician_notes) }}</textarea>
                    @error('technician_notes')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Internal Notes</label>
                    <textarea name="internal_notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('internal_notes') border-red-500 @enderror">{{ old('internal_notes', $jobCard->internal_notes) }}</textarea>
                    @error('internal_notes')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700">
                    Update Job Card
                </button>
                <a href="{{ route('admin.jobcards.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg font-medium hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
