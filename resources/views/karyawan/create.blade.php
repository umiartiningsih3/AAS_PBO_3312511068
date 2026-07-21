@extends('layouts.app')

@section('content')
<h3 class="page-title mb-3"><i class="bi bi-person-plus me-1"></i> Tambah Karyawan</h3>

<div class="card"><div class="card-body p-4">
    <form action="{{ route('karyawan.store') }}" method="POST">
        @csrf
        <div class="row">
            @foreach(['username'=>'text','nip'=>'text','nama'=>'text','jabatan'=>'text'] as $field => $type)
            <div class="col-md-6 mb-3">
                <label class="form-label">{{ ucfirst($field) }}</label>
                <input type="{{ $type }}" name="{{ $field }}" class="form-control" value="{{ old($field) }}" required>
                @error($field) <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            @endforeach
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Divisi</label>
                <select name="divisi_id" class="form-select" required>
                    <option value="">-- Pilih Divisi --</option>
                    @foreach($divisis as $divisi)
                        <option value="{{ $divisi->id_divisi }}" {{ old('divisi_id') == $divisi->id_divisi ? 'selected' : '' }}>{{ $divisi->nama_divisi }}</option>
                    @endforeach
                </select>
                @error('divisi_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('karyawan.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection