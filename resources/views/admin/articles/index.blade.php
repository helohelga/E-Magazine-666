@extends('layouts.admin')

@section('title', 'Kelola Artikel')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Artikel</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Filter Form -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.articles') }}" class="row align-items-end">
            <div class="col-md-4">
                <label for="sort_date" class="form-label">Urutkan Berdasarkan Tanggal:</label>
                <select name="sort_date" id="sort_date" class="form-control">
                    <option value="newest" {{ request('sort_date') == 'newest' ? 'selected' : '' }}>Terbaru ke Terlama</option>
                    <option value="oldest" {{ request('sort_date') == 'oldest' ? 'selected' : '' }}>Terlama ke Terbaru</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Artikel</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articles as $index => $article)
                    <tr>
                        <td>{{ ($articles->currentPage() - 1) * $articles->perPage() + $index + 1 }}</td>
                        <td>{{ Str::limit($article->judul, 50) }}</td>
                        <td>{{ $article->user->nama }}</td>
                        <td>{{ $article->kategori->nama_kategori }}</td>
                        <td>
                            @if($article->status == 'publish')
                                <span class="badge badge-success">Published</span>
                            @elseif($article->status == 'draft')
                                <span class="badge badge-warning">Draft</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($article->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $article->created_at ? $article->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            @if($article->status == 'draft')
                                <button class="btn btn-info btn-sm" onclick="previewArticle({{ $article->id_artikel }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                            @else
                                <a href="{{ route('blog-details', $article->id_artikel) }}" class="btn btn-info btn-sm" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                            @if($article->status == 'draft')
                                <button class="btn btn-success btn-sm" onclick="approveArticle({{ $article->id_artikel }})">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                            @endif
                            <button class="btn btn-danger btn-sm" onclick="deleteArticle({{ $article->id_artikel }})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $articles->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Artikel</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="previewContent">
                <div class="text-center">
                    <div class="spinner-border" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewArticle(id) {
    $('#previewModal').modal('show');
    $('#previewContent').html('<div class="text-center"><div class="spinner-border"></div></div>');
    
    fetch(`/admin/articles/${id}/preview`)
        .then(response => response.json())
        .then(article => {
            $('#previewContent').html(`
                <div class="text-center mb-4">
                    ${article.foto ? `<img src="/assets/img/blog/${article.foto}" class="img-fluid" style="max-height: 300px;">` : ''}
                </div>
                <h2>${article.judul}</h2>
                <p><strong>Penulis:</strong> ${article.user.nama}</p>
                <p><strong>Kategori:</strong> ${article.kategori.nama_kategori}</p>
                <div>${article.isi}</div>
            `);
        })
        .catch(() => {
            $('#previewContent').html('<div class="alert alert-danger">Gagal memuat artikel</div>');
        });
}

function approveArticle(id) {
    if(confirm('Apakah Anda yakin ingin menyetujui artikel ini?')) {
        fetch(`/admin/articles/${id}/approve`, {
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
    if(confirm('Apakah Anda yakin ingin menolak artikel ini?')) {
        fetch(`/admin/articles/${id}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(() => {
            location.reload();
        });
    }
}

function deleteArticle(id) {
    if(confirm('Apakah Anda yakin ingin menghapus artikel ini?')) {
        fetch(`/admin/articles/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }).then(() => {
            location.reload();
        });
    }
}
</script>
@endpush