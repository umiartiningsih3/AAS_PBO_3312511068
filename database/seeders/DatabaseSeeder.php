<?php

namespace Database\Seeders;

use App\Models\AdminHR;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin default supaya bisa langsung login tanpa insert manual
        if (! AdminHR::where('username', 'admin')->exists()) {
            AdminHR::create([
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama' => 'Budi (Admin HR)',
            ]);
        }
    }
}
