<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use App\Models\Comment;

class NewsController extends Controller
{
    public function show($slug)
    {
        $news = News::where('slug', $slug)->where('status', 'publish')->firstOrFail();
        
        // Related posts (same category, excluding current)
        $relatedNews = News::where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->where('status', 'publish')
            ->take(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $categorySlug = $request->input('category');

        $newsQuery = News::where('status', 'publish');

        if ($query) {
            $newsQuery->where('title', 'like', "%{$query}%");
        }

        if ($categorySlug) {
            $newsQuery->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $news = $newsQuery->latest()->paginate(10);
        $categories = Category::all();

        return view('news.search', compact('news', 'categories', 'query', 'categorySlug'));
    }

    public function storeComment(Request $request, $newsId)
    {
        $request->validate([
            'name' => 'required',
            'content' => 'required',
        ]);

        Comment::create([
            'news_id' => $newsId,
            'name' => $request->name,
            'email' => $request->email, // Optional
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Comment posted successfully!');
    }
}
