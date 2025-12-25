@extends('layouts.app')

@section('title', 'Manage Posts')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Manage Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create New Post</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Published At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>
                            <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                        </td>
                        <td>{{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : 'Not published' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary btn-sm">Edit</a>

                                @if(!$post->isPublished())
                                    <form action="{{ route('posts.publish', $post) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Publish</button>
                                    </form>
                                @else
                                    <form action="{{ route('posts.unpublish', $post) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm">Unpublish</button>
                                    </form>
                                @endif

                                <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No posts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $posts->links('pagination::simple-default') }}
    </div>
@endsection
