@extends('layouts.admin')

@section('page-title', 'Add New Candidate')
@section('page-description', 'Create a new candidate profile')

@section('content')
<div class="max-w-3xl px-4 py-8 mx-auto">
    @if ($errors->any())
        <div class="px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.candidates.store') }}" method="POST" enctype="multipart/form-data" class="p-8 bg-white shadow-md rounded-xl">
        @csrf

        <div class="space-y-6">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Position *</label>
                <select name="position" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('position') border-red-500 @enderror">
                    <option value="">Select Position</option>
                    <option value="President" {{ old('position') == 'President' ? 'selected' : '' }}>President</option>
                    <option value="Vice President" {{ old('position') == 'Vice President' ? 'selected' : '' }}>Vice President</option>
                    <option value="Senator" {{ old('position') == 'Senator' ? 'selected' : '' }}>Senator</option>
                </select>
                @error('position')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Party *</label>
                <input type="text" name="party" value="{{ old('party') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('party') border-red-500 @enderror">
                @error('party')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Age *</label>
                <input type="number" name="age" value="{{ old('age') }}" min="18" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('age') border-red-500 @enderror">
                @error('age')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Education *</label>
                <textarea name="education" rows="3" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('education') border-red-500 @enderror">{{ old('education') }}</textarea>
                @error('education')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Experience *</label>
                <textarea name="experience" rows="3" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('experience') border-red-500 @enderror">{{ old('experience') }}</textarea>
                @error('experience')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Platform (one per line) *</label>
                <div id="platformContainer">
                    @if(old('platform'))
                        @foreach(old('platform') as $platform)
                            <input type="text" name="platform[]" value="{{ $platform }}" 
                                class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @endforeach
                    @else
                        <input type="text" name="platform[]" 
                            class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @endif
                </div>
                <button type="button" onclick="addPlatformField()" class="text-sm text-blue-600 hover:text-blue-800">+ Add More</button>
                @error('platform')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Achievements (one per line) *</label>
                <div id="achievementsContainer">
                    @if(old('achievements'))
                        @foreach(old('achievements') as $achievement)
                            <input type="text" name="achievements[]" value="{{ $achievement }}" 
                                class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @endforeach
                    @else
                        <input type="text" name="achievements[]" 
                            class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @endif
                </div>
                <button type="button" onclick="addAchievementField()" class="text-sm text-blue-600 hover:text-blue-800">+ Add More</button>
                @error('achievements')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Profile Image</label>
                <input type="file" name="image" accept="image/*" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end mt-8 space-x-4">
            <a href="{{ route('admin.candidates.index') }}" 
               class="px-6 py-3 text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                Cancel
            </a>
            <button type="submit" 
                class="px-6 py-3 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                Create Candidate
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function addPlatformField() {
        const container = document.getElementById('platformContainer');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'platform[]';
        input.className = 'w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent';
        container.appendChild(input);
    }

    function addAchievementField() {
        const container = document.getElementById('achievementsContainer');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'achievements[]';
        input.className = 'w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent';
        container.appendChild(input);
    }
</script>
@endpush
@endsection
