<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan metrik peminjaman laboratorium.
     */
    public function index(): View
    {
        $statusCounts = Peminjaman::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalPermohonan = (int) $statusCounts->sum();
        $menunggu = (int) ($statusCounts[Peminjaman::STATUS_MENUNGGU] ?? 0);
        $disetujui = (int) ($statusCounts[Peminjaman::STATUS_DISETUJUI] ?? 0);
        $ditolak = (int) ($statusCounts[Peminjaman::STATUS_DITOLAK] ?? 0);
        $sudahDiproses = $disetujui + $ditolak;

        $metrics = [
            'total_permohonan' => $totalPermohonan,
            'menunggu' => $menunggu,
            'disetujui' => $disetujui,
            'ditolak' => $ditolak,
            'total_laboratorium' => Laboratorium::count(),
            'peminjaman_hari_ini' => Peminjaman::status(Peminjaman::STATUS_DISETUJUI)
                ->whereDate('tanggal', today())
                ->count(),
            'tingkat_persetujuan' => $sudahDiproses > 0 ? round($disetujui / $sudahDiproses * 100, 1) : 0,
        ];

        $laboratoriumTerpopuler = Laboratorium::withCount([
            'peminjamans' => fn ($query) => $query->status(Peminjaman::STATUS_DISETUJUI),
        ])
            ->orderByDesc('peminjamans_count')
            ->orderBy('nama_lab')
            ->take(5)
            ->get();

        $permohonanMenunggu = Peminjaman::with('laboratorium')
            ->status(Peminjaman::STATUS_MENUNGGU)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->take(5)
            ->get();

        $jadwalHariIni = Peminjaman::with('laboratorium')
            ->status(Peminjaman::STATUS_DISETUJUI)
            ->whereDate('tanggal', today())
            ->orderBy('jam_mulai')
            ->get();

        $data = compact('metrics', 'laboratoriumTerpopuler', 'permohonanMenunggu', 'jadwalHariIni');

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if ($user?->isAdmin()) {
            return view('dashboard.admin', $data);
        }

        // Ambil daftar pengajuan milik dosen yang sedang login
            $pengajuanSaya = Peminjaman::with('laboratorium')
                ->when(
                    \Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'user_id'),
                    fn ($q) => $q->where(function ($sub) use ($user) {
                        $sub->where('user_id', $user?->id)
                            ->orWhere('nama_peminjam', $user?->name);
                    }),
                    fn ($q) => $q->where('nama_peminjam', 'like', '%' . $user?->name . '%')
                )
                ->orderByDesc('tanggal')
                ->orderByDesc('jam_mulai')
                ->get();

        return view('dashboard.dosen', array_merge($data, compact('pengajuanSaya')));
    }
}
