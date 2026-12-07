@extends('layouts.app')

@section('title', 'Tambah Data Donatur - Peduli Sosial')

@section('css')
<style>
    .donatur-form-page {
        padding: 35px 0 50px;
    }

    .donatur-form-page .form-container {
        width: 100%;
        max-width: 650px;
        margin: 0 auto;
        padding: 32px;
        background: #fff;
        border: 1px solid #E8EDF5;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
    }

    .donatur-form-page h2 {
        color: #172554;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .donatur-form-page .form-description {
        color: #64748B;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .donatur-form-page .form-group {
        margin-bottom: 22px;
    }

    .donatur-form-page .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
    }

    .donatur-form-page .form-group input,
    .donatur-form-page .form-group select {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        background-color: #fff;
        color: #334155;
        font-family: inherit;
        font-size: 14px;
    }

    .donatur-form-page .form-group input:focus,
    .donatur-form-page .form-group select:focus {
        outline: none;
        border-color: #3B82F6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    .donatur-form-page .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    @media (max-width: 576px) {
        .donatur-form-page {
            padding: 22px 0 35px;
        }

        .donatur-form-page .form-container {
            padding: 22px;
        }
    }
</style>
@endsection

@section('content')
<div class="donatur-form-page">
    <div class="container">
        <div class="form-container">

            <h2>Tambah Data Donatur</h2>

            <p class="form-description">
                Silakan isi data donatur berikut.
            </p>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $formAction }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $pendingDonatur['nama'] ?? '') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kontak">Kontak</label>
                    <input
                        type="text"
                        id="kontak"
                        name="kontak"
                        value="{{ old('kontak', $pendingDonatur['kontak'] ?? '') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $pendingDonatur['email'] ?? '') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tampilkan">Tampilkan Nama</label>
                    <select id="tampilkan" name="tampilkan" required>
                        <option value="">-- Pilih --</option>

                        <option value="Ya"
                            {{ old('tampilkan', $pendingDonatur['tampilkan'] ?? '') == 'Ya' ? 'selected' : '' }}>
                            Ya, tampilkan nama saya
                        </option>

                        <option value="Tidak"
                            {{ old('tampilkan', $pendingDonatur['tampilkan'] ?? '') == 'Tidak' ? 'selected' : '' }}>
                            Tidak, tampilkan sebagai anonim
                        </option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ $backRoute }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection