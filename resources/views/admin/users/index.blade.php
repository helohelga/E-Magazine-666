@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')
<style>
.galaxy-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: bold;
}
.galaxy-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
}
.galaxy-btn:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    color: white;
}
.galaxy-card {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    border: 1px solid rgba(102, 126, 234, 0.2);
}
.galaxy-badge-admin { background: linear-gradient(135deg, #f093fb, #f5576c); }
.galaxy-badge-guru { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.galaxy-badge-siswa { background: linear-gradient(135deg, #a8edea, #fed6e3); color: #333; }
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 galaxy-header">Kelola User</h1>
    <a href="{{ route('admin.users.create') }}" class="d-none d-sm-inline-block btn btn-sm galaxy-btn shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah User
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- DataTales Example -->
<div class="card galaxy-card shadow mb-4">
    <div class="card-header py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h6 class="m-0 font-weight-bold">Daftar User</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->username }}</td>
                        <td>
                            @if($user->role == 'admin')
                                <span class="badge galaxy-badge-admin">Admin</span>
                            @elseif($user->role == 'guru')
                                <span class="badge galaxy-badge-guru">Guru</span>
                            @else
                                <span class="badge galaxy-badge-siswa">Siswa</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id_user) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->id_user != Auth::user()->id_user)
                            <button class="btn btn-danger btn-sm" onclick="deleteUser({{ $user->id_user }})">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus User</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus user ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteUser(id) {
    document.getElementById('deleteForm').action = '/admin/users/' + id;
    $('#deleteModal').modal('show');
}
</script>
@endpush