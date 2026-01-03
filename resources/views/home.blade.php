@extends('layouts.app')

@section('content')
<div class="container">
    @if(count($sliderNews) > 0)
        <section class="hero-section {{ count($sliderNews) == 1 ? 'single-item' : '' }}">
            <div class="featured-main">
                <a href="{{ route('news.show', $sliderNews[0]->slug) }}">
                    @if($sliderNews[0]->image)
                        <img src="{{ asset('storage/' . $sliderNews[0]->image) }}" alt="{{ $sliderNews[0]->title }}">
                    @else
                        <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder">
                    @endif
                    <div class="featured-overlay">
                        <span class="meta-tag">{{ $sliderNews[0]->category->name ?? 'News' }}</span>
                        <h2>{{ $sliderNews[0]->title }}</h2>
                        <p>{{ $sliderNews[0]->created_at->format('M d, Y') }}</p>
                    </div>
                </a>
            </div>
            
            <div class="hero-side">
                @foreach($sliderNews->slice(1, 2) as $item)
                    <div class="side-item">
                        <a href="{{ route('news.show', $item->slug) }}">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                            @else
                                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder">
                            @endif
                            <div class="side-overlay">
                                <h3>{{ $item->title }}</h3>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="latest-section">
        <h2 class="section-title">Latest Stories</h2>
        
        <div class="news-grid">
            @forelse($latestNews as $news)
                <div class="news-card">
                    <a href="{{ route('news.show', $news->slug) }}" class="card-image">
                        @if($news->image)
                            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                        @else
                            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder">
                        @endif
                    </a>
                    <div class="card-content">
                        <div class="card-meta">
                            <span>{{ $news->category->name ?? 'Uncategorized' }}</span>
                            <span>{{ $news->created_at->format('M d') }}</span>
                        </div>
                        <h3 class="card-title">
                            <a href="{{ route('news.show', $news->slug) }}">{{ $news->title }}</a>
                        </h3>
                        <p class="card-excerpt">
                            {{ Str::limit(strip_tags($news->content), 120) }}
                        </p>
                        <a href="{{ route('news.show', $news->slug) }}" class="read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            @empty
                <p>No news available at the moment.</p>
            @endforelse
        </div>

        <div class="pagination-wrapper">
            {{ $latestNews->links() }} 
            <!-- Assuming default pagination is acceptable or we can customize vendor -->
        </div>
    </section>
</div>
@endsection
