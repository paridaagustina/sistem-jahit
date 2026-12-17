<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KontakController extends Controller
{
    public function kirim(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subjek' => 'required|string|in:Informasi Layanan,Pemesanan Jahitan,Status Pesanan,Keluhan atau Saran,Lainnya',
            'pesan' => 'required|string|max:3000',
        ]);

        // Simpan pesan ke session untuk sementara.
        // Untuk penyimpanan permanen, gunakan tabel kontak.

        return redirect()
            ->route('user.kontak')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi JAITIN!');
    }
}
