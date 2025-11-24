@section('title', 'Home - Update Stock')
@extends('layout.main')
@section('content')
<div class="row gy-4 align-items-center">
          <div class="col-lg-6 order-2 order-lg-1">
            <div class="hero-content">
              <h1 data-aos="fade-up" data-aos-delay="200">Welcome <span class="highlight">Danuartha</span></h1>
              <h2 data-aos="fade-up" data-aos-delay="300">This is <span class="typed" data-typed-items="Your Sysytem for updated Stock in Warehouse"></span></h2>
              <p data-aos="fade-up" data-aos-delay="400">Your Work In Tata Metal Lestari is for updated stock like CRC Ingot Zinz and ETC.</p>
              <div class="hero-actions" data-aos="fade-up" data-aos-delay="500">
               <!-- Tombol -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateStockModal">
                <i class="bi bi-box-seam"></i> Update Stock
                </button>

                <!-- Modal -->
                <div class="modal fade" id="updateStockModal" tabindex="-1" aria-labelledby="updateStockLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3" style="background-color: #1e1e1e; color: #fff;">
                    <div class="modal-header border-0" style="background-color: #007bff; color: white; border-top-left-radius: .6rem; border-top-right-radius: .6rem;">
                        <h5 class="modal-title" id="updateStockLabel">Update Stock Material</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Dropdown Material -->
                        <div class="mb-3">
                            <label for="material" class="form-label text-light">Select Type</label>
                            <select id="material" name="material" class="form-select bg-dark text-light border-secondary" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="a">Laporan bahan baku</option>
                            <option value="b">Stock Custom L03BB</option>
                            <option value="c">From GM</option>
                            <option value="d">Keluarkan Stock</option>
                            </select>
                        </div>

                        <!-- File Upload (default) -->
                        <div class="mb-3" id="fileGroup">
                            <label for="file" class="form-label text-light">Upload File</label>
                            <input type="file" id="file" name="file" class="form-control bg-dark text-light border-secondary">
                        </div>

                        <!-- Input Text (hidden awalnya) -->
                        <div class="mb-3 d-none" id="textGroup">
                            <label for="keterangan" class="form-label text-light">Masukkan Attribute</label>
                            <input type="text" id="keterangan" name="att" class="form-control bg-dark text-light border-secondary" placeholder="Masukkan keterangan...">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-danger px-4 rounded-pill shadow-sm">Submit</button>
                        </div>
                        </form>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Script Dinamis -->
                <script>
                const materialSelect = document.getElementById('material');
                const fileGroup = document.getElementById('fileGroup');
                const textGroup = document.getElementById('textGroup');
                const fileInput = document.getElementById('file');
                const textInput = document.getElementById('keterangan');

                materialSelect.addEventListener('change', function() {
                    if (this.value === 'c' || this.value === 'd') {
                    // Jika pilih "From GM" atau "Keluarkan Stock"
                    fileGroup.classList.add('d-none');
                    fileInput.removeAttribute('required');
                    textGroup.classList.remove('d-none');
                    textInput.setAttribute('required', 'required');
                    } else {
                    // Jika pilih lainnya
                    textGroup.classList.add('d-none');
                    textInput.removeAttribute('required');
                    fileGroup.classList.remove('d-none');
                    fileInput.setAttribute('required', 'required');
                    }
                });
                </script>



                <a href="javascript:void(0)" id="addDateTime" class="btn btn-outline">
                </a>
              </div>
              <div class="social-links" data-aos="fade-up" data-aos-delay="600">
                <a href="#"><i class="bi bi-twitter"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
                <a href="#"><i class="bi bi-github"></i></a>
                <a href="#"><i class="bi bi-dribbble"></i></a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2">
            <div class="hero-image" data-aos="zoom-in" data-aos-delay="300">
              <div class="image-wrapper">
                <img src="{{asset('me.png')}}" alt="Sarah Mitchell" class="img-fluid">
                <div class="floating-elements">
                  <div class="floating-card design" data-aos="fade-left" data-aos-delay="700">
                    <i class="bi bi-palette"></i>
                    <span>Design</span>
                  </div>
                  <div class="floating-card code" data-aos="fade-right" data-aos-delay="800">
                    <i class="bi bi-code-slash"></i>
                    <span>Code</span>
                  </div>
                  <div class="floating-card creativity" data-aos="fade-up" data-aos-delay="900">
                    <i class="bi bi-lightbulb"></i>
                    <span>Ideas</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
@endsection