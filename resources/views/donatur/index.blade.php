@extends('layouts.app')

@section('title', 'Daftar Donatur - Peduli Sosial')

@section('css')
<style>
    .donatur-page {
        padding-top: 35px;
        padding-bottom: 50px;
    }

    .donatur-page .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 8px;
    }

    .donatur-page .page-description {
        color: #6c757d;
        margin-bottom: 25px;
    }

    .donatur-page .donatur-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
    }

    .donatur-page .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .donatur-page .table thead th {
        background: #f1f5f9;
        color: #343a40;
        font-weight: 600;
        white-space: nowrap;
        padding: 14px;
    }

    .donatur-page .table tbody td {
        padding: 13px 14px;
    }

    .donatur-page .badge-public {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #d1e7dd;
        color: #0f5132;
        font-size: 12px;
        font-weight: 600;
    }

    .donatur-page .badge-anonim {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #f8d7da;
        color: #842029;
        font-size: 12px;
        font-weight: 600;
    }

    .donatur-page .action-buttons {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .donatur-page .empty-state {
        padding: 35px 15px;
        color: #6c757d;
    }

    @media (max-width: 768px) {
        .donatur-page .donatur-card {
            padding: 16px;
        }

        .donatur-page .page-title {
            font-size: 23px;
        }

        .donatur-page .table {
            font-size: 13px;
        }
    }
</style>
@endsection

@section('content')
<div class="container donatur-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="page-title">Daftar Donatur</h1>
            <p class="page-description mb-0">
                Kelola dan lihat seluruh data donatur Peduli Sosial.
            </p>
        </div>

        <a href="{{ route('admin.donatur.create') }}" class="btn btn-primary fw-semibold">
            <i class="fas fa-plus me-1"></i> Tambah Donatur
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="donatur-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Data Donatur</h5>
            <span class="text-muted small">
                Total data: {{ $donatur->count() }} donatur
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Email</th>
                        <th class="text-center">Tampilkan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($donatur as $data)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->kontak }}</td>
                            <td>{{ $data->email }}</td>
                            <td class="text-center">
                                @if (strtolower($data->tampilkan) == 'ya')
                                    <span class="badge-public">Ya</span>
                                @elseif (strtolower($data->tampilkan) == 'tidak')
                                    <span class="badge-anonim">Tidak</span>
                                @else
                                    {{ $data->tampilkan }}
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons justify-content-center">
                                    <a href="{{ route('donatur.edit', $data->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>

                                    <form action="{{ route('donatur.destroy', $data->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center empty-state">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                Belum ada data donatur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>
@endsection
