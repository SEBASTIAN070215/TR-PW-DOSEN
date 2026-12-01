@extends('layouts.navbar')

@section('title', 'Detail Permohonan')

@section('content')
@php
    $mulai = \Carbon\Carbon::parse($peminjaman->jam_mulai);
    $selesai = \Carbon\Carbon::parse($peminjaman->jam_selesai);
    $menit = $mulai->diffInMinutes($selesai);
    $jam = intdiv($menit, 60);
    $sisaMenit = $menit % 60;
    $durasi = trim(($jam > 0 ? $jam . ' jam ' : '') . ($sisaMenit > 0 ? $sisaMenit . ' menit' : ''));
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Detail Permohonan</h2>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th style="width: 210px">Status</th>
                <td><span class="badge {{ $peminjaman->statusBadgeClass() }} fs-6">{{ $peminjaman->statusLabel() }}</span></td>
            </tr>
            <tr>
                <th>Nama Peminjam</th>
                <td>{{ $peminjaman->nama_peminjam }}</td>
            </tr>
            <tr>
                <th>Laboratorium</th>
                <td>
                    {{ $peminjaman->laboratorium->nama_lab ?? '-' }}
                    <small class="text-muted">({{ $peminjaman->laboratorium->kode_lab ?? '-' }} &middot; {{ $peminjaman->laboratorium->lokasi ?? '-' }})</small>
                </td>
            </tr>
            <tr>
                <th>Kapasitas &amp; Fasilitas</th>
                <td>
                    {{ $peminjaman->laboratorium->kapasitas ?? '-' }} orang
                    @if(!empty($peminjaman->laboratorium->fasilitas))
                        <span class="text-muted">&middot; {{ $peminjaman->laboratorium->fasilitas }}</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $peminjaman->tanggal->locale('id')->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <th>Jam</th>
                <td>
                    {{ substr($peminjaman->jam_mulai, 0, 5) }} - {{ substr($peminjaman->jam_selesai, 0, 5) }}
                    <small class="text-muted">({{ $durasi ?: '-' }})</small>
                </td>
            </tr>
            <tr>
                <th>Tujuan</th>
                <td>{{ $peminjaman->tujuan }}</td>
            </tr>
            <tr>
                <th>Catatan Admin</th>
                <td>{{ $peminjaman->catatan_admin ?? '-' }}</td>
            </tr>
            <tr>
                <th>Diajukan</th>
                <td>{{ $peminjaman->created_at?->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</td>
            </tr>
            @if($peminjaman->updated_at && $peminjaman->updated_at->ne($peminjaman->created_at))
                <tr>
                    <th>Terakhir Diperbarui</th>
                    <td>{{ $peminjaman->updated_at->locale('id')->translatedFormat('d F Y H:i') }}</td>
                </tr>
            @endif
        </table>
    </div>
</div>
@endsection