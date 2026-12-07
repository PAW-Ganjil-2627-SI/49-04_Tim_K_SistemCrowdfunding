@extends('layouts.app')

@section('title', 'Bank & Rekening Donasi')

@section('content')

@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $isDonatur = auth()->check() && auth()->user()->role === 'donatur';

    // Form hanya muncul jika diminta, sedang mengedit, atau ada error validasi.
    $showForm = ($isAdmin || $isDonatur)
        && (request()->boolean('tambah') || $editing || $errors->has('nama_bank')
            || $errors->has('jenis_pembayaran')
            || $errors->has('nomor_rekening')
            || $errors->has('pemilik')
            || $errors->has('logo')
            || $errors->has('status'));
@endphp

<style>
    .rekening-page {
        padding-top: 35px;
        padding-bottom: 45px;
    }

    .rekening-page .page-description {
        color: #64748b;
        font-size: 14px;
    }

    .rekening-page .summary-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        transition: box-shadow .2s;
    }

    .rekening-page .summary-card:hover {
        box-shadow: 0 4px 14px rgba(0,0,0,.07);
    }

    .rekening-page .summary-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 22px;
    }

    .rekening-page .panel-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.03);
    }

    .rekening-page .panel-title {
        color: #172554;
        font-weight: 700;
    }

    .rekening-page .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #334155;
    }

    .rekening-page .form-control,
    .rekening-page .form-select {
        font-size: 14px;
        padding: 10px 12px;
    }

    .rekening-page .bank-logo {
        width: 38px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    .rekening-page .table th {
        background: #f1f5f9;
        color: #334155;
        font-size: 13px;
        white-space: nowrap;
    }

    .rekening-page .table td {
        font-size: 14px;
        vertical-align: middle;
    }

    .rekening-page .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .rekening-page .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .rekening-page .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .rekening-page .table-note {
        color: #64748b;
        font-size: 12px;
    }
</style>

<div class="container rekening-page">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Bank & Rekening Donasi</h3>
        <p class="page-description mb-0">
            Informasi rekening bank dan e-wallet untuk menerima donasi secara transparan.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any() && !$errors->has('email') && !$errors->has('password'))
        <div class="alert alert-danger" role="alert">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card summary-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="summary-icon bg-primary-subtle text-primary">🏦</div>
                    <div>
                        <p class="text-secondary mb-1">Total Rekening</p>
                        <h4 class="fw-bold mb-0">{{ $totalRekening }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card summary-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="summary-icon bg-success-subtle text-success">✓</div>
                    <div>
                        <p class="text-secondary mb-1">Rekening Aktif</p>
                        <h4 class="fw-bold mb-0">{{ $rekeningAktif }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card summary-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="summary-icon bg-info-subtle text-info">💳</div>
                    <div>
                        <p class="text-secondary mb-1">Jenis Pembayaran</p>
                        <h4 class="fw-bold mb-0">{{ $totalJenis }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Form dan Daftar Rekening --}}
    <div class="row g-4 align-items-start">

        {{-- Form Rekening --}}
        @if($showForm)
            <div class="col-lg-4">
                <div class="card panel-card">
                    <div class="card-body p-4">

                        <div class="mb-4">
                            <h5 class="panel-title mb-1">
                                {{ $editing ? 'Edit Rekening' : 'Tambah Rekening' }}
                            </h5>

                            <p class="text-secondary small mb-0">
                                {{ $editing
                                    ? 'Perbarui informasi rekening tujuan donasi.'
                                    : 'Masukkan informasi rekening tujuan donasi.' }}
                            </p>

                            @if($isDonatur)
                                <div class="alert alert-info small mt-3 mb-0">
                                    Rekening yang Anda daftarkan akan langsung berstatus Aktif.
                                    Anda hanya dapat mengelola rekening milik sendiri.
                                </div>
                            @endif
                        </div>

                        <form method="POST"
                              action="{{ $editing
                                  ? route('rekening.update', $editing)
                                  : route('rekening.store') }}">

                            @csrf

                            @if($editing)
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label for="nama_bank" class="form-label">
                                    Nama Bank / E-Wallet
                                </label>

                                <select id="nama_bank" name="nama_bank"
                                        class="form-select" required>
                                    <option value="">Pilih bank atau e-wallet</option>

                                    @foreach(['BCA','BRI','BNI','Mandiri','DANA','OVO','GoPay','ShopeePay'] as $bank)
                                        <option value="{{ $bank }}"
                                            @selected(old('nama_bank', $editing->nama_bank ?? '') === $bank)>
                                            {{ $bank }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_pembayaran" class="form-label">
                                    Jenis Pembayaran
                                </label>

                                <select id="jenis_pembayaran" name="jenis_pembayaran"
                                        class="form-select" required>
                                    <option value="Bank"
                                        @selected(old('jenis_pembayaran', $editing->jenis_pembayaran ?? 'Bank') === 'Bank')>
                                        Transfer Bank
                                    </option>

                                    <option value="E-Wallet"
                                        @selected(old('jenis_pembayaran', $editing->jenis_pembayaran ?? '') === 'E-Wallet')>
                                        E-Wallet
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="nomor_rekening" class="form-label">
                                    Nomor Rekening / Akun
                                </label>

                                <input type="text" id="nomor_rekening"
                                       name="nomor_rekening"
                                       class="form-control"
                                       value="{{ old('nomor_rekening', $editing->nomor_rekening ?? '') }}"
                                       required maxlength="30"
                                       placeholder="Masukkan nomor rekening">
                            </div>

                            <div class="mb-3">
                                <label for="pemilik" class="form-label">
                                    Nama Pemilik Rekening
                                </label>

                                <input type="text" id="pemilik" name="pemilik"
                                       class="form-control"
                                       value="{{ old('pemilik', $editing->pemilik ?? '') }}"
                                       required maxlength="120"
                                       placeholder="Contoh: Yayasan Donasi Peduli">
                            </div>

                            <div class="mb-3">
                                <label for="logo" class="form-label">
                                    Logo / Inisial
                                </label>

                                <input type="text" id="logo" name="logo"
                                       class="form-control"
                                       value="{{ old('logo', $editing->logo ?? '') }}"
                                       required maxlength="10"
                                       placeholder="Contoh: BCA">
                            </div>

                            {{-- Status hanya dapat diatur Admin --}}
                            @if($isAdmin)
                                <div class="mb-4">
                                    <label for="status" class="form-label">
                                        Status Rekening
                                    </label>

                                    <select id="status" name="status"
                                            class="form-select" required>
                                        <option value="Aktif"
                                            @selected(old('status', $editing->status ?? 'Aktif') === 'Aktif')>
                                            Aktif
                                        </option>

                                        <option value="Nonaktif"
                                            @selected(old('status', $editing->status ?? '') === 'Nonaktif')>
                                            Nonaktif
                                        </option>
                                    </select>
                                </div>
                            @endif

                            <div class="d-flex gap-2">
                                <a href="{{ route('rekening.index') }}"
                                   class="btn btn-outline-secondary w-100">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary w-100">
                                    {{ $editing ? 'Simpan Perubahan' : 'Simpan Rekening' }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        @endif

        {{-- Daftar Rekening --}}
        <div class="{{ $showForm ? 'col-lg-8' : 'col-12' }}">
            <div class="card panel-card">
                <div class="card-body p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                        <div>
                            <h5 class="panel-title mb-1">Daftar Rekening</h5>
                            <p class="text-secondary small mb-0">
                                Daftar rekening penerima donasi.
                            </p>
                        </div>

                        {{-- Tombol Tambah Rekening --}}
                        <a href="{{ ($isAdmin || $isDonatur)
                                ? route('rekening.index', ['tambah' => 1])
                                : route('rekening.index', [
                                    'login' => 1,
                                    'return_to' => '/rekening?tambah=1'
                                ]) }}"
                           class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Rekening
                        </a>
                    </div>

                    {{-- Pencarian --}}
                    <form method="GET" action="{{ route('rekening.index') }}"
                          class="mb-3">
                        <div class="input-group">
                            <input type="search" name="search"
                                   class="form-control"
                                   value="{{ $search }}"
                                   placeholder="Cari bank atau pemilik rekening...">

                            <button type="submit" class="btn btn-primary">
                                Cari
                            </button>
                        </div>
                    </form>

                    {{-- Tabel --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>Bank</th>
                                    <th>Nomor Rekening</th>
                                    <th>Pemilik</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    @if($isAdmin || $isDonatur)
                                        <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($rekenings as $rekening)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="bank-logo">
                                                    {{ $rekening->logo }}
                                                </span>

                                                <span class="fw-semibold">
                                                    {{ $rekening->nama_bank }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>{{ $rekening->nomor_rekening }}</td>
                                        <td>{{ $rekening->pemilik }}</td>
                                        <td>{{ $rekening->jenis_pembayaran }}</td>

                                        <td>
                                            <span class="status-badge {{ $rekening->status === 'Aktif' ? 'status-active' : 'status-inactive' }}">
                                                {{ $rekening->status }}
                                            </span>
                                        </td>

                                        @if($isAdmin || $isDonatur)
                                            <td>
                                                @php
                                                    $isOwner = $isDonatur && $rekening->user_id === auth()->id();
                                                    $canManage = $isAdmin || $isOwner;
                                                @endphp

                                                @if($canManage)
                                                    <div class="d-flex gap-1">
                                                        <a href="{{ route('rekening.index', ['edit' => $rekening->id]) }}"
                                                           class="btn btn-warning btn-sm">
                                                            Edit
                                                        </a>

                                                        <form method="POST"
                                                              action="{{ route('rekening.destroy', $rekening) }}"
                                                              onsubmit="return confirm('Yakin ingin menghapus rekening ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-danger btn-sm">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-secondary small">-</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ ($isAdmin || $isDonatur) ? 6 : 5 }}"
                                            class="text-center text-secondary py-4">
                                            Belum ada data rekening.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <p class="table-note mt-3 mb-0">
                        * Data rekening yang ditampilkan menyesuaikan hak akses pengguna.
                    </p>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection