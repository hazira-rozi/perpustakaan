@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Peminjaman Buku</h1>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Pinjam Buku</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.peminjaman.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Pilih Buku</label>
                            <select name="buku_id" class="form-control" required>
                                <option value="">-- Pilih Buku yang Tersedia --</option>
                                @foreach($buku as $item)
                                    <option value="{{ $item->id }}">{{ $item->judul }} (Sisa Stok: {{ $item->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Rencana Tanggal Kembali</label>
                            <input type="date" name="batas_waktu_kembali" class="form-control" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Ajukan Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Peminjaman Saya</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Judul Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat as $item)
                                <tr>
                                    <td>{{ $item->buku->judul }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->batas_waktu_kembali)->format('d M Y') }}</td>
                                    <td>
                                        @if($item->status == 'dipinjam')
                                            <span class="badge badge-warning">Sedang Dipinjam</span>
                                        @else
                                            <span class="badge badge-success">Dikembalikan pd {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "search": "Cari Data:",
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Maaf, data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data yang tersedia",
                    "infoFiltered": "(difilter dari total _MAX_ data)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        });
    </script>
@endpush
@endsection