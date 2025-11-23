@extends('main')

@section('content')
<style>
.verify-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    border: none;
}

.verify-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.article-image {
    height: 150px;
    object-fit: cover;
    width: 100%;
}

.article-placeholder {
    height: 150px;
    background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
}

.verify-content {
    padding: 1.5rem;
}

.verify-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.verify-excerpt {
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.verify-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f3f4;
}

.verify-author {
    color: #8e9aaf;
    font-size: 0.85rem;
}

.verify-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-approve {
    background: linear-gradient(45deg, #11998e 0%, #38ef7d 100%);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
    color: white;
}

.btn-reject {
    background: linear-gradient(45deg, #ff6b6b 0%, #ffa8a8 100%);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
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
            <h1 class="display-4 mb-3">Verify Student Articles</h1>
            <p class="lead">Review and approve student submissions</p>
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
    
    @if($articles->count() > 0)
        <div class="row">
            @foreach($articles as $article)
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="verify-card">
                    <div class="row g-0">
                        <div class="col-md-4">
                            @if($article->foto)
                                <img src="{{ asset('assets/img/blog/' . $article->foto) }}" 
                                     class="article-image" alt="{{ $article->judul }}">
                            @else
                                <div class="article-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <div class="verify-content">
                                <h5 class="verify-title">{{ $article->judul }}</h5>
                                <p class="verify-excerpt">{{ Str::limit($article->isi, 100) }}</p>
                                
                                <div class="verify-meta">
                                    <div>
                                        <div class="verify-author">
                                            <i class="bi bi-person me-1"></i>{{ $article->user->nama }}
                                        </div>
                                        <div class="verify-author">
                                            <i class="bi bi-tag me-1"></i>{{ $article->kategori->nama_kategori }}
                                        </div>
                                        <div class="verify-author">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $article->created_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="verify-actions">
                                    <button class="btn-approve" onclick="approveArticle({{ $article->id_artikel }})">
                                        <i class="bi bi-check-circle me-1"></i>Approve
                                    </button>
                                    <button class="btn-reject" onclick="rejectArticle({{ $article->id_artikel }})">
                                        <i class="bi bi-x-circle me-1"></i>Keep Draft
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="previewArticle({{ $article->id_artikel }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <h3>No Articles to Verify</h3>
            <p>All student articles have been reviewed. Great job!</p>
        </div>
    @endif
</div>

<!-- Modal Preview -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Artikel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function approveArticle(id) {
    if(confirm('Approve this article for publication?')) {
        fetch(`/guru/articles/${id}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(() => {
            location.reload();
        });
    }
}

function rejectArticle(id) {
    if(confirm('Keep this article as draft?')) {
        fetch(`/guru/articles/${id}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(() => {
            location.reload();
        });
    }
}

function previewArticle(id) {
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    const content = document.getElementById('previewContent');
    
    content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    modal.show();
    
    fetch(`/guru/articles/${id}/preview`)
        .then(response => response.text())
        .then(html => {
            content.innerHTML = html;
        })
        .catch(error => {
            content.innerHTML = '<div class="alert alert-danger">Error loading preview</div>';
        });
}
</script>
@endsection