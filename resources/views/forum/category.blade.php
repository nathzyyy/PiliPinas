@extends('layouts.app')

@section('content')
<div class="px-4 py-8 mx-auto max-w-7xl">
    <!-- Category Header -->
    <div class="p-6 mb-8 bg-white shadow-md rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center mb-2 space-x-3">
                    <div class="w-4 h-4 rounded-full bg-{{ $category->color }}-500"></div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
                </div>
                <p class="text-gray-600">{{ $category->description }}</p>
            </div>
            <a href="{{ route('forum.create', $category->slug) }}" class="inline-flex items-center px-6 py-3 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Thread
            </a>
        </div>
    </div>

    <!-- Threads List -->
    <div class="overflow-hidden bg-white shadow-md rounded-xl">
        @forelse($threads as $thread)
            <div class="p-6 transition border-b last:border-b-0 hover:bg-gray-50">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-2 space-x-2">
                            @if($thread->is_pinned)
                                <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Pinned</span>
                            @endif
                            @if($thread->is_locked)
                                <span class="px-2 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Locked</span>
                            @endif
                        </div>
                        <a href="{{ route('forum.thread', $thread->slug) }}" class="text-xl font-semibold text-gray-900 transition hover:text-blue-600">
                            {{ $thread->title }}
                        </a>
                        <div class="flex items-center mt-2 space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ $thread->user->name }}
                            </span>
                            <span>•</span>
                            <span>{{ $thread->created_at->diffForHumans() }}</span>
                            <span>•</span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                {{ $thread->posts_count }} replies
                            </span>
                            <span>•</span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                {{ $thread->views }} views
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-12 text-center">
                <p class="mb-4 text-gray-500">No threads in this category yet.</p>
                <a href="{{ route('forum.create', $category->slug) }}" class="text-blue-600 hover:underline">Start the first discussion!</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $threads->links() }}
    </div>
</div>
@endsection