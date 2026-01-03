@extends('layouts.app')

@section('content')
<div class="container">
    <article style="max-width: 800px; margin: 0 auto;">
        <header class="article-header">
            <span class="article-category">{{ $news->category->name }}</span>
            <h1 class="article-title">{{ $news->title }}</h1>
            <div class="article-meta">
                <span>By {{ $news->user->name ?? 'Editor' }}</span> &bull; 
                <span>{{ $news->created_at->format('F d, Y') }}</span>
            </div>
        </header>

        @if($news->image)
            <figure class="article-image">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
            </figure>
        @endif

        <div class="article-content">
            {!! $news->content !!}
        </div>
    </article>

    <!-- Related News -->
    @if($relatedNews->count() > 0)
    <section class="related-section" style="margin-top: 4rem;">
        <h3 class="section-title">Related Stories</h3>
        <div class="news-grid">
            @foreach($relatedNews as $related)
                <div class="news-card">
                    <a href="{{ route('news.show', $related->slug) }}" class="card-image">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}">
                        @else
                            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder">
                        @endif
                    </a>
                    <div class="card-content">
                        <div class="card-meta">
                            <span>{{ $related->category->name }}</span>
                        </div>
                        <h3 class="card-title">
                            <a href="{{ route('news.show', $related->slug) }}">{{ $related->title }}</a>
                        </h3>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Comments -->
    <section class="comments-section" style="margin-top: 4rem;">
        <h3 style="margin-bottom: 2rem;">Comments ({{ $news->comments->count() }})</h3>
        
        <div class="comment-form">
            <h3>Leave a Reply</h3>
            <form action="{{ route('news.comment.store', $news->id) }}" method="POST">
                @csrf
                <div class="form-row">
                    <input type="text" name="name" class="form-input" placeholder="Your Name *" required>
                    <input type="email" name="email" class="form-input" placeholder="Your Email">
                </div>
                <textarea name="content" class="form-textarea" rows="4" placeholder="Your Comment *" required></textarea>
                <button type="submit" class="btn-submit">Post Comment</button>
            </form>
        </div>

        <div class="comment-list">
            @foreach($news->comments as $comment)
                <div class="comment-item">
                    <div class="comment-author">{{ $comment->name }}</div>
                    <div class="comment-date">{{ $comment->created_at->format('M d, Y') }}</div>
                    <div class="comment-body">{{ $comment->content }}</div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
