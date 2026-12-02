@extends('layouts.navbar')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Dashboard Dosen</h2>
        <p class="text-muted mb-0">Halo, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Jadwal hari ini --}}
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <strong>Jadwal Penggunaan Laboratorium ({{ now()->locale('id')->translatedFormat('d F Y') }})</strong>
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
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th>Nomor</th>
                        <th>Laboratorium</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanSaya as $index => $pengajuan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $pengajuan->laboratorium->nama_lab ?? '-' }}</td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($pengajuan->tanggal)->locale('id')->translatedFormat('d F Y') }}</td>
                            <td class="text-nowrap">{{ substr($pengajuan->jam_mulai, 0, 5) }} - {{ substr($pengajuan->jam_selesai, 0, 5) }}</td>
                            <td>
                                <span class="badge {{ $pengajuan->statusBadgeClass() }}">
                                    {{ $pengajuan->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal-{{ $pengajuan->id }}">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted py-4">Belum ada pengajuan peminjaman yang dikirim ke admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Popup Detail Pengajuan --}}
@foreach($pengajuanSaya as $pengajuan)
    @php
        $mulai = \Carbon\Carbon::parse($pengajuan->jam_mulai);
        $selesai = \Carbon\Carbon::parse($pengajuan->jam_selesai);
        $menit = $mulai->diffInMinutes($selesai);
        $jam = intdiv($menit, 60);
        $sisaMenit = $menit % 60;
        $durasi = trim(($jam > 0 ? $jam . ' jam ' : '') . ($sisaMenit > 0 ? $sisaMenit . ' menit' : ''));
    @endphp

    <div class="modal fade" id="detailModal-{{ $pengajuan->id }}" tabindex="-1" aria-labelledby="detailModalLabel-{{ $pengajuan->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="detailModalLabel-{{ $pengajuan->id }}">Detail Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 210px">Status</th>
                            <td>
                                <span class="badge {{ $pengajuan->statusBadgeClass() }} fs-6">
                                    {{ $pengajuan->statusLabel() }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Nama Peminjam</th>
                            <td>{{ $pengajuan->nama_peminjam }}</td>
                        </tr>
                        <tr>
                            <th>Laboratorium</th>
                            <td>
                                {{ $pengajuan->laboratorium->nama_lab ?? '-' }}
                                <small class="text-muted">({{ $pengajuan->laboratorium->kode_lab ?? '-' }} &middot; {{ $pengajuan->laboratorium->lokasi ?? '-' }})</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Kapasitas &amp; Fasilitas</th>
                            <td>
                                {{ $pengajuan->laboratorium->kapasitas ?? '-' }} orang
                                @if(!empty($pengajuan->laboratorium->fasilitas))
                                    <span class="text-muted">&middot; {{ $pengajuan->laboratorium->fasilitas }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Jam</th>
                            <td>
                                {{ substr($pengajuan->jam_mulai, 0, 5) }} - {{ substr($pengajuan->jam_selesai, 0, 5) }}
                                <small class="text-muted">({{ $durasi ?: '-' }})</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Tujuan</th>
                            <td>{{ $pengajuan->tujuan }}</td>
                        </tr>
                        <tr>
                            <th>Diajukan</th>
                            <td>{{ $pengajuan->created_at?->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</td>
                        </tr>
                        @if($pengajuan->updated_at && $pengajuan->updated_at->ne($pengajuan->created_at))
                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td>{{ $pengajuan->updated_at->locale('id')->translatedFormat('d F Y H:i') }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Catatan Admin</th>
                            <td>{{ $pengajuan->catatan_admin ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection