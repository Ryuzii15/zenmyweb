<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Latest news for slider (e.g. 5 random or latest)
        $sliderNews = News::where('status', 'publish')->latest()->take(5)->get();
        
        // Latest news for list (paginated)
        $latestNews = News::where('status', 'publish')->latest()->paginate(9);

        return view('home', compact('sliderNews', 'latestNews'));
    }
}
