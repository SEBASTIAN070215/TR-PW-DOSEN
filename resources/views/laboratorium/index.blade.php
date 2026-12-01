<<<<<<< HEAD

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Laboratorium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Data Laboratorium</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('laboratoriums.create') }}" class="btn btn-primary mb-3">
        + Tambah Laboratorium
    </a>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
=======
@extends('layouts.admin')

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
            <table class="table table-hover align-middle text-nowrap mb-0">
                <thead class="table-light">
                    <tr>
<<<<<<< HEAD
                        <th class="ps-3" style="width: 60px;">No</th>
>>>>>>> afc69101f2a3b7f25289b54bcd45904f7ac635a8
=======
                        <th class="ps-3">No</th>
>>>>>>> c49f24d (tambah fitur edit yang panji lupa buat)
                        <th>Kode Lab</th>
                        <th>Nama Laboratorium</th>
                        <th>Kapasitas</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
<<<<<<< HEAD
<<<<<<< HEAD
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laboratoriums as $lab)
                    <tr>
                        <td>{{ $loop->iteration + ($laboratoriums->currentPage() - 1) * $laboratoriums->perPage() }}</td>
                        <td>{{ $lab->kode_lab }}</td>
                        <td>{{ $lab->nama_lab }}</td>
                        <td>{{ $lab->kapasitas }} orang</td>
                        <td>{{ $lab->lokasi }}</td>
                        <td>{{ $lab->keterangan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('laboratoriums.edit', $lab->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('laboratoriums.destroy', $lab->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data laboratorium.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $laboratoriums->links() }}
        </div>
    </div>
</div>

</body>
</html>
=======
                        <th class="text-end pe-3" style="width: 150px;">Aksi</th>
=======
                        <th class="text-end pe-3">Aksi</th>
>>>>>>> c49f24d (tambah fitur edit yang panji lupa buat)
                    </tr>
                </thead>
                <tbody>
                    @forelse($laboratoriums as $index => $lab)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td><span class="badge bg-dark">{{ $lab->kode_lab }}</span></td>
                            <td class="fw-semibold">{{ $lab->nama_lab }}</td>
                            <td>{{ $lab->kapasitas }} orang</td>
                            <td>{{ $lab->lokasi }}</td>
                            <td class="text-muted small">{{ $lab->keterangan ?? '-' }}</td>
                            <td class="text-end pe-3">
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
>>>>>>> afc69101f2a3b7f25289b54bcd45904f7ac635a8
