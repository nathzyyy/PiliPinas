@extends('layouts.app')

@section('content')
<div class="max-w-5xl px-4 py-8 mx-auto">
    <!-- Thread Header -->
    <div class="p-8 mb-6 bg-white shadow-md rounded-xl">
        <div class="flex items-center mb-4 space-x-2">
            <a href="{{ route('forum.category', $thread->category->slug) }}" class="text-blue-600 hover:underline">
                {{ $thread->category->name }}
            </a>
            <span class="text-gray-400">→</span>
            @if($thread->is_pinned)
                <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Pinned</span>
            @endif
            @if($thread->is_locked)
                <span class="px-2 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Locked</span>
            @endif
        </div>
        <h1 class="mb-4 text-3xl font-bold text-gray-900">{{ $thread->title }}</h1>
        
        <!-- Original Post -->
        <div class="flex items-start mb-6 space-x-4">
            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 bg-blue-600 rounded-full">
                <span class="text-lg font-bold text-white">{{ substr($thread->user->name, 0, 1) }}</span>
            </div>
            <div class="flex-1">
                <div class="flex items-center mb-2 space-x-2">
                    <span class="font-bold text-gray-900">{{ $thread->user->name }}</span>
                    <span class="text-gray-400">•</span>
                    <span class="text-sm text-gray-500">{{ $thread->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="prose text-gray-700 max-w-none">
                    {{ $thread->body }}
                </div>
            </div>
        </div>

        <div class="flex items-center pt-4 space-x-4 text-sm text-gray-500 border-t">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                {{ $thread->views }} views
            </span>
            <span>•</span>
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                {{ $thread->posts->count() }} replies
            </span>
        </div>
    </div>

    <!-- Replies -->
    @if($thread->posts->count() > 0)
        <div class="mb-6 space-y-4">
            @foreach($thread->posts as $post)
                <div class="p-6 bg-white shadow-md rounded-xl">
                    <div class="flex items-start space-x-4">
                        <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gray-300 rounded-full">
                            <span class="text-sm font-bold text-gray-600">{{ substr($post->user->name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center mb-2 space-x-2">
                                <span class="font-semibold text-gray-900">{{ $post->user->name }}</span>
                                <span class="text-gray-400">•</span>
                                <span class="text-sm text-gray-500">{{ $post->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="text-gray-700">
                                {{ $post->body }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Reply Form -->
    @auth
        @if(!$thread->is_locked)
            <div class="p-6 bg-white shadow-md rounded-xl">
                <h3 class="mb-4 text-xl font-bold text-gray-900">Post a Reply</h3>
                
                @if(session('success'))
                    <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('forum.reply', $thread->slug) }}" method="POST">
                    @csrf
                    <textarea 
                        name="body" 
                        rows="4" 
                        required
                        class="w-full px-4 py-3 mb-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Share your thoughts..."
                    >{{ old('body') }}</textarea>
                    <button type="submit" class="px-6 py-3 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                        Post Reply
                    </button>
                </form>
            </div>
        @else
            <div class="p-6 text-center border border-red-200 bg-red-50 rounded-xl">
                <svg class="w-12 h-12 mx-auto mb-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <p class="font-medium text-red-700">This thread is locked and no longer accepts replies.</p>
            </div>
        @endif
    @else
        <div class="p-6 text-center border border-gray-200 bg-gray-50 rounded-xl">
            <p class="mb-4 text-gray-700">Please login to reply to this thread.</p>
            <a href="{{ route('login') }}" class="inline-block px-6 py-3 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                Login to Reply
            </a>
        </div>
    @endauth
</div>
@endsection