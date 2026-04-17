<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Buku</title>
    <style>
        /* Styling Dasar untuk PDF */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Styling KOP Surat/Header Laporan */
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #000; /* Garis ganda khas kop surat */
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }
        .header p {
            margin: 5px 0;
            font-style: italic;
            font-size: 11px;
        }

        /* Styling Judul Laporan & Tanggal */
        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title h3 {
            margin: 0;
            text-transform: uppercase;
            font-size: 14px;
            text-decoration: underline;
        }
        .report-date {
            text-align: right;
            margin-bottom: 10px;
            font-size: 11px;
        }

        /* Styling Tabel Utama */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* Membuat lebar kolom lebih konsisten */
        }
        table, th, td {
            border: 1px solid #000;
        }
        th {
            background-color: #f2f2f2; /* Warna latar header tabel */
            color: #000;
            font-weight: bold;
            padding: 10px 5px;
            text-align: center;
            text-transform: uppercase;
            font-size: 11px;
        }
        td {
            padding: 8px 5px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word; /* Membungkus teks panjang agar tidak meluap */
        }

        /* Styling Status (Mirip Badge tapi versi cetak) */
        .status-dipinjam {
            font-weight: bold;
            color: #856404; /* Warna coklat tua untuk dipinjam */
        }
        .status-dikembalikan {
            color: #155724; /* Warna hijau tua untuk dikembalikan */
        }

        /* Styling Tanda Tangan (Titimangsa) */
        .signature {
            margin-top: 50px;
            float: right;
            width: 250px;
            text-align: center;
        }
        .signature-space {
            height: 70px; /* Ruang untuk tanda tangan fisik */
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>PERPUSTAKAAN DIGITAL</h1>
        <h2>SMKN 1 SINGKARAK</h2>
        <p>Jl. Lintas Sumatera, Singkarak, Solok, Sumatera Barat</p>
    </div>

    <div class="report-title">
        <h3>Laporan Transaksi Peminjaman Buku</h3>
    </div>

    <div class="report-date">
        Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama Peminjam</th>
                <th style="width: 25%;">Judul Buku</th>
                <th style="width: 15%;">Tgl Pinjam</th>
                <th style="width: 15%;">Tgl Kembali</th>
                <th style="width: 20%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: left;">{{ $item->user->nama_lengkap }}</td>
                <td style="text-align: left;">{{ $item->buku->judul }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td>
                    @if($item->tanggal_kembali)
                        {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($item->status == 'dipinjam')
                        <span class="status-dipinjam">DIPINJAM</span>
                    @else
                        <span class="status-dikembalikan">DIKEMBALIKAN</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <p>Singkarak, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Mengetahui,</p>
        <p><b>Administrator Perpustakaan</b></p>
        <div class="signature-space"></div> <p>__________________________</p>
        <p>NIP. ...........................</p>
    </div>

</body>
</html>