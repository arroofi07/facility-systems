<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'School Facilities') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-dark-900 text-white antialiased overflow-x-hidden">
    <!-- Noise texture overlay -->
    <div class="noise-overlay"></div>

    <!-- Gradient glow orbs - Green theme -->
    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2" style="background: radial-gradient(circle, rgba(16, 185, 129, 0.4) 0%, transparent 70%);"></div>
    <div class="glow-orb glow-orb-3" style="background: radial-gradient(circle, rgba(20, 184, 166, 0.3) 0%, transparent 70%);"></div>

    <!-- Grid background -->
    <div class="fixed inset-0 grid-bg"></div>

    <!-- Main container -->
    <div class="relative z-10 min-h-full">
        <!-- Navigation -->
        <nav class="glass-card border-b border-white/10 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('dashboard') }}" class="text-xl font-bold bg-gradient-to-r from-indigo-400 via-emerald-400 to-teal-400 bg-clip-text text-transparent">
                            School Facilities
                        </a>

                        <!-- Navigation Links -->
                        <div class="hidden md:flex items-center space-x-1">
                            <a href="{{ route('dashboard') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('facilities.index') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('facilities.*') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Facilities
                            </a>
                            <a href="{{ route('facilities.scanner') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('scanner') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Scanner
                            </a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('categories.index') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('categories.*') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Categories
                            </a>
                            <a href="{{ route('locations.index') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('locations.*') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Locations
                            </a>
                            <a href="{{ route('users.index') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Users
                            </a>
                            <a href="{{ route('login-activities.index') }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('login-activities.*') ? 'bg-white/10 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Login History
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 text-xs rounded-full {{ auth()->user()->role->badgeClass() }}">
                                {{ auth()->user()->role->label() }}
                            </span>
                            <span class="text-gray-400 text-sm">{{ Auth::user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white
                                       bg-dark-700 hover:bg-dark-600 rounded-lg transition-colors
                                       border border-gray-700 hover:border-gray-600">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div class="md:hidden border-t border-white/10 px-4 py-2">
                <div class="flex space-x-2 overflow-x-auto">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Dashboard</a>
                    <a href="{{ route('facilities.index') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('facilities.*') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Facilities</a>
                    <a href="{{ route('facilities.scanner') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('scanner') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Scanner</a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('categories.index') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('categories.*') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Categories</a>
                    <a href="{{ route('locations.index') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('locations.*') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Locations</a>
                    <a href="{{ route('users.index') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('users.*') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Users</a>
                    <a href="{{ route('login-activities.index') }}" class="px-3 py-2 rounded-lg text-sm whitespace-nowrap {{ request()->routeIs('login-activities.*') ? 'bg-white/10 text-white' : 'text-gray-400' }}">Login History</a>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-500/20 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        </div>
        @endif

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
