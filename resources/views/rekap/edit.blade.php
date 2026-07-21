@extends('layouts.app')

@section('content')
<h3>Koreksi Rekap — {{ $rekap->periode }}</h3>

<form action="{{ route('rekap.update', $rekap->id) }}" method="POST" class="bg-white p-4 rounded">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Total Hadir</label>
        <input type="number" name="total_hadir" class="form-control" min="0" value="{{ old('total_hadir', $rekap->total_hadir) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Total Sakit</label>
        <input type="number" name="total_sakit" class="form-control" min="0" value="{{ old('total_sakit', $rekap->total_sakit) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Total Izin</label>
        <input type="number" name="total_izin" class="form-control" min="0" value="{{ old('total_izin', $rekap->total_izin) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('rekap.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
