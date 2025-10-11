@extends('layouts.admin')

@section('page-title', 'Forum Categories')
@section('page-description', 'Manage discussion categories for the community forum')

@section('content')
    <!-- Header -->
  <div class="flex justify-end mt-2 mb-4">
    <a href="{{ route('admin.forum-categories.create') }}" 
       class="inline-flex items-center px-5 py-2.5 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Category
    </a>
</div>

    <!-- Messages -->

    @if(session('error'))
        <div class="px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Categories Table -->
    <div class="overflow-hidden bg-white shadow-md rounded-xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Order</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Color</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Threads</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                            {{ $category->order }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($category->color === 'blue')
                                    <div class="w-3 h-3 mr-3 bg-blue-500 rounded-full"></div>
                                @elseif($category->color === 'red')
                                    <div class="w-3 h-3 mr-3 bg-red-500 rounded-full"></div>
                                @elseif($category->color === 'green')
                                    <div class="w-3 h-3 mr-3 bg-green-500 rounded-full"></div>
                                @elseif($category->color === 'yellow')
                                    <div class="w-3 h-3 mr-3 bg-yellow-500 rounded-full"></div>
                                @elseif($category->color === 'purple')
                                    <div class="w-3 h-3 mr-3 bg-purple-500 rounded-full"></div>
                                @elseif($category->color === 'pink')
                                    <div class="w-3 h-3 mr-3 bg-pink-500 rounded-full"></div>
                                @elseif($category->color === 'indigo')
                                    <div class="w-3 h-3 mr-3 bg-indigo-500 rounded-full"></div>
                                @else
                                    <div class="w-3 h-3 mr-3 bg-gray-500 rounded-full"></div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $category->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ Str::limit($category->description, 50) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($category->color === 'blue')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">blue</span>
                            @elseif($category->color === 'red')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full">red</span>
                            @elseif($category->color === 'green')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">green</span>
                            @elseif($category->color === 'yellow')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-yellow-800 bg-yellow-100 rounded-full">yellow</span>
                            @elseif($category->color === 'purple')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-purple-800 bg-purple-100 rounded-full">purple</span>
                            @elseif($category->color === 'pink')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-pink-800 bg-pink-100 rounded-full">pink</span>
                            @elseif($category->color === 'indigo')
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-indigo-800 bg-indigo-100 rounded-full">indigo</span>
                            @else
                                <span class="inline-flex px-3 py-1 text-xs font-semibold leading-5 text-gray-800 bg-gray-100 rounded-full">gray</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            {{ $category->threads_count }} threads
                        </td>
                        <td class="px-6 py-4 space-x-2 text-sm font-medium whitespace-nowrap">
                            <a href="{{ route('admin.forum-categories.edit', $category) }}" class="text-blue-600 hover:text-blue-900">
                                Edit
                            </a>
                            <form action="{{ route('admin.forum-categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No forum categories found. Create your first category to get started!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Quick Links -->
    <div class="flex items-center justify-between mt-8">
        <a href="{{ route('admin.candidates.index') }}" class="text-blue-600 hover:underline">
            ← Back to Candidates Management
        </a>
        <a href="{{ route('forum.index') }}" class="text-blue-600 hover:underline">
            View Public Forum →
        </a>
    </div>
</div>
@endsection