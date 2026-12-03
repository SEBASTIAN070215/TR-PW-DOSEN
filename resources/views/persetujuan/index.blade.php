@extends('layouts.navbar')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Persetujuan Peminjaman</h2>
</div>

{{-- Tab filter status --}}
@php
    $tabs = ['' => 'Semua'] + \App\Models\Peminjaman::STATUSES;
    $totalSemua = $statusCounts->sum();
@endphp
<ul class="nav nav-pills mb-3">
    @foreach($tabs as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ (string) $status === (string) $key ? 'active' : '' }}"
               href="{{ route('persetujuan.index', array_filter(['status' => $key, 'q' => $search, 'laboratorium_id' => $laboratoriumId])) }}">
                {{ $label }}
                <span class="badge {{ (string) $status === (string) $key ? 'bg-light text-dark' : 'bg-secondary' }}">
                    {{ $key === '' ? $totalSemua : ($statusCounts[$key] ?? 0) }}
                </span>
            </a>
        </li>
    @endforeach
</ul>

{{-- Pencarian --}}
<form method="GET" action="{{ route('persetujuan.index') }}" class="row g-2 mb-3">
    @if($status)
        <input type="hidden" name="status" value="{{ $status }}">
    @endif
    <div class="col-md-5">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama peminjam atau tujuan...">
    </div>
    <div class="col-md-4">
        <select name="laboratorium_id" class="form-select">
            <option value="">Semua Laboratorium</option>
            @foreach($laboratoriums as $lab)
                <option value="{{ $lab->id }}" @selected((string) $laboratoriumId === (string) $lab->id)>{{ $lab->nama_lab }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Filter</button>
        <a href="{{ route('persetujuan.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark text-nowrap">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Peminjam</th>
                        <th>Laboratorium</th>
                        <th>Jadwal</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $p)
                        <tr>
                            <td class="text-center text-muted">
                                {{ method_exists($peminjamans, 'firstItem') ? $peminjamans->firstItem() + $index : $index + 1 }}
                            </td>

                            <td class="fw-semibold text-nowrap">
                                {{ $p->nama_peminjam }}
                            </td>

                            <td>
                                <div class="fw-medium">{{ $p->laboratorium->nama_lab ?? '-' }}</div>
                                @if(!empty($p->laboratorium->kode_lab))
                                    <small class="text-muted">{{ $p->laboratorium->kode_lab }}</small>
                                @endif
                            </td>

                            <td class="text-nowrap">
                                <div class="fw-medium">
                                    {{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->translatedFormat('d F Y') }}
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}
                                </small>
                            </td>

                            <td class="text-center text-nowrap">
                                <span class="badge {{ $p->statusBadgeClass() }}">
                                    {{ $p->statusLabel() }}
                                </span>
                            </td>

                            <td class="text-center text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailPersetujuanModal-{{ $p->id }}">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data permohonan peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Detail Permohonan --}}
@foreach($peminjamans as $p)
    <div class="modal fade" id="detailPersetujuanModal-{{ $p->id }}" tabindex="-1" aria-labelledby="detailPersetujuanLabel-{{ $p->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="detailPersetujuanLabel-{{ $p->id }}">Detail Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body text-start">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 180px">Status</th>
                            <td>
                                <span class="badge {{ $p->statusBadgeClass() }} fs-6">
                                    {{ $p->statusLabel() }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Nama Peminjam</th>
                            <td>{{ $p->nama_peminjam }}</td>
                        </tr>
                        <tr>
                            <th>Laboratorium</th>
                            <td>
                                {{ $p->laboratorium->nama_lab ?? '-' }}
                                <small class="text-muted">
                                    ({{ $p->laboratorium->kode_lab ?? '-' }} &middot; {{ $p->laboratorium->lokasi ?? '-' }})
                                </small>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Jam</th>
                            <td>{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</td>
                        </tr>
                        <tr>
                            <th>Tujuan</th>
                            <td>{{ $p->tujuan }}</td>
                        </tr>
                        <tr>
                            <th>Diajukan</th>
                            <td>{{ $p->created_at?->locale('id')->translatedFormat('l, d F Y (H:i)') ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

                <div class="modal-footer justify-content-end">
                    <div class="d-flex gap-2">
                        @if($p->status === \App\Models\Peminjaman::STATUS_MENUNGGU)
                            <button type="button"
                                    class="btn btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#tolakModal-{{ $p->id }}">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>

                            <form action="{{ route('persetujuan.proses', $p) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ \App\Models\Peminjaman::STATUS_DISETUJUI }}">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg"></i> Setujui
                                </button>
                            </form>
                        @else
                            <form action="{{ route('persetujuan.proses', $p) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ \App\Models\Peminjaman::STATUS_MENUNGGU }}">
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-counterclockwise"></i> Batalkan Status
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

{{-- Modal Konfirmasi Penolakan --}}
@foreach($peminjamans as $p)
    @if($p->status === \App\Models\Peminjaman::STATUS_MENUNGGU)
        <div class="modal fade" id="tolakModal-{{ $p->id }}" tabindex="-1" aria-labelledby="tolakModalLabel-{{ $p->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('persetujuan.proses', $p) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ \App\Models\Peminjaman::STATUS_DITOLAK }}">

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="tolakModalLabel-{{ $p->id }}">Konfirmasi Penolakan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body text-start">
                            <p class="mb-3">
                                Apakah anda yakin ingin membatalkan permohonan dari <strong>{{ $p->nama_peminjam }}</strong>?
                            </p>

                            <div class="mb-2">
                                <label for="catatan_admin_{{ $p->id }}" class="form-label fw-semibold">
                                    Alasan Penolakan
                                </label>
                                <textarea name="catatan_admin"
                                        id="catatan_admin_{{ $p->id }}"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Masukkan alasan penolakan..."
                                        required></textarea>
                            </div>
                        </div>

                        <div class="modal-footer justify-content-end">
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailPersetujuanModal-{{ $p->id }}">
                                Kembali
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-lg"></i> Tolak Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection