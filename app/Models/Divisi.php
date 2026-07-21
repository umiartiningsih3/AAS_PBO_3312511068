<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $table = 'divisis';
    protected $primaryKey = 'id_divisi';

    protected $fillable = ['nama_divisi'];

    public function karyawans()
    {
        return $this->hasMany(Karyawan::class, 'divisi_id', 'id_divisi');
    }

    public function tampilDivisi()
    {
        return "Divisi: {$this->id_divisi} - {$this->nama_divisi}";
    }
}
