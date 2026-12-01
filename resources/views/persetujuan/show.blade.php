@extends('layouts.navbar')

@section('title', 'Detail Permohonan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Detail Permohonan</h2>
    <a href="{{ route('persetujuan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width: 180px">Status</th>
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
                        <th>Tanggal</th>
                        <td>{{ $peminjaman->tanggal->translatedFormat('l, d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jam</th>
                        <td>{{ substr($peminjaman->jam_mulai, 0, 5) }} - {{ substr($peminjaman->jam_selesai, 0, 5) }}</td>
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
                        <td>{{ $peminjaman->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Proses Permohonan</strong></div>
            <div class="card-body">
                @if($hasConflict && $peminjaman->status !== \App\Models\Peminjaman::STATUS_DITOLAK)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Jadwal ini bentrok dengan peminjaman lain yang sudah disetujui.
                    </div>
                @endif

                <form action="{{ route('persetujuan.proses', $peminjaman) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        @foreach(\App\Models\Peminjaman::STATUSES as $value => $label)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_{{ $value }}"
                                       value="{{ $value }}" @checked(old('status', $peminjaman->status) === $value)>
                                <label class="form-check-label" for="status_{{ $value }}">{{ $label }}</label>
                            </div>
                        @endforeach
                        @error('status')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Admin <small class="text-muted">(wajib jika ditolak)</small></label>
                        <textarea name="catatan_admin" rows="3"
                                  class="form-control @error('catatan_admin') is-invalid @enderror">{{ old('catatan_admin', $peminjaman->catatan_admin) }}</textarea>
                        @error('catatan_admin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Simpan Keputusan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
