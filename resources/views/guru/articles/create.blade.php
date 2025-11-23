@extends('main')

@section('content')
<style>
.nebula-bg {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    min-height: 100vh;
    position: relative;
}

.stellar-container {
    position: relative;
    z-index: 2;
    padding: 2rem 0;
}

.nebula-card {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 25px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    padding: 2.5rem;
    margin: 2rem 0;
    position: relative;
}



.stellar-title {
    color: white;
    font-size: 3.5rem;
    font-weight: 800;
    text-align: center;
    margin-bottom: 1rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.stellar-subtitle {
    color: rgba(255, 255, 255, 0.9);
    text-align: center;
    margin-bottom: 2rem;
    font-size: 1.3rem;
    font-weight: 500;
}

.form-label {
    color: #fff;
    font-weight: 700;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    font-size: 1.1rem;
}

.form-label::before {
    content: '🌟';
    font-size: 1.4rem;
    filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.8));
}

.form-control, .form-select {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-radius: 20px;
    color: #fff;
    padding: 1rem 1.5rem;
    transition: all 0.4s ease;
    font-size: 1rem;
}

.form-control:focus, .form-select:focus {
    background: rgba(255, 255, 255, 0.25);
    border-color: #ff9a9e;
    box-shadow: 0 0 25px rgba(255, 154, 158, 0.5);
    color: #fff;
    transform: scale(1.02);
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.form-select option {
    background: #2d1b69;
    color: #fff;
}

.stellar-btn {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 1rem 2.5rem;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.4s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stellar-btn:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
    color: white;
}

.stellar-btn-secondary {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.4);
    color: white;
    padding: 1rem 2.5rem;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.4s ease;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stellar-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-5px) scale(1.05);
    color: white;
    text-decoration: none;
    box-shadow: 0 15px 40px rgba(255, 255, 255, 0.3);
}

.alert {
    background: rgba(255, 107, 107, 0.2);
    border: 2px solid rgba(255, 107, 107, 0.4);
    color: #ff6b6b;
    border-radius: 20px;
    backdrop-filter: blur(10px);
}



.status-selector {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 1.5rem;
    margin: 1rem 0;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.status-selector .form-text {
    color: rgba(255, 255, 255, 0.8);
    font-style: italic;
}
</style>

<div class="nebula-bg">
    
    <div class="stellar-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <h1 class="stellar-title">Buat Artikel Baru</h1>
                    <p class="stellar-subtitle">Bagikan cerita, pengalaman, atau materi bermanfaat untuk siswa. Artikel Anda akan membantu memperkaya wawasan mereka melalui e-mading sekolah.</p>
                    
                    <div class="nebula-card">
                        @if(session('error'))
                            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger mb-4">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('guru.articles.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <label for="judul" class="form-label">Judul Artikel</label>
                                <input type="text" class="form-control" id="judul" name="judul" 
                                       value="{{ old('judul') }}" placeholder="Enter your title..." required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="id_kategori" class="form-label">Category</label>
                                <select class="form-select" id="id_kategori" name="id_kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id_kategori }}" {{ old('id_kategori') == $category->id_kategori ? 'selected' : '' }}>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="isi" class="form-label">Content</label>
                                <textarea class="form-control" id="isi" name="isi" rows="14" 
                                          placeholder="Isi Artikel..." required>{{ old('isi') }}</textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label for="foto" class="form-label">Featured Image</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <small class="text-light mt-2 d-block">Upload cover artikel</small>
                            </div>
                            
                            <div class="status-selector mb-4">
                                <label for="status" class="form-label">Publication Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Save as Draft</option>
                                    <option value="publish" {{ old('status') == 'publish' ? 'selected' : 'selected' }}>Publish Immediately</option>
                                </select>
                                <div class="form-text mt-2">Choose "Draft" to save without publishing, or "Publish" to share.</div>
                            </div>
                            
                            <div class="d-flex gap-4 justify-content-center mt-5">
                                <button type="submit" class="stellar-btn">
                                    <i class="bi bi-stars me-2"></i>Create Article
                                </button>
                                <a href="{{ route('guru.articles') }}" class="stellar-btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Return
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection