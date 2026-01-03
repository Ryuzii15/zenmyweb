@extends('layouts.admin')

@section('content')
<div class="header-actions">
    <h1 class="page-title">News Management</h1>
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create News
    </a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($news as $item)
            <tr>
                <td>
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="Cover" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                    @else
                        <span style="color: #9ca3af;">No Image</span>
                    @endif
                </td>
                <td>{{ Str::limit($item->title, 50) }}</td>
                <td>{{ $item->category->name }}</td>
                <td>
                    <span style="padding: 2px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; 
                        background-color: {{ $item->status == 'publish' ? '#d1fae5' : '#f3f4f6' }}; 
                        color: {{ $item->status == 'publish' ? '#065f46' : '#374151' }};">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td>{{ $item->created_at->format('Y-m-d') }}</td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.news.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #6b7280; padding: 2rem;">No news found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1rem;">
    {{ $news->links() }}
</div>
@endsection
