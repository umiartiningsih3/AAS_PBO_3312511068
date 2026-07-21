@extends('layouts.app')

@section('content')
<h3 class="page-title mb-3"><i class="bi bi-pencil-square me-1"></i> Edit Karyawan</h3>

<div class="card"><div class="card-body p-4">
    <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            @foreach(['username'=>'text','nip'=>'text','nama'=>'text','jabatan'=>'text'] as $field => $type)
            <div class="col-md-6 mb-3">
                <label class="form-label">{{ ucfirst($field) }}</label>
                <input type="{{ $type }}" name="{{ $field }}" class="form-control" value="{{ old($field, $karyawan->$field) }}" required>
                @error($field) <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            @endforeach
            <div class="col-md-6 mb-3">
                <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Divisi</label>
                <select name="divisi_id" class="form-select" required>
                    @foreach($divisis as $divisi)
                        <option value="{{ $divisi->id_divisi }}" {{ old('divisi_id', $karyawan->divisi_id) == $divisi->id_divisi ? 'selected' : '' }}>{{ $divisi->nama_divisi }}</option>
                    @endforeach
                </select>
                @error('divisi_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('karyawan.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection