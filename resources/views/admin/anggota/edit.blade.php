@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data Anggota</h1>
        <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Ubah Data Siswa</h6>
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

                    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Nama Lengkap Siswa</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="{{ $anggota->nama_lengkap }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Username (Untuk Login)</label>
                                <input type="text" name="username" class="form-control" value="{{ $anggota->username }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Password (Kosongkan jika tidak ingin diubah)</label>
                                <input type="password" name="password" class="form-control" placeholder="Isi untuk mengubah password">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>No. Telepon / WhatsApp</label>
                                <input type="text" name="no_telepon" class="form-control" value="{{ $anggota->no_telepon }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ $anggota->alamat }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Data Anggota</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection