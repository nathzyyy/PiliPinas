<nav class="text-white shadow-lg bg-gradient-to-r from-blue-600 to-red-600">
    <div class="flex items-center justify-between px-6 py-4 mx-auto max-w-7xl">
        <h1 class="text-2xl font-bold">PiliPinas</h1>

        <div class="space-x-6">
            <a href="{{ url('/') }}" class="hover:text-gray-200">Home</a>
            <a href="{{ route('candidates.index') }}" class="hover:text-gray-200">Candidates</a>
            <a href="{{ url('/forum') }}" class="hover:text-gray-200">Forum</a>
            <a href="{{ url('/about') }}" class="hover:text-gray-200">About Us</a>
        </div>
    </div>
</nav>
