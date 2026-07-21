@extends('layouts.app')

@section('content')
<h3 class="page-title mb-1">Halo, {{ $karyawan->nama }} 👋</h3>
<p class="text-muted mb-4">{{ $karyawan->nip }} · {{ $karyawan->jabatan }} · {{ $karyawan->divisi->nama_divisi ?? '-' }}</p>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-check me-1"></i> Absensi Hari Ini <small class="text-muted">({{ now()->format('d-m-Y') }})</small></h5>

                @if($kehadiranHariIni)
                    <p class="mb-1">Status: <span class="badge bg-info">{{ $kehadiranHariIni->status }}</span></p>
                    <p class="mb-1 text-muted">Masuk: {{ $kehadiranHariIni->jam_masuk ?? '-' }} · Keluar: {{ $kehadiranHariIni->jam_keluar ?? '-' }}</p>

                    @if(!$kehadiranHariIni->jam_keluar)
                        <form action="{{ route('dashboard.checkout') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-warning"><i class="bi bi-box-arrow-right me-1"></i>Check-out</button>
                        </form>
                    @else
                        <span class="badge bg-success mt-2">Absensi hari ini sudah lengkap</span>
                    @endif
                @else
                    <p class="text-muted">Anda belum check-in hari ini.</p>
                    <form action="{{ route('dashboard.checkin') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Status Kehadiran</label>
                            <select name="status" class="form-select" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-1"></i>Check-in</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clock-history me-1"></i> Riwayat Terakhir</h5>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th>Status</th><th>Masuk</th><th>Keluar</th></tr></thead>
                    <tbody>
                        @forelse($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal }}</td>
                            <td><span class="badge bg-light text-dark">{{ $r->status }}</span></td>
                            <td>{{ $r->jam_masuk ?? '-' }}</td>
                            <td>{{ $r->jam_keluar ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada riwayat</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection