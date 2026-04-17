<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Menyesuaikan nama tabel jika Laravel tidak otomatis mendeteksinya
    protected $table = 'buku'; 

    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'cover_buku'
    ];

    // Relasi: Satu Buku bisa dipinjam berkali-kali (banyak transaksi)
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}