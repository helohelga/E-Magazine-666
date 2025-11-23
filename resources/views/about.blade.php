@extends('main')

@section('content')

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('index') }}"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('category') }}">Category</a></li>
            <li class="breadcrumb-item active current">About</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>About</h1>
        <p>SMK Bakti Nusantara 666 adalah sekolah kejuruan yang berkomitmen mencetak generasi muda yang unggul, kreatif, dan siap kerja di era digital. Kami percaya bahwa pendidikan bukan hanya tentang teori, tapi juga tentang pengalaman dan keterampilan nyata yang relevan dengan dunia industri.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <span class="section-badge"><i class="bi bi-info-circle"></i> About Us</span>
        <div class="row">
          <div class="col-lg-6">
            <h2 class="about-title">Sekolah Berbasis Keterampilan dan Karakter</h2>
            <p class="about-description">SMK Bakti Nusantara 666 menekankan pembelajaran yang tidak hanya berfokus pada teori, tetapi juga praktik nyata di dunia industri.</p>
          </div>
          <div class="col-lg-6">
            <p class="about-text">Dengan fasilitas modern dan tenaga pendidik berpengalaman, kami membantu siswa mengasah potensi terbaik mereka agar siap bersaing di masa depan.</p>
          </div>
        </div>

        <div class="row features-boxes gy-4 mt-3">
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-box">
              <div class="icon-box">
                <i class="bi bi-bullseye"></i>
              </div>
              <h3><a href="#" class="stretched-link">Mengembangkan Kreativitas Melalui Kegiatan Sekolah</a></h3>
              <p>Melalui berbagai kegiatan ekstrakurikuler seperti musik, olahraga, desain, dan teknologi, siswa diajak untuk mengekspresikan diri dan menemukan minat mereka.</p>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-box">
              <div class="icon-box">
                <i class="bi bi-person-check"></i>
              </div>
              <h3><a href="#" class="stretched-link">Kerja Sama dengan Dunia Industri</a></h3>
              <p>Kami menjalin kolaborasi dengan berbagai perusahaan dan mitra industri untuk menyediakan program magang serta pelatihan kerja.</p>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="icon-box">
                <i class="bi bi-clipboard-data"></i>
              </div>
              <h3><a href="#" class="stretched-link">Membangun Generasi Siap Kerja dan Siap Berkarya</a></h3>
              <p>Dengan semangat “SAJUTA”, kami terus berinovasi untuk menghadirkan pendidikan yang relevan dan bermakna bagi masa depan siswa.</p>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

  </main>

  <footer>
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  @endsection