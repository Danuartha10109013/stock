<!DOCTYPE html>
<html lang="en">

<head>
  @include('layout.header')
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center light-background sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <!-- <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
      <img src="{{asset('vendor')}}/assets/img/logo.webp" alt="">
      <h1 class="sitename">FolioOne</h1> 
    </a> -->

      @include('layout.topbar')

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        @yield('content')

      </div>

    </section><!-- /Hero Section -->

  </main>

  <footer id="footer" class="footer">

    @include('layout.footer')

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{asset('vendor')}}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/php-email-form/validate.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/aos/aos.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/typed.js/typed.umd.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="{{asset('vendor')}}/assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="{{asset('vendor')}}/assets/js/main.js"></script>

  
<script>
  function updateDateTime() {
    const btn = document.getElementById('addDateTime');
    const now = new Date();

    // Format tanggal dalam Bahasa Indonesia
    const optionsTanggal = { day: '2-digit', month: 'long', year: 'numeric' };
    const tanggal = now.toLocaleDateString('id-ID', optionsTanggal);

    // Format jam dengan detik
    const jam = now.toLocaleTimeString('id-ID', { hour12: false });

    // Gabungkan dan tampilkan ke tombol
    btn.textContent = `${tanggal} - ${jam}`;
  }

  // Jalankan fungsi pertama kali
  updateDateTime();

  // Update setiap 1 detik (1000 ms)
  setInterval(updateDateTime, 1000);
</script>
</body>

</html>