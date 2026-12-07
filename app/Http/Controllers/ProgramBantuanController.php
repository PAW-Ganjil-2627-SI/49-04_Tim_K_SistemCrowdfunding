<?php

namespace App\Http\Controllers;

use App\Models\ProgramBantuan;
use Illuminate\Http\Request;

class ProgramBantuanController extends Controller
{
    // READ: Tampilkan daftar program
    public function index()
    {
        $programs = ProgramBantuan::latest()->get();
        return view('programs.index', compact('programs'));
    }

    // CREATE: Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required',
            'deskripsi'      => 'required',
            'dana_terkumpul' => 'required|numeric',
            'gambar'         => 'required'
        ]);

        ProgramBantuan::create($request->all());

        return redirect()->route('programs.index')->with('success', 'Program berhasil ditambahkan!');
    }

    // UPDATE: Form edit (bisa diarahkan ke view terpisah / edit)
    public function edit($id)
    {
        $program = ProgramBantuan::findOrFail($id);
        $programs = ProgramBantuan::latest()->get();
        return view('programs.index', compact('program', 'programs'));
    }

    // UPDATE: Simpan perubahan data
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'          => 'required',
            'deskripsi'      => 'required',
            'dana_terkumpul' => 'required|numeric',
            'gambar'         => 'required'
        ]);

        $program = ProgramBantuan::findOrFail($id);
        $program->update($request->all());

        return redirect()->route('programs.index')->with('success', 'Program berhasil diperbarui!');
    }

    // DELETE: Hapus data
    public function destroy($id)
    {
        $program = ProgramBantuan::findOrFail($id);
        $program->delete();

        return redirect()->route('programs.index')->with('success', 'Program berhasil dihapus!');
    }
}