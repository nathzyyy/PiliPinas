@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your election platform')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Candidates -->
        <div class="p-6 bg-white shadow-md rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm text-gray-600">Total Candidates</p>
                    <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Candidate::count() }}</p>
                </div>
                <div class="p-4 bg-blue-100 rounded-full">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.candidates.index') }}" class="text-sm text-blue-600 hover:underline">View all →</a>
            </div>
        </div>

        <!-- Total Users -->
        <div class="p-6 bg-white shadow-md rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm text-gray-600">Registered Users</p>
                    <p class="text-3xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="p-4 bg-green-100 rounded-full">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500">Active community members</span>
            </div>
        </div>

        <!-- Forum Categories -->
        <div class="p-6 bg-white shadow-md rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm text-gray-600">Forum Categories</p>
                    <p class="text-3xl font-bold text-gray-900">{{ \App\Models\ForumCategory::count() }}</p>
                </div>
                <div class="p-4 bg-purple-100 rounded-full">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.forum-categories.index') }}" class="text-sm text-purple-600 hover:underline">Manage →</a>
            </div>
        </div>

        <!-- Forum Threads -->
        <div class="p-6 bg-white shadow-md rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="mb-1 text-sm text-gray-600">Forum Threads</p>
                    <p class="text-3xl font-bold text-gray-900">{{ \App\Models\ForumThread::count() }}</p>
                </div>
                <div class="p-4 bg-yellow-100 rounded-full">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.forum-threads') }}" class="text-sm text-yellow-600 hover:underline">View all →</a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid gap-6 md:grid-cols-2">
        <!-- Recent Candidates -->
        <div class="p-6 bg-white shadow-md rounded-xl">
            <h3 class="mb-4 text-lg font-bold text-gray-900">Recent Candidates</h3>
            <div class="space-y-3">
                @forelse(\App\Models\Candidate::latest()->take(5)->get() as $candidate)
                    <div class="flex items-center justify-between py-2 border-b last:border-b-0">
                        <div class="flex items-center space-x-3">
                            @if($candidate->image)
                                <img src="{{ Storage::url($candidate->image) }}" alt="{{ $candidate->name }}" class="object-cover w-10 h-10 rounded-full">
                            @else
                                <div class="flex items-center justify-center w-10 h-10 bg-gray-200 rounded-full">
                                    <span class="text-sm font-bold text-gray-600">{{ substr($candidate->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900">{{ $candidate->name }}</p>
                                <p class="text-xs text-gray-500">{{ $candidate->position }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.candidates.edit', $candidate) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
                    </div>
                @empty
                    <p class="py-4 text-center text-gray-500">No candidates yet</p>
                @endforelse
            </div>
            <div class="pt-4 mt-4 border-t">
                <a href="{{ route('admin.candidates.create') }}" class="text-sm font-medium text-blue-600 hover:underline">+ Add New Candidate</a>
            </div>
        </div>

        <!-- Recent Forum Activity -->
        <div class="p-6 bg-white shadow-md rounded-xl">
            <h3 class="mb-4 text-lg font-bold text-gray-900">Recent Forum Activity</h3>
            <div class="space-y-3">
                @forelse(\App\Models\ForumThread::latest()->take(5)->get() as $thread)
                    <div class="py-2 border-b last:border-b-0">
                        <a href="{{ route('forum.thread', $thread->slug) }}" class="block font-medium text-gray-900 hover:text-blue-600">
                            {{ Str::limit($thread->title, 40) }}
                        </a>
                        <div class="flex items-center mt-1 space-x-2 text-xs text-gray-500">
                            <span>by {{ $thread->user->name }}</span>
                            <span>•</span>
                            <span>{{ $thread->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-center text-gray-500">No forum activity yet</p>
                @endforelse
            </div>
            <div class="pt-4 mt-4 border-t">
                <a href="{{ route('admin.forum-categories.create') }}" class="text-sm font-medium text-purple-600 hover:underline">+ Add New Category</a>
            </div>
        </div>
    </div>
</div>
@endsection