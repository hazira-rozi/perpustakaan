@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Buku Baru</h1>
        <a href="{{ route('buku.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Input Data Buku - Perpustakaan SMKN 1 Singkarak</h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('buku.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Kode Buku</label>
                            <input type="text" name="kode_buku" class="form-control" value="{{ old('kode_buku') }}" placeholder="Contoh: BK-001" required>
                        </div>
                        <div class="form-group">
                            <label>Judul Buku</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Penulis</label>
                                <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Penerbit</label>
                                <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2021" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Stok Buku</label>
                                <input type="number" name="stok" class="form-control" value="{{ old('stok') }}" min="0" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Data Buku</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection