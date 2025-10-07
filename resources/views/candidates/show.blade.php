@extends('layouts.app')

@section('content')
<div class="max-w-4xl px-4 py-8 mx-auto">
    <div class="overflow-hidden bg-white shadow-lg rounded-2xl">
        <div class="p-8 text-white bg-gradient-to-r from-blue-600 to-red-600">
            <h1 class="text-3xl font-bold">Candidate Profile</h1>
        </div>

        <div class="p-8">
            <div class="flex items-start gap-6 mb-8">
                @if($candidate->image)
                    <img src="{{ Storage::url($candidate->image) }}" 
                         alt="{{ $candidate->name }}" 
                         class="object-cover w-32 h-32 border-4 border-gray-200 rounded-full">
                @else
                    <div class="flex items-center justify-center w-32 h-32 bg-gray-200 border-4 border-gray-200 rounded-full">
                        <span class="text-4xl font-bold text-gray-500">{{ substr($candidate->name, 0, 1) }}</span>
                    </div>
                @endif

                <div class="flex-1">
                    <h2 class="mb-2 text-3xl font-bold text-gray-900">{{ $candidate->name }}</h2>
                    <p class="mb-2 text-xl font-medium text-blue-600">{{ $candidate->position }}</p>
                    <p class="mb-2 text-gray-600">{{ $candidate->party }}</p>
                    <p class="text-gray-700">Age: {{ $candidate->age }}</p>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Education --}}
                <div>
                    <h3 class="flex items-center mb-3 text-lg font-bold text-gray-900">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Education
                    </h3>
                    <p class="text-gray-700">{{ $candidate->education ?? 'N/A' }}</p>
                </div>

                {{-- Experience --}}
                <div>
                    <h3 class="flex items-center mb-3 text-lg font-bold text-gray-900">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Experience
                    </h3>
                    <p class="text-gray-700">{{ $candidate->experience ?? 'N/A' }}</p>
                </div>

                {{-- Platform & Priorities --}}
                <div>
                    <h3 class="flex items-center mb-3 text-lg font-bold text-gray-900">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Platform & Priorities
                    </h3>
                    <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                        @if(is_array($candidate->platform))
                            @foreach($candidate->platform as $platform)
                                <div class="p-3 text-sm text-gray-800 border border-blue-200 rounded-lg bg-blue-50">
                                    {{ $platform }}
                                </div>
                            @endforeach
                        @else
                            <p class="italic text-gray-500">No platform data available.</p>
                        @endif
                    </div>
                </div>

                {{-- Key Achievements --}}
                <div>
                    <h3 class="flex items-center mb-3 text-lg font-bold text-gray-900">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        Key Achievements
                    </h3>
                    <ul class="space-y-2">
                        @if(is_array($candidate->achievements))
                            @foreach($candidate->achievements as $achievement)
                                <li class="flex items-start text-gray-700">
                                    <span class="mr-2 text-blue-600">•</span>
                                    <span>{{ $achievement }}</span>
                                </li>
                            @endforeach
                        @else
                            <p class="italic text-gray-500">No achievements listed.</p>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('candidates.index') }}" 
                   class="inline-block px-6 py-3 text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                    ← Back to All Candidates
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
