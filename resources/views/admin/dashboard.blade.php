@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<style>
.galaxy-bg {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
    color: white;
}
.galaxy-card-1 {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
}
.galaxy-card-2 {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
    color: white;
}
.galaxy-card-3 {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border: none;
    color: white;
}
.galaxy-card-4 {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    border: none;
    color: #333;
}
.galaxy-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: bold;
}
.galaxy-progress-1 { background: linear-gradient(90deg, #667eea, #764ba2); }
.galaxy-progress-2 { background: linear-gradient(90deg, #f093fb, #f5576c); }
.galaxy-progress-3 { background: linear-gradient(90deg, #4facfe, #00f2fe); }
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 galaxy-header">Dashboard Admin Sekolah</h1>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Total Artikel Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card galaxy-card-1 shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">
                            Total Artikel</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalArticles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Kategori Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card galaxy-card-2 shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">
                            Total Kategori</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalCategories ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total User Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card galaxy-card-3 shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">Total User</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalUsers ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Artikel Pending Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card galaxy-card-4 shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 opacity-75">
                            Artikel Pending</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $pendingArticles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Artikel Terbaru -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Artikel Terbaru</h6>
            </div>
            <div class="card-body">
                @if(isset($recentArticles) && $recentArticles->count() > 0)
                    @foreach($recentArticles as $article)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-primary">
                                <i class="fas fa-file-alt text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">{{ $article->created_at->format('d M Y') }}</div>
                            <span class="font-weight-bold">{{ Str::limit($article->judul, 50) }}</span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted">Belum ada artikel</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistik User -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik User</h6>
            </div>
            <div class="card-body">
                <h4 class="small font-weight-bold">Admin <span class="float-right">{{ $adminCount ?? 0 }}</span></h4>
                <div class="progress mb-4">
                    <div class="progress-bar galaxy-progress-1" role="progressbar" style="width: {{ $adminCount > 0 ? ($adminCount / ($totalUsers ?: 1)) * 100 : 0 }}%" aria-valuenow="{{ $adminCount ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <h4 class="small font-weight-bold">Guru <span class="float-right">{{ $guruCount ?? 0 }}</span></h4>
                <div class="progress mb-4">
                    <div class="progress-bar galaxy-progress-2" role="progressbar" style="width: {{ $guruCount > 0 ? ($guruCount / ($totalUsers ?: 1)) * 100 : 0 }}%" aria-valuenow="{{ $guruCount ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <h4 class="small font-weight-bold">Siswa <span class="float-right">{{ $siswaCount ?? 0 }}</span></h4>
                <div class="progress mb-4">
                    <div class="progress-bar galaxy-progress-3" role="progressbar" style="width: {{ $siswaCount > 0 ? ($siswaCount / ($totalUsers ?: 1)) * 100 : 0 }}%" aria-valuenow="{{ $siswaCount ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection