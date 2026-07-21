<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekap extends Model implements RekapKehadiran
{
    protected $table = 'rekaps';

    protected $fillable = ['periode', 'karyawan_id', 'divisi_id', 'total_hadir', 'total_sakit', 'total_izin'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id', 'id_divisi');
    }

    public function hitungTotalHadir(): int
    {
        return (int) $this->total_hadir;
    }

    public function hitungTotalSakit(): int
    {
        return (int) $this->total_sakit;
    }

    public function hitungTotalIzin(): int
    {
        return (int) $this->total_izin;
    }
}
