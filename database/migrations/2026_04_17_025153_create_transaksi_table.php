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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users (Siswa yang meminjam)
            // onDelete('cascade') memastikan jika data user dihapus, riwayat transaksinya ikut terhapus
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke tabel buku (Buku yang dipinjam)
            $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
            
            // Tanggal pencatatan
            $table->date('tanggal_pinjam');
            
            // Batas waktu siswa harus mengembalikan buku (misal: +7 hari dari tanggal pinjam)
            $table->date('batas_waktu_kembali'); 
            
            // Tanggal aktual saat buku benar-benar dikembalikan. 
            // Diberi nullable() karena saat pertama kali dipinjam, buku belum dikembalikan (masih kosong)
            $table->date('tanggal_kembali')->nullable(); 
            
            // Status untuk mempermudah filter data di DataTables nanti
            $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');
            
            // Kolom opsional untuk mencatat denda jika telat (bisa disesuaikan dengan kebutuhan)
            $table->integer('denda')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
