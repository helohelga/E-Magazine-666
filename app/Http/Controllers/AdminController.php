<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Kategori;
use App\Models\User;
use App\Exports\ReportsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalArticles = Article::count();
        $totalCategories = Kategori::count();
        $totalUsers = User::count();
        $pendingArticles = Article::where('status', 'draft')->count();
        
        $adminCount = User::where('role', 'admin')->count();
        $guruCount = User::where('role', 'guru')->count();
        $siswaCount = User::where('role', 'siswa')->count();
        
        $recentArticles = Article::with(['kategori', 'user'])
            ->latest('created_at')
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalArticles', 'totalCategories', 'totalUsers', 'pendingArticles',
            'adminCount', 'guruCount', 'siswaCount', 'recentArticles'
        ));
    }
    
    public function categories()
    {
        $categories = Kategori::withCount('articles')->get();
        return view('admin.categories.index', compact('categories'));
    }
    
    public function createCategory()
    {
        return view('admin.categories.create');
    }
    
    public function storeCategory(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori,nama_kategori|max:255'
        ]);
        
        Kategori::create($request->only('nama_kategori'));
        
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan');
    }
    
    public function editCategory($id)
    {
        $category = Kategori::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }
    
    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori,nama_kategori,'.$id.',id_kategori|max:255'
        ]);
        
        $category = Kategori::findOrFail($id);
        $category->update($request->only('nama_kategori'));
        
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diupdate');
    }
    
    public function destroyCategory($id)
    {
        $category = Kategori::findOrFail($id);
        $articleCount = $category->articles()->count();
        
        if($articleCount > 0) {
            return redirect()->route('admin.categories')->with('error', 
                "Kategori '{$category->nama_kategori}' tidak dapat dihapus karena masih memiliki {$articleCount} artikel. Hapus atau pindahkan artikel terlebih dahulu."
            );
        }
        
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
    }
    
    public function users()
    {
        $users = User::orderBy('role')->orderBy('nama')->get();
        return view('admin.users.index', compact('users'));
    }
    
    public function createUser()
    {
        return view('admin.users.create');
    }
    
    public function storeUser(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'username' => 'required|unique:users,username|max:255',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:admin,guru,siswa'
        ]);
        
        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);
        
        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }
    
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }
    
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|max:255',
            'username' => 'required|unique:users,username,'.$id.',id_user|max:255',
            'password' => 'nullable|confirmed|min:6',
            'role' => 'required|in:admin,guru,siswa'
        ]);
        
        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role
        ];
        
        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }
        
        $user->update($data);
        
        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate');
    }
    
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id_user == Auth::user()->id_user) {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa menghapus akun sendiri');
        }
        
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }
    
    public function articles(Request $request)
    {
        $query = Article::with(['user', 'kategori']);
        
        // Filter berdasarkan tanggal
        if ($request->filled('sort_date')) {
            if ($request->sort_date == 'oldest') {
                $query->orderBy('created_at', 'asc');
            } else {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        $articles = $query->paginate(10);
            
        return view('admin.articles.index', compact('articles'));
    }
    
    public function approveArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->update(['status' => 'publish']);
        
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil disetujui');
    }
    
    public function rejectArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->update(['status' => 'draft']);
        
        return redirect()->route('admin.articles')->with('success', 'Artikel ditolak');
    }
    
    public function destroyArticle($id)
    {
        $article = Article::findOrFail($id);
        
        // Hapus file foto jika ada
        if($article->foto && file_exists(public_path('assets/img/blog/' . $article->foto))) {
            unlink(public_path('assets/img/blog/' . $article->foto));
        }
        
        $article->delete();
        
        return response()->json(['success' => true]);
    }
    
    public function previewArticle($id)
    {
        $article = Article::with(['user', 'kategori'])->findOrFail($id);
        return response()->json($article);
    }

    public function reports(Request $request)
    {
        $groupBy = $request->get('group_by', 'category');
        $month = $request->get('month');
        $year = $request->get('year', date('Y'));
        
        $totalArticles = Article::where('status', 'publish')->count();
        $publishedArticles = Article::where('status', 'publish')->count();
        $draftArticles = Article::where('status', 'draft')->count();
        
        if ($groupBy === 'month') {
            $monthlyReports = DB::table('artikel')
                ->where('status', 'publish')
                ->whereYear('tanggal', $year)
                ->select(
                    DB::raw('MONTH(tanggal) as month'),
                    DB::raw('MONTHNAME(tanggal) as month_name'),
                    DB::raw('COUNT(*) as total_articles')
                )
                ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('MONTHNAME(tanggal)'))
                ->orderBy(DB::raw('MONTH(tanggal)'))
                ->get();
                
            $articles = Article::with(['kategori', 'user'])
                ->where('status', 'publish')
                ->whereYear('tanggal', $year)
                ->when($month, function($query) use ($month) {
                    return $query->whereMonth('tanggal', $month);
                })
                ->orderBy('tanggal', 'desc')
                ->get();
                
            return view('admin.reports', compact(
                'totalArticles', 'publishedArticles', 'draftArticles',
                'monthlyReports', 'articles', 'groupBy', 'year', 'month'
            ));
        } else {
            $categoryReports = DB::table('kategori')
                ->leftJoin('artikel', function($join) {
                    $join->on('kategori.id_kategori', '=', 'artikel.id_kategori')
                         ->where('artikel.status', '=', 'publish');
                })
                ->select(
                    'kategori.nama_kategori',
                    DB::raw('COUNT(artikel.id_artikel) as total_articles')
                )
                ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
                ->get();
                
            $articles = Article::with(['kategori', 'user'])
                ->where('status', 'publish')
                ->orderBy('tanggal', 'desc')
                ->get();
                
            return view('admin.reports', compact(
                'totalArticles', 'publishedArticles', 'draftArticles',
                'categoryReports', 'articles', 'groupBy'
            ));
        }
    }
    
    public function exportExcel(Request $request)
    {
        $groupBy = $request->get('group_by', 'category');
        $month = $request->get('month');
        $year = $request->get('year', date('Y'));
        
        $filename = 'laporan_artikel_' . date('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        if ($groupBy === 'month') {
            fputcsv($handle, ['Bulan', 'Tahun', 'Jumlah Artikel']);
            
            $monthlyReports = DB::table('artikel')
                ->where('status', 'publish')
                ->whereYear('tanggal', $year)
                ->select(
                    DB::raw('MONTHNAME(tanggal) as month_name'),
                    DB::raw('COUNT(*) as total_articles')
                )
                ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('MONTHNAME(tanggal)'))
                ->orderBy(DB::raw('MONTH(tanggal)'))
                ->get();
                
            foreach ($monthlyReports as $report) {
                fputcsv($handle, [$report->month_name, $year, $report->total_articles]);
            }
        } else {
            fputcsv($handle, ['Kategori', 'Jumlah Artikel']);
            
            $categoryReports = DB::table('kategori')
                ->leftJoin('artikel', function($join) {
                    $join->on('kategori.id_kategori', '=', 'artikel.id_kategori')
                         ->where('artikel.status', '=', 'publish');
                })
                ->select(
                    'kategori.nama_kategori',
                    DB::raw('COUNT(artikel.id_artikel) as total_articles')
                )
                ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
                ->get();
                
            foreach ($categoryReports as $report) {
                fputcsv($handle, [$report->nama_kategori, $report->total_articles]);
            }
        }
        
        fclose($handle);
        exit;
    }
    
    public function exportPDF(Request $request)
    {
        $groupBy = $request->get('group_by', 'category');
        $month = $request->get('month');
        $year = $request->get('year', date('Y'));
        
        if ($groupBy === 'month') {
            $monthlyReports = DB::table('artikel')
                ->where('status', 'publish')
                ->whereYear('tanggal', $year)
                ->select(
                    DB::raw('MONTH(tanggal) as month'),
                    DB::raw('MONTHNAME(tanggal) as month_name'),
                    DB::raw('COUNT(*) as total_articles')
                )
                ->groupBy(DB::raw('MONTH(tanggal)'), DB::raw('MONTHNAME(tanggal)'))
                ->orderBy(DB::raw('MONTH(tanggal)'))
                ->get();
                
            $articles = Article::with(['kategori', 'user'])
                ->where('status', 'publish')
                ->whereYear('tanggal', $year)
                ->when($month, function($query) use ($month) {
                    return $query->whereMonth('tanggal', $month);
                })
                ->orderBy('tanggal', 'desc')
                ->get();
                
            $html = view('admin.reports-pdf', compact(
                'monthlyReports', 'articles', 'groupBy', 'year', 'month'
            ))->render();
        } else {
            $categoryReports = DB::table('kategori')
                ->leftJoin('artikel', function($join) {
                    $join->on('kategori.id_kategori', '=', 'artikel.id_kategori')
                         ->where('artikel.status', '=', 'publish');
                })
                ->select(
                    'kategori.nama_kategori',
                    DB::raw('COUNT(artikel.id_artikel) as total_articles')
                )
                ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
                ->get();
                
            $articles = Article::with(['kategori', 'user'])
                ->where('status', 'publish')
                ->orderBy('tanggal', 'desc')
                ->get();
                
            $html = view('admin.reports-pdf', compact(
                'categoryReports', 'articles', 'groupBy'
            ))->render();
        }
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'inline; filename="laporan_artikel_' . date('Y-m-d') . '.html"');
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->route('admin.dashboard');
        }
        
        // Search articles
        $articles = Article::with(['user', 'kategori'])
            ->where('judul', 'LIKE', "%{$query}%")
            ->orWhere('isi', 'LIKE', "%{$query}%")
            ->orWhereHas('user', function($q) use ($query) {
                $q->where('nama', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('kategori', function($q) use ($query) {
                $q->where('nama_kategori', 'LIKE', "%{$query}%");
            })
            ->paginate(10);
            
        // Search categories
        $categories = Kategori::where('nama_kategori', 'LIKE', "%{$query}%")
            ->withCount('articles')
            ->get();
            
        // Search users
        $users = User::where('nama', 'LIKE', "%{$query}%")
            ->orWhere('username', 'LIKE', "%{$query}%")
            ->get();
        
        return view('admin.search', compact('articles', 'categories', 'users', 'query'));
    }
}