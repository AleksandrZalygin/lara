@extends('layouts.app')

@section('title', 'Moderate Comments')

@section('content')
    <h1 style="margin-bottom: 2rem;">Moderate Comments</h1>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Post</th>
                    <th>Author</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingComments as $comment)
                    <tr>
                        <td>
                            <a href="{{ route('posts.show', $comment->post) }}" target="_blank">
                                {{ Str::limit($comment->post->title, 30) }}
                            </a>
                        </td>
                        <td>{{ $comment->author_name }}</td>
                        <td>{{ Str::limit($comment->content, 60) }}</td>
                        <td>{{ $comment->created_at->diffForHumans() }}</td>
                        <td>
                            <div class="actions">
                                <form action="{{ route('comments.approve', $comment) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>

                                <form action="{{ route('comments.reject', $comment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No pending comments.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $pendingComments->links('pagination::simple-default') }}
    </div>
@endsection
