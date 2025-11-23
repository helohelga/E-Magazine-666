@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1>Article Verification</h1>
    
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articles as $article)
                    <tr>
                        <td>{{ $article->judul }}</td>
                        <td>{{ $article->user->name ?? 'Unknown' }}</td>
                        <td>{{ $article->kategori->nama_kategori ?? 'N/A' }}</td>
                        <td>{{ $article->tanggal->format('M d, Y') }}</td>
                        <td>
                            @if($article->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($article->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($article->status == 'pending')
                                <form method="POST" action="{{ route('admin.articles.approve', $article->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection