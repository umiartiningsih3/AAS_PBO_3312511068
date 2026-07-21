<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('divisi')->get();
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        $divisis = Divisi::all();
        return view('karyawan.create', compact('divisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:karyawans,username',
            'password' => 'required|string|min:4',
            'nip' => 'required|string|unique:karyawans,nip',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'divisi_id' => 'required|exists:divisis,id_divisi',
        ]);

        Karyawan::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nip' => $request->nip,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'divisi_id' => $request->divisi_id,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit(Karyawan $karyawan)
    {
        $divisis = Divisi::all();
        return view('karyawan.edit', compact('karyawan', 'divisis'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'username' => 'required|string|unique:karyawans,username,' . $karyawan->id,
            'nip' => 'required|string|unique:karyawans,nip,' . $karyawan->id,
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'divisi_id' => 'required|exists:divisis,id_divisi',
        ]);

        $data = $request->only(['username', 'nip', 'nama', 'jabatan', 'divisi_id']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $karyawan->update($data);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diupdate');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus');
    }
}
