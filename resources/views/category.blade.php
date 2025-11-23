
@extends('main')

@section('content')

  <main class="main">

    <!-- Page Title -->
    <div class="page-title position-relative">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}"><i class="bi bi-house"></i> Home</a></li>
            @if(request()->routeIs('search'))
              <li class="breadcrumb-item"><a href="{{ route('category') }}">Category</a></li>
              <li class="breadcrumb-item active current">Search Results</li>
            @else
              <li class="breadcrumb-item"><a href="{{ route('category') }}">Category</a></li>
              @if($selectedKategori)
                <li class="breadcrumb-item active current">{{ $selectedKategori->nama_kategori }}</li>
              @else
                <li class="breadcrumb-item active current">All Categories</li>
              @endif
            @endif
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        @if(request()->routeIs('search'))
          <h1>Hasil Pencarian</h1>
          <p>Menampilkan hasil pencarian untuk: 
            @if(request('q')) "{{ request('q') }}" @endif
            @if(request('kategori')) dalam kategori {{ $kategoris->where('id_kategori', request('kategori'))->first()->nama_kategori ?? '' }} @endif
            @if(request('tanggal')) pada tanggal {{ \Carbon\Carbon::parse(request('tanggal'))->format('d M Y') }} @endif
          </p>
        @else
          <h1>{{ $selectedKategori ? $selectedKategori->nama_kategori : 'All Categories' }}</h1>
          <p>{{ $selectedKategori ? 'Artikel dalam kategori ' . $selectedKategori->nama_kategori : 'Yuk, baca berbagai cerita dan kabar terbaru dari SMK Bakti Nusantara 666! Mulai dari kegiatan siswa, lomba, hingga pengumuman penting — semua bisa kamu temukan di sini.' }}</p>
        @endif
      </div>
    </div><!-- End Page Title -->

    <div class="container">
      <div class="row">

        <div class="col-lg-8">

          <!-- Category Postst Section -->
          <section id="category-postst" class="category-postst section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
              <div class="row gy-4">
                @forelse($articles as $article)
                <div class="col-lg-6">
                  <article>
                    <div class="post-img">
                      <img src="{{ $article->foto ? asset('assets/img/blog/' . $article->foto) : asset('assets/img/blog/blog-post-1.webp') }}" alt="" class="img-fluid">
                    </div>

                    <p class="post-category">{{ $article->kategori->nama_kategori ?? 'Umum' }}</p>

                    <h2 class="title">
                      <a href="{{ route('blog-details', $article->id_artikel) }}">{{ $article->judul }}</a>
                    </h2>

                    <div class="d-flex align-items-center">
                      <img src="{{ asset('assets/img/admin.jpeg') }}" alt="" class="img-fluid post-author-img flex-shrink-0">
                      <div class="post-meta">
                        <p class="post-author">Admin</p>
                        <p class="post-date">
                          <time datetime="{{ $article->tanggal->format('Y-m-d') }}">{{ $article->tanggal->format('M d, Y') }}</time>
                        </p>
                      </div>
                    </div>
                  </article>
                </div>
                @empty
                <div class="col-12">
                  <div class="text-center py-5">
                    <h3>Tidak ada artikel</h3>
                    <p>{{ $selectedKategori ? 'Belum ada artikel dalam kategori ' . $selectedKategori->nama_kategori : 'Belum ada artikel yang dipublikasi' }}</p>
                  </div>
                </div>
                @endforelse

              </div>
            </div>

          </section><!-- /Category Postst Section -->

          <!-- Pagination 2 Section -->
          @if($articles->hasPages())
          <section id="pagination-2" class="pagination-2 section">
            <div class="container">
              <div class="d-flex justify-content-center">
                <ul>
                  @if ($articles->onFirstPage())
                    <li><span><i class="bi bi-chevron-left"></i></span></li>
                  @else
                    <li><a href="{{ $articles->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
                  @endif
                  
                  @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                    @if ($page == $articles->currentPage())
                      <li><a href="#" class="active">{{ $page }}</a></li>
                    @else
                      <li><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                  @endforeach
                  
                  @if ($articles->hasMorePages())
                    <li><a href="{{ $articles->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
                  @else
                    <li><span><i class="bi bi-chevron-right"></i></span></li>
                  @endif
                </ul>
              </div>
            </div>
          </section><!-- /Pagination 2 Section -->
          @endif

        </div>

        <div class="col-lg-4 sidebar">

          <div class="widgets-container" data-aos="fade-up" data-aos-delay="200">

            <!-- Search Widget -->
            <div class="search-widget widget-item">

              <h3 class="widget-title">Search</h3>
              <form action="{{ route('search') }}" method="GET">
                <input type="text" name="q" placeholder="Cari berdasarkan judul..." value="{{ request('q') }}">
                <button type="submit" title="Search"><i class="bi bi-search"></i></button>
              </form>
              

            <!-- Categories Widget -->
            <div class="categories-widget widget-item">

              <h3 class="widget-title">Categories</h3>
              <ul class="mt-3">
                <li><a href="{{ route('category') }}" class="{{ !$selectedKategori ? 'active' : '' }}">All Categories <span>({{ $articles->total() }})</span></a></li>
                @foreach($kategoris as $kategori)
                <li><a href="{{ route('category', $kategori->id_kategori) }}" class="{{ $selectedKategori && $selectedKategori->id_kategori == $kategori->id_kategori ? 'active' : '' }}">{{ $kategori->nama_kategori }} <span>({{ $kategori->articles_count }})</span></a></li>
                @endforeach 
              </ul>

            </div><!--/Categories Widget -->

            <!-- Recent Posts Widget -->
            <div class="recent-posts-widget widget-item">

              <h3 class="widget-title">Recent Posts</h3>

              @foreach($recentPosts as $recentPost)
              <div class="post-item">
                <img src="{{ $recentPost->foto ? asset('assets/img/blog/' . $recentPost->foto) : asset('assets/img/blog/blog-post-square-1.webp') }}" alt="" class="flex-shrink-0">
                <div>
                  <h4><a href="{{ route('blog-details', $recentPost->id_artikel) }}">{{ Str::limit($recentPost->judul, 50) }}</a></h4>
                  <time datetime="{{ $recentPost->tanggal->format('Y-m-d') }}">{{ $recentPost->tanggal->format('M d, Y') }}</time>
                </div>
              </div><!-- End recent post item-->
              @endforeach

            </div><!--/Recent Posts Widget -->

          </div>

        </div>

      </div>
    </div>

  </main>

  <footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

 @endsection