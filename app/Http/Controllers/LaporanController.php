<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /*
    |-----------------------------------------------    ---------------------------
    | QUERY DATA LAPORAN
    |--------------------------------------------------------------------------
    */

    private function getDataLaporan(Request $request)
    {
        $query = Pesanan::with('user')
            ->orderBy('tanggal_pesan', 'desc');

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pesan',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_pesan',
                '<=',
                $request->tanggal_selesai
            );
        }

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->get();
    }

    /*
    |--------------------------------------------------------------------------
    | RINGKASAN DAN GRAFIK STATUS
    |--------------------------------------------------------------------------
    */

    private function getRingkasanLaporan($pesanan)
    {
        $jumlahPesanan = $pesanan->count();

        $totalHarga = $pesanan->sum('total_harga');

        $totalDp = $pesanan->sum('besaran_dp');

        // Menghitung total sisa pembayaran
        $totalSisaPembayaran = $pesanan->sum(function ($item) {
            return max(
                0,
                (float) ($item->total_harga ?? 0) -
                (float) ($item->besaran_dp ?? 0)
            );
        });

        // Data untuk grafik status
        $statusCounts = [
            'Menunggu' => 0,
            'Diproses' => 0,
            'Selesai' => 0,
            'Diambil' => 0,
        ];

        foreach ($pesanan as $item) {

            $status = strtolower(trim($item->status ?? ''));

            if ($status === 'selesai') {

                $statusCounts['Selesai']++;

            } elseif ($status === 'diambil') {

                $statusCounts['Diambil']++;

            } elseif (
                in_array($status, [
                    'diproses',
                    'sedang dikerjakan',
                    'menunggu diproses',
                ])
            ) {

                $statusCounts['Diproses']++;

            } else {

                $statusCounts['Menunggu']++;
            }
        }

        $statusLabels = array_keys($statusCounts);

        $statusValues = array_values($statusCounts);

        return compact(
            'jumlahPesanan',
            'totalHarga',
            'totalDp',
            'totalSisaPembayaran',
            'statusLabels',
            'statusValues'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN LAPORAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai;

        $tanggalSelesai = $request->tanggal_selesai;

        $status = $request->status;

        $pesanan = $this->getDataLaporan($request);

        $ringkasan = $this->getRingkasanLaporan($pesanan);

        return view(
            'admin.laporan.index',
            array_merge(
                compact(
                    'pesanan',
                    'tanggalMulai',
                    'tanggalSelesai',
                    'status'
                ),
                $ringkasan
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT LAPORAN PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $pesanan = $this->getDataLaporan($request);

        $ringkasan = $this->getRingkasanLaporan($pesanan);

        $pdf = Pdf::loadView(
            'admin.laporan.pdf',
            array_merge(
                compact('pesanan'),
                $ringkasan
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan-Pesanan-JAITIN.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT LAPORAN EXCEL (CSV)
    |--------------------------------------------------------------------------
    | CSV menggunakan pemisah titik koma agar kolom
    | dapat terbaca dengan benar di Microsoft Excel.
    |--------------------------------------------------------------------------
    */

    public function exportExcel(Request $request)
    {
        $pesanan = $this->getDataLaporan($request);

        $namaFile = 'Laporan-Pesanan-JAITIN-' .
            now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($pesanan) {

            $output = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan baik di Excel
            fwrite($output, "\xEF\xBB\xBF");

            // Memberi tahu Excel bahwa pemisah kolom adalah titik koma
            fwrite($output, "sep=;\r\n");

            // HEADER TABEL
            fputcsv($output, [
                'No',
                'ID Pesanan',
                'Nama Pelanggan',
                'Jenis Pakaian',
                'Jumlah',
                'Tanggal Pesan',
                'Estimasi Selesai',
                'Status',
                'Total Harga',
                'DP',
                'Sisa Pembayaran',
            ], ';', '"', '\\');

            // DATA PESANAN
            foreach ($pesanan as $index => $item) {

                $totalHarga = (float) ($item->total_harga ?? 0);

                $totalDp = (float) ($item->besaran_dp ?? 0);

                $sisaPembayaran = max(
                    0,
                    $totalHarga - $totalDp
                );

                fputcsv($output, [

                    $index + 1,

                    $item->id,

                    $item->user->nama ?? '-',

                    $item->jenis_pakaian ?? '-',

                    $item->jumlah ?? 0,

                    $item->tanggal_pesan
                        ? \Carbon\Carbon::parse(
                            $item->tanggal_pesan
                        )->format('d-m-Y H:i')
                        : '-',

                    $item->estimasi_selesai
                        ? \Carbon\Carbon::parse(
                            $item->estimasi_selesai
                        )->format('d-m-Y')
                        : '-',

                    $item->status ?? 'Menunggu',

                    $totalHarga,

                    $totalDp,

                    $sisaPembayaran,

                ], ';', '"', '\\');
            }

            fclose($output);

        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}