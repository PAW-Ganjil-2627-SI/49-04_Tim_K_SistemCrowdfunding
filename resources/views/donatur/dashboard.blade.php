@extends('layouts.app')

@section('title', 'Dashboard Donatur - Peduli Sosial')

@section('css')
<style>
    .donatur-dashboard {
        padding: 35px 0 50px;
    }

    .donatur-dashboard .dashboard-card {
        background: #fff;
        border: 1px solid #E8EDF5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
    }

    .donatur-dashboard h1 {
        color: #172554;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .donatur-dashboard .description {
        color: #64748B;
        margin-bottom: 28px;
    }

    .donatur-dashboard h3 {
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .donatur-dashboard .table {
        vertical-align: middle;
        margin-bottom: 20px;
    }

    .donatur-dashboard .table th {
        width: 180px;
        background: #f1f5f9;
    }

    .donatur-dashboard .dashboard-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 20px;
    }

    @media (max-width: 576px) {
        .donatur-dashboard {
            padding: 22px 0 35px;
        }

        .donatur-dashboard .dashboard-card {
            padding: 20px;
        }

        .donatur-dashboard h1 {
            font-size: 23px;
        }

        .donatur-dashboard .table th {
            width: 120px;
        }
    }
</style>
@endsection

@section('content')
<div class="container donatur-dashboard">
    <div class="dashboard-card">

        <h1>Dashboard Donatur</h1>

        <p class="description">
            Selamat datang di halaman Donatur Sistem Crowdfunding.
        </p>

        <h3>Data Donatur Saya</h3>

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

        @if ($donatur)
            <p>Berikut adalah data donatur milik Anda.</p>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th>Nama</th>
                        <td>{{ $donatur->nama }}</td>
                    </tr>
                    <tr>
                        <th>Kontak</th>
                        <td>{{ $donatur->kontak }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $donatur->email }}</td>
                    </tr>
                    <tr>
                        <th>Tampilkan</th>
                        <td>{{ $donatur->tampilkan }}</td>
                    </tr>
                </table>
            </div>

            <div class="dashboard-actions">
                <a href="{{ route('donatur.edit-own') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Data
                </a>
            </div>

        @else
            <p>Anda belum mengisi data donatur.</p>

            <div class="dashboard-actions">
                <a href="{{ route('donatur.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Data Donatur
                </a>
            </div>
        @endif

        <div class="dashboard-actions">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        </div>

    </div>
</div>
@endsection