<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Article;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index($id_kategori = null)
    {
        $kategoris = Kategori::withCount(['articles' => function($query) {
            $query->where('status', 'publish');
        }])->get();
        
        $selectedKategori = null;
        
        if ($id_kategori) {
            $selectedKategori = Kategori::findOrFail($id_kategori);
            $articles = Article::with('kategori')
                ->where('status', 'publish')
                ->where('id_kategori', $id_kategori)
                ->latest('tanggal')
                ->paginate(6);
        } else {
            $articles = Article::with('kategori')
                ->where('status', 'publish')
                ->latest('tanggal')
                ->paginate(6);
        }
        
        $recentPosts = Article::with('kategori')
            ->where('status', 'publish')
            ->latest('tanggal')
            ->take(5)
            ->get();
        
        return view('category', compact('kategoris', 'articles', 'selectedKategori', 'recentPosts'));
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        $kategori = $request->get('kategori');
        $tanggal = $request->get('tanggal');
        
        $articles = Article::with('kategori')
            ->where('status', 'publish')
            ->when($query, function($q) use ($query) {
                $q->where('judul', 'like', '%' . $query . '%');
            })
            ->when($kategori, function($q) use ($kategori) {
                $q->where('id_kategori', $kategori);
            })
            ->when($tanggal, function($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            })
            ->latest('tanggal')
            ->paginate(6);
            
        $kategoris = Kategori::withCount(['articles' => function($query) {
            $query->where('status', 'publish');
        }])->get();
        
        $recentPosts = Article::with('kategori')
            ->where('status', 'publish')
            ->latest('tanggal')
            ->take(5)
            ->get();
            
        $selectedKategori = $kategori ? Kategori::find($kategori) : null;
        
        // Append search parameters to pagination links
        $articles->appends($request->query());
        
        return view('category', compact('kategoris', 'articles', 'selectedKategori', 'recentPosts'))
            ->with('searchQuery', $query)
            ->with('searchKategori', $kategori)
            ->with('searchTanggal', $tanggal);
    }
}
