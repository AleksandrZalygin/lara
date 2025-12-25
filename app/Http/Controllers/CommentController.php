<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'author_name' => 'required|max:255',
            'content' => 'required',
        ]);

        $post->comments()->create($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Comment submitted for moderation');
    }

    public function admin()
    {
        $pendingComments = Comment::pending()->with('post')->latest()->paginate(20);
        return view('comments.admin', compact('pendingComments'));
    }

    public function approve(Comment $comment)
    {
        $comment->approve();
        return redirect()->back()->with('success', 'Comment approved');
    }

    public function reject(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', 'Comment rejected');
    }
}
