<div class="article-preview">
    <div class="text-center mb-4">
        @if($article->foto)
            <img src="{{ asset('assets/img/blog/' . $article->foto) }}" class="img-fluid rounded" style="max-height: 300px;">
        @endif
    </div>
    
    <h2 class="mb-3">{{ $article->judul }}</h2>
    
    <div class="article-meta mb-4">
        <span class="badge bg-primary me-2">{{ $article->kategori->nama_kategori }}</span>
        <span class="text-muted">
            <i class="bi bi-person me-1"></i>{{ $article->user->nama }}
        </span>
        <span class="text-muted ms-3">
            <i class="bi bi-calendar3 me-1"></i>{{ $article->tanggal->format('d M Y') }}
        </span>
    </div>
    
    <div class="article-content">
        {!! nl2br(e($article->isi)) !!}
    </div>
</div>