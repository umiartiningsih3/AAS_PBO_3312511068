@extends('layouts.app')

@section('content')
<h3 class="page-title mb-3"><i class="bi bi-calendar-plus me-1"></i> Tambah Kehadiran</h3>

<div class="card"><div class="card-body p-4">
    <form action="{{ route('kehadiran.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Karyawan</label>
            <select name="karyawan_id" class="form-select" required>
                <option value="">-- Pilih Karyawan --</option>
                @foreach($karyawans as $karyawan)
                    <option value="{{ $karyawan->id }}" {{ old('karyawan_id') == $karyawan->id ? 'selected' : '' }}>{{ $karyawan->nama }} ({{ $karyawan->nip }})</option>
                @endforeach
            </select>
            @error('karyawan_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
                @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Hadir">Hadir</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Izin">Izin</option>
                </select>
                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jam Masuk</label>
                <input type="time" name="jam_masuk" class="form-control">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('kehadiran.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection