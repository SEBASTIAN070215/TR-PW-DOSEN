@extends('layouts.navbar')

@section('title', 'Data Laboratorium')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Data Laboratorium</h2>
        <p class="text-muted mb-0">Kelola daftar ruangan, kapasitas, dan fasilitas laboratorium.</p>
    </div>
    <a href="{{ route('laboratoriums.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Laboratorium
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Daftar Laboratorium</strong>
        <span class="badge bg-secondary">{{ $laboratoriums->count() }} Lab</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Kode Lab</th>
                        <th>Nama Laboratorium</th>
                        <th>Kapasitas</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laboratoriums as $index => $lab)
                        <tr>
                            <td class="ps-3 text-nowrap">{{ $index + 1 }}</td>
                            <td class="text-nowrap"><span class="badge bg-dark">{{ $lab->kode_lab }}</span></td>
                            <td class="fw-semibold text-nowrap">{{ $lab->nama_lab }}</td>
                            <td class="text-nowrap">{{ $lab->kapasitas }} orang</td>
                            <td class="text-nowrap">{{ $lab->lokasi }}</td>
                            <td class="text-muted small text-truncate" style="max-width: 240px;" title="{{ $lab->keterangan }}">
                                {{ $lab->keterangan ?? '-' }}
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('laboratoriums.edit', $lab) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('laboratoriums.destroy', $lab) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laboratorium ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data laboratorium.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection