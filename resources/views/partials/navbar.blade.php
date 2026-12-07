<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold"
           href="{{ url('/') }}">
            <img src="{{ asset('Peduli_Sosial.png') }}"
                 alt="Logo Peduli Sosial"
                 height="42"
                 onerror="this.src='https://placehold.co/120x40/0d6efd/white?text=PeduliSosial'">
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ url('/') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        About
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle
                        {{ request()->routeIs('penyalurs.*', 'donatur.*', 'rekening.*') ? 'active' : '' }}"
                       href="#"
                       id="partnerDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Partner
                    </a>

                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#">
                                Mitra
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('penyalurs.index') }}">
                                Lembaga
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ auth()->check()
                                    ? (auth()->user()->role === 'admin'
                                        ? route('donatur.index')
                                        : route('donatur.dashboard'))
                                    : route('donatur.public.create') }}">
                                Donatur
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('rekening.index') }}">
                                Bank & Rekening
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Kontak Kami
                    </a>
                </li>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold"
                               href="{{ url('/programs') }}">
                                <i class="fas fa-cog me-1"></i>
                                Kelola Program
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <form action="{{ route('logout') }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger ms-lg-2 mt-1 fw-bold">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <button type="button"
                                class="btn btn-sm btn-primary ms-lg-2 mt-1 fw-bold"
                                data-bs-toggle="modal"
                                data-bs-target="#loginModal">
                            <i class="fas fa-sign-in-alt me-1"></i>
                            Login
                        </button>
                    </li>
                @endauth

            </ul>

            <form class="d-flex" role="search">
                <input class="form-control form-control-sm me-2"
                       type="search"
                       placeholder="Cari program...">

                <button class="btn btn-outline-success btn-sm"
                        type="submit">
                    Cari
                </button>
            </form>

        </div>
    </div>
</nav>

{{-- MODAL LOGIN --}}
<div class="modal fade" id="loginModal" tabindex="-1"
     aria-labelledby="loginModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow"
             style="border-radius: 1rem; overflow: hidden;">

            <div class="modal-header bg-dark text-white border-0 px-4 pt-4 pb-3">
                <div>
                    <h5 class="modal-title fw-bold" id="loginModalLabel">
                        <i class="fas fa-lock text-warning me-2"></i>
                        Login
                    </h5>

                    <small class="text-secondary">
                        Masuk ke akun Peduli Sosial untuk melanjutkan
                    </small>
                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body p-4 bg-light">

                @if($errors->has('email') || $errors->has('password'))
                    <div class="alert alert-danger py-2 small mb-3">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger py-2 small mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <input type="hidden"
                           name="return_to"
                           value="{{ request('return_to', request()->getRequestUri()) }}">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">
                            Alamat Email
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-envelope text-muted"></i>
                            </span>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}"
                                   placeholder="Masukkan email..."
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">
                            Password
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-key text-muted"></i>
                            </span>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password..."
                                   required>
                        </div>
                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100 fw-bold py-2 mt-2">
                        <i class="fas fa-sign-in-alt me-1"></i>
                        Masuk Sekarang
                    </button>

                    <div class="text-center my-3 position-relative">
                        <hr class="text-secondary">
                        <span class="position-absolute top-50 start-50 translate-middle bg-light px-2 text-muted small">
                            atau
                        </span>
                    </div>

                    <a href="{{ route('auth.google', ['return_to' => request('return_to', request()->getRequestUri())]) }}"
                       class="btn btn-outline-danger w-100 fw-bold py-2">
                        <i class="fab fa-google me-2"></i>
                        Masuk dengan Akun Google
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>

{{-- BUKA MODAL LOGIN OTOMATIS --}}
@if(request()->boolean('login') || $errors->has('email') || $errors->has('password') || session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modalElement = document.getElementById('loginModal');

            if (modalElement && typeof bootstrap !== 'undefined') {
                const loginModal = new bootstrap.Modal(modalElement);
                loginModal.show();
            }
        });
    </script>
@endif