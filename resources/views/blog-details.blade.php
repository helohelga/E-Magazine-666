@extends('main')

@section('content')
<style>
.article-detail {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.article-container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    overflow: hidden;
}

.article-header {
    position: relative;
    height: 400px;
    background: linear-gradient(45deg, #6c757d, #495057);
    overflow: hidden;
}

.article-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.article-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 3rem 2rem 2rem;
    color: white;
}

.article-category {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 1rem;
    backdrop-filter: blur(10px);
}

.article-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    font-size: 0.9rem;
    opacity: 0.9;
}

.article-content {
    padding: 3rem;
}

.article-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #495057;
    margin-bottom: 3rem;
}

.interaction-section {
    border-top: 1px solid #e9ecef;
    padding: 2rem 3rem;
    background: #f8f9fa;
}

.like-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.like-btn {
    background: linear-gradient(45deg, #6c757d, #495057);
    border: none;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.like-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(108,117,125,0.3);
}

.like-btn.liked {
    background: linear-gradient(45deg, #dc3545, #c82333);
}

.like-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.like-btn .bi-arrow-repeat {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.like-count {
    font-weight: 600;
    color: #6c757d;
}

.comments-section {
    margin-top: 2rem;
}

.comments-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.comment-form {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 2rem;
}

.comment-textarea {
    width: 100%;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    font-size: 1rem;
    resize: vertical;
    min-height: 120px;
    transition: border-color 0.3s ease;
}

.comment-textarea:focus {
    outline: none;
    border-color: #6c757d;
}

.comment-textarea.is-invalid {
    border-color: #dc3545;
}

.comment-textarea.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.comment-submit {
    background: linear-gradient(45deg, #6c757d, #495057);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
    margin-top: 1rem;
}

.comment-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(108,117,125,0.3);
}

.comment-item {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}

.comment-author {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.comment-date {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

.comment-text {
    color: #495057;
    line-height: 1.6;
}

.login-prompt {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.login-btn {
    background: linear-gradient(45deg, #6c757d, #495057);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(108,117,125,0.3);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .article-container {
        margin: 0 1rem;
        border-radius: 15px;
    }
    
    .article-title {
        font-size: 2rem;
    }
    
    .article-content,
    .interaction-section {
        padding: 2rem;
    }
    
    .comment-form {
        padding: 1.5rem;
    }
}
</style>

<div class="article-detail">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 2rem; border-radius: 15px;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 2rem; border-radius: 15px;">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="article-container">
            <!-- Header dengan gambar -->
            <div class="article-header">
                @if($article->foto)
                    <img src="{{ asset('assets/img/blog/' . $article->foto) }}" alt="{{ $article->judul }}" class="article-image">
                @else
                    <div class="article-image" style="background: linear-gradient(45deg, #6c757d, #495057); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        <i class="bi bi-image"></i>
                    </div>
                @endif
                <div class="article-overlay">
                    <span class="article-category">{{ $article->kategori->nama_kategori }}</span>
                    <h1 class="article-title">{{ $article->judul }}</h1>
                    <div class="article-meta">
                        <span><i class="bi bi-person"></i> {{ $article->user->nama }}</span>
                        <span><i class="bi bi-calendar"></i> {{ $article->tanggal->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Konten artikel -->
            <div class="article-content">
                <div class="article-text">
                    {!! nl2br(e($article->isi)) !!}
                </div>
            </div>

            <!-- Section interaksi -->
            <div class="interaction-section">
                <!-- Like section -->
                <div class="like-section">
                    @auth
                        <button class="like-btn {{ $article->isLikedBy(auth()->id()) ? 'liked' : '' }}" 
                                onclick="toggleLike({{ $article->id_artikel }})">
                            <i class="bi bi-heart{{ $article->isLikedBy(auth()->id()) ? '-fill' : '' }}"></i>
                            <span id="like-text">{{ $article->isLikedBy(auth()->id()) ? 'Disukai' : 'Suka' }}</span>
                        </button>
                    @else
                        <button class="like-btn" onclick="showLoginModal()">
                            <i class="bi bi-heart"></i>
                            <span>Suka</span>
                        </button>
                    @endauth
                    <span class="like-count" id="likes-count">{{ $article->likesCount() }} suka</span>
                </div>

                <!-- Comments section -->
                <div class="comments-section">
                    <h3 class="comments-title">
                        <i class="bi bi-chat-dots"></i>
                        Komentar ({{ $article->comments()->count() }})
                    </h3>

                    @auth
                        <!-- Form komentar -->
                        <form action="{{ route('article.comment', $article->id_artikel) }}" method="POST" class="comment-form">
                            @csrf
                            <textarea name="isi_komentar" class="comment-textarea @error('isi_komentar') is-invalid @enderror" 
                                      placeholder="Tulis komentar Anda..." required>{{ old('isi_komentar') }}</textarea>
                            @error('isi_komentar')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="comment-submit">
                                <i class="bi bi-send"></i> Kirim Komentar
                            </button>
                        </form>
                    @else
                        <div class="login-prompt">
                            <p class="mb-3">Silakan login untuk memberikan komentar</p>
                            <a href="#" class="login-btn" onclick="showLoginModal()">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </div>
                    @endauth

                    <!-- Daftar komentar -->
                    @forelse($article->comments()->with('user')->latest()->get() as $comment)
                        <div class="comment-item">
                            <div class="comment-author">{{ $comment->user->nama }}</div>
                            <div class="comment-date">{{ \Carbon\Carbon::parse($comment->tanggal)->format('d M Y, H:i') }}</div>
                            <div class="comment-text">{{ $comment->isi_komentar }}</div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-chat-dots" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2">Belum ada komentar. Jadilah yang pertama!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleLike(articleId) {
    const likeBtn = document.querySelector('.like-btn');
    const originalContent = likeBtn.innerHTML;
    
    // Show loading state
    likeBtn.innerHTML = '<i class="bi bi-arrow-repeat"></i> <span>Loading...</span>';
    likeBtn.disabled = true;
    
    fetch(`/article/${articleId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            likeBtn.innerHTML = originalContent;
            likeBtn.disabled = false;
            showLoginModal();
            return;
        }
        
        const likeText = document.getElementById('like-text');
        const likesCount = document.getElementById('likes-count');
        const heartIcon = likeBtn.querySelector('i');
        
        // Reset button state
        likeBtn.disabled = false;
        
        if (data.liked) {
            likeBtn.classList.add('liked');
            likeBtn.innerHTML = '<i class="bi bi-heart-fill"></i> <span id="like-text">Disukai</span>';
        } else {
            likeBtn.classList.remove('liked');
            likeBtn.innerHTML = '<i class="bi bi-heart"></i> <span id="like-text">Suka</span>';
        }
        
        likesCount.textContent = `${data.likes_count} suka`;
    })
    .catch(error => {
        console.error('Error:', error);
        likeBtn.innerHTML = originalContent;
        likeBtn.disabled = false;
    });
}

function showLoginModal() {
    try {
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    } catch (error) {
        console.error('Error showing login modal:', error);
        // Fallback: redirect to login page
        window.location.href = '/login';
    }
}
</script>
@endsection