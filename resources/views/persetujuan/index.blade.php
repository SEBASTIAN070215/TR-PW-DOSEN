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
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Laboratorium</th>
                    <th>Jadwal</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th style="width: 230px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $item)
                <tr>
                    <td>{{ $loop->iteration + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}</td>
                    <td>{{ $item->nama_peminjam }}</td>
                    <td>{{ $item->laboratorium->nama_lab ?? '-' }}</td>
                    <td>
                        {{ $item->tanggal->translatedFormat('d M Y') }}<br>
                        <small class="text-muted">{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</small>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($item->tujuan, 50) }}</td>
                    <td>
                        <span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
                        @if($item->catatan_admin)
                            <i class="bi bi-chat-left-text text-muted ms-1" title="{{ $item->catatan_admin }}"></i>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('persetujuan.show', $item) }}" class="btn btn-info btn-sm text-white" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        @if($item->status === \App\Models\Peminjaman::STATUS_MENUNGGU)
                            <form action="{{ route('persetujuan.proses', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Setujui permohonan dari ' + @js($item->nama_peminjam) + '?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="disetujui">
                                <input type="hidden" name="filter_status" value="{{ $status }}">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-check-lg"></i> Setujui
                                </button>
                            </form>

                            <button type="button" class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#modalTolak"
                                    data-action="{{ route('persetujuan.proses', $item) }}"
                                    data-nama="{{ $item->nama_peminjam }}">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>
                        @else
                            <form action="{{ route('persetujuan.proses', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Kembalikan permohonan ini ke status menunggu?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="menunggu">
                                <input type="hidden" name="filter_status" value="{{ $status }}">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-counterclockwise"></i> Batalkan
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada permohonan peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $peminjamans->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Modal tolak permohonan --}}
<div class="modal fade" id="modalTolak" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content" id="formTolak">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="ditolak">
            <input type="hidden" name="filter_status" value="{{ $status }}">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Permohonan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tolak permohonan dari <strong id="namaTolak"></strong>?</p>
                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                <textarea name="catatan_admin" class="form-control" rows="3" required
                          placeholder="Contoh: Bentrok dengan jadwal praktikum."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Permohonan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('modalTolak').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('formTolak').action = button.dataset.action;
        document.getElementById('namaTolak').textContent = button.dataset.nama;
    });
</script>
@endpush
