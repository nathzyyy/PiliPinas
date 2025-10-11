@extends('layouts.app')

@section('content')
<div class="px-4 py-8 mx-auto max-w-7xl">
    <!-- Header -->
    <div class="p-8 mb-8 text-white bg-gradient-to-r from-blue-600 to-red-600 rounded-2xl">
        <h1 class="mb-2 text-4xl font-bold">Community Forum</h1>
        <p class="text-blue-100">Discuss candidates, policies, and make your voice heard</p>
    </div>

    <!-- Categories -->
    <div class="grid gap-6 mb-8">
        @forelse($categories as $category)
            <div class="overflow-hidden transition bg-white shadow-md rounded-xl hover:shadow-lg">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2 space-x-3">
                                <div class="w-3 h-3 rounded-full bg-{{ $category->color }}-500"></div>
                                <h2 class="text-2xl font-bold text-gray-900">
                                    <a href="{{ route('forum.category', $category->slug) }}" class="transition hover:text-blue-600">
                                        {{ $category->name }}
                                    </a>
                                </h2>
                            </div>
                            <p class="mb-4 text-gray-600">{{ $category->description }}</p>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                    </svg>
                                    {{ $category->threads_count }} threads
                                </span>
                            </div>
                        </div>
                        <div class="ml-6">
                            <a href="{{ route('forum.create', $category->slug) }}" class="inline-flex items-center px-4 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                New Thread
                            </a>
                        </div>
                    </div>
                    
                    @if($category->latestThread)
                        <div class="pt-4 mt-4 border-t">
                            <p class="text-sm text-gray-600">
                                Latest: <a href="{{ route('forum.thread', $category->latestThread->slug) }}" class="text-blue-600 hover:underline">{{ $category->latestThread->title }}</a>
                                by <span class="font-medium">{{ $category->latestThread->user->name }}</span>
                                <span class="text-gray-400">{{ $category->latestThread->created_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center bg-white shadow-md rounded-xl">
                <p class="text-gray-500">No categories available yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Recent Threads -->
    <div class="p-6 bg-white shadow-md rounded-xl">
        <h3 class="mb-4 text-2xl font-bold text-gray-900">Recent Discussions</h3>
        <div class="space-y-4">
            @forelse($recentThreads as $thread)
                <div class="flex items-start pb-4 space-x-4 border-b last:border-b-0">
                    <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gray-200 rounded-full">
                        <span class="text-sm font-bold text-gray-600">{{ substr($thread->user->name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1">
                        <a href="{{ route('forum.thread', $thread->slug) }}" class="text-lg font-semibold text-gray-900 transition hover:text-blue-600">
                            {{ $thread->title }}
                        </a>
                        <div class="flex items-center mt-1 space-x-3 text-sm text-gray-500">
                            <span>by {{ $thread->user->name }}</span>
                            <span>•</span>
                            <span>{{ $thread->created_at->diffForHumans() }}</span>
                            <span>•</span>
                            <span class="text-blue-600">{{ $thread->category->name }}</span>
                            <span>•</span>
                            <span>{{ $thread->views }} views</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="py-4 text-center text-gray-500">No discussions yet. Be the first to start one!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection