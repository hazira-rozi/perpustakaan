<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Data Pribadi Anggota / Admin
            $table->string('nama_lengkap');
            
            // Kredensial Login (Sesuai Flowmap)
            $table->string('username')->unique(); 
            $table->string('password');
            
            // Hak Akses (Role)
            // 'admin' untuk Admin Perpustakaan, 'user' untuk Siswa/Peminjam
            $table->enum('role', ['admin', 'user'])->default('user');
            
            // Informasi Kontak & Alamat (Opsional tapi direkomendasikan untuk aplikasi perpustakaan)
            $table->string('no_telepon')->nullable();
            $table->text('alamat')->nullable();
            
            // Default bawaan Laravel untuk sistem Autentikasi
            $table->rememberToken();
            $table->timestamps(); // Membuat kolom created_at dan updated_at otomatis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};