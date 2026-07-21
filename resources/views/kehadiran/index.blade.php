@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-calendar-check me-1"></i> Data Kehadiran</h3>
    <a href="{{ route('kehadiran.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kehadiran</a>
</div>

<div class="card"><div class="card-body">
    <table class="table table-hover mb-0">
        <thead><tr><th>Tanggal</th><th>Karyawan</th><th>Status</th><th>Masuk</th><th>Keluar</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($kehadirans as $kehadiran)
            <tr>
                <td>{{ $kehadiran->tanggal }}</td>
                <td>{{ $kehadiran->karyawan->nama ?? '-' }}</td>
                <td><span class="badge bg-info">{{ $kehadiran->status }}</span></td>
                <td>{{ $kehadiran->jam_masuk ?? '-' }}</td>
                <td>{{ $kehadiran->jam_keluar ?? '-' }}</td>
                <td>
                    <a href="{{ route('kehadiran.edit', $kehadiran->id_kehadiran) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('kehadiran.destroy', $kehadiran->id_kehadiran) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data kehadiran</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection