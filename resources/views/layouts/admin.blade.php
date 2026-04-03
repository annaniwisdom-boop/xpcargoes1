<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>XP Cargoes Admin - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-blue: #1E3A8A;
            --secondary-blue: #2563EB;
            --cargo-orange: #F97316;
            --dark-grey: #374151;
            --light-bg: #F9FAFB;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        <!-- Admin Navigation -->
        <nav class="bg-[#1E3A8A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center">
                            <svg class="h-8 w-8 text-white" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="white"/>
                                <rect x="25" y="85" width="70" height="10" rx="2" fill="white"/>
                                <circle cx="40" cy="70" r="6" fill="#F97316"/>
                                <circle cx="60" cy="70" r="6" fill="#F97316"/>
                                <circle cx="80" cy="70" r="6" fill="#F97316"/>
                            </svg>
                            <span class="ml-2 text-xl font-bold text-white">XP Cargoes</span>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <span class="text-white text-sm mr-4">Admin Panel</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-white hover:text-gray-200 text-sm">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Admin Sidebar & Content -->
        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-white shadow-lg min-h-screen">
                <div class="p-6">
                    <nav class="space-y-2">
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#2563EB] text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.packages.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.packages.*') ? 'bg-[#2563EB] text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                            Packages
                        </a>
                        <a href="{{ url('/') }}" class="block px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100">
                            View Website
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>