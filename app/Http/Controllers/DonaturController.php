<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donatur;

class DonaturController extends Controller
{
    // ==========================================
    // PENDAFTARAN DONATUR PUBLIK
    // ==========================================

    // Pengunjung membuka formulir tanpa login
    public function createPublic()
    {
        return view('donatur.create', [
            'formAction' => route('donatur.public.store'),
            'backRoute' => route('home'),
            'pendingDonatur' => session('pending_donatur', []),
        ]);
    }

    // Pengunjung mengirim formulir
    public function storePublic(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        // Jika belum login, simpan data sementara di session
        if (!auth()->check()) {
            session([
                'pending_donatur' => $data,
                'url.intended' => route(
                    'donatur.public.create',
                    ['login' => 1],
                    false
                ),
            ]);

            // Tetap di halaman Donatur dan buka modal Login
            return redirect()->route(
                'donatur.public.create',
                ['login' => 1]
            )->with(
                'info',
                'Silakan login terlebih dahulu. Data formulir Anda sudah disimpan sementara.'
            );
        }

        // Cegah Donatur membuat data ganda
        if (
            auth()->user()->role === 'donatur' &&
            Donatur::where('user_id', auth()->id())->exists()
        ) {
            session()->forget('pending_donatur');

            return redirect()->route('donatur.dashboard')
                ->with('info', 'Anda sudah memiliki data donatur.');
        }

        // Hubungkan data dengan akun Donatur
        // Admin yang memakai formulir publik tidak dijadikan pemilik data
        $data['user_id'] = auth()->user()->role === 'donatur'
            ? auth()->id()
            : null;

        Donatur::create($data);

        // Hapus data sementara setelah berhasil disimpan
        session()->forget('pending_donatur');

        return redirect()->route('donatur.public.create')
            ->with(
                'success',
                'Pendaftaran donatur berhasil! Terima kasih atas partisipasi Anda.'
            );
    }

    // ==========================================
    // FITUR DONATUR - FAJRI
    // ==========================================

    public function dashboard()
    {
        $donatur = Donatur::where('user_id', auth()->id())->first();

        return view('donatur.dashboard', compact('donatur'));
    }

    public function create()
    {
        return view('donatur.create', [
            'formAction' => route('donatur.store'),
            'backRoute' => route('donatur.dashboard'),
            'pendingDonatur' => [],
        ]);
    }

    public function store(Request $request)
    {
        if (Donatur::where('user_id', auth()->id())->exists()) {
            return redirect()->route('donatur.dashboard')
                ->with('info', 'Anda sudah memiliki data donatur.');
        }

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        $data['user_id'] = auth()->id();

        Donatur::create($data);

        return redirect()->route('donatur.dashboard')
            ->with('success', 'Data donatur berhasil disimpan.');
    }

    // ==========================================
    // FITUR ADMIN
    // ==========================================

    public function index()
    {
        $donatur = Donatur::all();

        return view('donatur.index', compact('donatur'));
    }

    public function createAdmin()
    {
        return view('donatur.create', [
            'formAction' => route('admin.donatur.store'),
            'backRoute' => route('donatur.index'),
            'pendingDonatur' => [],
        ]);
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        Donatur::create($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil ditambahkan.');
    }

    public function edit(Donatur $donatur)
    {
        return view('donatur.edit', [
            'donatur' => $donatur,
            'formAction' => route('donatur.update', $donatur->id),
            'backRoute' => route('donatur.index')
        ]);
    }

    public function update(Request $request, Donatur $donatur)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    public function destroy(Donatur $donatur)
    {
        $donatur->delete();

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil dihapus.');
    }

    // ==========================================
    // USER / DONATUR MENGELOLA DATA MILIK SENDIRI
    // ==========================================

    public function editOwn()
    {
        $donatur = Donatur::where('user_id', auth()->id())->firstOrFail();

        return view('donatur.edit', [
            'donatur' => $donatur,
            'formAction' => route('donatur.update-own'),
            'backRoute' => route('donatur.dashboard')
        ]);
    }

    public function updateOwn(Request $request)
    {
        $donatur = Donatur::where('user_id', auth()->id())->firstOrFail();

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.dashboard')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    public function destroyOwn()
    {
        $donatur = Donatur::where('user_id', auth()->id())->firstOrFail();

        $donatur->delete();

        return redirect()->route('donatur.dashboard')
            ->with('success', 'Data donatur milik Anda berhasil dihapus.');
    }
}