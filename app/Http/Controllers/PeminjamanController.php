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

    /**
     * Simpan permohonan baru (status awal: menunggu) setelah validasi dan cek bentrok.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateJadwal($request, true);

        $bentrok = $this->cariBentrok($data);

        if ($bentrok->contains('status', Peminjaman::STATUS_DISETUJUI)) {
            return back()->withInput()->with('bentrok', $bentrok);
        }

        Peminjaman::create($data + ['status' => Peminjaman::STATUS_MENUNGGU]);

        return redirect()->route('peminjaman.create')
            ->with('success', 'Permohonan berhasil diajukan dan menunggu persetujuan admin.')
            ->with('warning', $bentrok->isNotEmpty()
                ? 'Perhatian: ada permohonan lain yang masih menunggu pada jadwal yang sama. Persetujuan mengikuti keputusan admin.'
                : null);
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

    /**
     * Cari jadwal yang bentrok (menunggu/disetujui) pada lab, tanggal, dan jam yang sama.
     */
    private function cariBentrok(array $data)
    {
        return Peminjaman::query()
            ->bentrok($data['laboratorium_id'], $data['tanggal'], $data['jam_mulai'], $data['jam_selesai'])
            ->orderBy('jam_mulai')
            ->get();
    }
}
