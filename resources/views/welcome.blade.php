<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PiliPinas - Your Election Information Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-red-50">
    <!-- Hero Section -->
    <div class="flex flex-col min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="px-4 py-4 mx-auto max-w-7xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">PiliPinas</h1>
                            <p class="text-sm text-gray-600">Election Hub</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ route('candidates.index') }}" class="text-gray-700 transition hover:text-blue-600">Candidates</a>
                            <a href="{{ route('forum.index') }}" class="text-gray-700 transition hover:text-blue-600">Forum</a>
                            <a href="{{ route('dashboard') }}" class="px-6 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 transition hover:text-blue-600">Login</a>
                            <a href="{{ route('register') }}" class="px-6 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Content -->
        <div class="flex items-center flex-1">
            <div class="w-full px-4 py-20 mx-auto max-w-7xl">
                <div class="grid items-center gap-12 md:grid-cols-2">
                    <div>
                        <h2 class="mb-6 text-5xl font-bold text-gray-900">
                            Make Your Voice <span class="text-blue-600">Heard</span>
                        </h2>
                        <p class="mb-8 text-xl text-gray-600">
                            Access comprehensive information about Philippine election candidates. Compare platforms, debate policies, and make informed decisions.
                        </p>
                        <div class="flex gap-4">
                            <a href="{{ route('candidates.index') }}" class="px-8 py-4 text-lg font-semibold text-white transition rounded-lg shadow-lg bg-gradient-to-r from-blue-600 to-red-600 hover:from-blue-700 hover:to-red-700">
                                Browse Candidates
                            </a>
                            <a href="{{ route('forum.index') }}" class="px-8 py-4 text-lg font-semibold text-gray-700 transition bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-100">
                                Join Discussion
                            </a>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="p-8 bg-white shadow-2xl rounded-2xl">
                            <div class="flex items-center mb-6 space-x-4">
                                <div class="p-3 bg-blue-100 rounded-full">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Active Community</h3>
                                    <p class="text-sm text-gray-600">Join thousands discussing politics</p>
                                </div>
                            </div>
                            <div class="flex items-center mb-6 space-x-4">
                                <div class="p-3 bg-red-100 rounded-full">
                                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Complete Profiles</h3>
                                    <p class="text-sm text-gray-600">Detailed candidate information</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="p-3 bg-yellow-100 rounded-full">
                                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Compare & Decide</h3>
                                    <p class="text-sm text-gray-600">Side-by-side comparisons</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-20 bg-white">
            <div class="px-4 mx-auto max-w-7xl">
                <h2 class="mb-4 text-4xl font-bold text-center text-gray-900">Why Choose PiliPinas?</h2>
                <p class="mb-12 text-center text-gray-600">Your trusted source for election information</p>
                
                <div class="grid gap-8 md:grid-cols-3">
                    <div class="text-center">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="mb-2 text-xl font-bold text-gray-900">Comprehensive Info</h3>
                        <p class="text-gray-600">Complete candidate profiles with education, experience, and platform details</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-2 text-xl font-bold text-gray-900">Open Forum</h3>
                        <p class="text-gray-600">Engage in respectful debates and discussions with fellow citizens</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-yellow-100 rounded-full">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-2 text-xl font-bold text-gray-900">Verified Data</h3>
                        <p class="text-gray-600">Admin-verified candidate information for accuracy and reliability</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="py-8 text-white bg-gray-900">
            <div class="px-4 mx-auto text-center max-w-7xl">
                <p>&copy; 2025 PiliPinas. Empowering informed voters.</p>
            </div>
        </footer>
    </div>
</body>
</html>