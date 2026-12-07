@extends('layouts.app')

@section('title', 'Peduli Sosial - Platform Donasi Kemanusiaan')

@section('css')
<style>
    /* Hero Banner */
    .jumbotron,
    .jumbotron-custom {
        width: 100% !important;
        max-width: 100% !important;
        border-radius: 1rem;
        padding: 4.5rem 2.5rem;
        background:
            linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.8)),
            url('{{ asset("Crowd_Funding.png") }}') center center / cover no-repeat !important;
        color: white !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Carousel Kategori */
    #carouselExampleControls,
    #categoryCarousel,
    .custom-carousel {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 auto;
        border-radius: 1rem;
        overflow: hidden;
    }

    .carousel-item img,
    .carousel-img {
        width: 100% !important;
        height: 400px !important;
        object-fit: cover !important;
    }

    /* Kartu Program */
    .program-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .program-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12) !important;
    }

    .program-card-img {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    /* Banner Target Donasi */
    .target-banner {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
    }

    @media (max-width: 768px) {
        .jumbotron-custom {
            padding: 2.5rem 1.5rem;
        }

        .carousel-item img,
        .carousel-img {
            height: 250px !important;
        }

        .target-banner .display-4 {
            font-size: 2.2rem;
        }
    }
</style>
@endsection

@section('content')

    {{-- Hero Banner --}}
    <div class="container my-4">
        <div class="jumbotron-custom">
            <h1 class="display-5 fw-bold mb-3">
                Selamat Datang di Peduli Sosial
            </h1>

            <p class="lead text-light opacity-90 mb-4">
                Mari meningkatkan kepedulian kita ke level masyarakat.
                Dunia akan jauh lebih baik melalui kerja-kerja kolektif.
            </p>

            <hr class="my-4 opacity-25" />

            <p class="text-secondary small mb-4">
                Platform ini hadir sebagai ruang bersama untuk memperjuangkan
                keadilan sosial, kemanusiaan, dan keberlanjutan lingkungan.
            </p>

            <button
                type="button"
                class="btn btn-primary btn-lg px-4 fw-semibold"
                data-bs-toggle="modal"
                data-bs-target="#loginModal"
            >
                Pelajari Lebih Lanjut
                <i class="fas fa-arrow-right ms-1"></i>
            </button>
        </div>
    </div>

    {{-- Carousel Kategori Bantuan --}}
    <div class="container my-5">
        <h3 class="text-center fw-bold mb-4">
            Kategori Bantuan
        </h3>

        <div
            id="categoryCarousel"
            class="carousel slide"
            data-bs-ride="carousel"
        >
            <div class="carousel-indicators">
                <button
                    type="button"
                    data-bs-target="#categoryCarousel"
                    data-bs-slide-to="0"
                    class="active"
                ></button>

                <button
                    type="button"
                    data-bs-target="#categoryCarousel"
                    data-bs-slide-to="1"
                ></button>

                <button
                    type="button"
                    data-bs-target="#categoryCarousel"
                    data-bs-slide-to="2"
                ></button>
            </div>

            <div
                class="carousel-inner shadow-sm"
                style="border-radius: 1rem;"
            >
                <div class="carousel-item active">
                    <img
                        src="{{ asset('Carousel1.webp') }}"
                        class="d-block w-100"
                        alt="Bencana Darurat"
                        onerror="this.src='https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=1200&q=80'"
                    />

                    <div class="carousel-caption d-none d-md-block">
                        <h5 class="fw-bold">
                            Kategori Bencana Darurat
                        </h5>
                        <p class="mb-0 small">
                            Bantuan cepat dan efektif kepada korban bencana
                            darurat di seluruh Indonesia.
                        </p>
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
                        <h5 class="fw-bold">
                            Kategori Sosial Ekonomi
                        </h5>
                        <p class="mb-0 small">
                            Meningkatkan kesejahteraan ekonomi masyarakat
                            yang membutuhkan.
                        </p>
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
                        <h5 class="fw-bold">
                            Kategori Peduli Disabilitas
                        </h5>
                        <p class="mb-0 small">
                            Mendukung komunitas disabilitas agar mandiri
                            dan berdaya.
                        </p>
                    </div>
                </div>
            </div>

            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#categoryCarousel"
                data-bs-slide="prev"
            >
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#categoryCarousel"
                data-bs-slide="next"
            >
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>

    {{-- Program Bantuan Mendesak --}}
    <div class="container my-5" id="program-section">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">
                Program Bantuan Mendesak
            </h3>

            <p class="text-muted small">
                Ulurkan tangan Anda untuk saudara-saudara kita
                yang membutuhkan
            </p>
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
                                <span class="text-muted small d-block mb-1">
                                    Terkumpul:
                                </span>

                                <span class="text-success fw-bold fs-6">
                                    Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}
                                </span>
                            </div>

                            <a
                                href="#"
                                class="btn btn-primary btn-sm w-100 fw-semibold mt-auto"
                            >
                                Donasi Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="fas fa-folder-open fa-3x mb-3 text-secondary"></i>

                    <p>
                        Belum ada program bantuan di database.
                    </p>

                    <a
                        href="{{ url('/programs') }}"
                        class="btn btn-sm btn-outline-primary"
                    >
                        + Tambah Program Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Target Bantuan Keseluruhan --}}
    <div class="container my-5">
        <div class="target-banner p-4 p-md-5 text-center">
            <p
                class="text-muted text-uppercase mb-2 small fw-bold"
                style="letter-spacing: 1.5px;"
            >
                Total Dana Terkumpul
            </p>

            <h2 class="display-4 fw-bold text-success mb-2">
                Rp 17.600.000
            </h2>

            <p class="fs-6 text-secondary mb-4">
                dari target
                <strong class="text-dark">Rp 70.000.000</strong>
            </p>

            <div class="d-flex justify-content-center gap-4 text-muted small">
                <span>
                    <i class="far fa-clock text-warning me-1"></i>
                    <strong>12 Hari</strong> Lagi
                </span>

                <span>
                    <i class="fas fa-users text-primary me-1"></i>
                    <strong>142</strong> Donatur
                </span>
            </div>
        </div>
    </div>

@endsection