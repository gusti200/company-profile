<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalArticles' => Article::count(),
            'totalServices' => Service::count(),
            'totalGalleries' => Gallery::count(),
            'featuredServices' => Service::where('is_featured', true)->count(),
            'latestArticles' => Article::latest()->take(5)->get(),
        ]);
    }
}
