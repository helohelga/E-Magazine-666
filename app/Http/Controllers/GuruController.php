<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;
use App\Models\Komentar;

class GuruController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $myArticles = Article::where('id_user', $user->id_user)->count();
        $publishedArticles = Article::where('id_user', $user->id_user)->where('status', 'publish')->count();
        $draftArticles = Article::where('id_user', $user->id_user)->where('status', 'draft')->count();
        $pendingArticles = Article::where('status', 'draft')->where('id_user', '!=', $user->id_user)->count();
        
        $totalComments = Komentar::whereHas('article', function($query) use ($user) {
            $query->where('id_user', $user->id_user);
        })->count();
        
        $recentArticles = Article::where('id_user', $user->id_user)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentComments = Komentar::whereHas('article', function($query) use ($user) {
            $query->where('id_user', $user->id_user);
        })->with(['user', 'article'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact(
            'myArticles', 'publishedArticles', 'draftArticles', 'pendingArticles',
            'totalComments', 'recentArticles', 'recentComments'
        ));
    }

    public function articles()
    {
        $articles = Article::where('id_user', Auth::user()->id_user)
            ->with('kategori')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('guru.articles.index', compact('articles'));
    }

    public function createArticle()
    {
        $categories = \App\Models\Kategori::all();
        return view('guru.articles.create', compact('categories'));
    }

    public function storeArticle(Request $request)
    {
        try {
            $request->validate([
                'judul' => 'required|max:255',
                'isi' => 'required',
                'id_kategori' => 'required|exists:kategori,id_kategori',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'required|in:draft,publish'
            ]);

            $data = [
                'judul' => $request->judul,
                'isi' => $request->isi,
                'id_kategori' => $request->id_kategori,
                'id_user' => Auth::user()->id_user,
                'tanggal' => now(),
                'status' => $request->status
            ];

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $filename = time() . '.' . $foto->getClientOriginalExtension();
                $foto->move(public_path('assets/img/blog'), $filename);
                $data['foto'] = $filename;
            }

            Article::create($data);

            return redirect()->route('guru.articles')->with('success', 'Artikel berhasil dibuat');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat artikel: ' . $e->getMessage());
        }
    }

    public function editArticle($id)
    {
        $article = Article::where('id_artikel', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();
            
        return view('guru.articles.edit', compact('article'));
    }

    public function updateArticle(Request $request, $id)
    {
        $article = Article::where('id_artikel', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();
            
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,publish'
        ]);

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->id_kategori,
            'status' => $request->status
        ];

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if($article->foto && file_exists(public_path('assets/img/blog/' . $article->foto))) {
                unlink(public_path('assets/img/blog/' . $article->foto));
            }
            
            $foto = $request->file('foto');
            $filename = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('assets/img/blog'), $filename);
            $data['foto'] = $filename;
        }

        $article->update($data);

        return redirect()->route('guru.articles')->with('success', 'Artikel berhasil diupdate');
    }

    public function destroyArticle($id)
    {
        // Implementation for deleting article
    }

    public function comments()
    {
        $comments = Komentar::whereHas('article', function($query) {
            $query->where('id_user', Auth::user()->id_user);
        })->with(['user', 'article'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('guru.comments.index', compact('comments'));
    }

    public function approveComment($id)
    {
        // Implementation for approving comment
    }

    public function destroyComment($id)
    {
        $comment = Komentar::whereHas('article', function($query) {
            $query->where('id_user', Auth::user()->id_user);
        })->findOrFail($id);
        
        $comment->delete();
        
        return response()->json(['success' => true]);
    }

    public function verifyArticles()
    {
        $articles = Article::where('status', 'draft')
            ->where('id_user', '!=', Auth::user()->id_user) // Exclude own articles
            ->with(['user', 'kategori'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.articles.verify', compact('articles'));
    }

    public function approveArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->update(['status' => 'publish']);
        
        return response()->json(['success' => true]);
    }

    public function rejectArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->update(['status' => 'draft']);
        
        return response()->json(['success' => true]);
    }

    public function previewArticle($id)
    {
        $article = Article::with(['kategori', 'user'])
                         ->where('id_artikel', $id)
                         ->firstOrFail();
        return view('guru.articles.preview', compact('article'));
    }
}