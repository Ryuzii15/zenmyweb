<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use App\Models\Comment; // Assuming Comment model exists or will exist

class DashboardController extends Controller
{
    public function index()
    {
        // Simple stats for dashboard
        $totalNews = \DB::table('news')->count();
        $totalCategories = \DB::table('categories')->count();
        $totalComments = \DB::table('comments')->count();

        return view('admin.dashboard', compact('totalNews', 'totalCategories', 'totalComments'));
    }
}
