<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    // Menampilkan daftar anggota (hanya yang memiliki role 'user')
    public function index()
    {
        $anggota = User::where('role', 'user')->get();
        return view('admin.anggota.index', compact('anggota'));
    }

    // Menampilkan form tambah anggota
    public function create()
    {
        return view('admin.anggota.create');
    }

    // Memproses penyimpanan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:4',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => Hash::make($request->password), // Password dienkripsi
            'role' => 'user', // Otomatis jadikan sebagai user/siswa
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    // Menampilkan form edit anggota
    public function edit($id)
    {
        $anggota = User::findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    // Memproses perubahan data anggota
    public function update(Request $request, $id)
    {
        $anggota = User::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required|unique:users,username,' . $anggota->id,
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ];

        // Jika password diisi, maka update passwordnya juga
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        return redirect()->route('anggota.index')->with('success', 'Data Anggota berhasil diperbarui!');
    }

    // Menghapus data anggota
    public function destroy($id)
    {
        $anggota = User::findOrFail($id);
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Data Anggota berhasil dihapus!');
    }
}