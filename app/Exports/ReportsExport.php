<?php

namespace App\Exports;

use App\Models\Article;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class ReportsExport
{
    public function exportToCSV()
    {
        $categoryReports = DB::table('kategori')
            ->leftJoin('artikel', 'kategori.id_kategori', '=', 'artikel.id_kategori')
            ->select(
                'kategori.nama_kategori',
                DB::raw('COUNT(artikel.id_artikel) as total_articles'),
                DB::raw('SUM(CASE WHEN artikel.status = "publish" THEN 1 ELSE 0 END) as published_articles'),
                DB::raw('SUM(CASE WHEN artikel.status = "draft" THEN 1 ELSE 0 END) as draft_articles')
            )
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
            ->get();

        $filename = 'laporan_aktivitas_' . date('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://output', 'w');
        
        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Add BOM for UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add headers
        fputcsv($handle, ['Kategori', 'Total Artikel', 'Artikel Published', 'Artikel Draft']);
        
        // Add data
        foreach ($categoryReports as $report) {
            fputcsv($handle, [
                $report->nama_kategori,
                $report->total_articles,
                $report->published_articles,
                $report->draft_articles
            ]);
        }
        
        fclose($handle);
        exit;
    }
    
    public function exportToPDF()
    {
        $totalArticles = Article::count();
        $publishedArticles = Article::where('status', 'publish')->count();
        $draftArticles = Article::where('status', 'draft')->count();
        
        $categoryReports = DB::table('kategori')
            ->leftJoin('artikel', 'kategori.id_kategori', '=', 'artikel.id_kategori')
            ->select(
                'kategori.nama_kategori',
                DB::raw('COUNT(artikel.id_artikel) as total_articles'),
                DB::raw('SUM(CASE WHEN artikel.status = "publish" THEN 1 ELSE 0 END) as published_articles'),
                DB::raw('SUM(CASE WHEN artikel.status = "draft" THEN 1 ELSE 0 END) as draft_articles')
            )
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
            ->get();
            
        return view('admin.reports-pdf', compact(
            'totalArticles', 'publishedArticles', 'draftArticles', 'categoryReports'
        ));
    }
}