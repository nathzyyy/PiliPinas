<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::latest()->paginate(10);
        return view('admin.candidates.index', compact('candidates'));
    }

    public function create()
    {
        return view('admin.candidates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'party' => 'required|string|max:255',
            'age' => 'required|integer|min:18',
            'education' => 'required|string',
            'experience' => 'required|string',
            'platform' => 'required|array|min:1',
            'platform.*' => 'required|string',
            'achievements' => 'required|array|min:1',
            'achievements.*' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('candidates', 'public');
        }

        // ❌ REMOVE json_encode — Eloquent handles it automatically via $casts
        Candidate::create($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate created successfully.');
    }

    public function edit(Candidate $candidate)
    {
        return view('admin.candidates.edit', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'party' => 'required|string|max:255',
            'age' => 'required|integer|min:18',
            'education' => 'required|string',
            'experience' => 'required|string',
            'platform' => 'required|array|min:1',
            'platform.*' => 'required|string',
            'achievements' => 'required|array|min:1',
            'achievements.*' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($candidate->image) {
                Storage::disk('public')->delete($candidate->image);
            }
            $validated['image'] = $request->file('image')->store('candidates', 'public');
        }

        // ❌ REMOVE json_encode here too
        $candidate->update($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate updated successfully.');
    }

    public function destroy(Candidate $candidate)
    {
        if ($candidate->image) {
            Storage::disk('public')->delete($candidate->image);
        }

        $candidate->delete();

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate deleted successfully.');
    }
}
