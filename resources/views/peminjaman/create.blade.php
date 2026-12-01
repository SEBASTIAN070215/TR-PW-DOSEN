@extends('layouts.navbar')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h3 class="mb-3"><i class="bi bi-calendar-plus"></i> Form Permohonan Peminjaman Laboratorium</h3>

        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @if(session('bentrok'))
            <div class="alert alert-danger">
                <strong>Jadwal bentrok!</strong> Laboratorium sudah dipesan pada waktu tersebut:
                <ul class="mb-0 mt-1">
                    @foreach(session('bentrok') as $b)
                        <li>{{ $b->nama_peminjam }}, {{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }} ({{ $b->statusLabel() }})</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
                        <input type="text" name="nama_peminjam" value="{{ auth()->user()->name }}"
                            class="form-control bg-light @error('nama_peminjam') is-invalid @enderror" readonly required>
                        @error('nama_peminjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Laboratorium <span class="text-danger">*</span></label>
                        <select name="laboratorium_id" class="form-select @error('laboratorium_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Laboratorium --</option>
                            @foreach($laboratoriums as $lab)
                                <option value="{{ $lab->id }}" @selected(old('laboratorium_id') == $lab->id)>
                                    {{ $lab->kode_lab }} - {{ $lab->nama_lab }} (kapasitas {{ $lab->kapasitas }})
                                </option>
                            @endforeach
                        </select>
                        @error('laboratorium_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" value="{{ old('tanggal') }}" min="{{ now()->toDateString() }}"
                                   class="form-control @error('tanggal') is-invalid @enderror" required>
                            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}"
                                   class="form-control @error('jam_mulai') is-invalid @enderror" required>
                            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}"
                                   class="form-control @error('jam_selesai') is-invalid @enderror" required>
                            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div id="infoJadwal" class="mb-3"></div>

                    <div class="mb-3">
                        <label class="form-label">Tujuan Peminjaman <span class="text-danger">*</span></label>
                        <textarea name="tujuan" rows="3" class="form-control @error('tujuan') is-invalid @enderror"
                                  required>{{ old('tujuan') }}</textarea>
                        @error('tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <i class="bi bi-send"></i> Ajukan Permohonan
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('formPeminjaman');
    const info = document.getElementById('infoJadwal');
    const btn = document.getElementById('btnSubmit');
    const f = n => form.elements[n];

    function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

    async function cekJadwal() {
        const lab = f('laboratorium_id').value, tgl = f('tanggal').value,
              mulai = f('jam_mulai').value, selesai = f('jam_selesai').value;

        btn.disabled = false;
        info.innerHTML = '';
        if (!lab || !tgl || !mulai || !selesai) return;
        if (selesai <= mulai) {
            info.innerHTML = '<div class="alert alert-warning mb-0">Jam selesai harus lebih besar dari jam mulai.</div>';
            return;
        }

        try {
            const res = await fetch(`{{ route('peminjaman.cek') }}?` + new URLSearchParams({
                laboratorium_id: lab, tanggal: tgl, jam_mulai: mulai, jam_selesai: selesai,
            }), { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            if (data.bentrok.length === 0) {
                info.innerHTML = '<div class="alert alert-success mb-0"><i class="bi bi-check-circle"></i> Jadwal tersedia.</div>';
                return;
            }
            const items = data.bentrok.map(b => `<li>${esc(b.peminjam)}, ${b.jam} (${esc(b.status)})</li>`).join('');
            if (data.tersedia) {
                info.innerHTML = `<div class="alert alert-warning mb-0">Ada permohonan lain yang menunggu pada jadwal ini:<ul class="mb-0">${items}</ul></div>`;
            } else {
                info.innerHTML = `<div class="alert alert-danger mb-0"><i class="bi bi-x-circle"></i> Jadwal bentrok dengan peminjaman yang sudah disetujui:<ul class="mb-0">${items}</ul></div>`;
                btn.disabled = true;
            }
        } catch (e) { /* abaikan; validasi server tetap berjalan saat submit */ }
    }

    ['laboratorium_id', 'tanggal', 'jam_mulai', 'jam_selesai'].forEach(n => f(n).addEventListener('change', cekJadwal));
    cekJadwal();
</script>
@endpush
