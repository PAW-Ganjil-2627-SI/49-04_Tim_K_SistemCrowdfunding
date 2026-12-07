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
            <div class="col-lg-4 col-md-6">
                <img src="{{ asset('Peduli_Sosial.png') }}"
                     alt="Logo Peduli Sosial"
                     height="45"
                     class="mb-3"
                     onerror="this.src='https://placehold.co/120x40/0d6efd/white?text=PeduliSosial'">

                <p class="small text-secondary mb-3">
                    Daftarkan akun untuk mendapatkan pembaruan program kebaikan:
                </p>

                @if(session('dbMessage'))
                    <div class="alert alert-success py-2 small mb-2">
                        {{ session('dbMessage') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.user') }}">
                    @csrf

                    <div class="mb-2">
                        <input type="text"
                               name="name"
                               class="form-control form-control-sm bg-light"
                               placeholder="Masukkan nama lengkap..."
                               value="{{ old('name') }}"
                               required>

                        @error('name')
                            <small class="text-danger fw-bold d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <input type="email"
                               name="email"
                               class="form-control form-control-sm bg-light"
                               placeholder="Masukkan email..."
                               value="{{ old('email') }}"
                               required>

                        @error('email')
                            <small class="text-danger fw-bold d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <input type="password"
                               name="password"
                               class="form-control form-control-sm bg-light"
                               placeholder="Masukkan password..."
                               required>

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
                <p class="small text-secondary mb-1">
                    <i class="fas fa-envelope me-2"></i> kontak@pedulisosial.id
                </p>
                <p class="small text-secondary mb-3">
                    <i class="fab fa-whatsapp me-2"></i> +62 812-3456-7890
                </p>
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
            <small class="text-secondary">
                Copyright &copy; 2026 Peduli Sosial. All rights reserved.
            </small>
        </div>
    </div>
</footer>
