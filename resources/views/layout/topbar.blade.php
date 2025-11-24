<nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.html" class="active">Home</a></li>
          <li><a href="about.html">Saldo All Vendor</a></li>
          <li><a href="resume.html">Total Coil Masuk & Keluar</a></li>
          <li class="dropdown"><a href="#"><span>Bahan Baku 1</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">CRC - KS (KBI)</a></li>
              <li><a href="#">CRC - GRP</a></li>
              <li><a href="#">CRC - SF SHANDONG CHINA</a></li>
              <li><a href="#">CRC - ESSAR INDONESIA</a></li>
              <li><a href="#">CRC - POSCO VIETNAM</a></li>
              <li><a href="#">CRC - CSC STEEL MALAYSIA</a></li>
              <li><a href="#">CRC - BAOTAO MONGOLIA</a></li>
              <li><a href="#">CRC - HYUNDAI KOREA</a></li>
              <li><a href="#">CRC - HANWA</a></li>
              
              {{-- <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li> --}}
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>Bahan Baku 2</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">CRC - SYNN INDUSTRIAL TAIWAN</a></li>
              <li><a href="#">CRC - TON YI TAIWAN</a></li>
              <li><a href="#">CRC - LANGFANG CHINA</a></li>
              <li><a href="#">CRC - LIANXIN CHINA</a></li>
              <li><a href="#">CRC - SARANA</a></li>
              <li><a href="#">CRC - HOA PHAT VIETNAM</a></li>
              <li><a href="#">CRC - POSCO KOREA</a></li>
              <li><a href="#">CRC - MARUBENI VIETNAM</a></li>
              <li><a href="#">CRC - SINO GLORY CHINA</a></li>
              <li><a href="#">CRC - NEW ASIA INTERNASIONAL</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#"><span>Material</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">CRC - RESIN</a></li>
              <li><a href="#">CRC - ALLUMUNIUM INGOT</a></li>
              <li><a href="#">CRC - CHROMATE</a></li>
              <li><a href="#">CRC - ZINC ALLOY ANTIMON</a></li>
              <li><a href="#">CRC - MAGNESIUM</a></li>
              <li><a href="#">CRC - ALKALI</a></li>
              <li><a href="#">CRC - ZINS INGOT</a></li>
            
            </ul>
          </li>
          <li><a href="contact.html">Present</a></li>
          <li>
            <form action="" method="POST">
                @csrf
                <div class="d-flex align-items-center gap-2">
                    <input 
                        type="date" 
                        name="date" 
                        id="date" 
                        class="form-control"
                        required
                    >

                    <button type="submit" id="downloadBtn" class="btn btn-outline">
                        <i class="bi bi-file-earmark-arrow-down"></i>
                        &nbsp;Download
                    </button>
                </div>
            </form>

            <script>
                const dateInput = document.getElementById('date');
                const downloadBtn = document.getElementById('downloadBtn');

                dateInput.addEventListener('change', function() {
                    if (this.value) {
                        // Saat tanggal dipilih → tombol jadi merah menyala
                        downloadBtn.classList.remove('btn-outline');
                        downloadBtn.classList.add('btn-danger');
                    } else {
                        // Jika tanggal dikosongkan kembali
                        downloadBtn.classList.remove('btn-danger');
                        downloadBtn.classList.add('btn-outline');
                    }
                });
            </script>
        </li>


        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      