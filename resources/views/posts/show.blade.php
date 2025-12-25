@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="card">
        <h1>{{ $post->title }}</h1>
        <div class="meta">
            Published on {{ $post->published_at->format('F d, Y') }}
        </div>
        <div style="white-space: pre-wrap; margin-top: 1rem;">{{ $post->content }}</div>
    </div>

    <div class="card">
        <h3>Comments ({{ $post->approvedComments->count() }})</h3>

        @forelse($post->approvedComments as $comment)
            <div style="border-left: 3px solid #007bff; padding-left: 1rem; margin: 1rem 0;">
                <strong>{{ $comment->author_name }}</strong>
                <span style="color: #666; font-size: 0.9rem;">- {{ $comment->created_at->diffForHumans() }}</span>
                <p style="margin-top: 0.5rem;">{{ $comment->content }}</p>
            </div>
        @empty
            <p>No comments yet.</p>
        @endforelse

        <h3 style="margin-top: 2rem;">Leave a Comment</h3>
        <form action="{{ route('comments.store', $post) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="author_name">Your Name</label>
                <input type="text" id="author_name" name="author_name" required>
                @error('author_name')
                    <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="content">Comment</label>
                <textarea id="content" name="content" required></textarea>
                @error('content')
                    <span style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit Comment</button>
        </form>
    </div>
@endsection
