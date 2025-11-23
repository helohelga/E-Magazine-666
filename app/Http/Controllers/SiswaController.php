<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;
use App\Models\Komentar;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $myArticles = Article::where('id_user', $user->id_user)->count();
        $publishedArticles = Article::where('id_user', $user->id_user)->where('status', 'publish')->count();
        $myComments = Komentar::where('id_user', $user->id_user)->count();
        
        $recentArticles = Article::where('id_user', $user->id_user)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentComments = Komentar::where('id_user', $user->id_user)
            ->with(['article'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('siswa.dashboard', compact(
            'myArticles', 'publishedArticles', 'myComments', 
            'recentArticles', 'recentComments'
        ));
    }

    public function articles()
    {
        $articles = Article::where('id_user', Auth::user()->id_user)
            ->with('kategori')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('siswa.articles.index', compact('articles'));
    }

    public function createArticle()
    {
        $categories = \App\Models\Kategori::all();
        return view('siswa.articles.create', compact('categories'));
    }

    public function storeArticle(Request $request)
    {
        try {
            $request->validate([
                'judul' => 'required|max:255',
                'isi' => 'required',
                'id_kategori' => 'required|exists:kategori,id_kategori',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $data = [
                'judul' => $request->judul,
                'isi' => $request->isi,
                'id_kategori' => $request->id_kategori,
                'id_user' => Auth::user()->id_user,
                'tanggal' => now(),
                'status' => 'draft'
            ];

            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $filename = time() . '.' . $foto->getClientOriginalExtension();
                $foto->move(public_path('assets/img/blog'), $filename);
                $data['foto'] = $filename;
            }

            Article::create($data);

            return redirect()->route('siswa.articles')->with('success', 'Artikel berhasil dibuat dan menunggu persetujuan admin');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat artikel: ' . $e->getMessage());
        }
    }

    public function editArticle($id)
    {
        $article = Article::where('id_artikel', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();
            
        return view('siswa.articles.edit', compact('article'));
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
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->id_kategori,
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

        return redirect()->route('siswa.articles')->with('success', 'Artikel berhasil diupdate');
    }

    public function destroyArticle($id)
    {
        // Implementation for deleting article
    }
}