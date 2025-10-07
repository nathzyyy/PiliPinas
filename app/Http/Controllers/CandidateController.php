<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
     public function index(Request $request)
    {
        $query = Candidate::query();

        // Search filter (by name or party)
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('party', 'like', "%{$search}%");
            });
        }

        // Position filter
        if ($request->has('position') && $request->position !== 'all') {
            $query->where('position', $request->position);
        }

        $candidates = $query->get();
        $positions = Candidate::select('position')->distinct()->pluck('position');

        return view('candidates.index', compact('candidates', 'positions'));
    }

    /**
     * Display a single candidate's details.
     */
    public function show(Candidate $candidate)
    {
        return view('candidates.show', compact('candidate'));
    }

    /**
     * Compare two candidates side by side.
     */
    public function compare(Request $request)
    {
        $candidateIds = $request->input('candidates', []);

        // Ensure exactly two candidates are selected
        if (count($candidateIds) !== 2) {
            return redirect()->route('candidates.index')
                ->with('error', 'Please select exactly 2 candidates to compare.');
        }

        $candidates = Candidate::whereIn('id', $candidateIds)->get();

        if ($candidates->count() !== 2) {
            return redirect()->route('candidates.index')
                ->with('error', 'Invalid candidates selected.');
        }

        return view('candidates.compare', compact('candidates'));
    }
}

