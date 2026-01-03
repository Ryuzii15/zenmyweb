@extends('layouts.admin')

@section('content')
<div class="header-actions">
    <h1 class="page-title">Comments</h1>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Author</th>
                <th>Comment</th>
                <th>News Post</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
            <tr>
                <td>
                    <strong>{{ $comment->name }}</strong><br>
                    <small style="color: #6b7280;">{{ $comment->email }}</small>
                </td>
                <td>
                    <div style="max-width: 400px; white-space: pre-wrap;">{{ Str::limit($comment->content, 100) }}</div>
                </td>
                <td>
                    @if($comment->news)
                        <a href="{{ route('news.show', $comment->news->slug) }}" target="_blank" style="color: #4f46e5; text-decoration: none;">
                            {{ Str::limit($comment->news->title, 30) }}
                        </a>
                    @else
                        <span style="color: red;">Deleted News</span>
                    @endif
                </td>
                <td>{{ $comment->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete this comment?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #6b7280; padding: 2rem;">No comments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1rem;">
    {{ $comments->links() }}
</div>
@endsection
