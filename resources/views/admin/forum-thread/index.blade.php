@extends('layouts.admin')

@section('page-title', 'Forum Threads')
@section('page-description', 'Manage and moderate forum discussions')

@section('content')
<div class="overflow-hidden bg-white shadow-md rounded-xl">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Thread</th>
                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Category</th>
                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Author</th>
                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Replies</th>
                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($threads as $thread)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('forum.thread', $thread->slug) }}" class="font-medium text-gray-900 hover:text-blue-600">
                            {{ $thread->title }}
                        </a>
                        <p class="mt-1 text-xs text-gray-500">{{ $thread->created_at->format('M d, Y') }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-{{ $thread->category->color }}-100 text-{{ $thread->category->color }}-800">
                            {{ $thread->category->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        {{ $thread->user->name }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                        {{ $thread->posts_count }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex flex-col space-y-1">
                            @if($thread->is_pinned)
                                <span class="px-2 py-1 text-xs text-yellow-800 bg-yellow-100 rounded-full">Pinned</span>
                            @endif
                            @if($thread->is_locked)
                                <span class="px-2 py-1 text-xs text-red-800 bg-red-100 rounded-full">Locked</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 space-x-2 text-sm whitespace-nowrap">
                        <form action="{{ route('admin.forum-threads.toggle-pin', $thread) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-yellow-600 hover:text-yellow-900">
                                {{ $thread->is_pinned ? 'Unpin' : 'Pin' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.forum-threads.toggle-lock', $thread) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-orange-600 hover:text-orange-900">
                                {{ $thread->is_locked ? 'Unlock' : 'Lock' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.forum-threads.destroy', $thread) }}" method="POST" class="inline" onsubmit="return confirm('Delete this thread permanently?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">No threads found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $threads->links() }}
</div>
@endsection