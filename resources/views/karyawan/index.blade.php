@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-people me-1"></i> Data Karyawan</h3>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Karyawan</a>
</div>

<div class="card"><div class="card-body">
    <table class="table table-hover mb-0">
        <thead><tr><th>NIP</th><th>Nama</th><th>Username</th><th>Jabatan</th><th>Divisi</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($karyawans as $karyawan)
            <tr>
                <td>{{ $karyawan->nip }}</td>
                <td>{{ $karyawan->nama }}</td>
                <td>{{ $karyawan->username }}</td>
                <td>{{ $karyawan->jabatan }}</td>
                <td><span class="badge bg-light text-dark">{{ $karyawan->divisi->nama_divisi ?? '-' }}</span></td>
                <td>
                    <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus karyawan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data karyawan</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection