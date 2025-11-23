@extends('main')

@section('content')
<main class="main">
    <div class="page-title">
        <div class="title-wrapper">
            <h1>Edit Article</h1>
            <p>Edit your article</p>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('siswa.articles.update', $article->id_artikel) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="judul" class="form-label">Title</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $article->judul) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_kategori" class="form-label">Category</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">Select Category</option>
                            @foreach(\App\Models\Kategori::all() as $category)
                                <option value="{{ $category->id_kategori }}" {{ old('id_kategori', $article->id_kategori) == $category->id_kategori ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="isi" class="form-label">Content</label>
                        <textarea class="form-control" id="isi" name="isi" rows="10" required>{{ old('isi', $article->isi) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto" class="form-label">Image</label>
                        @if($article->foto)
                            <div class="mb-2">
                                <img src="{{ asset('assets/img/blog/' . $article->foto) }}" alt="Current image" style="max-width: 200px;">
                                <p class="text-muted">Current image</p>
                            </div>
                        @endif
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Article</button>
                    <a href="{{ route('siswa.articles') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection