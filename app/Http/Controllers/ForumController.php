<?php

namespace App\Http\Controllers;

use App\Models\ForumCategory;
use App\Models\ForumThread;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
        $categories = ForumCategory::withCount('threads')
            ->with(['latestThread.user', 'latestThread.latestPost'])
            ->orderBy('order')
            ->get();

        $recentThreads = ForumThread::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('forum.index', compact('categories', 'recentThreads'));
    }

    public function category(ForumCategory $category)
    {
        $threads = $category->threads()
            ->with(['user', 'posts'])
            ->withCount('posts')
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(20);

        return view('forum.category', compact('category', 'threads'));
    }

    public function show(ForumThread $thread)
    {
        $thread->incrementViews();
        $thread->load(['user', 'category', 'posts.user']);

        return view('forum.show', compact('thread'));
    }

    public function create(ForumCategory $category)
    {
        return view('forum.create', compact('category'));
    }

    public function store(Request $request, ForumCategory $category)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|min:10'
        ]);

        $thread = $category->threads()->create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('forum.thread', $thread->slug)
            ->with('success', 'Thread created successfully!');
    }

    public function reply(Request $request, ForumThread $thread)
    {
        if ($thread->is_locked) {
            return back()->with('error', 'This thread is locked.');
        }

        $validated = $request->validate([
            'body' => 'required|string|min:3'
        ]);

        $thread->posts()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Reply posted successfully!');
    }
}
