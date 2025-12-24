<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password - {{ config('app.name', 'Product System') }}</title>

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
        <!-- Left Panel - Forgot Password Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-8">
            <div class="glass-card rounded-2xl p-8 md:p-12 w-full max-w-md animate-fade-in-up">
                <!-- Back Link -->
                <a href="{{ route('login') }}" class="inline-flex items-center text-sm text-gray-400 hover:text-white transition-colors mb-8">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to login
                </a>

                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold mb-2">Forgot Password?</h1>
                    <p class="text-gray-400">No worries, we'll send you reset instructions.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 p-4 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Forgot Password Form -->
                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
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

                    <!-- Submit Button -->
                    <div class="animate-fade-in-up animation-delay-200" style="opacity: 0;">
                        <button
                            type="submit"
                            class="w-full py-3 px-4 btn-glow rounded-lg font-semibold text-white
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                   focus:ring-offset-dark-900"
                        >
                            Send Reset Link
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Panel - Branding/Illustration -->
        <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12 relative overflow-hidden">
            <div class="text-center animate-fade-in-up animation-delay-200" style="opacity: 0;">
                <!-- Lock Illustration -->
                <div class="mb-8 relative">
                    <svg class="w-64 h-64 mx-auto" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Background circles -->
                        <circle cx="100" cy="100" r="80" stroke="url(#grad1)" stroke-width="0.5" opacity="0.3"/>
                        <circle cx="100" cy="100" r="60" stroke="url(#grad1)" stroke-width="0.5" opacity="0.4"/>

                        <!-- Lock body -->
                        <rect x="60" y="90" width="80" height="60" rx="8" fill="url(#grad2)" opacity="0.8"/>
                        <rect x="70" y="100" width="60" height="40" rx="4" fill="#0a0a0a"/>

                        <!-- Lock shackle -->
                        <path d="M75 90 V70 A25 25 0 0 1 125 70 V90" stroke="url(#grad1)" stroke-width="8" fill="none" stroke-linecap="round"/>

                        <!-- Keyhole -->
                        <circle cx="100" cy="115" r="8" fill="url(#grad3)"/>
                        <rect x="97" y="115" width="6" height="15" rx="2" fill="url(#grad3)"/>

                        <!-- Decorative elements -->
                        <circle cx="40" cy="60" r="4" fill="url(#grad2)" opacity="0.5"/>
                        <circle cx="160" cy="140" r="6" fill="url(#grad3)" opacity="0.5"/>
                        <circle cx="150" cy="50" r="3" fill="url(#grad2)" opacity="0.4"/>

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

                <h2 class="text-3xl font-bold mb-4 bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Reset Your Password
                </h2>
                <p class="text-lg text-gray-400 max-w-md mx-auto">
                    Enter your email and we'll send you a link to reset your password.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
