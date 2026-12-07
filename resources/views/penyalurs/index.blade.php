@extends('layouts.app')

@section('title', 'Data Lembaga Penyalur')

@section('content')

@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
@endphp

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Lembaga Penyalur</h3>

        {{-- Tombol Tambah hanya untuk Admin --}}
        @if($isAdmin)
            <a href="{{ route('penyalurs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Tambah Penyalur
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lembaga</th>
                            <th>Bidang</th>
                            <th>Alamat</th>
                            <th>Kontak</th>
                            <th>Nama PIC</th>
                            <th>Kontak PIC</th>
                            <th>Jabatan PIC</th>

                            @if($isAdmin)
                                <th width="18%">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($penyalurs as $index => $penyalur)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $penyalur->nama_lembaga }}</td>
                                <td>{{ $penyalur->bidang }}</td>
                                <td>{{ $penyalur->alamat }}</td>
                                <td>{{ $penyalur->kontak }}</td>
                                <td>{{ $penyalur->nama_pic ?? '-' }}</td>
                                <td>{{ $penyalur->kontak_pic ?? '-' }}</td>
                                <td>{{ $penyalur->jabatan_pic ?? '-' }}</td>

                                {{-- Aksi hanya untuk Admin --}}
                                @if($isAdmin)
                                    <td>
                                        <a href="{{ route('penyalurs.edit', $penyalur->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('penyalurs.destroy', $penyalur->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 9 : 8 }}"
                                    class="text-center">
                                    Data Lembaga Penyalur belum tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

@endsection