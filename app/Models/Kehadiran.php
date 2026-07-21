<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadirans';
    protected $primaryKey = 'id_kehadiran';

    protected $fillable = ['karyawan_id', 'tanggal', 'status', 'jam_masuk', 'jam_keluar'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function simpanCheckIn($jamMasuk)
    {
        $this->jam_masuk = $jamMasuk;
        $this->save();
        return "Check-in tersimpan: ID {$this->id_kehadiran}, Tanggal {$this->tanggal}, Status {$this->status}, Jam Masuk {$this->jam_masuk}";
    }

    public function simpanCheckOut($jamKeluar)
    {
        $this->jam_keluar = $jamKeluar;
        $this->save();
        return "Check-out tersimpan: ID {$this->id_kehadiran}, Jam Keluar {$this->jam_keluar}";
    }
}
