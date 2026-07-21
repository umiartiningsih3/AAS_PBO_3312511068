@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Rekap Kehadiran</h3>
    <a href="{{ route('rekap.create') }}" class="btn btn-primary">Generate Rekap</a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Periode</th>
            <th>Cakupan</th>
            <th>Total Hadir</th>
            <th>Total Sakit</th>
            <th>Total Izin</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rekaps as $rekap)
        <tr>
            <td>{{ $rekap->periode }}</td>
            <td>
                @if($rekap->karyawan)
                    Karyawan: {{ $rekap->karyawan->nama }}
                @elseif($rekap->divisi)
                    Divisi: {{ $rekap->divisi->nama_divisi }}
                @else
                    -
                @endif
            </td>
            <td>{{ $rekap->hitungTotalHadir() }}</td>
            <td>{{ $rekap->hitungTotalSakit() }}</td>
            <td>{{ $rekap->hitungTotalIzin() }}</td>
            <td>
                <a href="{{ route('rekap.edit', $rekap->id) }}" class="btn btn-sm btn-warning">Koreksi</a>
                <form action="{{ route('rekap.destroy', $rekap->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus rekap ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada data rekap</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
