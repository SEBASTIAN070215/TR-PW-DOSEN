@extends('layouts.navbar')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-1">Dashboard Admin</h2>
<p class="text-muted mb-4">Ringkasan peminjaman laboratorium per {{ now()->translatedFormat('d F Y') }}</p>

{{-- Kartu metrik utama --}}
@php
    $cards = [
        ['label' => 'Total Permohonan', 'value' => $metrics['total_permohonan'], 'icon' => 'bi-inbox', 'color' => '#0d6efd'],
        ['label' => 'Menunggu Persetujuan', 'value' => $metrics['menunggu'], 'icon' => 'bi-hourglass-split', 'color' => '#ffc107', 'link' => route('persetujuan.index', ['status' => 'menunggu'])],
        ['label' => 'Disetujui', 'value' => $metrics['disetujui'], 'icon' => 'bi-check-circle', 'color' => '#198754', 'link' => route('persetujuan.index', ['status' => 'disetujui'])],
        ['label' => 'Ditolak', 'value' => $metrics['ditolak'], 'icon' => 'bi-x-circle', 'color' => '#dc3545', 'link' => route('persetujuan.index', ['status' => 'ditolak'])],
        ['label' => 'Peminjaman Hari Ini', 'value' => $metrics['peminjaman_hari_ini'], 'icon' => 'bi-calendar-event', 'color' => '#0dcaf0'],
        ['label' => 'Tingkat Persetujuan', 'value' => $metrics['tingkat_persetujuan'] . '%', 'icon' => 'bi-graph-up', 'color' => '#6f42c1'],
        ['label' => 'Jumlah Laboratorium', 'value' => $metrics['total_laboratorium'], 'icon' => 'bi-building', 'color' => '#6c757d', 'link' => route('laboratoriums.index')],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach($cards as $card)
        <div class="col-sm-6 col-lg-3">
            <div class="card metric-card shadow-sm h-100" style="--metric-color: {{ $card['color'] }}">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">{{ $card['label'] }}</div>
                        <div class="fs-2 fw-bold">{{ $card['value'] }}</div>
                        @isset($card['link'])
                            <a href="{{ $card['link'] }}" class="small stretched-link text-decoration-none">Lihat detail &rarr;</a>
                        @endisset
                    </div>
                    <i class="bi {{ $card['icon'] }} metric-icon" style="color: {{ $card['color'] }}"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Komposisi status --}}
@if($metrics['total_permohonan'] > 0)
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6 class="mb-3">Komposisi Status Permohonan</h6>
            <div class="progress" style="height: 24px">
                @foreach(['disetujui' => 'bg-success', 'menunggu' => 'bg-warning text-dark', 'ditolak' => 'bg-danger'] as $key => $class)
                    @php $persen = round($metrics[$key] / $metrics['total_permohonan'] * 100, 1); @endphp
                    @if($persen > 0)
                        <div class="progress-bar {{ $class }}" style="width: {{ $persen }}%" title="{{ ucfirst($key) }}: {{ $metrics[$key] }}">
                            {{ ucfirst($key) }} {{ $persen }}%
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    {{-- Permohonan menunggu --}}
    <div class="col-lg-7">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Permohonan Menunggu Persetujuan</strong>
            <a href="{{ route('persetujuan.index') }}" class="btn btn-sm btn-outline-primary">
                Proses Semua
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="{{ $permohonanMenunggu->count() > 5 ? 'max-height: 365px; overflow-y: auto;' : '' }}">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-nowrap sticky-top" style="z-index: 1;">
                        <tr>
                            <th>Peminjam</th>
                            <th>Laboratorium</th>
                            <th>Jadwal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permohonanMenunggu as $item)
                            <tr>
                                <td>{{ $item->nama_peminjam }}</td>
                                <td>{{ $item->laboratorium->nama_lab ?? '-' }}</td>
                                <td class="text-nowrap">
                                    <div>{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d M Y') }}</div>
                                    <small class="text-muted">{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</small>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('persetujuan.show', $item) }}" class="btn btn-sm btn-primary">
                                        Proses
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Tidak ada permohonan yang menunggu persetujuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
        {{-- Jadwal hari ini --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Jadwal Peminjaman Hari Ini</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($jadwalHariIni as $item)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>
                            <strong>{{ $item->laboratorium->nama_lab ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $item->nama_peminjam }}</small>
                        </span>
                        <span class="badge bg-info text-dark align-self-center">
                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Tidak ada jadwal hari ini.</li>
                @endforelse
            </ul>
        </div>

        {{-- Lab terpopuler --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Laboratorium Paling Sering Dipinjam</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($laboratoriumTerpopuler as $lab)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $lab->nama_lab }}
                        <span class="badge bg-primary rounded-pill">{{ $lab->peminjamans_count }}x</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada data laboratorium.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
