<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Product System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-dark-900 text-white antialiased overflow-hidden">
    <!-- Noise texture overlay -->
    <div class="noise-overlay"></div>

    <!-- Gradient glow orbs -->
    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2"></div>
    <div class="glow-orb glow-orb-3"></div>

    <!-- Grid background -->
    <div class="fixed inset-0 grid-bg"></div>

    <!-- Main container -->
    <div class="relative z-10 min-h-full flex">
        <!-- Left Panel - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-8">
            <div class="glass-card rounded-2xl p-8 md:p-12 w-full max-w-md animate-fade-in-up">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold mb-2">Sign In</h1>
                    <p class="text-gray-400">Welcome back! Please enter your details.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 p-4 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div class="animate-fade-in-up animation-delay-100" style="opacity: 0;">
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                            Email address
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="w-full px-4 py-3 bg-dark-700 border border-gray-700 rounded-lg
                                   text-white placeholder-gray-500
                                   focus:outline-none input-glow focus:border-indigo-500
                                   transition-all duration-300"
                            placeholder="name@example.com"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="animate-fade-in-up animation-delay-200" style="opacity: 0;">
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="w-full px-4 py-3 bg-dark-700 border border-gray-700 rounded-lg
                                   text-white placeholder-gray-500
                                   focus:outline-none input-glow focus:border-indigo-500
                                   transition-all duration-300"
                            placeholder="Enter your password"
                        >
                        @error('password')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between animate-fade-in-up animation-delay-300" style="opacity: 0;">
                        <label class="flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 bg-dark-700 border-gray-600 rounded
                                       text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0
                                       cursor-pointer"
                            >
                            <span class="ml-2 text-sm text-gray-400">Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <div class="animate-fade-in-up animation-delay-400" style="opacity: 0;">
                        <button
                            type="submit"
                            class="w-full py-3 px-4 btn-glow rounded-lg font-semibold text-white
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                   focus:ring-offset-dark-900"
                        >
                            Sign In
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Panel - Branding/Illustration -->
        <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12 relative overflow-hidden">
            <div class="text-center animate-fade-in-up animation-delay-200" style="opacity: 0;">
                <!-- Abstract Illustration -->
                <div class="mb-8 relative">
                    <svg class="w-64 h-64 mx-auto" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Background circles -->
                        <circle cx="100" cy="100" r="80" stroke="url(#grad1)" stroke-width="0.5" opacity="0.3"/>
                        <circle cx="100" cy="100" r="60" stroke="url(#grad1)" stroke-width="0.5" opacity="0.4"/>
                        <circle cx="100" cy="100" r="40" stroke="url(#grad1)" stroke-width="0.5" opacity="0.5"/>

                        <!-- Animated rotating element -->
                        <g class="origin-center" style="animation: spin 20s linear infinite;">
                            <circle cx="100" cy="30" r="8" fill="url(#grad2)"/>
                            <circle cx="170" cy="100" r="6" fill="url(#grad3)"/>
                            <circle cx="100" cy="170" r="10" fill="url(#grad2)"/>
                            <circle cx="30" cy="100" r="5" fill="url(#grad3)"/>
                        </g>

                        <!-- Center element -->
                        <circle cx="100" cy="100" r="25" fill="url(#grad2)" opacity="0.8"/>
                        <circle cx="100" cy="100" r="15" fill="#0a0a0a"/>

                        <!-- Decorative lines -->
                        <path d="M100 20 L100 40" stroke="url(#grad1)" stroke-width="2" stroke-linecap="round"/>
                        <path d="M100 160 L100 180" stroke="url(#grad1)" stroke-width="2" stroke-linecap="round"/>
                        <path d="M20 100 L40 100" stroke="url(#grad1)" stroke-width="2" stroke-linecap="round"/>
                        <path d="M160 100 L180 100" stroke="url(#grad1)" stroke-width="2" stroke-linecap="round"/>

                        <!-- Gradients -->
                        <defs>
                            <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#6366f1"/>
                                <stop offset="50%" style="stop-color:#8b5cf6"/>
                                <stop offset="100%" style="stop-color:#ec4899"/>
                            </linearGradient>
                            <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#6366f1"/>
                                <stop offset="100%" style="stop-color:#8b5cf6"/>
                            </linearGradient>
                            <linearGradient id="grad3" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#8b5cf6"/>
                                <stop offset="100%" style="stop-color:#ec4899"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <h2 class="text-4xl font-bold mb-4 bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                    {{ config('app.name', 'Product System') }}
                </h2>
                <p class="text-xl text-gray-400 max-w-md mx-auto mb-12">
                    Manage your products with ease. Powerful, intuitive, and beautiful.
                </p>

                <!-- Feature highlights -->
                <div class="grid grid-cols-2 gap-6 text-left max-w-sm mx-auto">
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-indigo-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">Easy Management</p>
                            <p class="text-xs text-gray-500">Intuitive interface</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">Secure</p>
                            <p class="text-xs text-gray-500">Enterprise grade</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-pink-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">Fast</p>
                            <p class="text-xs text-gray-500">Lightning speed</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-indigo-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">Analytics</p>
                            <p class="text-xs text-gray-500">Detailed insights</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</body>
</html>
