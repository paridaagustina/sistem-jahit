<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PelangganDashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id_user;

        // Ambil pesanan milik pelanggan yang sedang login.
        $pesanan = Pesanan::where('id_user', $userId);

        // Jumlah pesanan yang masih aktif.
        $pesananAktif = (clone $pesanan)
            ->whereNotIn('status_pengerjaan', [
                'selesai',
                'diambil',
                'dibatalkan',
                'ditolak',
            ])
            ->count();

        // Jumlah pesanan yang masih menunggu pembayaran.
        $menungguPembayaran = (clone $pesanan)
            ->whereIn('status_pembayaran', [
                'belum dibayar',
                'menunggu pembayaran',
                'pending',
            ])
            ->count();

        // Jumlah pesanan yang sudah selesai dan siap diambil.
        $siapDiambil = (clone $pesanan)
            ->whereIn('status_pengerjaan', [
                'siap diambil',
                'siap diambil pelanggan',
            ])
            ->count();

        // Ambil 5 pesanan terbaru untuk menampilkan progres pengerjaan.
        $pesananTerbaru = (clone $pesanan)
            ->orderByDesc('tanggal_pesan')
            ->orderByDesc('id_pesanan')
            ->limit(5)
            ->get([
                'id_pesanan',
                'jenis_pakaian',
                'model_pakaian',
                'tanggal_pesan',
                'estimasi_selesai',
                'status_pengerjaan',
            ]);

        return view('pelanggan.dashboard', compact(
            'pesananAktif',
            'menungguPembayaran',
            'siapDiambil',
            'pesananTerbaru'
        ));
    }
}