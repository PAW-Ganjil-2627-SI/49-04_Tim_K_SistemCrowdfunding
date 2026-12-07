<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Peduli Sosial - Platform Donasi Kemanusiaan</title>

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 (Modern, Ringan, Responsive) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
     /* 1. HAPUS SEMUA BATASAN LEBAR (Wajib untuk Zoom Out) */
  .container,
  .container-fluid {
    max-width: 100% !important;   /* Hapus batas 1440px, biarkan melebar 100% */
    width: 100% !important;
    padding-left: 4vw !important;  /* Jarak samping fleksibel mengikuti zoom */
    padding-right: 4vw !important;
  }

  /* 2. Banner Jumbotron dengan Background Gambar & Overlay Gelap */
  .jumbotron,
  .jumbotron-custom {
    width: 100% !important;
    max-width: 100% !important;
    border-radius: 1rem;
    padding: 4.5rem 2.5rem;
    background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.8)), url('{{ asset("Crowd_Funding.png") }}') center center / cover no-repeat !important;
    color: white !important;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
  }

  /* 3. Carousel Melebar Mengikuti Seluruh Layar */
  #carouselExampleControls,
  #categoryCarousel,
  .custom-carousel {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto;
    border-radius: 1rem;
    overflow: hidden;
  }

  /* 4. Gambar Carousel Ikut Melebar Penuh */
  .carousel-item img,
  .carousel-img {
    width: 100% !important;
    height: 400px !important;
    object-fit: cover !important;
  }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}">
        <img src="{{ asset('Peduli_Sosial.png') }}" alt="Logo" height="42" onerror="this.src='https://placehold.co/120x40/0d6efd/white?text=PeduliSosial'" />
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="partnerDropdown" role="button" data-bs-toggle="dropdown">
              Partner
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Mitra</a></li>
              <li><a class="dropdown-item" href="{{ route('penyalurs.index') }}">Lembaga</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="{{ route('donatur.public.create') }}">Donatur</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="#">Kontak Kami</a></li>

          {{-- Tombol Login / Kelola Program --}}
      @auth
  <li class="nav-item">
    <a class="nav-link text-warning fw-bold" href="{{ url('/programs') }}">
      <i class="fas fa-cog me-1"></i> Kelola Program
    </a>
  </li>
  <li class="nav-item">
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-sm btn-outline-danger ms-2 mt-1 fw-bold">Logout</button>
    </form>
  </li>
@else
  <li class="nav-item">
    <button type="button" class="btn btn-sm btn-primary ms-lg-2 mt-1 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
      <i class="fas fa-sign-in-alt me-1"></i> Login Admin
    </button>
  </li>
