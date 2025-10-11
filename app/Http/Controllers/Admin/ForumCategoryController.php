<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumCategory;
use Illuminate\Http\Request;

class ForumCategoryController extends Controller
{
  

    /**
     * Display a listing of forum categories.
     */
    public function index()
    {
        $categories = ForumCategory::withCount('threads')
            ->orderBy('order')
            ->get();

        return view('admin.forum-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('admin.forum-categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:forum_categories,name',
            'description' => 'nullable|string|max:500',
            'color' => 'required|string|in:blue,red,green,yellow,purple,pink,indigo,gray',
            'order' => 'nullable|integer|min:0',
        ]);

        // If no order specified, put it at the end
        if (!isset($validated['order'])) {
            $validated['order'] = ForumCategory::max('order') + 1;
        }

        ForumCategory::create($validated);

        return redirect()->route('admin.forum-categories.index')
            ->with('success', 'Forum category created successfully!');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(ForumCategory $forumCategory)
    {
        return view('admin.forum-categories.edit', compact('forumCategory'));
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, ForumCategory $forumCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:forum_categories,name,' . $forumCategory->id,
            'description' => 'nullable|string|max:500',
            'color' => 'required|string|in:blue,red,green,yellow,purple,pink,indigo,gray',
            'order' => 'nullable|integer|min:0',
        ]);

        $forumCategory->update($validated);

        return redirect()->route('admin.forum-categories.index')
            ->with('success', 'Forum category updated successfully!');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(ForumCategory $forumCategory)
    {
        // Check if category has threads
        if ($forumCategory->threads()->count() > 0) {
            return redirect()->route('admin.forum-categories.index')
                ->with('error', 'Cannot delete category with existing threads. Please move or delete threads first.');
        }

        $forumCategory->delete();

        return redirect()->route('admin.forum-categories.index')
            ->with('success', 'Forum category deleted successfully!');
    }
}
