<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kehadiran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::with('divisi')->find(session('auth_id'));
        $today = now()->toDateString();

        $kehadiranHariIni = Kehadiran::where('karyawan_id', $karyawan->id)
            ->where('tanggal', $today)
            ->first();

        $riwayat = Kehadiran::where('karyawan_id', $karyawan->id)
            ->orderByDesc('tanggal')
            ->take(10)
            ->get();

        return view('dashboard.index', compact('karyawan', 'kehadiranHariIni', 'riwayat'));
    }

    public function checkIn(Request $request)
    {
        $request->validate(['status' => 'required|in:Hadir,Sakit,Izin']);

        $karyawan = Karyawan::find(session('auth_id'));
        $today = now()->toDateString();

        $sudahCheckIn = Kehadiran::where('karyawan_id', $karyawan->id)->where('tanggal', $today)->exists();
        if ($sudahCheckIn) {
            return back()->with('error', 'Anda sudah melakukan check-in hari ini');
        }

        $kehadiran = Kehadiran::create([
            'karyawan_id' => $karyawan->id,
            'tanggal' => $today,
            'status' => $request->status,
        ]);
        $kehadiran->simpanCheckIn(now()->format('H:i'));

        // Memanggil method checkIn() milik objek Karyawan (proses bisnis check-in)
        $pesan = $karyawan->checkIn($request->status);

        return back()->with('success', $pesan);
    }

    public function checkOut()
    {
        $karyawan = Karyawan::find(session('auth_id'));
        $today = now()->toDateString();

        $kehadiran = Kehadiran::where('karyawan_id', $karyawan->id)->where('tanggal', $today)->first();

        if (! $kehadiran) {
            return back()->with('error', 'Anda belum check-in hari ini, tidak bisa check-out');
        }
        if ($kehadiran->jam_keluar) {
            return back()->with('error', 'Anda sudah check-out hari ini');
        }

        $kehadiran->simpanCheckOut(now()->format('H:i'));

        // Memanggil method checkOut() milik objek Karyawan (proses bisnis check-out)
        $pesan = $karyawan->checkOut();

        return back()->with('success', $pesan);
    }
}
