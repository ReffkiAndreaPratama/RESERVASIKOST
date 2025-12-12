<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <- ini diletakkan di sini, di luar class

class AdminUserSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat akun admin.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // Gunakan hash
            'is_admin' => true,
        ]);
    }
}
