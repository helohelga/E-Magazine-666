@extends('main')

@section('content')
<style>
.galaxy-bg {
    background: linear-gradient(135deg, #2d1b69 0%, #1e3c72 50%, #2a5298 100%);
    min-height: 100vh;
    position: relative;
}

.cosmic-container {
    position: relative;
    z-index: 2;
    padding: 2rem 0;
}

.galaxy-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    padding: 2rem;
    margin: 2rem 0;
}

.cosmic-title {
    color: white;
    font-size: 3rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 1rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.cosmic-subtitle {
    color: rgba(255, 255, 255, 0.8);
    text-align: center;
    margin-bottom: 2rem;
    font-size: 1.2rem;
}

.form-label {
    color: #fff;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-label::before {
    content: '✨';
    font-size: 1.2rem;
}

.form-control, .form-select {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 15px;
    color: #fff;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    background: rgba(255, 255, 255, 0.15);
    border-color: #4ecdc4;
    box-shadow: 0 0 20px rgba(78, 205, 196, 0.3);
    color: #fff;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.form-select option {
    background: #1a1a2e;
    color: #fff;
}

.cosmic-btn {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cosmic-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    color: white;
}

.cosmic-btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.cosmic-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-3px);
    color: white;
    text-decoration: none;
}

.alert {
    background: rgba(255, 107, 107, 0.1);
    border: 1px solid rgba(255, 107, 107, 0.3);
    color: #ff6b6b;
    border-radius: 15px;
}


</style>

<div class="galaxy-bg">
    
    <div class="cosmic-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="cosmic-title">Create Your Article</h1>
                    <p class="cosmic-subtitle">✨ Jadikan halaman ini tempat kamu berkarya. ✨</p>
                    
                    <div class="galaxy-card">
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
                        
                        <form method="POST" action="{{ route('siswa.articles.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <label for="judul" class="form-label">Article Title</label>
                                <input type="text" class="form-control" id="judul" name="judul" 
                                       value="{{ old('judul') }}" placeholder="Enter your cosmic title..." required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="id_kategori" class="form-label">Category</label>
                                <select class="form-select" id="id_kategori" name="id_kategori" required>
                                    <option value="">Choose your category...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id_kategori }}" {{ old('id_kategori') == $category->id_kategori ? 'selected' : '' }}>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="isi" class="form-label">Content</label>
                                <textarea class="form-control" id="isi" name="isi" rows="12" 
                                          placeholder="Write your stellar content here..." required>{{ old('isi') }}</textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label for="foto" class="form-label">Featured Image</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <small class="text-light mt-2 d-block">🌟 Add a beautiful image to make your article shine</small>
                            </div>
                            
                            <div class="d-flex gap-3 justify-content-center mt-5">
                                <button type="submit" class="cosmic-btn">
                                    <i class="bi bi-rocket-takeoff me-2"></i>Submit Article
                                </button>
                                <a href="{{ route('siswa.articles') }}" class="cosmic-btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Cancel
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