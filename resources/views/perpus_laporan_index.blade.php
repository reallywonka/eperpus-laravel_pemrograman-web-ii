<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Buku - E-Perpustakaan Kampus</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f4f8; padding: 30px; margin: 0; color: #334155; }
        .container { max-width: 1080px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3a5f; border-bottom: 3px solid #2563eb; padding-bottom: 12px; }
        h3 { margin: 0 0 12px; color: #1e3a5f; font-size: 16px; }
        .sub-info { color: #64748b; font-size: 14px; margin-top: -6px; margin-bottom: 18px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .form-card { margin-bottom: 20px; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .form-grid { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        input, select { padding: 8px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px; }
        .btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #1e3a5f; }
        .btn-preview { background: #d97706; }
        .btn-pdf { background: #dc2626; }
        .btn-excel { background: #059669; }
        .btn-print { background: #2563eb; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; border-left: 4px solid #16a34a; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; border-left: 4px solid #dc2626; }
        .search-info { font-size: 14px; background: #f8fafc; padding: 10px 14px; border-radius: 6px; border: 1px solid #e2e8f0; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { padding: 11px 12px; border: 1px solid #e2e8f0; text-align: left; }
        th { background: #1e3a5f; color: white; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { padding: 4px 9px; border-radius: 10px; color: white; font-size: 12px; font-weight: bold; }
        .bg-tersedia { background: #059669; }
        .bg-habis { background: #dc2626; }
        .summary-box { margin-top: 22px; padding: 16px 20px; background: #eff6ff; border-left: 5px solid #2563eb; border-radius: 6px; line-height: 1.9; font-size: 14px; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Katalog & Aset Buku E-Perpustakaan Kampus</h2>
        <p class="sub-info">Filter Kategori Aktif: <b>{{ $kategori_aktif }}</b> | Tanggal Akses: {{ date('d F Y') }}</p>

        @if (session('sukses'))
            <div class="alert-ok no-print">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err no-print">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <!-- Form Tambah Buku (POST + @csrf untuk Uji Stored XSS & Mass Assignment) -->
        <div class="form-card no-print">
            <h3>Tambah Koleksi Buku (Dilindungi @csrf & Blade Auto-Escaping)</h3>
            <form method="POST" action="{{ url('/perpus/laporan/tambah') }}" class="form-grid">
                @csrf
                <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="Kode (cth: BK-007)" required style="width: 120px;">
                <input type="text" name="judul_buku" value="{{ old('judul_buku') }}" placeholder="Judul Buku" required style="flex: 1; min-width: 180px;">
                <input type="text" name="penulis" value="{{ old('penulis') }}" placeholder="Penulis" required style="width: 140px;">
                <select name="kategori" required>
                    <option value="Pemrograman">Pemrograman</option>
                    <option value="Basis Data">Basis Data</option>
                    <option value="Jaringan">Jaringan</option>
                </select>
                <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" placeholder="Stok" required style="width: 70px;">
                <input type="number" name="harga" value="{{ old('harga', 100000) }}" min="0" placeholder="Harga" required style="width: 100px;">
                <button type="submit" class="btn btn-excel">+ Simpan</button>
            </form>
        </div>

        <!-- Toolbar Filter, Pencarian Aman (Anti-SQLi), & Export -->
        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/perpus/laporan') }}" class="form-grid">
                <input type="text" name="q" value="{{ $keyword ?? '' }}" placeholder="Cari kode/judul/penulis..." style="width: 200px;">
                <select name="kategori">
                    <option value="Semua" {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="Pemrograman" {{ $kategori_aktif == 'Pemrograman' ? 'selected' : '' }}>Pemrograman</option>
                    <option value="Basis Data" {{ $kategori_aktif == 'Basis Data' ? 'selected' : '' }}>Basis Data</option>
                    <option value="Jaringan" {{ $kategori_aktif == 'Jaringan' ? 'selected' : '' }}>Jaringan</option>
                </select>
                <select name="sort">
                    <option value="kode_buku" {{ ($sort ?? 'kode_buku') == 'kode_buku' ? 'selected' : '' }}>Urut: Kode</option>
                    <option value="judul_buku" {{ ($sort ?? '') == 'judul_buku' ? 'selected' : '' }}>Urut: Judul</option>
                    <option value="stok" {{ ($sort ?? '') == 'stok' ? 'selected' : '' }}>Urut: Stok</option>
                    <option value="harga" {{ ($sort ?? '') == 'harga' ? 'selected' : '' }}>Urut: Harga</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan</button>
            </form>

            <div>
                <a href="{{ url('/perpus/laporan/pdf?kategori=' . urlencode($kategori_aktif) . '&q=' . urlencode($keyword ?? '') . '&sort=' . urlencode($sort ?? 'kode_buku') . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/perpus/laporan/pdf?kategori=' . urlencode($kategori_aktif) . '&q=' . urlencode($keyword ?? '') . '&sort=' . urlencode($sort ?? 'kode_buku') . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/perpus/laporan/excel?kategori=' . urlencode($kategori_aktif) . '&q=' . urlencode($keyword ?? '') . '&sort=' . urlencode($sort ?? 'kode_buku')) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        @if (!empty($keyword))
            <div class="search-info">
                Hasil pencarian untuk kata kunci: <b>{{ $keyword }}</b>
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Subtotal Aset</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><b>{{ $buku->kode_buku }}</b></td>
                        <td>{{ $buku->judul_buku }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->kategori }}</td>
                        <td class="text-center">
                            @if ($buku->stok > 0)
                                <span class="badge bg-tersedia">{{ $buku->stok }} eks</span>
                            @else
                                <span class="badge bg-habis">Habis (0)</span>
                            @endif
                        </td>
                        <td class="text-right">Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($buku->stok * $buku->harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Data tidak ditemukan (filter kosong atau payload SQLi berhasil ditangkal).</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary-box">
            <b>Total Judul Buku:</b> {{ $rekap['total_judul'] }} Judul <br>
            <b>Total Eksemplar Tersedia:</b> {{ $rekap['total_stok'] }} Eksemplar <br>
            <b>Total Estimasi Nilai Aset Buku:</b>
            <span style="font-size: 16px; color: #1d4ed8;"><b>Rp {{ number_format($rekap['total_aset'], 0, ',', '.') }}</b></span>
        </div>
    </div>
</body>
</html>