<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /**
     * Form permohonan peminjaman laboratorium.
     */
    public function create(): View
    {
        $laboratoriums = Laboratorium::orderBy('nama_lab')->get(['id', 'kode_lab', 'nama_lab', 'kapasitas']);

        return view('peminjaman.create', compact('laboratoriums'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'laboratorium_id' => 'required|exists:laboratoriums,id',
            'tanggal'         => 'required|date',
            'jam_mulai'       => 'required',
            'jam_selesai'     => 'required|after:jam_mulai',
            'tujuan'          => 'required|string',
        ]);

        // Paksa nama peminjam menggunakan nama akun yang sedang login
        $validated['nama_peminjam'] = auth()->user()->name;
        $validated['status'] = Peminjaman::STATUS_MENUNGGU;

        if (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'user_id')) {
            $validated['user_id'] = auth()->id();
        }

        Peminjaman::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Permohonan peminjaman berhasil diajukan.');
    }

    /**
     * Endpoint AJAX untuk cek ketersediaan jadwal secara langsung di form.
     */
    public function cekJadwal(Request $request): JsonResponse
    {
        $data = $this->validateJadwal($request, false);

        $bentrok = $this->cariBentrok($data);

        return response()->json([
            'tersedia' => $bentrok->where('status', Peminjaman::STATUS_DISETUJUI)->isEmpty(),
            'bentrok' => $bentrok->map(fn (Peminjaman $p) => [
                'peminjam' => $p->nama_peminjam,
                'jam' => substr($p->jam_mulai, 0, 5).' - '.substr($p->jam_selesai, 0, 5),
                'status' => $p->statusLabel(),
                'disetujui' => $p->status === Peminjaman::STATUS_DISETUJUI,
            ])->values(),
        ]);
    }

    /**
     * Validasi input. $lengkap = true untuk submit form (termasuk nama & tujuan).
     */
    private function validateJadwal(Request $request, bool $lengkap): array
    {
        $rules = [
            'laboratorium_id' => ['required', 'exists:laboratoriums,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];

        if ($lengkap) {
            $rules['nama_peminjam'] = ['required', 'string', 'min:3', 'max:255'];
            $rules['tujuan'] = ['required', 'string', 'min:10', 'max:1000'];
        }

        return $request->validate($rules, [
            'nama_peminjam.required' => 'Nama peminjam wajib diisi.',
            'nama_peminjam.min' => 'Nama peminjam minimal 3 karakter.',
            'laboratorium_id.required' => 'Silakan pilih laboratorium.',
            'laboratorium_id.exists' => 'Laboratorium yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal peminjaman wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal peminjaman tidak boleh di masa lalu.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus HH:MM.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai harus HH:MM.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
            'tujuan.required' => 'Tujuan peminjaman wajib diisi.',
            'tujuan.min' => 'Tujuan peminjaman minimal 10 karakter.',
        ]);
    }

    private function cariBentrok(array $data)
    {
        return Peminjaman::query()
            ->bentrok($data['laboratorium_id'], $data['tanggal'], $data['jam_mulai'], $data['jam_selesai'])
            ->orderBy('jam_mulai')
            ->get();
    }

    public function show(Peminjaman $peminjaman)
    {
        $user = auth()->user();

        // Cegah dosen melihat detail pengajuan milik orang lain
        if ($user->role === 'dosen' && $peminjaman->nama_peminjam !== $user->name) {
            abort(403, 'Anda tidak memiliki akses ke detail permohonan ini.');
        }

        $peminjaman->load('laboratorium');

        return view('peminjaman.show', compact('peminjaman'));
    }
}
