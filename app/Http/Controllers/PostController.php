<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::published()->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $post->load(['approvedComments' => function($query) {
            $query->latest();
        }]);
        return view('posts.show', compact('post'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,scheduled,published',
            'published_at' => 'nullable|date',
        ]);

        $post = Post::create($validated);

        return redirect()->route('posts.admin')->with('success', 'Post created successfully');
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:draft,scheduled,published',
            'published_at' => 'nullable|date',
        ]);

        $post->update($validated);

        return redirect()->route('posts.admin')->with('success', 'Post updated successfully');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.admin')->with('success', 'Post deleted successfully');
    }

    public function publish(Post $post)
    {
        $post->publish();
        return redirect()->back()->with('success', 'Post published successfully');
    }

    public function unpublish(Post $post)
    {
        $post->unpublish();
        return redirect()->back()->with('success', 'Post unpublished successfully');
    }

    public function admin()
    {
        $posts = Post::latest()->paginate(20);
        return view('posts.admin', compact('posts'));
    }
}
