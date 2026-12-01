<<<<<<< HEAD
@include('laboratorium.form')
=======
@extends('layouts.admin')

@section('title', 'Edit Laboratorium')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Edit Laboratorium</h2>
        <p class="text-muted mb-0">Perbarui informasi untuk <strong>{{ $laboratorium->nama_lab }}</strong>.</p>
    </div>
    <a href="{{ route('laboratoriums.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('laboratoriums.update', $laboratorium) }}" method="POST">
            @csrf
            @method('PUT')

            @include('laboratorium.form')

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('laboratoriums.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
>>>>>>> c49f24d (tambah fitur edit yang panji lupa buat)
