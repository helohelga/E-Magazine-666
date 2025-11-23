@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<style>
.galaxy-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: bold;
}
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 galaxy-header">Laporan Artikel</h1>
    <div class="btn-group">
        <button class="btn btn-sm shadow-sm" style="background: linear-gradient(135deg, #f093fb, #f5576c); border: none; color: white;" onclick="exportPDF()">
            <i class="fas fa-file-pdf fa-sm text-white-50"></i> Export PDF
        </button>
        <button class="btn btn-sm shadow-sm" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none; color: white;" onclick="exportExcel()">
            <i class="fas fa-file-excel fa-sm text-white-50"></i> Export Excel
        </button>
    </div>
</div>

<!-- Filter Form -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kelompokkan berdasarkan:</label>
                <select name="group_by" class="form-select" onchange="toggleFilters()">
                    <option value="category" {{ request('group_by') == 'category' ? 'selected' : '' }}>Kategori</option>
                    <option value="month" {{ request('group_by') == 'month' ? 'selected' : '' }}>Bulan</option>
                </select>
            </div>
            <div class="col-md-2" id="yearFilter" style="{{ request('group_by') == 'month' ? '' : 'display:none' }}">
                <label class="form-label">Tahun:</label>
                <select name="year" class="form-select">
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2" id="monthFilter" style="{{ request('group_by') == 'month' ? '' : 'display:none' }}">
                <label class="form-label">Bulan (opsional):</label>
                <select name="month" class="form-select">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card shadow h-100 py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">
                            Total Artikel Published</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalArticles }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if(request('group_by') == 'month')
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card shadow h-100 py-2" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">
                            Tahun {{ request('year', date('Y')) }}</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $articles->count() }} Artikel</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card shadow h-100 py-2" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">
                            Laporan Dibuat</div>
                        <div class="h5 mb-0 font-weight-bold">{{ date('d M Y') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-bar fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Laporan Statistik -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h6 class="m-0 font-weight-bold">
                    @if(request('group_by') == 'month')
                        Laporan per Bulan - {{ request('year', date('Y')) }}
                    @else
                        Laporan per Kategori
                    @endif
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                @if(request('group_by') == 'month')
                                    <th>Bulan</th>
                                    <th>Jumlah Artikel</th>
                                @else
                                    <th>Kategori</th>
                                    <th>Jumlah Artikel</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if(request('group_by') == 'month')
                                @foreach($monthlyReports as $report)
                                <tr>
                                    <td>{{ $report->month_name }}</td>
                                    <td>{{ $report->total_articles }}</td>
                                </tr>
                                @endforeach
                            @else
                                @foreach($categoryReports as $report)
                                <tr>
                                    <td>{{ $report->nama_kategori }}</td>
                                    <td>{{ $report->total_articles }}</td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Artikel -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <h6 class="m-0 font-weight-bold">Daftar Artikel ({{ $articles->count() }})</h6>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @foreach($articles->take(20) as $article)
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="mr-3">
                        <div class="icon-circle bg-primary">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small text-gray-500">{{ $article->tanggal ? \Carbon\Carbon::parse($article->tanggal)->format('d M Y') : '-' }}</div>
                        <span class="font-weight-bold">{{ Str::limit($article->judul, 50) }}</span>
                        <div class="small text-muted">{{ $article->kategori->nama_kategori ?? 'Tanpa Kategori' }} • {{ $article->user->nama ?? 'Admin' }}</div>
                    </div>
                </div>
                @endforeach
                @if($articles->count() > 20)
                    <div class="text-center text-muted">... dan {{ $articles->count() - 20 }} artikel lainnya</div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .sidebar, .navbar, .footer {
        display: none !important;
    }
    .card {
        border: 1px solid #000 !important;
    }
}
</style>

<script>
function toggleFilters() {
    const groupBy = document.querySelector('select[name="group_by"]').value;
    const yearFilter = document.getElementById('yearFilter');
    const monthFilter = document.getElementById('monthFilter');
    
    if (groupBy === 'month') {
        yearFilter.style.display = 'block';
        monthFilter.style.display = 'block';
    } else {
        yearFilter.style.display = 'none';
        monthFilter.style.display = 'none';
    }
}

function exportExcel() {
    const params = new URLSearchParams(window.location.search);
    window.open('{{ route("admin.reports.export.excel") }}?' + params.toString(), '_blank');
}

function exportPDF() {
    const params = new URLSearchParams(window.location.search);
    window.open('{{ route("admin.reports.export.pdf") }}?' + params.toString(), '_blank');
}
</script>
@endsection