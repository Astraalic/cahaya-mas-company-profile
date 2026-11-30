<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalArticles = Article::count();
        $totalGalleries = Gallery::count();
        $profile = CompanyProfile::first();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalArticles',
            'totalGalleries',
            'profile'
        ));
    }
}