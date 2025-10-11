@extends('layouts.admin')

@section('page-title', 'Edit Forum Category')
@section('page-description', 'Update category settings')

@section('content')
<div class="max-w-3xl px-4 py-8 mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.forum-categories.index') }}" class="text-blue-600 hover:underline">
            ← Back to Categories
        </a>
    </div>

    <div class="p-8 bg-white shadow-md rounded-xl">
        <h1 class="mb-6 text-3xl font-bold text-gray-900">Edit Forum Category</h1>

        <form id="edit-category-form" action="{{ route('admin.forum-categories.update', $forumCategory) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Category Name *</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $forumCategory->name) }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Description</label>
                <textarea 
                    name="description" 
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >{{ old('description', $forumCategory->description) }}</textarea>
            </div>

            <!-- Color -->
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Category Color *</label>

                @php
                    $colors = [
                        'blue' => '#3B82F6',
                        'red' => '#EF4444',
                        'green' => '#22C55E',
                        'yellow' => '#FACC15',
                        'purple' => '#8B5CF6',
                        'pink' => '#EC4899',
                        'indigo' => '#6366F1',
                        'gray' => '#6B7280',
                    ];
                    $selected = old('color', $forumCategory->color);
                @endphp

                <div id="color-picker" class="grid grid-cols-4 gap-3">
                    @foreach($colors as $key => $hex)
                        <label class="text-center cursor-pointer">
                            <input 
                                type="radio" 
                                name="color" 
                                value="{{ $key }}"
                                {{ $selected === $key ? 'checked' : '' }}
                                class="sr-only"
                                required
                            >
                            <div 
                                class="w-10 h-10 mx-auto transition-all border-4 rounded-full color-circle"
                                style="background-color: {{ $hex }}; border-color: {{ $selected === $key ? $hex : '#D1D5DB' }};"
                            ></div>
                            <p class="mt-1 text-sm text-gray-600 capitalize">{{ $key }}</p>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Order -->
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Display Order</label>
                <input 
                    type="number" 
                    name="order" 
                    value="{{ old('order', $forumCategory->order) }}"
                    min="0"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <div class="flex items-center space-x-4">
                <button type="submit" class="px-8 py-3 font-medium text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                    Update Category
                </button>
                <a href="{{ route('admin.forum-categories.index') }}" class="text-gray-600 transition hover:text-gray-900">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[name="color"]');
    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            const hex = radio.parentElement.querySelector('.color-circle').style.backgroundColor;
            document.querySelectorAll('.color-circle').forEach(c => c.style.borderColor = '#D1D5DB');
            radio.parentElement.querySelector('.color-circle').style.borderColor = hex;
        });
    });
});
</script>
@endsection
