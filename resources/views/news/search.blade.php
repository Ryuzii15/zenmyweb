@extends('layouts.app')

@section('content')
<div class="container">
    <div style="margin-bottom: 3rem; text-align: center;">
        <h1 class="page-title" style="margin-bottom: 1.5rem;">Search Results</h1>
        <form action="{{ route('news.search') }}" method="GET" style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search topics..." class="form-input" style="max-width: 300px; margin-bottom: 0;">
            <select name="category" class="form-input" style="max-width: 200px; margin-bottom: 0;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ $categorySlug == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-submit">Filter</button>
        </form>
    </div>

    @if($query)
        <p style="margin-bottom: 2rem;">Showing results for: <strong>{{ $query }}</strong></p>
    @endif

    <div class="news-grid">
        @forelse($news as $item)
            <div class="news-card">
                <a href="{{ route('news.show', $item->slug) }}" class="card-image">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                    @else
                        <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder">
                    @endif
                </a>
                <div class="card-content">
                    <div class="card-meta">
                        <span>{{ $item->category->name }}</span>
                        <span>{{ $item->created_at->format('M d') }}</span>
                    </div>
                    <h3 class="card-title">
                        <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                    </h3>
                    <p class="card-excerpt">
                        {{ Str::limit(strip_tags($item->content), 120) }}
                    </p>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <h3>No stories found matching your criteria.</h3>
                <p>Try different keywords or browse our categories.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination-wrapper">
        {{ $news->appends(request()->query())->links() }}
    </div>
</div>
@endsection
