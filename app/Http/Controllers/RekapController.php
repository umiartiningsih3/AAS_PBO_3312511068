<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\Kehadiran;
use App\Models\Rekap;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index()
    {
        $rekaps = Rekap::with(['karyawan', 'divisi'])->latest()->get();
        return view('rekap.index', compact('rekaps'));
    }

    public function create()
    {
        $karyawans = Karyawan::all();
        $divisis = Divisi::all();
        return view('rekap.create', compact('karyawans', 'divisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'periode' => 'required|date_format:Y-m', // format: 2026-05
            'scope' => 'required|in:karyawan,divisi',
        ]);

        $tahun = substr($request->periode, 0, 4);
        $bulan = substr($request->periode, 5, 2);

        $query = Kehadiran::whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan);

        $karyawanId = null;
        $divisiId = null;

        if ($request->scope === 'karyawan') {
            $request->validate(['karyawan_id' => 'required|exists:karyawans,id']);
            $karyawanId = $request->karyawan_id;
            $query->where('karyawan_id', $karyawanId);
        } else {
            $request->validate(['divisi_id' => 'required|exists:divisis,id_divisi']);
            $divisiId = $request->divisi_id;
            $query->whereHas('karyawan', fn ($q) => $q->where('divisi_id', $divisiId));
        }

        // Menghitung otomatis dari data Kehadiran asli (bukan input manual)
        $totalHadir = (clone $query)->where('status', 'Hadir')->count();
        $totalSakit = (clone $query)->where('status', 'Sakit')->count();
        $totalIzin = (clone $query)->where('status', 'Izin')->count();

        Rekap::create([
            'periode' => $request->periode,
            'karyawan_id' => $karyawanId,
            'divisi_id' => $divisiId,
            'total_hadir' => $totalHadir,
            'total_sakit' => $totalSakit,
            'total_izin' => $totalIzin,
        ]);

        return redirect()->route('rekap.index')->with('success', 'Rekap berhasil digenerate otomatis dari data kehadiran');
    }

    public function edit(Rekap $rekap)
    {
        return view('rekap.edit', compact('rekap'));
    }

    public function update(Request $request, Rekap $rekap)
    {
        $request->validate([
            'total_hadir' => 'required|integer|min:0',
            'total_sakit' => 'required|integer|min:0',
            'total_izin' => 'required|integer|min:0',
        ]);

        // Admin tetap bisa koreksi manual jika diperlukan
        $rekap->update($request->only(['total_hadir', 'total_sakit', 'total_izin']));

        return redirect()->route('rekap.index')->with('success', 'Rekap berhasil diupdate');
    }

    public function destroy(Rekap $rekap)
    {
        $rekap->delete();

        return redirect()->route('rekap.index')->with('success', 'Rekap berhasil dihapus');
    }
}
