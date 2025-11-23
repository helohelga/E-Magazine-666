@extends('layouts.admin')

@section('title', 'Kelola Komentar')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Komentar</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Komentar pada Artikel Saya</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Artikel</th>
                        <th>Komentar</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comments as $index => $comment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ Str::limit($comment->article->judul, 30) }}</td>
                        <td>{{ Str::limit($comment->isi_komentar, 50) }}</td>
                        <td>{{ $comment->user->nama }}</td>
                        <td>{{ $comment->created_at ? $comment->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('blog-details', $comment->article->id_artikel) }}" class="btn btn-info btn-sm" target="_blank">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="deleteComment({{ $comment->id_komentar }})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $comments->links() }}
        </div>
    </div>
</div>

<script>
function deleteComment(id) {
    if(confirm('Apakah Anda yakin ingin menghapus komentar ini?')) {
        fetch(`/guru/comments/${id}`, {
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
@endsection