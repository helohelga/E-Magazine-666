<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Kategori;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $featuredArticle = Article::with('kategori')->where('status', 'publish')->latest('tanggal')->first();
        $articles = Article::with('kategori')->where('status', 'publish')->latest('tanggal')->skip(1)->take(4)->get();
        $sliderArticles = Article::with('kategori')->where('status', 'publish')->latest('tanggal')->take(5)->get();
        
        // Old Post - ambil artikel yang tidak ada di featured dan articles
        $usedIds = collect([$featuredArticle])->merge($articles)->pluck('id_artikel')->filter();
        $categoryArticles = Article::with('kategori')
                                 ->where('status', 'publish')
                                 ->whereNotIn('id_artikel', $usedIds)
                                 ->latest('tanggal')
                                 ->take(9)
                                 ->get();
        
        return view('index', compact('featuredArticle', 'articles', 'categoryArticles', 'sliderArticles'));
    }

    public function show($id_artikel)
    {
        $article = Article::with(['kategori', 'user', 'comments.user'])
                         ->where('id_artikel', $id_artikel)
                         ->where('status', 'publish')
                         ->firstOrFail();
        return view('blog-details', compact('article'));
    }
}
