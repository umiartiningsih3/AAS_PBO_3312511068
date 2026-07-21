<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kehadiran;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function index()
    {
        $kehadirans = Kehadiran::with('karyawan')->orderByDesc('tanggal')->get();
        return view('kehadiran.index', compact('kehadirans'));
    }

    public function create()
    {
        $karyawans = Karyawan::all();
        return view('kehadiran.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin',
            'jam_masuk' => 'nullable',
        ]);

        $kehadiran = Kehadiran::create($request->only(['karyawan_id', 'tanggal', 'status']));

        if ($request->filled('jam_masuk')) {
            $kehadiran->simpanCheckIn($request->jam_masuk);
        }

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil disimpan');
    }

    public function edit(Kehadiran $kehadiran)
    {
        $karyawans = Karyawan::all();
        return view('kehadiran.edit', compact('kehadiran', 'karyawans'));
    }

    public function update(Request $request, Kehadiran $kehadiran)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin',
        ]);

        $kehadiran->update($request->only(['karyawan_id', 'tanggal', 'status']));

        if ($request->filled('jam_masuk')) {
            $kehadiran->jam_masuk = $request->jam_masuk;
        }
        if ($request->filled('jam_keluar')) {
            $kehadiran->jam_keluar = $request->jam_keluar;
        }
        $kehadiran->save();

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil diupdate');
    }

    public function destroy(Kehadiran $kehadiran)
    {
        $kehadiran->delete();

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil dihapus');
    }

    // Aksi tambahan sesuai method OOP asli: checkOut
    public function checkOut(Request $request, Kehadiran $kehadiran)
    {
        $request->validate(['jam_keluar' => 'required']);
        $kehadiran->simpanCheckOut($request->jam_keluar);

        return redirect()->route('kehadiran.index')->with('success', 'Check-out berhasil disimpan');
    }
}
