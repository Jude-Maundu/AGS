<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AGS Garage - Professional Garage Management System')</title>
    
    <!-- Tailwind CSS with custom configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'bounce-slow': 'bounce 2s infinite',
                        'slide-in': 'slideIn 0.3s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-out',
                    },
                    keyframes: {
                        slideIn: {
                            '0%': { transform: 'translateX(-10px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Fonts and Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/classic.min.css"/>
    
    <!-- Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/pickr.min.js"></script>
    
    @yield('extra-css')
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        
        /* Loading spinner animation */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        /* Hover lift effect */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Glassmorphism effect */
        .glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8);
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Overlay for Mobile -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 hidden md:hidden transition-opacity" onclick="toggleSidebar()"></div>
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed md:static inset-y-0 left-0 w-72 bg-white shadow-2xl md:shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-30 flex flex-col overflow-hidden">
            <!-- Sidebar Header with Gradient -->
            <div class="relative bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 p-6">
                <!-- Decorative Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <svg class="absolute left-0 top-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 0 L100 0 L100 100 L0 100 Z" fill="url(#grid)" />
                    </svg>
                </div>
                
                <!-- Logo and Brand -->
                <div class="relative flex items-center space-x-3">
                    <div class="bg-white/20 backdrop-blur-lg rounded-xl p-2.5">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white tracking-tight">AGS Garage</h1>
                        <p class="text-xs text-primary-200 mt-0.5">Professional Garage Management</p>
                    </div>
                </div>
                
                <!-- Quick Stats Badge -->
                <div class="relative mt-4 bg-white/10 backdrop-blur-lg rounded-lg p-3">
                    <div class="flex items-center justify-between text-white">
                        <span class="text-sm font-medium">System Status</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-400 text-green-900">
                            <span class="w-1.5 h-1.5 bg-green-900 rounded-full mr-1 animate-pulse"></span>
                            Active
                        </span>
                    </div>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <div>
                            <p class="text-xs text-primary-200">Version</p>
                            <p class="text-sm font-semibold text-white">2.0.0</p>
                        </div>
                        <div>
                            <p class="text-xs text-primary-200">Environment</p>
                            <p class="text-sm font-semibold text-white">{{ app()->environment() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 overflow-y-auto bg-white">
                <div class="space-y-6">
                    @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'manager')
                        <!-- Main Dashboard -->
                        <div>
                            <x-nav-item href="{{ route('admin.dashboard') }}" icon="bi-speedometer2" label="Dashboard" current="{{ Route::currentRouteName() === 'admin.dashboard' }}" />
                        </div>
                        
                        <!-- Management Section -->
                        <div>
                            <x-nav-section title="Management">
                                <x-nav-item href="{{ route('admin.users.index') }}" icon="bi-people" label="Users" current="{{ str_starts_with(Route::currentRouteName(), 'admin.users') }}" />
                                <x-nav-item href="{{ route('admin.customers.index') }}" icon="bi-person-vcard" label="Customers" current="{{ str_starts_with(Route::currentRouteName(), 'admin.customers') }}" />
                                <x-nav-item href="{{ route('admin.vehicles.index') }}" icon="bi-car-front" label="Vehicles" current="{{ str_starts_with(Route::currentRouteName(), 'admin.vehicles') }}" />
                                <x-nav-item href="{{ route('admin.appointments.index') }}" icon="bi-calendar" label="Appointments" current="{{ str_starts_with(Route::currentRouteName(), 'admin.appointments') }}" />
                            </x-nav-section>
                        </div>
                        
                        <!-- Operations Section -->
                        <div>
                            <x-nav-section title="Operations">
                                <x-nav-item href="{{ route('admin.jobcards.index') }}" icon="bi-hammer" label="Job Cards" current="{{ str_starts_with(Route::currentRouteName(), 'admin.jobcards') }}" />
                                <x-nav-item href="{{ route('admin.parts.index') }}" icon="bi-boxes" label="Parts & Inventory" current="{{ str_starts_with(Route::currentRouteName(), 'admin.parts') }}" />
                            </x-nav-section>
                        </div>
                        
                        <!-- Billing Section -->
                        <div>
                            <x-nav-section title="Billing">
                                <x-nav-item href="{{ route('admin.invoices.index') }}" icon="bi-receipt" label="Invoices" current="{{ str_starts_with(Route::currentRouteName(), 'admin.invoices') }}" />
                                <x-nav-item href="{{ route('admin.quotes.index') }}" icon="bi-quote" label="Quotes" current="{{ str_starts_with(Route::currentRouteName(), 'admin.quotes') }}" />
                                <x-nav-item href="{{ route('admin.payments.index') }}" icon="bi-credit-card" label="Payments" current="{{ str_starts_with(Route::currentRouteName(), 'admin.payments') }}" />
                            </x-nav-section>
                        </div>
                        
                    @elseif(auth()->user()->role->name === 'secretary' || auth()->user()->role->name === 'service_advisor' || auth()->user()->role->name === 'cashier')
                        <!-- Secretary/Advisor Dashboard -->
                        <div>
                            <x-nav-item href="{{ route('secretary.dashboard') }}" icon="bi-speedometer2" label="Dashboard" current="{{ Route::currentRouteName() === 'secretary.dashboard' }}" />
                        </div>
                        
                        <!-- Customer Service Section -->
                        <div>
                            <x-nav-section title="Customer Service">
                                <x-nav-item href="{{ route('admin.customers.index') }}" icon="bi-people" label="Customers" current="{{ str_starts_with(Route::currentRouteName(), 'admin.customers') }}" />
                                <x-nav-item href="{{ route('admin.appointments.index') }}" icon="bi-calendar-check" label="Appointments" current="{{ str_starts_with(Route::currentRouteName(), 'admin.appointments') }}" />
                                <x-nav-item href="{{ route('admin.vehicles.index') }}" icon="bi-car-front" label="Vehicles" current="{{ str_starts_with(Route::currentRouteName(), 'admin.vehicles') }}" />
                            </x-nav-section>
                        </div>
                        
                        <!-- Billing Section -->
                        <div>
                            <x-nav-section title="Billing & Quotes">
                                <x-nav-item href="{{ route('admin.quotes.index') }}" icon="bi-quote" label="Quotes" current="{{ str_starts_with(Route::currentRouteName(), 'admin.quotes') }}" />
                                <x-nav-item href="{{ route('admin.invoices.index') }}" icon="bi-receipt" label="Invoices" current="{{ str_starts_with(Route::currentRouteName(), 'admin.invoices') }}" />
                                <x-nav-item href="{{ route('admin.payments.index') }}" icon="bi-credit-card" label="Payments" current="{{ str_starts_with(Route::currentRouteName(), 'admin.payments') }}" />
                            </x-nav-section>
                        </div>
                        
                    @elseif(auth()->user()->role->name === 'mechanic' || auth()->user()->role->name === 'technician')
                        <!-- Mechanic Dashboard -->
                        <div>
                            <x-nav-item href="{{ route('mechanic.dashboard') }}" icon="bi-speedometer2" label="Dashboard" current="{{ Route::currentRouteName() === 'mechanic.dashboard' }}" />
                        </div>
                        
                        <!-- Work Management Section -->
                        <div>
                            <x-nav-section title="Work Management">
                                <x-nav-item href="{{ route('admin.jobcards.index') }}" icon="bi-file-earmark-check" label="Job Cards" current="{{ str_starts_with(Route::currentRouteName(), 'admin.jobcards') }}" />
                                <x-nav-item href="{{ route('admin.parts.index') }}" icon="bi-boxes" label="Parts Used" current="{{ str_starts_with(Route::currentRouteName(), 'admin.parts') }}" />
                                <x-nav-item href="{{ route('admin.inspections.index') }}" icon="bi-clipboard-check" label="Inspections" current="{{ str_starts_with(Route::currentRouteName(), 'admin.inspections') }}" />
                            </x-nav-section>
                        </div>
                        
                        <!-- Time Tracking -->
                        <div>
                            <x-nav-section title="Time Tracking">
                                <x-nav-item href="{{ route('mechanic.timesheet') }}" icon="bi-clock" label="Timesheet" current="{{ str_starts_with(Route::currentRouteName(), 'mechanic.timesheet') }}" />
                                <x-nav-item href="{{ route('mechanic.breaks') }}" icon="bi-cup-hot" label="Breaks" current="{{ str_starts_with(Route::currentRouteName(), 'mechanic.breaks') }}" />
                            </x-nav-section>
                        </div>
                    @endif
                </div>
            </nav>

            <!-- User Profile Section -->
            <div class="relative border-t border-gray-200 bg-gradient-to-r from-gray-50 to-white p-4">
                <!-- Quick Actions Menu -->
                <div class="absolute -top-3 right-4">
                    <button class="bg-white rounded-full p-1.5 shadow-md hover:shadow-lg transition-all hover:scale-110" onclick="toggleQuickMenu()">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </button>
                </div>
                
                <x-profile-card />
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
            <!-- Top Navigation -->
            <header class="bg-white/80 backdrop-blur-lg shadow-sm border-b border-gray-200 sticky top-0 z-10">
                <div class="px-6 py-3 flex items-center justify-between">
                    <!-- Left Section -->
                    <div class="flex items-center space-x-4">
                        <!-- Mobile Menu Button -->
                        <button onclick="toggleSidebar()" class="md:hidden p-2.5 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        
                        <!-- Breadcrumb -->
                        <nav class="hidden md:flex items-center space-x-2 text-sm">
                            <a href="#" class="text-gray-600 hover:text-primary-600">Home</a>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span class="text-gray-900 font-medium">@yield('title', 'Dashboard')</span>
                        </nav>
                    </div>

                    <!-- Right Section -->
                    <div class="flex items-center space-x-3">
                        <!-- Search Bar -->
                        <div class="hidden lg:block relative">
                            <input type="text" 
                                   placeholder="Search..." 
                                   class="w-64 pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all bg-gray-50">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="flex items-center space-x-2">
                            <!-- Notifications -->
                            <button class="relative p-2.5 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all group">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full group-hover:animate-pulse"></span>
                            </button>
                            
                            <!-- Messages -->
                            <button class="relative p-2.5 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                            </button>
                            
                            <!-- Help -->
                            <button class="p-2.5 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Divider -->
                        <div class="w-px h-8 bg-gray-200"></div>

                        <!-- User Menu -->
                        <div class="flex items-center space-x-3" x-data="{ open: false }">
                            <div class="relative">
                                <button @click="open = !open" class="flex items-center space-x-3 hover:bg-gray-50 rounded-xl p-2 transition-all">
                                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <span class="text-white font-bold text-lg">{{ substr(auth()->user()->name, 0, 2) }}</span>
                                    </div>
                                    <div class="hidden lg:block text-left">
                                        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500 flex items-center">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>
                                            {{ ucwords(str_replace('_', ' ', auth()->user()->role->name)) }}
                                        </p>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-500" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                
                                <!-- Dropdown Menu -->
                                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-200 py-2 z-50 animate-fade-in">
                                    <a href="#" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Profile
                                    </a>
                                    <a href="#" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        Settings
                                    </a>
                                    <hr class="my-2 border-gray-100">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gradient-to-br from-gray-50 to-gray-100">
                <div class="p-6 lg:p-8">
                    <!-- Page Header -->
                    @hasSection('page-header')
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">@yield('page-header')</h1>
                            @hasSection('page-description')
                                <p class="text-gray-600 mt-1">@yield('page-description')</p>
                            @endif
                        </div>
                        @hasSection('page-actions')
                            <div class="flex space-x-3">
                                @yield('page-actions')
                            </div>
                        @endif
                    </div>
                    @endif

                    <!-- Alerts and Messages -->
                    @if ($errors->any())
                        <div class="mb-6 animate-slide-in">
                            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-md">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800">There were {{ $errors->count() }} errors with your submission</h3>
                                        <div class="mt-2 text-sm text-red-700">
                                            <ul class="list-disc list-inside">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-6 animate-slide-in">
                            <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 animate-slide-in">
                            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-md">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Main Content -->
                    <div class="animate-fade-in">
                        @yield('content')
                    </div>
                </div>
            </main>
            
            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-6">
                <div class="flex items-center justify-between text-sm text-gray-600">
                    <p>&copy; {{ date('Y') }} AGS Garage. All rights reserved.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="hover:text-primary-600 transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-primary-600 transition-colors">Terms of Service</a>
                        <a href="#" class="hover:text-primary-600 transition-colors">Support</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        function toggleQuickMenu() {
            // Implement quick menu toggle
            console.log('Quick menu toggled');
        }

        // Close sidebar on window resize if open
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+K for search
            if (e.ctrlKey && e.key === 'k') {
                e.preventDefault();
                document.querySelector('input[placeholder="Search..."]')?.focus();
            }
            
            // Esc to close sidebar on mobile
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                if (window.innerWidth < 768 && !sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar();
                }
            }
        });
    </script>

    @yield('extra-js')
</body>
</html>