@endauth
        </ul>

        <form class="d-flex" role="search">
          <input class="form-control form-control-sm me-2" type="search" placeholder="Cari program..." />
          <button class="btn btn-outline-success btn-sm" type="submit">Cari</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- Jumbotron / Hero Banner -->
  <div class="container my-4">
    <div class="jumbotron-custom">
      <h1 class="display-5 fw-bold mb-3">Selamat Datang di Peduli Sosial</h1>
      <p class="lead text-light opacity-90 mb-4">
        Mari meningkatkan kepedulian kita ke level masyarakat. Dunia akan jauh lebih baik melalui kerja-kerja kolektif.
      </p>
      <hr class="my-4 opacity-25" />
      <p class="text-secondary small mb-4">
        Platform ini hadir sebagai ruang bersama untuk memperjuangkan keadilan sosial, kemanusiaan, dan keberlanjutan lingkungan.
      </p>
      <button type="button" class="btn btn-primary btn-lg px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#loginModal">
        Pelajari Lebih Lanjut <i class="fas fa-arrow-right ms-1"></i>
      </button>
    </div>
  </div>

  <!-- Carousel Kategori Bantuan -->
  <div class="container my-5">
    <h3 class="text-center fw-bold mb-4">Kategori Bantuan</h3>
    <div id="categoryCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#categoryCarousel" data-bs-slide-to="2"></button>
      </div>

      <div class="carousel-inner shadow-sm" style="border-radius: 1rem;">
        <div class="carousel-item active">
          <img
            src="{{ asset('Carousel1.webp') }}"
            class="d-block w-100"
            alt="Bencana Darurat"
            onerror="this.src='https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=1200&q=80'"
          />
          <div class="carousel-caption d-none d-md-block">
            <h5 class="fw-bold">Kategori Bencana Darurat</h5>
            <p class="mb-0 small">Bantuan cepat dan efektif kepada korban bencana darurat di seluruh Indonesia.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img
            src="{{ asset('carousel2.jpg') }}"
            class="d-block w-100"
            alt="Sosial Ekonomi"
            onerror="this.src='https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1200&q=80'"
          />
          <div class="carousel-caption d-none d-md-block">
            <h5 class="fw-bold">Kategori Sosial Ekonomi</h5>
            <p class="mb-0 small">Meningkatkan kesejahteraan ekonomi masyarakat yang membutuhkan.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img
            src="{{ asset('carousel3.jpg') }}"
            class="d-block w-100"
            alt="Peduli Disabilitas"
            onerror="this.src='https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1200&q=80'"
          />
          <div class="carousel-caption d-none d-md-block">
            <h5 class="fw-bold">Kategori Peduli Disabilitas</h5>
            <p class="mb-0 small">Mendukung komunitas disabilitas agar mandiri dan berdaya.</p>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#categoryCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#categoryCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>

  <!-- Program Bantuan Mendesak (Dari Database) -->
  <div class="container my-5" id="program-section">
    <div class="text-center mb-4">
      <h3 class="fw-bold mb-1">Program Bantuan Mendesak</h3>
      <p class="text-muted small">Ulurkan tangan Anda untuk saudara-saudara kita yang membutuhkan</p>
    </div>

    <div class="row g-4 justify-content-center">
      @forelse($programs as $program)
        <div class="col-12 col-sm-6 col-lg-3 d-flex align-items-stretch">
          <div class="card program-card shadow-sm w-100">
            <img
              src="{{ asset($program->gambar) }}"
              class="program-card-img"
              alt="{{ $program->judul }}"
              onerror="this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=600&q=80'"
            />
            <div class="card-body d-flex flex-column p-3">
              <h5 class="card-title fw-bold fs-6 mb-2">
                {{ $program->judul }}
              </h5>
              <p class="card-text small text-muted flex-grow-1 mb-3">
                {{ Str::limit($program->deskripsi, 90) }}
              </p>

              <div class="mb-3 pt-2 border-top">
                <span class="text-muted small d-block mb-1">Terkumpul:</span>
                <span class="text-success fw-bold fs-6">
                  Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}
                </span>
              </div>
              <a href="#" class="btn btn-primary btn-sm w-100 fw-semibold mt-auto">Donasi Sekarang</a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted py-5">
          <i class="fas fa-folder-open fa-3x mb-3 text-secondary"></i>
          <p>Belum ada program bantuan di database.</p>
          <a href="{{ url('/programs') }}" class="btn btn-sm btn-outline-primary">+ Tambah Program Sekarang</a>
        </div>
      @endforelse
    </div>
  </div>

  <!-- Target Bantuan Keseluruhan -->
  <div class="container my-5">
    <div class="target-banner p-4 p-md-5 text-center">
      <p class="text-muted text-uppercase mb-2 small fw-bold" style="letter-spacing: 1.5px;">
        Total Dana Terkumpul
      </p>
      <h2 class="display-4 fw-bold text-success mb-2">
        Rp 17.600.000
      </h2>
      <p class="fs-6 text-secondary mb-4">
        dari target <strong class="text-dark">Rp 70.000.000</strong>
      </p>
      <div class="d-flex justify-content-center gap-4 text-muted small">
        <span><i class="far fa-clock text-warning me-1"></i> <strong>12 Hari</strong> Lagi</span>
        <span><i class="fas fa-users text-primary me-1"></i> <strong>142</strong> Donatur</span>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light pt-5 pb-3 border-top border-warning border-3">
    <div class="container pb-4 border-bottom border-secondary mb-4">
      <div class="row g-4 text-center text-md-start">
        <div class="col-md-4 d-flex align-items-center justify-content-center justify-content-md-start gap-3">
          <div class="fs-2 text-warning"><i class="fas fa-hand-holding-heart"></i></div>
          <div>
            <h6 class="mb-0 fw-bold">Transparan & Terpercaya</h6>
            <small class="text-secondary">Laporan donasi dapat diakses publik</small>
          </div>
        </div>
        <div class="col-md-4 d-flex align-items-center justify-content-center justify-content-md-start gap-3">
          <div class="fs-2 text-warning"><i class="fas fa-bolt"></i></div>
          <div>
            <h6 class="mb-0 fw-bold">Penyaluran Cepat</h6>
            <small class="text-secondary">Bantuan langsung ke lokasi terdampak</small>
          </div>
        </div>
        <div class="col-md-4 d-flex align-items-center justify-content-center justify-content-md-start gap-3">
          <div class="fs-2 text-warning"><i class="fas fa-headset"></i></div>
          <div>
            <h6 class="mb-0 fw-bold">Layanan 24 Jam</h6>
            <small class="text-secondary">Siap melayani pertanyaan Anda</small>
          </div>
        </div>
      </div>
    </div>

    <div class="container py-2">
      <div class="row g-4">
        <!-- Form Daftar User -->
        <div class="col-lg-4 col-md-6">
          <img src="{{ asset('Peduli_Sosial.png') }}" alt="Logo" height="45" class="mb-3" onerror="this.src='https://placehold.co/120x40/0d6efd/white?text=PeduliSosial'">
          <p class="small text-secondary mb-3">Daftarkan akun untuk mendapatkan pembaruan program kebaikan:</p>

          @if(session('dbMessage'))
            <div class="alert alert-success py-2 small mb-2">
              {{ session('dbMessage') }}
            </div>
          @endif

          <form method="POST" action="{{ route('register.user') }}">
            @csrf
	    <div class="mb-2">
  <input
    type="text"
    name="name"
    class="form-control form-control-sm bg-light"
    placeholder="Masukkan nama lengkap..."
    value="{{ old('name') }}"
    required
  />
  @error('name')
    <small class="text-danger fw-bold d-block mt-1">{{ $message }}</small>
  @enderror
