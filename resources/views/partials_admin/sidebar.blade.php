<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion galaxy-sidebar" id="accordionSidebar">

<style>
.galaxy-sidebar {
    background: linear-gradient(180deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%) !important;
}
.galaxy-sidebar .nav-link {
    color: rgba(255, 255, 255, 0.9) !important;
    transition: all 0.3s ease;
}
.galaxy-sidebar .nav-link:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, 0.1) !important;
    border-radius: 8px;
}
.galaxy-sidebar .nav-item.active .nav-link {
    background: rgba(255, 255, 255, 0.2) !important;
    border-radius: 8px;
    color: #fff !important;
}
.galaxy-sidebar .sidebar-brand {
    background: rgba(255, 255, 255, 0.1) !important;
    border-radius: 10px;
    margin: 10px;
}
.galaxy-sidebar .sidebar-heading {
    color: rgba(255, 255, 255, 0.7) !important;
    font-weight: bold;
}
.galaxy-sidebar .sidebar-divider {
    border-color: rgba(255, 255, 255, 0.3) !important;
}
</style>

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="@if(Auth::user()->role == 'admin'){{ route('admin.dashboard') }}@elseif(Auth::user()->role == 'guru'){{ route('guru.dashboard') }}@else{{ route('siswa.dashboard') }}@endif">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="sidebar-brand-text mx-3">E-Magazine</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') || request()->routeIs('guru.dashboard') || request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="@if(Auth::user()->role == 'admin'){{ route('admin.dashboard') }}@elseif(Auth::user()->role == 'guru'){{ route('guru.dashboard') }}@else{{ route('siswa.dashboard') }}@endif">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Konten
    </div>

    @if(Auth::user()->role == 'admin')
    <!-- Nav Item - Kategori -->
    <li class="nav-item {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.categories') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Kategori</span>
        </a>
    </li>

    <!-- Nav Item - Artikel -->
    <li class="nav-item {{ request()->routeIs('admin.articles*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.articles') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Artikel</span>
        </a>
    </li>

    <!-- Nav Item - Users -->
    <li class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.users') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Kelola User</span>
        </a>
    </li>

    <!-- Nav Item - Reports -->
    <li class="nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.reports') }}">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Laporan</span>
        </a>
    </li>
    @endif

    @if(Auth::user()->role == 'guru')
    <!-- Nav Item - Artikel Guru -->
    <li class="nav-item {{ request()->routeIs('guru.articles*') && !request()->routeIs('guru.verify*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('guru.articles') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>Artikel Saya</span>
        </a>
    </li>

    <!-- Nav Item - Artikel Pending -->
    <li class="nav-item {{ request()->routeIs('guru.verify*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('guru.verify.articles') }}">
            <i class="fas fa-fw fa-clock"></i>
            <span>Artikel Pending</span>
        </a>
    </li>

    <!-- Nav Item - Komentar -->
    <li class="nav-item {{ request()->routeIs('guru.comments*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('guru.comments') }}">
            <i class="fas fa-fw fa-comments"></i>
            <span>Komentar</span>
        </a>
    </li>
    @endif

    @if(Auth::user()->role == 'siswa')
    <!-- Nav Item - Artikel Siswa -->
    <li class="nav-item {{ request()->routeIs('siswa.articles*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('siswa.articles') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>Artikel Saya</span>
        </a>
    </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->