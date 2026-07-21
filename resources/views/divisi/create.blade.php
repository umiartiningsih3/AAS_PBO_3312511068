@extends('layouts.app')

@section('content')
<h3 class="page-title mb-3"><i class="bi bi-diagram-3 me-1"></i> Tambah Divisi</h3>

<div class="card"><div class="card-body p-4">
    <form action="{{ route('divisi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Divisi</label>
            <input type="text" name="nama_divisi" class="form-control" value="{{ old('nama_divisi') }}" required>
            @error('nama_divisi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('divisi.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection