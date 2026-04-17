<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'batas_waktu_kembali',
        'tanggal_kembali',
        'status',
        'denda'
    ];

    // Relasi (BelongsTo): Transaksi ini milik siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi (BelongsTo): Transaksi ini meminjam buku apa?
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}