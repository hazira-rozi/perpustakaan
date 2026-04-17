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
        Schema::create('buku', function (Blueprint $table) {
            $table->id();

            // Kode unik untuk setiap buku (opsional tapi sangat disarankan untuk perpustakaan)
            $table->string('kode_buku')->unique();
            
            // Detail Informasi Buku
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->string('tahun_terbit', 4); // Menggunakan 4 digit tahun
            
            // Stok buku sangat penting untuk logika peminjaman dan pengembalian
            $table->integer('stok'); 
            
            // Untuk menyimpan nama file gambar/cover buku jika ingin antarmuka lebih menarik (opsional)
            $table->string('cover_buku')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
