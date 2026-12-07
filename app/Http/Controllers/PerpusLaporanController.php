<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusLaporanController extends Controller
{
    // Mengambil data buku secara aman (Eloquent Parameter Binding + Whitelist)
    private function ambilDataBuku(string $kategori = 'Semua', ?string $keyword = null, string $sort = 'kode_buku')
    {
        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'stok', 'harga'];
        $sortAman = in_array($sort, $kolomDiizinkan, true) ? $sort : 'kode_buku';

        $query = Buku::query();

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_buku', 'like', '%' . $keyword . '%')
                         ->orWhere('judul_buku', 'like', '%' . $keyword . '%')
                         ->orWhere('penulis', 'like', '%' . $keyword . '%');
            });
        }

        return $query->orderBy($sortAman, 'asc')->get();
    }

    private function hitungRekap($bukus): array
    {
        $total_judul = $bukus->count();
        $total_stok = 0;
        $total_aset = 0;

        foreach ($bukus as $buku) {
            $total_stok += $buku->stok;
            $total_aset += ($buku->stok * $buku->harga);
        }

        return [
            'total_judul' => $total_judul,
            'total_stok' => $total_stok,
            'total_aset' => $total_aset,
        ];
    }

    // 1. Halaman Utama Laporan (Validasi + Pencarian Aman + Whitelist Sort)
    public function index(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'nullable|string|max:50',
            'q' => 'nullable|string|max:100',
            'sort' => 'nullable|string|max:30',
        ]);

        $kategori = $validated['kategori'] ?? 'Semua';
        $keyword = $validated['q'] ?? null;
        $sortInput = $validated['sort'] ?? 'kode_buku';

        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'stok', 'harga'];
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_buku';

        $bukus = $this->ambilDataBuku($kategori, $keyword, $sort);
        $rekap = $this->hitungRekap($bukus);

        return view('perpus_laporan_index', [
            'bukus' => $bukus,
            'kategori_aktif' => $kategori,
            'keyword' => $keyword,
            'sort' => $sort,
            'rekap' => $rekap,
        ]);
    }

    // 2. Simpan Buku Baru (POST + @csrf + Validasi + Anti Mass Assignment)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:20|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:150',
            'penulis' => 'required|string|max:100',
            'kategori' => 'required|in:Pemrograman,Basis Data,Jaringan',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer|min:0',
        ]);

        Buku::create($validated);

        return redirect('/perpus/laporan')
            ->with('sukses', 'Buku baru berhasil disimpan secara aman (tervalidasi & otomatis di-escape oleh Blade).');
    }

    // 3. Export PDF dengan DomPDF
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $keyword = $request->query('q');
        $sort = $request->query('sort', 'kode_buku');
        $mode = $request->query('mode', 'download');

        $bukus = $this->ambilDataBuku($kategori, $keyword, $sort);
        $rekap = $this->hitungRekap($bukus);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'bukus' => $bukus,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $slug_kategori = str_replace(' ', '-', $kategori);
        $nama_file = 'Laporan-EPerpus-' . $slug_kategori . '-' . date('Ymd') . '.pdf';

        return $mode === 'stream' ? $pdf->stream($nama_file) : $pdf->download($nama_file);
    }

    // 4. Export Excel / CSV UTF-8 BOM
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $keyword = $request->query('q');
        $sort = $request->query('sort', 'kode_buku');

        $bukus = $this->ambilDataBuku($kategori, $keyword, $sort);
        $rekap = $this->hitungRekap($bukus);

        $slug_kategori = str_replace(' ', '-', $kategori);
        $nama_file = 'Laporan-EPerpus-' . $slug_kategori . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($bukus, $rekap) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No', 'Kode Buku', 'Judul Buku', 'Penulis',
                'Kategori', 'Stok (Eks)', 'Harga Satuan (Rp)', 'Subtotal Aset (Rp)'
            ], ';');

            $no = 1;
            foreach ($bukus as $buku) {
                fputcsv($handle, [
                    $no++,
                    $buku->kode_buku,
                    $buku->judul_buku,
                    $buku->penulis,
                    $buku->kategori,
                    $buku->stok,
                    $buku->harga,
                    $buku->stok * $buku->harga
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL JUDUL BUKU', '', '', $rekap['total_judul'] . ' Judul', '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL EKSEMPLAR TERSEDIA', '', '', $rekap['total_stok'], '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL ESTIMASI NILAI ASET (Rp)', '', '', '', '', $rekap['total_aset']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}