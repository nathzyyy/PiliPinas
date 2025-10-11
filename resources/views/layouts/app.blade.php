<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PiliPinas') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-red-50">
    
    <!-- Header -->
    <nav class="bg-white shadow-md">
        <div class="flex items-center justify-between px-6 py-4 mx-auto max-w-7xl">
            <!-- Left Logo -->
            <div class="flex items-center space-x-3">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 
                          3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 
                          3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 
                          3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 
                          3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 
                          3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 
                          3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 
                          3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 
                          3.42 3.42 0 013.138-3.138z"></path>
                </svg>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">PiliPinas</h1>
                    <p class="text-sm text-gray-600">Election Hub</p>
                </div>
            </div>

            <!-- Center Navigation -->
            <div class="flex items-center justify-start space-x-20">
                <a href="{{ route('candidates.index') }}" 
                   class="pb-1 font-medium text-gray-800 transition border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600">
                   Candidates
                </a>
                <a href="{{ route('forum.index') }}" 
                   class="pb-1 font-medium text-gray-800 transition border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600">
                   Forum
                </a>
                 <a href="{{ route('forum.index') }}" 
                   class="pb-1 font-medium text-gray-800 transition border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600">
                   About Us
                </a>
                 <a href="{{ route('forum.index') }}" 
                   class="pb-1 font-medium text-gray-800 transition border-b-2 border-transparent hover:text-blue-600 hover:border-blue-600">
                   Contact Us
                </a>
            </div>

            <!-- Right Auth Buttons -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" 
                       class="px-5 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="px-5 py-2 text-white transition bg-red-600 rounded-lg hover:bg-red-700">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="font-medium text-gray-700 transition hover:text-blue-600">
                       Login
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-5 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                       Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-8 text-white bg-gray-900">
        <div class="px-4 mx-auto text-center max-w-7xl">
            <p>&copy; 2025 PiliPinas. Empowering informed voters.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
