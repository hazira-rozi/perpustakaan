<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable; // HasApiTokens sudah dihapus

    protected $fillable = [
        'nama_lengkap',
        'username',
        'password',
        'role',
        'no_telepon',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi: Satu User bisa memiliki banyak Transaksi Peminjaman
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}