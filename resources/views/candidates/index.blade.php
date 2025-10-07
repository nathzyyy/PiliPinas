@extends('layouts.app')

@section('content')
<div class="px-4 py-8 mx-auto max-w-7xl">
    <!-- Search and Filter -->
    <div class="p-6 mb-8 bg-white shadow-md rounded-xl">
        <form method="GET" action="{{ route('candidates.index') }}" class="flex flex-col gap-4 md:flex-row">
            <div class="relative flex-1">
                <svg class="absolute w-5 h-5 text-gray-400 transform -translate-y-1/2 left-3 top-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Search candidates or parties..." 
                    class="w-full py-3 pl-10 pr-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <div class="flex gap-2">
                <button type="submit" name="position" value="all" class="px-4 py-3 rounded-lg font-medium transition {{ request('position', 'all') == 'all' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    All
                </button>
                <button type="submit" name="position" value="President" class="px-4 py-3 rounded-lg font-medium transition {{ request('position') == 'President' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    President
                </button>
                <button type="submit" name="position" value="Vice President" class="px-4 py-3 rounded-lg font-medium transition {{ request('position') == 'Vice President' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Vice President
                </button>
                <button type="submit" name="position" value="Senator" class="px-4 py-3 rounded-lg font-medium transition {{ request('position') == 'Senator' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Senator
                </button>
            </div>
        </form>
    </div>

    <!-- Compare Mode Toggle -->
    <div class="mb-8">
        <button id="toggleCompare" class="flex items-center px-6 py-3 space-x-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
            </svg>
            <span>Compare Candidates</span>
        </button>
    </div>

    <!-- Compare Form -->
    <form id="compareForm" method="GET" action="{{ route('candidates.compare') }}" class="hidden p-6 mb-8 border-2 border-yellow-400 bg-yellow-50 rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                </svg>
                <div>
                    <p class="font-semibold text-gray-900">Compare Mode Active</p>
                    <p class="text-sm text-gray-600">Select exactly 2 candidates to compare</p>
                </div>
            </div>
            <button type="submit" class="px-6 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                View Comparison
            </button>
        </div>
        <div id="selectedCandidates" class="text-sm text-gray-700"></div>
    </form>

    <!-- Candidates Grid -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($candidates as $candidate)
            <div class="flex flex-col overflow-hidden transition bg-white shadow-md rounded-xl hover:shadow-xl candidate-card" data-id="{{ $candidate->id }}">
                <div class="h-2 bg-gradient-to-r from-blue-500 to-red-500"></div>
                <div class="flex flex-col flex-grow p-6">
                    <div class="flex items-start justify-between mb-4">
                        @if($candidate->image)
                            <img src="{{ Storage::url($candidate->image) }}" alt="{{ $candidate->name }}" class="object-cover w-20 h-20 border-4 border-gray-200 rounded-full">
                        @else
                            <div class="flex items-center justify-center w-20 h-20 bg-gray-200 border-4 border-gray-200 rounded-full">
                                <span class="text-2xl font-bold text-gray-500">{{ substr($candidate->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <input type="checkbox" name="candidates[]" value="{{ $candidate->id }}" form="compareForm" class="hidden w-5 h-5 text-blue-600 rounded compare-checkbox">
                    </div>
                    <h3 class="mb-1 text-xl font-bold text-gray-900">{{ $candidate->name }}</h3>
                    <p class="mb-2 font-medium text-blue-600">{{ $candidate->position }}</p>
                    <p class="mb-4 text-sm text-gray-600">{{ $candidate->party }}</p>
                    
                    <div class="mb-4 space-y-2">
                        <div class="flex items-center text-sm text-gray-700">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span>Age: {{ $candidate->age }}</span>
                        </div>
                        <div class="flex items-start text-sm text-gray-700">
                            <svg class="w-4 h-4 mr-2 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="line-clamp-2">{{ $candidate->education }}</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="mb-2 text-xs font-semibold text-gray-500 uppercase">Key Platform</p>
                        <ul class="space-y-1 list-disc list-inside">
                            @foreach(array_slice(is_array($candidate->platform) ? $candidate->platform : json_decode($candidate->platform, true) ?? [], 0, 3) as $platform)
                                <li>{{ $platform }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Keep button aligned -->
                    <div class="mt-auto">
                        <a href="{{ route('candidates.show', $candidate) }}" 
                           class="block w-full py-2 text-center text-white transition rounded-lg bg-gradient-to-r from-blue-600 to-red-600 hover:from-blue-700 hover:to-red-700">
                            View Full Profile
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-12 text-center col-span-full">
                <p class="text-lg text-gray-500">No candidates found.</p>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    const toggleBtn = document.getElementById('toggleCompare');
    const compareForm = document.getElementById('compareForm');
    const checkboxes = document.querySelectorAll('.compare-checkbox');
    const selectedDiv = document.getElementById('selectedCandidates');
    let compareMode = false;

    toggleBtn.addEventListener('click', () => {
        compareMode = !compareMode;
        compareForm.classList.toggle('hidden');
        
        checkboxes.forEach(cb => {
            cb.classList.toggle('hidden');
            if (!compareMode) cb.checked = false;
        });
        
        updateSelectedDisplay();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            const checked = document.querySelectorAll('.compare-checkbox:checked');
            if (checked.length > 2) {
                cb.checked = false;
                alert('You can only select 2 candidates to compare');
            }
            updateSelectedDisplay();
        });
    });

    function updateSelectedDisplay() {
        const checked = document.querySelectorAll('.compare-checkbox:checked');
        selectedDiv.textContent = `Selected: ${checked.length}/2 candidates`;
    }
</script>
@endpush
@endsection
