@extends('layouts.app')

@section('content')
<h3>Generate Rekap Kehadiran</h3>
<p class="text-muted">Total hadir/sakit/izin akan dihitung otomatis dari data Kehadiran yang sudah tersimpan.</p>

<form action="{{ route('rekap.store') }}" method="POST" class="bg-white p-4 rounded">
    @csrf
    <div class="mb-3">
        <label class="form-label">Periode (Bulan-Tahun)</label>
        <input type="month" name="periode" class="form-control" value="{{ old('periode') }}" required>
        @error('periode') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Rekap berdasarkan</label>
        <select name="scope" id="scope" class="form-select" required onchange="toggleScope()">
            <option value="karyawan">Per Karyawan</option>
            <option value="divisi">Per Divisi</option>
        </select>
    </div>

    <div class="mb-3" id="karyawanField">
        <label class="form-label">Pilih Karyawan</label>
        <select name="karyawan_id" class="form-select">
            <option value="">-- Pilih Karyawan --</option>
            @foreach($karyawans as $karyawan)
                <option value="{{ $karyawan->id }}">{{ $karyawan->nama }} ({{ $karyawan->nip }})</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3 d-none" id="divisiField">
        <label class="form-label">Pilih Divisi</label>
        <select name="divisi_id" class="form-select">
            <option value="">-- Pilih Divisi --</option>
            @foreach($divisis as $divisi)
                <option value="{{ $divisi->id_divisi }}">{{ $divisi->nama_divisi }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Generate</button>
    <a href="{{ route('rekap.index') }}" class="btn btn-secondary">Batal</a>
</form>

<script>
function toggleScope() {
    const scope = document.getElementById('scope').value;
    document.getElementById('karyawanField').classList.toggle('d-none', scope !== 'karyawan');
    document.getElementById('divisiField').classList.toggle('d-none', scope !== 'divisi');
}
</script>
@endsection
