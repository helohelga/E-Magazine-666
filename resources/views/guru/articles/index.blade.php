@extends('main')

@section('content')
<style>
.article-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    border: none;
}

.article-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.article-image {
    height: 200px;
    object-fit: cover;
    width: 100%;
}

.article-placeholder {
    height: 200px;
    background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}

.status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 8px 16px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.8rem;
}

.status-draft {
    background: linear-gradient(45deg, #ffecd2 0%, #fcb69f 100%);
    color: #8b4513;
}

.status-publish {
    background: linear-gradient(45deg, #a8edea 0%, #fed6e3 100%);
    color: #2d5016;
}

.article-content {
    padding: 1.5rem;
}

.article-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.article-excerpt {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.article-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 1rem;
    border-top: 1px solid #f1f3f4;
}

.article-date {
    color: #8e9aaf;
    font-size: 0.85rem;
}

.article-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-edit {
    background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 100%);
    color: white;
    border: none;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
    color: white;
}

.btn-view {
    background: linear-gradient(45deg, #11998e 0%, #38ef7d 100%);
    color: white;
    border: none;
}

.btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
    color: white;
}

.create-btn {
    background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 100%);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.create-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 154, 158, 0.3);
    color: white;
}

.page-header {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 3rem;
    border-radius: 0 0 50px 50px;
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #6c757d;
}

.empty-icon {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 1rem;
}
</style>

<div class="page-header">
    <div class="container">
        <div class="text-center">
            <h1 class="display-4 mb-3">My Articles</h1>
            <p class="lead">Create and manage your educational content</p>
        </div>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="mb-4 text-center">
        <a href="{{ route('guru.articles.create') }}" class="create-btn">
            <i class="bi bi-plus-circle me-2"></i>Create New Article
        </a>
    </div>
    
    @if($articles->count() > 0)
        <div class="row">
            @foreach($articles as $article)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="article-card h-100 position-relative">
                    <div class="status-badge {{ $article->status == 'publish' ? 'status-publish' : 'status-draft' }}">
                        @if($article->status == 'publish')
                            <i class="bi bi-check-circle me-1"></i>Published
                        @else
                            <i class="bi bi-clock me-1"></i>Draft
                        @endif
                    </div>
                    
                    @if($article->foto)
                        <img src="{{ asset('assets/img/blog/' . $article->foto) }}" 
                             class="article-image" alt="{{ $article->judul }}">
                    @else
                        <div class="article-placeholder">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif
                    
                    <div class="article-content d-flex flex-column h-100">
                        <h5 class="article-title">{{ $article->judul }}</h5>
                        <p class="article-excerpt">{{ Str::limit($article->isi, 120) }}</p>
                        <div class="article-meta">
                            <span class="article-date">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $article->tanggal ? $article->tanggal->format('M d, Y') : $article->created_at->format('M d, Y') }}
                            </span>
                            <div class="article-actions">
                                <a href="{{ route('guru.articles.edit', $article->id_artikel) }}" class="btn-action btn-edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($article->status == 'publish')
                                    <a href="{{ route('blog-details', $article->id_artikel) }}" class="btn-action btn-view" target="_blank">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-journal-text"></i>
            </div>
            <h3>No Articles Yet</h3>
            <p>You haven't created any articles yet. Start sharing your knowledge!</p>
            <a href="{{ route('guru.articles.create') }}" class="create-btn mt-3">
                <i class="bi bi-plus-circle me-2"></i>Create Your First Article
            </a>
        </div>
    @endif
</div>
@endsection