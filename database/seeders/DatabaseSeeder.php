<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin Default
        User::create([
            'nama_lengkap' => 'Administrator Perpustakaan',
            'username' => 'admin',
            'password' => Hash::make('admin123'), // Password admin: admin123
            'role' => 'admin',
            'no_telepon' => '081234567890',
            'alamat' => 'Ruang Perpustakaan Utama'
        ]);

        // Membuat 1 akun Siswa/User Default (untuk testing)
        User::create([
            'nama_lengkap' => 'Siswa Peminjam',
            'username' => 'siswa',
            'password' => Hash::make('siswa123'), // Password siswa: siswa123
            'role' => 'user',
            'no_telepon' => '089876543210',
            'alamat' => 'Kelas XII'
        ]);
    }
}