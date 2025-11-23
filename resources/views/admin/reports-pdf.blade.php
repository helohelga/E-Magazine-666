<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Artikel E-Magazine</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            color: #7f8c8d;
        }
        .summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        .summary h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .article-list {
            margin-top: 20px;
        }
        .article-item {
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }
        .article-title {
            font-weight: bold;
            color: #2c3e50;
        }
        .article-meta {
            font-size: 12px;
            color: #7f8c8d;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ARTIKEL E-MAGAZINE</h1>
        <p>Sistem Informasi E-Mading Sekolah</p>
        <p>Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <div class="summary">
        <h3>Ringkasan Laporan</h3>
        @if(request('group_by') == 'month')
            <p><strong>Jenis Laporan:</strong> Laporan per Bulan</p>
            <p><strong>Tahun:</strong> {{ request('year', date('Y')) }}</p>
            @if(request('month'))
                <p><strong>Bulan:</strong> {{ date('F', mktime(0,0,0,request('month'),1)) }}</p>
            @endif
            <p><strong>Total Artikel:</strong> {{ $articles->count() }} artikel</p>
        @else
            <p><strong>Jenis Laporan:</strong> Laporan per Kategori</p>
            <p><strong>Total Artikel:</strong> {{ $articles->count() }} artikel</p>
            <p><strong>Total Kategori:</strong> {{ $categoryReports->count() }} kategori</p>
        @endif
    </div>

    @if(request('group_by') == 'month')
        <h3>Statistik per Bulan - {{ request('year', date('Y')) }}</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Bulan</th>
                    <th>Jumlah Artikel</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthlyReports as $index => $report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $report->month_name }}</td>
                    <td>{{ $report->total_articles }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <h3>Statistik per Kategori</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Jumlah Artikel</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categoryReports as $index => $report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $report->nama_kategori }}</td>
                    <td>{{ $report->total_articles }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="article-list">
        <h3>Daftar Artikel yang Sudah Tayang</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tanggal Tayang</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $index => $article)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $article->judul }}</td>
                    <td>{{ $article->kategori->nama_kategori ?? 'Tanpa Kategori' }}</td>
                    <td>{{ $article->user->nama ?? 'Admin' }}</td>
                    <td>{{ $article->tanggal ? \Carbon\Carbon::parse($article->tanggal)->format('d M Y') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem E-Magazine</p>
        <p>© {{ date('Y') }} E-Magazine Sekolah. Semua hak dilindungi.</p>
    </div>

    <script>
        // Auto print when opened
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
    </script>
</body>
</html>