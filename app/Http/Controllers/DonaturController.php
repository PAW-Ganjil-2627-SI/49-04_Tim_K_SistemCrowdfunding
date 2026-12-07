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
            'backRoute' => route('home')
        ]);
    }

    // Pengunjung menyimpan data tanpa login
    public function storePublic(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        // Menghubungkan dengan akun jika sedang login.
        // Jika pengunjung belum login, user_id bernilai NULL.
        $data['user_id'] = auth()->id();

        Donatur::create($data);

        return redirect()->route('donatur.public.create')
            ->with('success', 'Pendaftaran donatur berhasil! Terima kasih atas partisipasi Anda.');
    }

    // ==========================================
    // FITUR DONATUR - FAJRI
    // ==========================================

    // Dashboard donatur
    public function dashboard()
    {
        $donatur = Donatur::where('user_id', auth()->id())->first();

        return view('donatur.dashboard', compact('donatur'));
    }

    // Donatur membuka form tambah data
    public function create()
    {
        return view('donatur.create', [
            'formAction' => route('donatur.store'),
            'backRoute' => route('donatur.dashboard')
        ]);
    }

    // Donatur menyimpan data miliknya
    public function store(Request $request)
    {
        if (Donatur::where('user_id', auth()->id())->exists()) {
            return redirect()->route('donatur.dashboard')
                ->with('info', 'Anda sudah memiliki data donatur.');
        }

        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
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

    // Admin melihat seluruh data donatur
    public function index()
    {
        $donatur = Donatur::all();

        return view('donatur.index', compact('donatur'));
    }

    // Admin membuka form tambah data
    public function createAdmin()
    {
        return view('donatur.create', [
            'formAction' => route('admin.donatur.store'),
            'backRoute' => route('donatur.index')
        ]);
    }

    // Admin menyimpan data donatur
    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        Donatur::create($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil ditambahkan.');
    }

    // Admin membuka form edit
    public function edit(Donatur $donatur)
    {
        return view('donatur.edit', [
            'donatur' => $donatur,
            'formAction' => route('donatur.update', $donatur->id),
            'backRoute' => route('donatur.index')
        ]);
    }

    // Admin memperbarui data donatur
    public function update(Request $request, Donatur $donatur)
    {
        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    // Donatur mengedit data miliknya sendiri
    public function editOwn()
    {
        $donatur = Donatur::where('user_id', auth()->id())->firstOrFail();

        return view('donatur.edit', [
            'donatur' => $donatur,
            'formAction' => route('donatur.update-own'),
            'backRoute' => route('donatur.dashboard')
        ]);
    }

    // Donatur memperbarui data miliknya sendiri
    public function updateOwn(Request $request)
    {
        $donatur = Donatur::where('user_id', auth()->id())->firstOrFail();

        $data = $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'email' => 'required|email',
            'tampilkan' => 'required|in:Ya,Tidak',
        ]);

        $donatur->update($data);

        return redirect()->route('donatur.dashboard')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    // Admin menghapus data donatur
    public function destroy(Donatur $donatur)
    {
        $donatur->delete();

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil dihapus.');
    }
}
