@extends('layouts.dashboard')

@section('title', 'Secretary Dashboard - AGS')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome! Here's your workflow summary for today.</p>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card 
            title="Today's Appointments" 
            :value="$stats['appointments_today']" 
            icon="bi-calendar-check" 
            bgColor="blue" 
        />
        <x-stat-card 
            title="Pending Quotes" 
            :value="$stats['pending_quotes']" 
            icon="bi-quote" 
            bgColor="cyan" 
        />
        <x-stat-card 
            title="Pending Invoices" 
            :value="$stats['pending_invoices']" 
            icon="bi-receipt" 
            bgColor="purple" 
        />
        <x-stat-card 
            title="This Month Revenue" 
            value="Ksh {{ number_format($stats['this_month_revenue'], 0) }}" 
            icon="bi-currency-dollar" 
            bgColor="green" 
        />
    </div>

    <!-- Second Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card 
            title="Total Customers" 
            :value="$stats['total_customers']" 
            icon="bi-people" 
            bgColor="indigo" 
        />
        <x-stat-card 
            title="Confirmed Appointments" 
            :value="$stats['confirmed_appointments']" 
            icon="bi-check-circle" 
            bgColor="green" 
        />
        <x-stat-card 
            title="Overdue Invoices" 
            :value="$stats['overdue_invoices']" 
            icon="bi-exclamation-circle" 
            bgColor="red" 
            trend="-15"
            trendColor="green"
        />
        <x-stat-card 
            title="This Month Payments" 
            :value="$stats['this_month_payments']" 
            icon="bi-credit-card" 
            bgColor="orange" 
        />
    </div>

    <!-- Today's Appointments and Pending Quotes -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Today's Appointments -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Today's Appointments</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Booking #</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Customer</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Vehicle</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($todayAppointments as $appt)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $appt['booking_number'] }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $appt['customer']['user']['name'] }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $appt['vehicle']['make'] }} {{ $appt['vehicle']['model'] }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt['appointment_time'])->format('H:i') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($appt['status']) {
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                        'in-progress' => 'bg-purple-100 text-purple-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    } }}">
                                        {{ ucfirst($appt['status']) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <button class="text-blue-600 hover:text-blue-900 font-medium">View</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">No appointments scheduled for today</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="space-y-6">
            <!-- Pending Quotes Quick View -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-gray-900 mb-4">Pending Quotes</h3>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @forelse($pendingQuotes as $quote)
                        <div class="p-3 bg-orange-50 border-l-4 border-orange-500 rounded">
                            <p class="text-sm font-medium text-gray-900">{{ $quote['quote_number'] }}</p>
                            <p class="text-xs text-gray-600">{{ $quote['customer']['user']['name'] }}</p>
                            <p class="text-sm font-bold text-orange-600 mt-1">Ksh {{ number_format($quote['total_amount'], 0) }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center py-4">No pending quotes</p>
                    @endforelse
                </div>
            </div>

            <!-- Overdue Invoices -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-gray-900 mb-4">Overdue Invoices</h3>
                @if($stats['overdue_invoices'] > 0)
                    <div class="p-4 bg-red-50 border border-red-200 rounded">
                        <p class="text-2xl font-bold text-red-600">{{ $stats['overdue_invoices'] }}</p>
                        <p class="text-sm text-red-700 mt-1">Requires attention</p>
                    </div>
                @else
                    <div class="p-4 bg-green-50 border border-green-200 rounded">
                        <p class="text-green-700 text-sm">All invoices are up to date</p>
                    </div>
                @endif
            </div>

            <!-- Payment Collection Widget -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-gray-900 mb-4">Quick Payment Collection</h3>
                <div class="space-y-3">
                    <p class="text-sm text-gray-600 mb-4">
                        <span class="block font-semibold text-gray-900">Pending Payments</span>
                        <span class="block text-2xl font-bold text-red-600 mt-1">{{ $stats['pending_invoices'] ?? 0 }}</span>
                        <span class="text-xs text-gray-500">Invoices awaiting payment</span>
                    </p>
                    <a href="{{ route('admin.invoices.index') }}" class="block w-full bg-gradient-to-r from-green-500 to-green-600 text-white text-center font-semibold py-2 rounded-lg hover:from-green-600 hover:to-green-700 transition">
                        Collect Payments
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Appointment Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Appointment Status Distribution</h2>
            <canvas id="appointmentStatusChart" height="300"></canvas>
        </div>

        <!-- Invoice Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Invoice Status Distribution</h2>
            <canvas id="invoiceStatusChart" height="300"></canvas>
        </div>
    </div>

    <!-- Daily Trends -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Daily Appointments -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Daily Appointments (Last 30 Days)</h2>
            <canvas id="dailyAppointmentsChart" height="300"></canvas>
        </div>

        <!-- Daily Revenue -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Daily Revenue (Last 30 Days)</h2>
            <canvas id="dailyRevenueChart" height="300"></canvas>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Upcoming Appointments</h2>
        <div class="space-y-3 max-h-96 overflow-y-auto">
            @forelse($upcomingAppointments as $appt)
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">{{ $appt['customer']['user']['name'] }}</p>
                        <p class="text-sm text-gray-600">{{ $appt['vehicle']['make'] }} {{ $appt['vehicle']['model'] }} - {{ $appt['vehicle']['registration_number'] }}</p>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="bi bi-calendar-event"></i>
                            {{ \Carbon\Carbon::parse($appt['appointment_date'])->format('M d, Y H:i') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ match($appt['status']) {
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'confirmed' => 'bg-blue-100 text-blue-800',
                            'in-progress' => 'bg-purple-100 text-purple-800',
                            'completed' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                        } }}">
                            {{ ucfirst($appt['status']) }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-8">No upcoming appointments</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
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
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Invoice Status Chart
    const invoiceStatusCtx = document.getElementById('invoiceStatusChart').getContext('2d');
    new Chart(invoiceStatusCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(@json($charts['invoice_status'])),
            datasets: [{
                label: 'Count',
                data: Object.values(@json($charts['invoice_status'])),
                backgroundColor: [
                    '#3B82F6',
                    '#8B5CF6',
                    '#FBBF24',
                    '#10B981',
                    '#EF4444',
                    '#6B7280',
                ]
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
                }
            }
        }
    });

    // Daily Appointments Chart
    const dailyAppointmentsCtx = document.getElementById('dailyAppointmentsChart').getContext('2d');
    new Chart(dailyAppointmentsCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_appointments'])),
            datasets: [{
                label: 'Appointments',
                data: @json(array_values($charts['daily_appointments'])),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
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
                }
            }
        }
    });

    // Daily Revenue Chart
    const dailyRevenueCtx = document.getElementById('dailyRevenueChart').getContext('2d');
    new Chart(dailyRevenueCtx, {
        type: 'line',
        data: {
            labels: @json(array_keys($charts['daily_revenue'])),
            datasets: [{
                label: 'Revenue',
                data: @json(array_values($charts['daily_revenue'])),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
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
                }
            }
        }
    });
</script>
@endsection
