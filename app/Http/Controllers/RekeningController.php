<?php

namespace App\Http\Controllers;

use App\Models\Rekening;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RekeningController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $rekenings = Rekening::query()
            ->when(!auth()->check() || auth()->user()->role !== 'admin', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_bank', 'like', "%{$search}%")
                        ->orWhere('nomor_rekening', 'like', "%{$search}%")
                        ->orWhere('pemilik', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $editing = null;

        if (auth()->check() && auth()->user()->role === 'admin' && $request->filled('edit')) {
            $editing = Rekening::find($request->integer('edit'));
        }

        $totalRekening = Rekening::count();
        $rekeningAktif = Rekening::where('status', 'Aktif')->count();
        $totalJenis = Rekening::distinct('jenis_pembayaran')->count('jenis_pembayaran');

        return view('rekening.index', compact(
            'rekenings',
            'editing',
            'search',
            'totalRekening',
            'rekeningAktif',
            'totalJenis'
        ));
    }

    public function store(Request $request)
    {
        Rekening::create($this->validatedData($request));

        return redirect()->route('rekening.index')
            ->with('success', 'Rekening berhasil ditambahkan.');
    }

    public function update(Request $request, Rekening $rekening)
    {
        $rekening->update($this->validatedData($request));

        return redirect()->route('rekening.index')
            ->with('success', 'Data rekening berhasil diperbarui.');
    }

    public function destroy(Rekening $rekening)
    {
        $rekening->delete();

        return redirect()->route('rekening.index')
            ->with('success', 'Rekening berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_bank' => ['required', 'string', 'max:60'],
            'jenis_pembayaran' => ['required', Rule::in(['Bank', 'E-Wallet'])],
            'nomor_rekening' => ['required', 'string', 'max:30'],
            'pemilik' => ['required', 'string', 'max:120'],
            'logo' => ['required', 'string', 'max:10'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'jenis_pembayaran.in' => 'Jenis pembayaran tidak valid.',
            'status.in' => 'Status rekening tidak valid.',
        ], [
            'nama_bank' => 'nama bank/e-wallet',
            'jenis_pembayaran' => 'jenis pembayaran',
            'nomor_rekening' => 'nomor rekening',
            'pemilik' => 'nama pemilik',
            'logo' => 'logo/inisial',
        ]);
    }
}
