@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Siswa</h1>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Selamat Datang, {{ Auth::user()->nama_lengkap }}!</h6>
                </div>
                <div class="card-body">
                    <p>Ini adalah halaman utama Anda. Melalui panel ini, Anda dapat melihat daftar buku yang tersedia dan melakukan proses peminjaman buku ke perpustakaan secara digital.</p>
                </div>
            </div>
        </div>
    </div>
@endsection