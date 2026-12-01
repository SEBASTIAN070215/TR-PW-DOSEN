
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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted">Masuk sebagai {{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
        </form>
    </div>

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
                        <th>Kode Lab</th>
                        <th>Nama Laboratorium</th>
                        <th>Kapasitas</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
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
