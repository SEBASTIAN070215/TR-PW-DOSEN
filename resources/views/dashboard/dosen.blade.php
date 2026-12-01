@extends('layouts.admin')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Dashboard Dosen</h2>
        <p class="text-muted mb-0">Informasi jadwal dan ketersediaan laboratorium per {{ now()->translatedFormat('d F Y') }}</p>
    </div>
    @if(Route::has('peminjamans.create'))
        <a href="{{ route('peminjamans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Ajukan Peminjaman
        </a>
    @endif
</div>

{{-- Kartu metrik ringkas untuk Dosen --}}
@php
    $cards = [
        ['label' => 'Peminjaman Hari Ini', 'value' => $metrics['peminjaman_hari_ini'], 'icon' => 'bi-calendar-event', 'color' => '#0dcaf0'],
        ['label' => 'Jumlah Laboratorium', 'value' => $metrics['total_laboratorium'], 'icon' => 'bi-building', 'color' => '#0d6efd'],
        ['label' => 'Permohonan Menunggu', 'value' => $metrics['menunggu'], 'icon' => 'bi-hourglass-split', 'color' => '#ffc107'],
        ['label' => 'Permohonan Disetujui', 'value' => $metrics['disetujui'], 'icon' => 'bi-check-circle', 'color' => '#198754'],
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
                    </div>
                    <i class="bi {{ $card['icon'] }} metric-icon" style="color: {{ $card['color'] }}"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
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
@endsection