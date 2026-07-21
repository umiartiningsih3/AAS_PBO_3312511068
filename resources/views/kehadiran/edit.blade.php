@extends('layouts.app')

@section('content')
<h3 class="page-title mb-3"><i class="bi bi-pencil-square me-1"></i> Edit Kehadiran</h3>

<div class="card"><div class="card-body p-4">
    <form action="{{ route('kehadiran.update', $kehadiran->id_kehadiran) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Karyawan</label>
            <select name="karyawan_id" class="form-select" required>
                @foreach($karyawans as $karyawan)
                    <option value="{{ $karyawan->id }}" {{ old('karyawan_id', $kehadiran->karyawan_id) == $karyawan->id ? 'selected' : '' }}>{{ $karyawan->nama }} ({{ $karyawan->nip }})</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $kehadiran->tanggal) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    @foreach(['Hadir', 'Sakit', 'Izin'] as $s)
                        <option value="{{ $s }}" {{ old('status', $kehadiran->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jam Masuk</label>
                <input type="time" name="jam_masuk" class="form-control" value="{{ old('jam_masuk', $kehadiran->jam_masuk) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jam Keluar</label>
                <input type="time" name="jam_keluar" class="form-control" value="{{ old('jam_keluar', $kehadiran->jam_keluar) }}">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kehadiran.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection