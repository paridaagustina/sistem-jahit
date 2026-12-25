<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        /*
         * STATUS TRANSAKSI YANG DIGUNAKAN JAITIN
         */
        $statusBerhasil = ['berhasil'];
        $statusPending = ['pending'];
        $statusGagal = ['gagal'];
        $statusRefund = ['refund'];

        /*
         * QUERY DASAR
         */
        $query = Pembayaran::with(['pesanan.user']);

        /*
         * PENCARIAN
         * Berdasarkan ID pembayaran, ID pesanan, atau ID transaksi.
         */
        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('id_pembayaran', 'like', "%{$cari}%")
                    ->orWhere('id_pesanan', 'like', "%{$cari}%")
                    ->orWhere('transaksi_id', 'like', "%{$cari}%");
            });
        }

        /*
         * FILTER STATUS TRANSAKSI
         */
        if ($request->filled('status')) {
            $status = strtolower(trim($request->status));

            $statusDiizinkan = [
                'berhasil',
                'pending',
                'gagal',
                'refund',
            ];

            if (in_array($status, $statusDiizinkan, true)) {
                $query->whereRaw(
                    'LOWER(TRIM(status_pembayaran)) = ?',
                    [$status]
                );
            }
        }

        /*
         * FILTER JENIS PEMBAYARAN
         * Jenis pembayaran: DP dan Pelunasan.
         */
        if ($request->filled('jenis')) {
            $jenis = strtolower(trim($request->jenis));

            $jenisDiizinkan = ['dp', 'pelunasan'];

            if (in_array($jenis, $jenisDiizinkan, true)) {
                $query->whereRaw(
                    'LOWER(TRIM(jenis_pembayaran)) = ?',
                    [$jenis]
                );
            }
        }

        /*
         * RINGKASAN TRANSAKSI
         * Dihitung dari seluruh transaksi, bukan hasil filter.
         */

        $totalTransaksi = Pembayaran::count();

        $totalBerhasil = Pembayaran::whereRaw(
            'LOWER(TRIM(status_pembayaran)) = ?',
            ['berhasil']
        )->count();

        $totalMenunggu = Pembayaran::whereRaw(
            'LOWER(TRIM(status_pembayaran)) = ?',
            ['pending']
        )->count();

        $totalDanaDiterima = Pembayaran::whereRaw(
            'LOWER(TRIM(status_pembayaran)) = ?',
            ['berhasil']
        )->sum('jumlah');

        /*
         * PAGINATION
         * Filter tetap dipertahankan saat berpindah halaman.
         */
        $pembayaran = $query
            ->orderByRaw(
                'CASE WHEN tanggal_pembayaran IS NULL THEN 1 ELSE 0 END'
            )
            ->orderBy('tanggal_pembayaran', 'desc')
            ->orderBy('id_pembayaran', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact(
            'pembayaran',
            'totalTransaksi',
            'totalBerhasil',
            'totalMenunggu',
            'totalDanaDiterima'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $pesanan = Pesanan::with('user')
            ->orderBy('tanggal_pesan', 'desc')
            ->get();

        return view('admin.pembayaran.create', compact('pesanan'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pesanan' => 'required|exists:pesanan,id_pesanan',
            'transaksi_id' => 'nullable|string|max:100',
            'jumlah' => 'required|numeric|gt:0',
            'jenis_pembayaran' => 'required|string|max:50',
            'tanggal_pembayaran' => 'nullable|date',
            'metode_pembayaran' => 'nullable|string|max:50',
            'status_pembayaran' => 'required|string|max:50',
        ]);

        Pembayaran::create($validated);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $pesanan = Pesanan::with('user')
            ->orderBy('tanggal_pesan', 'desc')
            ->get();

        return view(
            'admin.pembayaran.edit',
            compact('pembayaran', 'pesanan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $validated = $request->validate([
            'id_pesanan' => 'required|exists:pesanan,id_pesanan',
            'transaksi_id' => 'nullable|string|max:100',
            'jumlah' => 'required|numeric|gt:0',
            'jenis_pembayaran' => 'required|string|max:50',
            'tanggal_pembayaran' => 'nullable|date',
            'metode_pembayaran' => 'nullable|string|max:50',
            'status_pembayaran' => 'required|string|max:50',
        ]);

        $pembayaran->update($validated);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $pembayaran->delete();

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | RINGKASAN DAN RIWAYAT PEMBAYARAN PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function indexPelanggan()
    {
        $user = Auth::user();

        abort_unless($user, 403);

        /*
         * AMBIL PESANAN MILIK PELANGGAN
         */
        $pesanan = Pesanan::with('pembayaran')
            ->where('id_user', $user->id_user)
            ->orderBy('tanggal_pesan', 'desc')
            ->get();

        /*
         * RINGKASAN PEMBAYARAN PELANGGAN
         */
        $totalHargaPesanan = 0;
        $totalDpDitetapkan = 0;
        $totalPembayaranBerhasil = 0;
        $totalSisaPembayaran = 0;

        foreach ($pesanan as $item) {
            $harga = (float) ($item->total_harga ?? 0);
            $dp = (float) ($item->besaran_dp ?? 0);

            /*
             * HANYA TRANSAKSI BERHASIL YANG DIHITUNG
             */
            $sudahDibayar = (float) $item->pembayaran
                ->filter(function ($pembayaran) {
                    return strtolower(trim(
                        (string) $pembayaran->status_pembayaran
                    )) === 'berhasil';
                })
                ->sum('jumlah');

            $sisa = max(0, $harga - $sudahDibayar);

            $totalHargaPesanan += $harga;
            $totalDpDitetapkan += $dp;
            $totalPembayaranBerhasil += $sudahDibayar;
            $totalSisaPembayaran += $sisa;
        }

        /*
         * JUMLAH SELURUH TRANSAKSI PELANGGAN
         */
        $totalTransaksi = Pembayaran::whereHas('pesanan', function ($query) use ($user) {
            $query->where('id_user', $user->id_user);
        })->count();

        return view('pelanggan.pembayaran.index', compact(
            'pesanan',
            'totalHargaPesanan',
            'totalDpDitetapkan',
            'totalPembayaranBerhasil',
            'totalSisaPembayaran',
            'totalTransaksi'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ALIAS RIWAYAT PEMBAYARAN PELANGGAN
    |--------------------------------------------------------------------------
    | Dipertahankan agar route lama yang memakai riwayatPelanggan()
    | tetap dapat digunakan.
    */

    public function riwayatPelanggan()
    {
        return $this->indexPelanggan();
    }
}