</div>
            <div class="mb-2">
              <input
                type="email"
                name="email"
                class="form-control form-control-sm bg-light"
                placeholder="Masukkan email..."
                value="{{ old('email') }}"
                required
              />
              @error('email')
                <small class="text-danger fw-bold d-block mt-1">{{ $message }}</small>
              @enderror
            </div>

            <div class="mb-2">
              <input
                type="password"
                name="password"
                class="form-control form-control-sm bg-light"
                placeholder="Masukkan password..."
                required
              />
              @error('password')
                <small class="text-danger fw-bold d-block mt-1">{{ $message }}</small>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold mt-2">
              <i class="fas fa-user-plus me-1"></i> Daftar Akun
            </button>
          </form>
        </div>

        <div class="col-lg-3 col-md-6">
          <h6 class="text-uppercase fw-bold text-white mb-3">Bantuan</h6>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Cara Berdonasi</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Metode Pembayaran</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">FAQ</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Kebijakan Privasi</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-6">
          <h6 class="text-uppercase fw-bold text-white mb-3">Peduli Sosial</h6>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Tentang Kami</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Karir / Relawan</a></li>
            <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">Kisah Dampak</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h6 class="text-uppercase fw-bold text-white mb-3">Hubungi Kami</h6>
          <p class="small text-secondary mb-1"><i class="fas fa-envelope me-2"></i> kontak@pedulisosial.id</p>
          <p class="small text-secondary mb-3"><i class="fab fa-whatsapp me-2"></i> +62 812-3456-7890</p>
          <p class="small fw-bold mb-2">Ikuti Media Sosial:</p>
          <div class="fs-5 d-flex gap-3">
            <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-light"><i class="fab fa-tiktok"></i></a>
            <a href="#" class="text-light"><i class="fab fa-facebook"></i></a>
          </div>
        </div>
      </div>
    </div>

    <div class="bg-black py-3 mt-4">
      <div class="container text-center">
        <small class="text-secondary">Copyright &copy; 2026 Peduli Sosial. All rights reserved.</small>
      </div>
    </div>
  </footer>

  <!-- Modal Pop-up Login Admin -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow" style="border-radius: 1rem; overflow: hidden;">
        <div class="modal-header bg-dark text-white border-0 px-4 pt-4 pb-3">
          <div>
            <h5 class="modal-title fw-bold" id="loginModalLabel">
              <i class="fas fa-lock text-warning me-2"></i>Login Admin
            </h5>
            <small class="text-secondary">Masuk untuk mengelola program bantuan</small>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body p-4 bg-light">
          {{-- Notifikasi Error Login --}}
          @if($errors->has('email') || $errors->has('password'))
            <div class="alert alert-danger py-2 small mb-3">
              <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>

          @endif

          <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label small fw-bold">Alamat Email</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                <input
                  type="email"
                  name="email"
                  class="form-control"
                  placeholder="admin@pedulisosial.id"
                  value="{{ old('email') }}"
                  required
                  autofocus
                >
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold">Password</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-key text-muted"></i></span>
                <input
                  type="password"
                  name="password"
                  class="form-control"
                  placeholder="Masukkan password..."
                  required
                >
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mt-2">
              <i class="fas fa-sign-in-alt me-1"></i> Masuk Sekarang
            </button>

            <!-- Garis Pemisah & Tombol Login Google -->
            <div class="text-center my-3 position-relative">
              <hr class="text-secondary" />
              <span class="position-absolute top-50 start-50 translate-middle bg-light px-2 text-muted small">atau</span>
            </div>

            <a href="{{ route('auth.google') }}" class="btn btn-outline-danger w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2">
              <i class="fab fa-google"></i> Masuk dengan Akun Google
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle (Sudah termasuk Popper, Tanpa jQuery) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Script Otomatis Membuka Pop-up Kembali jika Password/Email Salah --}}
  @if($errors->has('email') || $errors->has('password'))
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
        myModal.show();
      });
    </script>
  @endif
</body>
</html>
