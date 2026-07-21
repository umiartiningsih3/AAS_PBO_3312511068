<?php

namespace App\Models;

class Karyawan extends AbstractUser
{
    protected $table = 'karyawans';

    protected $fillable = [
        'username', 'password', 'nip', 'nama', 'jabatan', 'divisi_id',
    ];

    // Overriding method login()
    public function login()
    {
        return "Karyawan {$this->nama} berhasil login";
    }

    public function checkIn($status)
    {
        return "Karyawan {$this->nama} melakukan check-in dengan status: {$status}";
    }

    public function checkOut()
    {
        return "Karyawan {$this->nama} melakukan check-out";
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id', 'id_divisi');
    }

    public function kehadirans()
    {
        return $this->hasMany(Kehadiran::class, 'karyawan_id');
    }
}
