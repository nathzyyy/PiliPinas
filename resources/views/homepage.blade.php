@extends('layouts.app')


@section('content')
<!-- Hero Section -->
<section class="py-20 text-center border border-gray-200 rounded-2xl bg-gray-50">
<h1 class="mb-4 text-4xl font-extrabold text-black">Welcome to PiliPinas</h1>
<p class="mb-8 text-lg text-gray-600">A neutral and informative election hub — explore candidates, compare platforms, and join meaningful discussions.</p>
<a href="{{ route('position.show', 'president') }}" class="px-6 py-3 font-medium text-white transition bg-black rounded-lg hover:bg-gray-800">
View Candidates
</a>
</section>


<!-- Positions Section -->
<section class="mt-20">
<h2 class="mb-10 text-2xl font-semibold text-center text-black">Explore Positions</h2>
<div class="grid gap-8 md:grid-cols-3">
@foreach($positions as $position)
<div class="p-6 transition bg-white border border-gray-200 rounded-xl hover:shadow-lg">
<h3 class="mb-3 text-xl font-semibold text-black">{{ $position->name }}</h3>
<p class="mb-4 text-gray-600">Discover all candidates running for {{ strtolower($position->name) }}.</p>
<a href="{{ route('position.show', $position->slug) }}" class="inline-block px-4 py-2 text-white transition bg-black rounded-lg hover:bg-gray-800">
View Candidates
</a>
</div>
@endforeach
</div>
</section>


<!-- Forum Invite -->
<section class="pt-12 mt-24 text-center border-t border-gray-200">
<h2 class="mb-4 text-2xl font-semibold text-black">Join the Forum</h2>
<p class="mb-6 text-gray-600">Engage in respectful and informative conversations about national and local elections.</p>
<a href="{{ route('forum.index') }}" class="px-6 py-3 font-medium text-white transition bg-black rounded-lg hover:bg-gray-800">
Visit Forum
</a>
</section>
@endsection