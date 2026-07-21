<?php

namespace App\Models;

class AdminHR extends AbstractUser
{
    protected $table = 'admin_hrs';

    protected $fillable = ['username', 'password', 'nama'];

    // Overriding method login()
    public function login()
    {
        return "Admin {$this->nama} berhasil login";
    }

    public function kelolaDivisi()
    {
        return "Admin {$this->nama} mengelola data divisi";
    }

    public function kelolaKaryawan()
    {
        return "Admin {$this->nama} mengelola data karyawan";
    }
}
