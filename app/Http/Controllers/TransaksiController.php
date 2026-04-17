<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    // ========================================================
    // FITUR UNTUK ADMIN
    // ========================================================

    // Menampilkan seluruh data transaksi untuk Admin
    public function indexAdmin()
    {
        // Mengambil semua transaksi beserta data user dan buku (Relasi)
        $transaksi = Transaksi::with(['user', 'buku'])->latest()->get();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    // Admin memproses pengembalian buku
    public function prosesKembali($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Pastikan statusnya masih dipinjam
        if ($transaksi->status == 'dipinjam') {
            // 1. Update status transaksi dan catat tanggal kembali aktual
            $transaksi->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now(),
            ]);

            // 2. Kembalikan / Tambah stok buku (+1)
            $buku = Buku::findOrFail($transaksi->buku_id);
            $buku->increment('stok');

            return redirect()->back()->with('success', 'Buku berhasil dikembalikan dan stok telah bertambah!');
        }

        return redirect()->back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
    }

    // ========================================================
    // FITUR UNTUK USER (SISWA)
    // ========================================================

    // Menampilkan form pinjam & riwayat pinjam untuk User
    public function indexUser()
    {
        // Hanya tampilkan buku yang stoknya lebih dari 0
        $buku = Buku::where('stok', '>', 0)->get();

        // Tampilkan riwayat transaksi milik siswa yang sedang login saja
        $riwayat = Transaksi::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.peminjaman.index', compact('buku', 'riwayat'));
    }

    // User (Siswa) melakukan proses peminjaman
    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'batas_waktu_kembali' => 'required|date|after_or_equal:today',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // Cek ganda untuk memastikan stok benar-benar masih ada
        if ($buku->stok > 0) {

            // 1. Catat ke tabel transaksi
            Transaksi::create([
                'user_id' => Auth::id(),
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => now(),
                'batas_waktu_kembali' => $request->batas_waktu_kembali,
                'status' => 'dipinjam',
            ]);

            // 2. Kurangi stok buku (-1)
            $buku->decrement('stok');

            return redirect()->back()->with('success', 'Berhasil meminjam buku! Silakan ambil buku di perpustakaan.');
        }

        return redirect()->back()->with('error', 'Maaf, stok buku ini sudah habis dipinjam.');
    }

    // Admin mencetak laporan peminjaman ke PDF
    public function cetakLaporan()
    {
        // Ambil semua data transaksi beserta relasinya
        $transaksi = Transaksi::with(['user', 'buku'])->latest()->get();

        // Load view yang akan diubah menjadi PDF
        $pdf = Pdf::loadView('admin.transaksi.laporan_pdf', compact('transaksi'));

        // Mengunduh file PDF dengan nama kustom
        return $pdf->download('Laporan_Transaksi_Perpus.pdf');
    }
}
