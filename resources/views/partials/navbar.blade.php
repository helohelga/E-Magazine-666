 <header id="header" class="header position-relative">
    <div class="container-fluid container-xl position-relative">

      <div class="top-row d-flex align-items-center justify-content-between">
        <a href="{{ route('index') }}" class="logo d-flex align-items-end">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="assets/img/logo.webp" alt=""> -->
          <h1 class="sitename">E-Magazine 666</h1><span>.</span>
        </a>

        <div class="d-flex align-items-center">
          <div class="social-links">
            <a href="https://www.facebook.com/share/1M5FHqW712/" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="https://www.tiktok.com/@smkbaktinusantara666?_r=1&_t=ZS-91HFAAjJJiR" class="tiktok"><i class="bi bi-tiktok"></i></a>
            <a href="https://www.instagram.com/smkbaktinusantara666?igsh=MTd3b2VtdmM5eW1jZQ==" class="instagram"><i class="bi bi-instagram"></i></a>
          </div>

          <form class="search-form ms-4" action="{{ route('search') }}" method="GET">
            <input type="text" name="q" placeholder="Search..." class="form-control">
            <button type="submit" class="btn"><i class="bi bi-search"></i></button>
          </form>
          
          @auth
            <div class="dropdown ms-3">
              <button class="btn btn-success dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-check"></i> {{ Auth::user()->nama }}
              </button>
              <ul class="dropdown-menu" aria-labelledby="userDropdown">
                @if(Auth::user()->role == 'admin')
                  <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a></li>
                @elseif(Auth::user()->role == 'guru')
                  <li><a class="dropdown-item" href="{{ route('guru.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Guru</a></li>
                @elseif(Auth::user()->role == 'siswa')
                  <li><a class="dropdown-item" href="{{ route('siswa.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Siswa</a></li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            <button type="button" class="btn btn-primary ms-3" data-bs-toggle="modal" data-bs-target="#loginModal">
              <i class="bi bi-person"></i> Login
            </button>
          @endauth
        </div>
      </div>

    </div>

    <div class="nav-wrap">
      <div class="container d-flex justify-content-center position-relative">
        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="{{ route('index') }}" class="{{ request()->routeIs(['home', 'index']) ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('category') }}" class="{{ request()->routeIs('category') ? 'active' : '' }}">Category</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>

  </header>