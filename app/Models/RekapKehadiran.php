<?php

namespace App\Models;

interface RekapKehadiran
{
    public function hitungTotalHadir(): int;
    public function hitungTotalSakit(): int;
    public function hitungTotalIzin(): int;
}
