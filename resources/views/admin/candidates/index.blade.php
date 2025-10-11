@extends('layouts.admin')

@section('page-title', 'Manage Candidates')
@section('page-description', 'View and manage all election candidates')

@section('content')
<div class="px-4 py-8 mx-auto max-w-7xl">
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.candidates.create') }}" class="px-6 py-3 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
            + Add New Candidate
        </a>
    </div>

    

    @if(session('success'))
        <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden bg-white shadow-md rounded-xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Candidate</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Position</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Party</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Age</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($candidates as $candidate)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($candidate->image)
                                    <img src="{{ Storage::url($candidate->image) }}" alt="{{ $candidate->name }}" class="object-cover w-10 h-10 mr-3 rounded-full">
                                @else
                                    <div class="flex items-center justify-center w-10 h-10 mr-3 bg-gray-200 rounded-full">
                                        <span class="text-sm font-bold text-gray-500">{{ substr($candidate->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <span class="font-medium text-gray-900">{{ $candidate->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $candidate->position }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $candidate->party }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $candidate->age }}</td>
                        <td class="px-6 py-4 space-x-2 text-sm font-medium whitespace-nowrap">
                            <a href="{{ route('admin.candidates.edit', $candidate) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="{{ route('admin.candidates.destroy', $candidate) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this candidate?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No candidates found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $candidates->links() }}
    </div>
</div>
@endsection
