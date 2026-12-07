<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Inventaris E-Perpustakaan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 17px; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop-surat h4 { margin: 4px 0; font-size: 12px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 14px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px 6px; text-align: left; }
        .data-table th { background-color: #1e3a5f; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .highlight-row { background-color: #dbeafe; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 38px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>
    <!-- KOP SURAT INSTANSI -->
    <div class="kop-surat">
        <h2>UPT Perpustakaan Digital Kampus</h2>
        <h4>Laporan Rekapitulasi Katalog & Nilai Aset Buku</h4>
        <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: eperpus@kampus.ac.id</p>
    </div>

    <!-- INFORMASI DOKUMEN -->
    <table class="meta-info">
        <tr>
            <td style="width: 18%;"><b>Filter Kategori</b></td>
            <td style="width: 32%;">: {{ $kategori_aktif }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Judul</b></td>
            <td>: {{ $rekap['total_judul'] }} Judul Buku</td>
            <td><b>Status Dokumen</b></td>
            <td>: Arsip Resmi Sistem</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 11%;">Kode</th>
                <th style="width: 28%;">Judul Buku</th>
                <th style="width: 15%;">Penulis</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 7%;">Stok</th>
                <th style="width: 11%;">Harga</th>
                <th style="width: 11%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bukus as $buku)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $buku->kode_buku }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td class="text-center">{{ $buku->kategori }}</td>
                    <td class="text-center">{{ $buku->stok }}</td>
                    <td class="text-right">Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($buku->stok * $buku->harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="text-right">Total Eksemplar Buku</td>
                <td class="text-center">{{ $rekap['total_stok'] }}</td>
                <td colspan="2"></td>
            </tr>
            <tr class="highlight-row">
                <td colspan="7" class="text-right">TOTAL ESTIMASI NILAI ASET BUKU</td>
                <td class="text-right">Rp {{ number_format($rekap['total_aset'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- BLOK TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala UPT Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ................................. )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Pustakawan Pengelola</b>
                <div class="ruang-ttd"></div>
                <u><b>( Fajar Maulana )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>