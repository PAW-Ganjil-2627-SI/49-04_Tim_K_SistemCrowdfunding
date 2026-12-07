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

        $isAdmin = auth()->check() && auth()->user()->role === 'admin';
        $isDonatur = auth()->check() && auth()->user()->role === 'donatur';

        // Atur rekening yang boleh dilihat berdasarkan role.
        $visibleQuery = Rekening::query();

        if ($isAdmin) {
            // Admin dapat melihat semua rekening.
        } elseif ($isDonatur) {
            // Donatur melihat semua rekening aktif dan rekening nonaktif miliknya.
            $visibleQuery->where(function ($query) {
                $query->where('status', 'Aktif')
                    ->orWhere('user_id', auth()->id());
            });
        } else {
            // Pengunjung hanya melihat rekening aktif.
            $visibleQuery->where('status', 'Aktif');
        }

        // Ringkasan berdasarkan rekening yang boleh dilihat.
        $totalRekening = (clone $visibleQuery)->count();
        $rekeningAktif = (clone $visibleQuery)
            ->where('status', 'Aktif')
            ->count();
        $totalJenis = (clone $visibleQuery)
            ->distinct('jenis_pembayaran')
            ->count('jenis_pembayaran');

        // Pencarian rekening.
        $rekenings = (clone $visibleQuery)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_bank', 'like', "%{$search}%")
                        ->orWhere('nomor_rekening', 'like', "%{$search}%")
                        ->orWhere('pemilik', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        // Data rekening yang sedang diedit.
        $editing = null;

        if ($request->filled('edit')) {
            $editing = Rekening::findOrFail($request->integer('edit'));

            if (!$isAdmin && (!$isDonatur || $editing->user_id !== auth()->id())) {
                abort(403, 'Anda tidak memiliki izin untuk mengedit rekening ini.');
            }
        }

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
        $isAdmin = auth()->user()->role === 'admin';

        $data = $this->validatedData($request, $isAdmin);

        if ($isAdmin) {
            // Rekening yang dibuat Admin tidak memiliki pemilik Donatur.
            $data['user_id'] = null;
        } else {
            // Rekening Donatur otomatis terhubung dengan akun yang login.
            $data['user_id'] = auth()->id();

            // Donatur tidak dapat menentukan status sendiri.
            $data['status'] = 'Aktif';
        }

        Rekening::create($data);

        return redirect()->route('rekening.index')
            ->with('success', 'Rekening berhasil ditambahkan.');
    }

    public function update(Request $request, Rekening $rekening)
    {
        $isAdmin = auth()->user()->role === 'admin';

        // Donatur hanya boleh mengubah rekening miliknya sendiri.
        if (!$isAdmin && $rekening->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah rekening ini.');
        }

        $data = $this->validatedData($request, $isAdmin);

        if (!$isAdmin) {
            // Status dan pemilik tidak boleh diubah oleh Donatur.
            unset($data['status']);
        }

        $rekening->update($data);

        return redirect()->route('rekening.index')
            ->with('success', 'Data rekening berhasil diperbarui.');
    }

    public function destroy(Rekening $rekening)
    {
        $isAdmin = auth()->user()->role === 'admin';

        // Donatur hanya boleh menghapus rekening miliknya sendiri.
        if (!$isAdmin && $rekening->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus rekening ini.');
        }

        $rekening->delete();

        return redirect()->route('rekening.index')
            ->with('success', 'Rekening berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $isAdmin): array
    {
        $rules = [
            'nama_bank' => ['required', 'string', 'max:60'],
            'jenis_pembayaran' => ['required', Rule::in(['Bank', 'E-Wallet'])],
            'nomor_rekening' => ['required', 'string', 'max:30'],
            'pemilik' => ['required', 'string', 'max:120'],
            'logo' => ['required', 'string', 'max:10'],
        ];

        // Hanya Admin yang boleh menentukan status rekening.
        if ($isAdmin) {
            $rules['status'] = [
                'required',
                Rule::in(['Aktif', 'Nonaktif']),
            ];
        }

        return $request->validate($rules, [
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
            'status' => 'status rekening',
        ]);
    }
}