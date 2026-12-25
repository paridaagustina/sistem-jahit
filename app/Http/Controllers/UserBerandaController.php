<?php

namespace App\Http\Controllers;

use App\Models\Rating;

class UserBerandaController extends Controller
{
    /**
     * Menampilkan halaman utama JAITIN beserta rating pelanggan.
     */
    public function index()
    {
        // Mengambil maksimal 6 rating terbaru beserta data pelanggan.
        $ratings = Rating::with('user')
            ->orderByDesc('tanggal_rating')
            ->take(6)
            ->get();

        // Menghitung rata-rata dan jumlah seluruh rating.
        $rataRataRating = Rating::avg('rating') ?? 0;
        $jumlahRating = Rating::count();

        return view('user.beranda', compact(
            'ratings',
            'rataRataRating',
            'jumlahRating'
        ));
    }
}