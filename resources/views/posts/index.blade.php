@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <h1 style="margin-bottom: 2rem;">Blog Posts</h1>

    @forelse($posts as $post)
        <div class="card">
            <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
            <div class="meta">
                Published on {{ $post->published_at->format('F d, Y') }}
            </div>
            <p>{{ Str::limit($post->content, 200) }}</p>
            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary btn-sm">Read More</a>
        </div>
    @empty
        <div class="card">
            <p>No posts available.</p>
        </div>
    @endforelse

    <div class="pagination">
        {{ $posts->links('pagination::simple-default') }}
    </div>
@endsection
