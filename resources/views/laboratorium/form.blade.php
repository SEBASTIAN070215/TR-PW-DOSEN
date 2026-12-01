
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($laboratorium) ? 'Edit' : 'Tambah' }} Laboratorium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-4">
                {{ isset($laboratorium) ? 'Edit' : 'Tambah' }} Laboratorium
            </h3>

            <form action="{{ isset($laboratorium) ? route('laboratoriums.update', $laboratorium->id) : route('laboratoriums.store') }}"
                  method="POST">
                @csrf

                @if(isset($laboratorium))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Kode Laboratorium</label>
                    <input type="text" name="kode_lab"
                           class="form-control @error('kode_lab') is-invalid @enderror"
                           value="{{ old('kode_lab', $laboratorium->kode_lab ?? '') }}"
                           required>
                    @error('kode_lab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Laboratorium</label>
                    <input type="text" name="nama_lab"
                           class="form-control @error('nama_lab') is-invalid @enderror"
                           value="{{ old('nama_lab', $laboratorium->nama_lab ?? '') }}"
                           required>
                    @error('nama_lab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas"
                           class="form-control @error('kapasitas') is-invalid @enderror"
                           value="{{ old('kapasitas', $laboratorium->kapasitas ?? '') }}"
                           min="1" required>
                    @error('kapasitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi"
                           class="form-control @error('lokasi') is-invalid @enderror"
                           value="{{ old('lokasi', $laboratorium->lokasi ?? '') }}"
                           required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $laboratorium->keterangan ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('laboratoriums.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
