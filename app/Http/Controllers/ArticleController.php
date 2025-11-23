<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Like;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function toggleLike(Request $request, $id_artikel)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Anda harus login terlebih dahulu'], 401);
        }

        $article = Article::findOrFail($id_artikel);
        $userId = Auth::id();

        $existingLike = Like::where('id_artikel', $id_artikel)
                           ->where('id_user', $userId)
                           ->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            Like::create([
                'id_artikel' => $id_artikel,
                'id_user' => $userId,
                'tanggal' => now()->format('Y-m-d H:i:s')
            ]);
            $liked = true;
        }

        $likesCount = $article->likesCount();

        return response()->json([
            'liked' => $liked,
            'likes_count' => $likesCount
        ]);
    }

    public function storeComment(Request $request, $id_artikel)
    {
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Anda harus login terlebih dahulu');
        }

        $request->validate([
            'isi_komentar' => 'required|string|max:1000'
        ]);

        Komentar::create([
            'id_artikel' => $id_artikel,
            'id_user' => Auth::id(),
            'isi_komentar' => $request->isi_komentar,
            'tanggal' => now()
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan');
    }
}