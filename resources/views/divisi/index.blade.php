@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-diagram-3 me-1"></i> Data Divisi</h3>
    <a href="{{ route('divisi.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Divisi</a>
</div>

<div class="card"><div class="card-body">
    <table class="table table-hover mb-0">
        <thead><tr><th>ID</th><th>Nama Divisi</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($divisis as $divisi)
            <tr>
                <td>{{ $divisi->id_divisi }}</td>
                <td>{{ $divisi->nama_divisi }}</td>
                <td>
                    <a href="{{ route('divisi.edit', $divisi->id_divisi) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('divisi.destroy', $divisi->id_divisi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus divisi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center text-muted">Belum ada data divisi</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection