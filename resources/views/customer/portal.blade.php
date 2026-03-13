@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <h1 class="text-2xl font-bold text-blue-600">AGS Customer Portal</h1>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-gray-900">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome, {{ auth()->user()->name }}!</h2>
            <p class="text-gray-600">Here you can manage your vehicles, appointments, and view your service history.</p>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- My Vehicles Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                            🚗
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-lg font-medium text-gray-900">My Vehicles</h3>
                        <p class="mt-2 text-sm text-gray-500">View and manage your registered vehicles</p>
                    </div>
                </div>
            </div>

            <!-- My Appointments Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-500 text-white">
                            📅
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-lg font-medium text-gray-900">My Appointments</h3>
                        <p class="mt-2 text-sm text-gray-500">Schedule and manage service appointments</p>
                    </div>
                </div>
            </div>

            <!-- Service History Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-purple-500 text-white">
                            📋
                        </div>
                    </div>
                    <div class="ml-5">
                        <h3 class="text-lg font-medium text-gray-900">Service History</h3>
                        <p class="mt-2 text-sm text-gray-500">View your past service records</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="mt-6 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Activity</h3>
            <div class="text-center text-gray-500 py-8">
                <p>No recent activity to display</p>
            </div>
        </div>
    </div>
</div>
@endsection
