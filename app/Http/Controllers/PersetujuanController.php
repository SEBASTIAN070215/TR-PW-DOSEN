<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    /**
     * Menampilkan daftar permohonan peminjaman untuk diproses admin.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));
        $laboratoriumId = $request->query('laboratorium_id');

        $peminjamans = Peminjaman::with('laboratorium')
            ->when(array_key_exists((string) $status, Peminjaman::STATUSES), fn ($query) => $query->status($status))
            ->when($laboratoriumId, fn ($query) => $query->where('laboratorium_id', $laboratoriumId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_peminjam', 'like', "%{$search}%")
                        ->orWhere('tujuan', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        $statusCounts = Peminjaman::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $laboratoriums = Laboratorium::orderBy('nama_lab')->get(['id', 'nama_lab']);

        return view('persetujuan.index', compact('peminjamans', 'statusCounts', 'laboratoriums', 'status', 'search', 'laboratoriumId'));
    }

    /**
     * Menampilkan detail permohonan beserta form proses.
     */
    public function show(Peminjaman $peminjaman): View
    {
        $peminjaman->load('laboratorium');

        $hasConflict = $peminjaman->status !== Peminjaman::STATUS_DISETUJUI
            && $peminjaman->hasApprovedConflict();

        return view('persetujuan.show', compact('peminjaman', 'hasConflict'));
    }

    /**
     * Memproses permohonan: menyetujui, menolak, atau mengembalikan ke status menunggu.
     */
    public function proses(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', [
                Peminjaman::STATUS_MENUNGGU,
                Peminjaman::STATUS_DISETUJUI,
                Peminjaman::STATUS_DITOLAK,
            ])],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $peminjaman->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['status'] === Peminjaman::STATUS_DITOLAK? ($validated['catatan_admin'] ?? null): null,
        ]);

        $peminjaman->status = $validated['status'];

        if ($validated['status'] === Peminjaman::STATUS_DISETUJUI && $peminjaman->hasApprovedConflict()) {
            return back()->with('error', 'Permohonan tidak dapat disetujui karena bentrok dengan peminjaman lain yang sudah disetujui pada laboratorium dan jam yang sama.');
        }

        $peminjaman->catatan_admin = $validated['catatan_admin'] ?? null;
        $peminjaman->save();

        $pesan = match ($validated['status']) {
            Peminjaman::STATUS_DISETUJUI => 'Permohonan berhasil disetujui.',
            Peminjaman::STATUS_DITOLAK => 'Permohonan berhasil ditolak.',
            default => 'Permohonan dikembalikan ke status menunggu.',
        };

        $filterStatus = $request->input('filter_status');

        return redirect()->route('persetujuan.index', array_key_exists((string) $filterStatus, Peminjaman::STATUSES) ? ['status' => $filterStatus] : [])
            ->with('success', $pesan);
    }
}
