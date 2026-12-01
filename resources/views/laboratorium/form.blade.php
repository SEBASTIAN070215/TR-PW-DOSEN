<div class="mb-3">
    <label for="kode_lab" class="form-label">Kode Laboratorium <span class="text-danger">*</span></label>
    <input type="text" name="kode_lab" id="kode_lab"
           class="form-control @error('kode_lab') is-invalid @enderror"
           value="{{ old('kode_lab', $laboratorium->kode_lab ?? '') }}"
           placeholder="Contoh: LAB-RPL-01" required>
    @error('kode_lab')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama_lab" class="form-label">Nama Laboratorium <span class="text-danger">*</span></label>
    <input type="text" name="nama_lab" id="nama_lab"
           class="form-control @error('nama_lab') is-invalid @enderror"
           value="{{ old('nama_lab', $laboratorium->nama_lab ?? '') }}"
           placeholder="Contoh: Lab Rekayasa Perangkat Lunak 1" required>
    @error('nama_lab')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="kapasitas" class="form-label">Kapasitas (Orang) <span class="text-danger">*</span></label>
        <input type="number" name="kapasitas" id="kapasitas" min="1"
               class="form-control @error('kapasitas') is-invalid @enderror"
               value="{{ old('kapasitas', $laboratorium->kapasitas ?? '') }}"
               placeholder="Contoh: 40" required>
        @error('kapasitas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
        <input type="text" name="lokasi" id="lokasi"
               class="form-control @error('lokasi') is-invalid @enderror"
               value="{{ old('lokasi', $laboratorium->lokasi ?? '') }}"
               placeholder="Contoh: Gedung FTIK Lt. 2" required>
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <label for="keterangan" class="form-label">Keterangan / Fasilitas</label>
    <textarea name="keterangan" id="keterangan" rows="3"
              class="form-control @error('keterangan') is-invalid @enderror"
              placeholder="Deskripsi fasilitas laboratorium...">{{ old('keterangan', $laboratorium->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>