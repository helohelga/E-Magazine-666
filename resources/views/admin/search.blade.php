@extends('layouts.admin')

@section('title', 'Hasil Pencarian')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Hasil Pencarian: "{{ $query }}"</h1>
</div>

@if($articles->count() == 0 && $categories->count() == 0 && $users->count() == 0)
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Tidak ada hasil yang ditemukan untuk pencarian "{{ $query }}"
    </div>
@endif

<!-- Articles Results -->
@if($articles->count() > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Artikel ({{ $articles->total() }} hasil)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articles as $article)
                    <tr>
                        <td>{{ Str::limit($article->judul, 50) }}</td>
                        <td>{{ $article->user->nama }}</td>
                        <td>{{ $article->kategori->nama_kategori }}</td>
                        <td>
                            @if($article->status == 'publish')
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-warning">Draft</span>
                            @endif
                        </td>
                        <td>{{ $article->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.articles') }}" class="btn btn-sm btn-primary">Kelola</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $articles->appends(['q' => $query])->links() }}
    </div>
</div>
@endif

<!-- Categories Results -->
@if($categories->count() > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Kategori ({{ $categories->count() }} hasil)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Jumlah Artikel</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->nama_kategori }}</td>
                        <td>{{ $category->articles_count }}</td>
                        <td>
                            <a href="{{ route('admin.categories') }}" class="btn btn-sm btn-primary">Kelola</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Users Results -->
@if($users->count() > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">User ({{ $users->count() }} hasil)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->username }}</td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-primary">Kelola</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection