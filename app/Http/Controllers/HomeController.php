<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();
        $products = Product::latest()->take(3)->get();
        $articles = Article::latest()->take(2)->get();

        return view('home', compact('profile', 'products', 'articles'));
    }

    public function profil()
    {
        $profile = CompanyProfile::first();
        return view('public.profil', compact('profile'));
    }

    public function produk()
    {
        $profile = CompanyProfile::first();
        $products = Product::latest()->get();
        return view('public.produk', compact('profile', 'products'));
    }

    public function berita()
    {
        $profile = CompanyProfile::first();
        $articles = Article::latest()->get();
        return view('public.berita', compact('profile', 'articles'));
    }

    public function galeri()
    {
        $profile = CompanyProfile::first();
        $galleries = Gallery::latest()->get();
        return view('public.galeri', compact('profile', 'galleries'));
    }
}