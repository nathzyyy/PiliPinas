@extends('layouts.admin')

@section('page-title', 'Edit Candidate')
@section('page-description', 'Update candidate information')

@section('content')
<div class="max-w-3xl px-4 py-8 mx-auto">


    <form action="{{ route('admin.candidates.update', $candidate) }}" method="POST" enctype="multipart/form-data" class="p-8 bg-white shadow-md rounded-xl">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Name *</label>
                <input type="text" name="name" value="{{ old('name', $candidate->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Position *</label>
                <select name="position" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('position') border-red-500 @enderror">
                    <option value="">Select Position</option>
                    <option value="President" {{ old('position', $candidate->position) == 'President' ? 'selected' : '' }}>President</option>
                    <option value="Vice President" {{ old('position', $candidate->position) == 'Vice President' ? 'selected' : '' }}>Vice President</option>
                    <option value="Senator" {{ old('position', $candidate->position) == 'Senator' ? 'selected' : '' }}>Senator</option>
                </select>
                @error('position')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Party *</label>
                <input type="text" name="party" value="{{ old('party', $candidate->party) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('party') border-red-500 @enderror">
                @error('party')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Age *</label>
                <input type="number" name="age" value="{{ old('age', $candidate->age) }}" min="18" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('age') border-red-500 @enderror">
                @error('age')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Education *</label>
                <textarea name="education" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('education') border-red-500 @enderror">{{ old('education', $candidate->education) }}</textarea>
                @error('education')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Experience *</label>
                <textarea name="experience" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('experience') border-red-500 @enderror">{{ old('experience', $candidate->experience) }}</textarea>
                @error('experience')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- ✅ PLATFORM FIX --}}
            @php
                $platforms = old('platform', is_array($candidate->platform) ? $candidate->platform : json_decode($candidate->platform, true));
                if (!is_array($platforms)) $platforms = [];
            @endphp
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Platform (one per line) *</label>
                <div id="platformContainer">
                    @foreach($platforms as $platform)
                        <input type="text" name="platform[]" value="{{ $platform }}" class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @endforeach

                    @if(empty($platforms))
                        <input type="text" name="platform[]" value="" class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @endif
                </div>
                <button type="button" onclick="addPlatformField()" class="text-sm text-blue-600 hover:text-blue-800">+ Add More</button>
                @error('platform')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- ✅ ACHIEVEMENTS FIX --}}
            @php
                $achievements = old('achievements', is_array($candidate->achievements) ? $candidate->achievements : json_decode($candidate->achievements, true));
                if (!is_array($achievements)) $achievements = [];
            @endphp
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Achievements (one per line) *</label>
                <div id="achievementsContainer">
                    @foreach($achievements as $achievement)
                        <input type="text" name="achievements[]" value="{{ $achievement }}" class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @endforeach

                    @if(empty($achievements))
                        <input type="text" name="achievements[]" value="" class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @endif
                </div>
                <button type="button" onclick="addAchievementField()" class="text-sm text-blue-600 hover:text-blue-800">+ Add More</button>
                @error('achievements')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Profile Image</label>
                @if($candidate->image)
                    <img src="{{ Storage::url($candidate->image) }}" alt="{{ $candidate->name }}" class="object-cover w-32 h-32 mb-4 rounded-full">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end mt-8 space-x-4">
            <a href="{{ route('admin.candidates.index') }}" class="px-6 py-3 text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                Cancel
            </a>
            <button type="submit" class="px-6 py-3 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                Update Candidate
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
        input.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg mb-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent';
        container.appendChild(input);
    }

    function addAchievementField() {
        const container = document.getElementById('achievementsContainer');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'achievements[]';
        input.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg mb-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent';
        container.appendChild(input);
    }
</script>
@endpush
@endsection
