@extends('layouts.navbar')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Halo, {{ auth()->user()->name }}</h2>
        <p class="text-muted mb-0">Informasi jadwal dan ketersediaan laboratorium per {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Jadwal hari ini --}}
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <strong>Jadwal Penggunaan Laboratorium Hari Ini</strong>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($jadwalHariIni as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <strong>{{ $item->laboratorium->nama_lab ?? '-' }}</strong><br>
                            <small class="text-muted">Peminjam: {{ $item->nama_peminjam }}</small>
                        </span>
                        <span class="badge bg-info text-dark">
                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">Tidak ada jadwal peminjaman hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- Lab terpopuler --}}
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <strong>Laboratorium Paling Sering Dipinjam</strong>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($laboratoriumTerpopuler as $lab)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $lab->nama_lab }}
                        <span class="badge bg-primary rounded-pill">{{ $lab->peminjamans_count }}x</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">Belum ada data laboratorium.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Tabel Daftar Pengajuan Peminjaman ke Admin --}}
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Daftar Pengajuan Peminjaman Saya</strong>
        <span class="badge bg-secondary">{{ $pengajuanSaya->count() }} Pengajuan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Laboratorium</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanSaya as $index => $pengajuan)
                        <tr>
                            <td class="ps-3 text-nowrap">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-nowrap">{{ $pengajuan->laboratorium->nama_lab ?? '-' }}</td>
                            <td class="text-nowrap">
                                {{ \Carbon\Carbon::parse($pengajuan->tanggal)->locale('id')->translatedFormat('d F Y') }}
                            </td>
                            <td class="text-nowrap">
                                {{ substr($pengajuan->jam_mulai, 0, 5) }} - {{ substr($pengajuan->jam_selesai, 0, 5) }}
                            </td>
                            <td class="text-muted small text-truncate" style="max-width: 240px;" title="{{ $pengajuan->tujuan }}">
                                {{ $pengajuan->tujuan ?? '-' }}
                            </td>
                            <td class="text-nowrap">
                                @php
                                    $status = strtolower($pengajuan->status ?? 'menunggu');
                                    $badgeClass = match($status) {
                                        'disetujui', 'approved' => 'bg-success',
                                        'ditolak', 'rejected'   => 'bg-danger',
                                        default                 => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan peminjaman yang dikirim ke admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection