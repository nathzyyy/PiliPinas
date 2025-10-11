<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use Illuminate\Http\Request;

class ForumThreadController extends Controller
{
    /**
     * Display a listing of all forum threads.
     */
    public function index()
    {
        $threads = ForumThread::with(['user', 'category'])
            ->withCount('posts')
            ->latest()
            ->paginate(20);

        return view('admin.forum-thread.index', compact('threads'));
    }

    /**
     * Toggle the pinned status of a thread.
     */
    public function togglePin(ForumThread $thread)
    {
        $thread->update(['is_pinned' => !$thread->is_pinned]);

        return back()->with('success', 'Thread ' . ($thread->is_pinned ? 'pinned' : 'unpinned') . ' successfully!');
    }

    /**
     * Toggle the locked status of a thread.
     */
    public function toggleLock(ForumThread $thread)
    {
        $thread->update(['is_locked' => !$thread->is_locked]);

        return back()->with('success', 'Thread ' . ($thread->is_locked ? 'locked' : 'unlocked') . ' successfully!');
    }

    /**
     * Remove the specified thread from storage.
     */
    public function destroy(ForumThread $thread)
    {
        $thread->delete();

        return back()->with('success', 'Thread deleted successfully!');
    }
}
