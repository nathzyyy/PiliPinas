@extends('layouts.app')

@section('content')
<div class="px-4 py-8 mx-auto max-w-7xl">
    <div class="overflow-hidden bg-white shadow-lg rounded-2xl">
        <div class="flex items-center justify-between p-8 text-white bg-gradient-to-r from-blue-600 to-red-600">
            <div class="flex items-center space-x-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                </svg>
                <h1 class="text-3xl font-bold">Candidate Comparison</h1>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                @foreach($candidates as $index => $candidate)
                    <div class="{{ $index === 0 ? 'md:border-r md:pr-8' : 'md:pl-8' }}">
                        <div class="flex flex-col items-center mb-6">
                            @if($candidate->image)
                                <img src="{{ Storage::url($candidate->image) }}" alt="{{ $candidate->name }}" class="object-cover w-32 h-32 mb-4 border-4 border-gray-200 rounded-full">
                            @else
                                <div class="flex items-center justify-center w-32 h-32 mb-4 bg-gray-200 border-4 border-gray-200 rounded-full">
                                    <span class="text-4xl font-bold text-gray-500">{{ substr($candidate->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <h2 class="text-2xl font-bold text-gray-900">{{ $candidate->name }}</h2>
                            <p class="text-lg text-blue-600">{{ $candidate->position }}</p>
                            <p class="text-gray-600">{{ $candidate->party }}</p>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <h3 class="mb-2 font-bold text-gray-900">Age</h3>
                                <p class="text-gray-700">{{ $candidate->age }} years old</p>
                            </div>

                            <div>
                                <h3 class="mb-2 font-bold text-gray-900">Education</h3>
                                <p class="text-sm text-gray-700">{{ $candidate->education }}</p>
                            </div>

                            <div>
                                <h3 class="mb-2 font-bold text-gray-900">Experience</h3>
                                <p class="text-sm text-gray-700">{{ $candidate->experience }}</p>
                            </div>

                            <div>
                                <h3 class="mb-2 font-bold text-gray-900">Platform</h3>
                                <ul class="space-y-1">
                                   @foreach(is_array($candidate->platform) ? $candidate->platform : json_decode($candidate->platform, true) ?? [] as $platform)
                                   <li class="text-sm text-gray-700">• {{ $platform }}</li>
                                   @endforeach
                                </ul>
                            </div>

                            <div>
                                <h3 class="mb-2 font-bold text-gray-900">Key Achievements</h3>
                                <ul class="space-y-1">
                                   @foreach(is_array($candidate->achievements) ? $candidate->achievements : json_decode($candidate->achievements, true) ?? [] as $achievement)
                                        <li class="text-sm text-gray-700">• {{ $achievement }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('candidates.index') }}" class="inline-block px-6 py-3 text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                    ← Back to All Candidates
                </a>
            </div>
        </div>
    </div>
</div>
@endsection