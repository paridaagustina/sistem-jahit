<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class PelangganPengambilanController extends Controller
{
    public function index()
    {
        $idUser = Auth::user()->id_user;

        $pesanan = Pesanan::where('id_user', $idUser)
            ->whereIn('status_pengerjaan', [
                'Siap Diambil',
                'Sudah Diambil',
            ])
            ->orderByDesc('tanggal_pesan')
            ->get();

        $siapDiambil = $pesanan->where(
            'status_pengerjaan',
            'Siap Diambil'
        );

        $sudahDiambil = $pesanan->where(
            'status_pengerjaan',
            'Sudah Diambil'
        );

        return view('pelanggan.pengambilan.index', compact(
            'siapDiambil',
            'sudahDiambil'
        ));
    }
}