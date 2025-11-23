@extends('main')

@section('content')

  <main class="main">

    <!-- Blog Hero Section -->
    <section id="blog-hero" class="blog-hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="blog-grid">

          <!-- Featured Post (Large) -->
          @if($featuredArticle)
          <article class="blog-item featured" data-aos="fade-up">
            <img src="{{ $featuredArticle->foto ? 'assets/img/blog/' . $featuredArticle->foto : 'assets/img/blog/blog-post-3.webp' }}" alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">
                <span class="date">{{ $featuredArticle->tanggal->format('M. jS, Y') }}</span>
                <span class="category">{{ $featuredArticle->kategori->nama_kategori ?? 'Umum' }}</span>
              </div>
              <h2 class="post-title">
                <a href="{{ route('blog-details', $featuredArticle->id_artikel) }}" title="{{ $featuredArticle->judul }}">{{ $featuredArticle->judul }}</a>
              </h2>
            </div>
          </article>
          @endif
          <!-- End Featured Post -->

          <!-- Regular Posts -->
          @foreach($articles as $index => $article)
          <article class="blog-item" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
            <img src="{{ $article->foto ? 'assets/img/blog/' . $article->foto : 'assets/img/blog/blog-post-portrait-1.webp' }}" alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">
                <span class="date">{{ $article->tanggal->format('M. jS, Y') }}</span>
                <span class="category">{{ $article->kategori->nama_kategori ?? 'Umum' }}</span>
              </div>
              <h3 class="post-title">
                <a href="{{ route('blog-details', $article->id_artikel) }}" title="{{ $article->judul }}">{{ $article->judul }}</a>
              </h3>
            </div>
          </article><!-- End Blog Item -->
          @endforeach

        </div>

      </div>

    </section><!-- /Blog Hero Section -->

    <!-- Featured Posts Section -->
    <section id="featured-posts" class="featured-posts section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Featured Posts</h2>
        <div><span>Check Our</span> <span class="description-title">Featured Posts</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="blog-posts-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 800,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 3,
              "spaceBetween": 30,
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 20
                },
                "768": {
                  "slidesPerView": 2,
                  "spaceBetween": 20
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 30
                }
              }
            }
          </script>

          <div class="swiper-wrapper">
            @foreach($sliderArticles as $article)
            <div class="swiper-slide">
              <div class="blog-post-item">
                <img src="{{ $article->foto ? 'assets/img/blog/' . $article->foto : 'assets/img/blog/blog-post-portrait-1.webp' }}" alt="Blog Image">
                <div class="blog-post-content">
                  <div class="post-meta">
                    <span><i class="bi bi-person"></i> Admin</span>
                    <span><i class="bi bi-clock"></i> {{ $article->tanggal->format('M d, Y') }}</span>
                    <span><i class="bi bi-chat-dots"></i> 0 Comments</span>
                  </div>
                  <h2><a href="{{ route('blog-details', $article->id_artikel) }}">{{ $article->judul }}</a></h2>
                  <p>{{ Str::limit($article->isi, 150) }}</p>
                  <a href="{{ route('blog-details', $article->id_artikel) }}" class="read-more">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div><!-- End slide item -->
            @endforeach
          </div>

        </div>

      </div>

    </section><!-- /Featured Posts Section -->

    <!-- Category Section Section -->
    <section id="category-section" class="category-section section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Old Post</h2>
        <div> <span class="description-title">Old Post</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <!-- Featured Posts -->
        <div class="row gy-4 mb-4">
          @foreach($categoryArticles->take(3) as $article)
          <div class="col-lg-4">
            <article class="featured-post">
              <div class="post-img">
                <img src="{{ $article->foto ? 'assets/img/blog/' . $article->foto : 'assets/img/blog/blog-post-6.webp' }}" alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">{{ $article->kategori->nama_kategori ?? 'Umum' }}</span>
                  <div class="author-meta">
                    <img src="assets/img/admin.jpeg" alt="" class="author-img">
                    <span class="author-name">Admin</span>
                    <span class="post-date">{{ $article->tanggal->format('d M Y') }}</span>
                  </div>
                </div>
                <h2 class="title">
                  <a href="{{ route('blog-details', $article->id_artikel) }}">{{ $article->judul }}</a>
                </h2>
              </div>
            </article>
          </div>
          @endforeach
        </div>

        <!-- List Posts -->
        <div class="row">
          @foreach($categoryArticles->skip(3)->take(6) as $article)
          <div class="col-xl-4 col-lg-6">
            <article class="list-post">
              <div class="post-img">
                <img src="{{ $article->foto ? 'assets/img/blog/' . $article->foto : 'assets/img/blog/blog-post-6.webp' }}" alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">{{ $article->kategori->nama_kategori ?? 'Umum' }}</span>
                </div>
                <h3 class="title">
                  <a href="{{ route('blog-details', $article->id_artikel) }}">{{ $article->judul }}</a>
                </h3>
                <div class="post-meta">
                  <span class="read-time">2 mins read</span>
                  <span class="post-date">{{ $article->tanggal->format('d M Y') }}</span>
                </div>
              </div>
            </article>
          </div>
          @endforeach
        </div>
      </div>

    </section><!-- /Category Section Section -->

  </main>
  <footer>
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

@endsection