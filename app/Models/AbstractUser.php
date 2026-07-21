<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Tetap abstract class seperti versi ATS kamu,
// hanya sekarang meng-extend Eloquent Model supaya bisa terhubung ke MySQL.
abstract class AbstractUser extends Model
{
    // login() wajib di-override oleh setiap turunan (Polymorphism)
    abstract public function login();
}
