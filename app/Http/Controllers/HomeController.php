<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgramBantuan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        $programs = ProgramBantuan::latest()->get();

        return view('welcome', compact('programs'));
    }

    public function registerUser(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:4',
    ], [
        'name.required' => 'Nama tidak boleh kosong',
        'email.required' => 'Email tidak boleh kosong',
        'email.email' => 'Format email salah',
        'email.unique' => 'Email ini sudah terdaftar sebelumnya!',
        'password.required' => 'Password tidak boleh kosong',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'donatur',
    ]);

    return redirect()->back()->with(
        'dbMessage',
        'Pendaftaran berhasil! Akun Anda telah tersimpan di database.'
    );
    }
}
