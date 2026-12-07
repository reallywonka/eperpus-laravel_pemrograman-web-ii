<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusLaporanController extends Controller
{
    // Mengambil data buku dari MySQL sesuai filter kategori
    private function ambilDataBuku(string $kategori = 'Semua')
    {
        $query = Buku::orderBy('kode_buku', 'asc');

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        return $query->get();
    }

    // Menghitung rekapitulasi total judul, total eksemplar, dan total nilai aset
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

    // 1. Halaman Utama Laporan di Browser (/perpus/laporan)
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $bukus = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($bukus);

        return view('perpus_laporan_index', [
            'bukus' => $bukus,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
        ]);
    }

    // 2. Export PDF dengan DomPDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');
        $bukus = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($bukus);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'bukus' => $bukus,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $slug_kategori = str_replace(' ', '-', $kategori);
        $nama_file = 'Laporan-EPerpus-' . $slug_kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV UTF-8 BOM (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $bukus = $this->ambilDataBuku($kategori);
        $rekap = $this->hitungRekap($bukus);

        $slug_kategori = str_replace(' ', '-', $kategori);
        $nama_file = 'Laporan-EPerpus-' . $slug_kategori . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($bukus, $rekap) {
            $handle = fopen('php://output', 'w');

            // Sisipkan UTF-8 BOM agar Excel membaca karakter & pemisah dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Tabel
            fputcsv($handle, [
                'No',
                'Kode Buku',
                'Judul Buku',
                'Penulis',
                'Kategori',
                'Stok (Eks)',
                'Harga Satuan (Rp)',
                'Subtotal Aset (Rp)'
            ], ';');

            // Baris Data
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

            // Rekapitulasi Total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL JUDUL BUKU', '', '', $rekap['total_judul'] . ' Judul', '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL EKSEMPLAR TERSEDIA', '', '', $rekap['total_stok'], '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL ESTIMASI NILAI ASET (Rp)', '', '', '', '', $rekap['total_aset']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}