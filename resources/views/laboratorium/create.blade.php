@extends('layouts.navbar')

@section('title', 'Tambah Laboratorium')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Tambah Laboratorium</h2>
        <p class="text-muted mb-0">Tambahkan data ruangan laboratorium baru.</p>
    </div>
    <a href="{{ route('laboratoriums.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('laboratoriums.store') }}" method="POST">
            @csrf

            @include('laboratorium.form')

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('laboratoriums.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection