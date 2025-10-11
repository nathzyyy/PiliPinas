@extends('layouts.app')

@section('content')
<div class="max-w-4xl px-4 py-8 mx-auto">
    <div class="p-8 bg-white shadow-md rounded-xl">
        <div class="mb-6">
            <a href="{{ route('forum.category', $category->slug) }}" class="text-blue-600 hover:underline">
                ← Back to {{ $category->name }}
            </a>
        </div>

        <h1 class="mb-6 text-3xl font-bold text-gray-900">Create New Thread</h1>

        @if($errors->any())
            <div class="px-4 py-3 mb-6 text-red-700 bg-red-100 border border-red-400 rounded">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('forum.store', $category->slug) }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Thread Title *</label>
                <input 
                    type="text" 
                    name="title" 
                    value="{{ old('title') }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="What do you want to discuss?"
                >
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Content *</label>
                <textarea 
                    name="body" 
                    rows="8" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Share your thoughts, ask questions, or start a debate..."
                >{{ old('body') }}</textarea>
                <p class="mt-2 text-sm text-gray-500">Minimum 10 characters</p>
            </div>

            <div class="p-4 mb-6 border border-blue-200 rounded-lg bg-blue-50">
                <h3 class="mb-2 font-semibold text-gray-900">Forum Guidelines:</h3>
                <ul class="space-y-1 text-sm text-gray-700">
                    <li>• Be respectful and civil in discussions</li>
                    <li>• Stay on topic and relevant to the category</li>
                    <li>• No hate speech, harassment, or personal attacks</li>
                    <li>• Provide sources when making factual claims</li>
                    <li>• Engage in good faith debates</li>
                </ul>
            </div>

            <div class="flex items-center space-x-4">
                <button type="submit" class="px-8 py-3 font-medium text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                    Create Thread
                </button>
                <a href="{{ route('forum.category', $category->slug) }}" class="text-gray-600 transition hover:text-gray-900">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection