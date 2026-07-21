<?php

namespace App\Http\Controllers;

use App\Models\AdminHR;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Coba cari di AdminHR dulu, kalau tidak ketemu baru cari di Karyawan
        $role = 'admin';
        $user = AdminHR::where('username', $request->username)->first();

        if (! $user) {
            $role = 'karyawan';
            $user = Karyawan::where('username', $request->username)->first();
        }

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['username' => 'Username atau password salah'])->withInput();
        }

        session([
            'auth_type' => $role,
            'auth_id' => $user->id,
            'auth_nama' => $user->nama,
        ]);

        // Memanggil method login() milik objek yang sedang login (Polymorphisme)
        $pesanLogin = $user->login();

        if ($role === 'admin') {
            return redirect()->route('divisi.index')->with('success', $pesanLogin);
        }

        return redirect()->route('dashboard')->with('success', $pesanLogin);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['auth_type', 'auth_id', 'auth_nama']);

        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}