@extends('layouts.admin')

@section('title', 'Dashboard Guru')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Guru</h1>
    <a href="{{ route('guru.articles.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tulis Artikel Baru
    </a>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Total Artikel Saya -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Artikel Saya</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $myArticles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-edit fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Artikel Published -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Artikel Published</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $publishedArticles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Artikel Perlu Verifikasi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            <a href="{{ route('guru.verify.articles') }}" class="text-info text-decoration-none">
                                Perlu Verifikasi
                            </a>
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingArticles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Artikel Draft Saya -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Draft Saya</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $draftArticles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Artikel Terbaru Saya -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Artikel Terbaru Saya</h6>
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
                        <div class="flex-grow-1">
                            <div class="small text-gray-500">{{ $article->created_at->format('d M Y') }}</div>
                            <span class="font-weight-bold">{{ Str::limit($article->judul, 50) }}</span>
                            <div class="small">
                                <span class="badge badge-{{ $article->status == 'published' ? 'success' : 'warning' }}">
                                    {{ ucfirst($article->status) }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('guru.articles.edit', $article->id_artikel) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted">Belum ada artikel. <a href="{{ route('guru.articles.create') }}">Tulis artikel pertama Anda!</a></p>
                @endif
            </div>
        </div>
    </div>

    <!-- Komentar Terbaru -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Komentar Terbaru</h6>
            </div>
            <div class="card-body">
                @if(isset($recentComments) && $recentComments->count() > 0)
                    @foreach($recentComments as $comment)
                    <div class="mb-3">
                        <div class="small text-gray-500">{{ $comment->created_at ? $comment->created_at->format('d M Y') : '-' }}</div>
                        <div class="font-weight-bold">{{ $comment->user->nama }}</div>
                        <div class="small">{{ Str::limit($comment->isi_komentar, 50) }}</div>
                        <div class="small text-muted">pada: {{ Str::limit($comment->article->judul, 30) }}</div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted">Belum ada komentar</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection