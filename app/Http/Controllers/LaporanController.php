<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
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

        // Filter status
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        return $query->get();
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

        $jumlahPesanan = $pesanan->count();

        $totalHarga = $pesanan->sum('total_harga');

        $totalDp = $pesanan->sum('besaran_dp');

        return view(
            'admin.laporan.index',
            compact(
                'pesanan',
                'jumlahPesanan',
                'totalHarga',
                'totalDp',
                'tanggalMulai',
                'tanggalSelesai',
                'status'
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

        $jumlahPesanan = $pesanan->count();

        $totalHarga = $pesanan->sum('total_harga');

        $totalDp = $pesanan->sum('besaran_dp');

        $pdf = Pdf::loadView(
            'admin.laporan.pdf',
            compact(
                'pesanan',
                'jumlahPesanan',
                'totalHarga',
                'totalDp'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan-Pesanan-JAITIN.pdf'
        );
    }
}