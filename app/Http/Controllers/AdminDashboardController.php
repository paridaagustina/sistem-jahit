<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // 1. STATISTIK UTAMA
        // ==========================================

        $jumlahPelanggan = DB::table('users')
            ->where('role', 'pelanggan')
            ->count();

        $jumlahPesanan = DB::table('pesanan')->count();

        $pesananDiproses = DB::table('pesanan')
            ->whereIn('status', ['Diproses', 'Dikerjakan'])
            ->count();

        $pesananSelesai = DB::table('pesanan')
            ->where('status', 'Selesai')
            ->count();

        // ==========================================
        // 2. SUBQUERY TOTAL PEMBAYARAN BERHASIL
        // ==========================================

        $pembayaranBerhasil = DB::table('pembayaran')
            ->select('id_pesanan')
            ->selectRaw('SUM(jumlah) as total_dibayar')
            ->where('status_pembayaran', 'Berhasil')
            ->groupBy('id_pesanan');

        // ==========================================
        // 3. RINGKASAN KEUANGAN
        // ==========================================

        $totalPendapatan = DB::table('pembayaran')
            ->where('status_pembayaran', 'Berhasil')
            ->sum('jumlah');

        $totalDp = DB::table('pembayaran')
            ->where('status_pembayaran', 'Berhasil')
            ->where('jenis_pembayaran', 'DP')
            ->sum('jumlah');

        $totalPelunasan = DB::table('pembayaran')
            ->where('status_pembayaran', 'Berhasil')
            ->whereIn('jenis_pembayaran', ['Pelunasan', 'Lunas'])
            ->sum('jumlah');

        $ringkasanSisa = DB::table('pesanan as p')
            ->leftJoinSub(clone $pembayaranBerhasil, 'pb', function ($join) {
                $join->on('p.id_pesanan', '=', 'pb.id_pesanan');
            })
            ->selectRaw("
                COALESCE(
                    SUM(
                        GREATEST(
                            p.total_harga - COALESCE(pb.total_dibayar, 0),
                            0
                        )
                    ),
                    0
                ) as total_sisa
            ")
            ->first();

        $totalSisaPembayaran = $ringkasanSisa->total_sisa ?? 0;

        // ==========================================
        // 4. PESANAN YANG BELUM LUNAS
        // ==========================================

        $pesananBelumLunas = DB::table('pesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->leftJoinSub(clone $pembayaranBerhasil, 'pb', function ($join) {
                $join->on('p.id_pesanan', '=', 'pb.id_pesanan');
            })
            ->select(
                'p.id_pesanan',
                'p.jenis_pakaian',
                'p.total_harga',
                'u.nama'
            )
            ->selectRaw("
                GREATEST(
                    p.total_harga - COALESCE(pb.total_dibayar, 0),
                    0
                ) as sisa_pembayaran
            ")
            ->havingRaw('sisa_pembayaran > 0')
            ->orderByDesc('p.tanggal_pesan')
            ->get();

        $jumlahPesananBelumLunas = $pesananBelumLunas->count();

        // ==========================================
        // 5. PESANAN TERLAMBAT
        // ==========================================

        $pesananTerlambat = DB::table('pesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->whereNotNull('p.estimasi_selesai')
            ->whereDate('p.estimasi_selesai', '<', Carbon::today())
            ->where('p.status', '!=', 'Selesai')
            ->select(
                'p.id_pesanan',
                'p.jenis_pakaian',
                'p.estimasi_selesai',
                'p.status',
                'u.nama'
            )
            ->orderBy('p.estimasi_selesai')
            ->get();

        // ==========================================
        // 6. PESANAN MENDEKATI TENGGAT
        // ==========================================

        $pesananMendekatiTenggat = DB::table('pesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->whereNotNull('p.estimasi_selesai')
            ->whereBetween('p.estimasi_selesai', [
                Carbon::today(),
                Carbon::today()->copy()->addDays(3)
            ])
            ->where('p.status', '!=', 'Selesai')
            ->select(
                'p.id_pesanan',
                'p.jenis_pakaian',
                'p.estimasi_selesai',
                'p.status',
                'u.nama'
            )
            ->orderBy('p.estimasi_selesai')
            ->get();

        // ==========================================
        // 7. TRANSAKSI PEMBAYARAN PENDING
        // ==========================================

        $jumlahPembayaranPending = DB::table('pembayaran')
            ->where('status_pembayaran', 'Pending')
            ->count();

        // ==========================================
        // 8. PESANAN TERBARU
        // ==========================================

        $pesananTerbaru = DB::table('pesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->select(
                'p.id_pesanan',
                'p.jenis_pakaian',
                'p.jumlah',
                'p.tanggal_pesan',
                'p.estimasi_selesai',
                'p.status',
                'p.total_harga',
                'u.nama'
            )
            ->orderByDesc('p.tanggal_pesan')
            ->limit(5)
            ->get();

        // ==========================================
        // 9. GRAFIK PENJUALAN BULANAN
        // ==========================================

        $tahunSekarang = Carbon::now()->year;

        // Ambil tahun yang tersedia dari data pesanan
        $daftarTahun = DB::table('pesanan')
            ->whereNotNull('tanggal_pesan')
            ->selectRaw('YEAR(tanggal_pesan) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($tahun) => (int) $tahun)
            ->values();

        // Pastikan tahun sekarang tetap tersedia
        if (!$daftarTahun->contains($tahunSekarang)) {
            $daftarTahun->push($tahunSekarang);
        }

        $daftarTahun = $daftarTahun
            ->unique()
            ->sortDesc()
            ->values();

        // Ambil tahun dari pilihan pengguna
        $tahunGrafik = (int) $request->query('tahun', $tahunSekarang);

        // Cegah pemilihan tahun yang tidak tersedia
        if (!$daftarTahun->contains($tahunGrafik)) {
            $tahunGrafik = $tahunSekarang;
        }

        // Ambil total nilai pesanan berdasarkan bulan
        $dataPenjualan = DB::table('pesanan')
            ->selectRaw('
                MONTH(tanggal_pesan) as bulan,
                SUM(total_harga) as total_penjualan
            ')
            ->whereNotNull('tanggal_pesan')
            ->whereYear('tanggal_pesan', $tahunGrafik)
            ->groupByRaw('MONTH(tanggal_pesan)')
            ->orderByRaw('MONTH(tanggal_pesan)')
            ->get()
            ->keyBy('bulan');

        // Nama bulan
        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        // Pastikan semua bulan tetap ditampilkan
        $penjualanBulanan = collect($namaBulan)->map(
            function ($nama, $bulan) use ($dataPenjualan) {
                return (object) [
                    'bulan' => $nama,
                    'total' => (float) (
                        $dataPenjualan->get($bulan)->total_penjualan ?? 0
                    ),
                ];
            }
        )->values();

        $totalPenjualanTahun = $penjualanBulanan->sum('total');

        return view('admin.dashboard', compact(
            'jumlahPelanggan',
            'jumlahPesanan',
            'pesananDiproses',
            'pesananSelesai',
            'totalPendapatan',
            'totalDp',
            'totalPelunasan',
            'totalSisaPembayaran',
            'pesananBelumLunas',
            'jumlahPesananBelumLunas',
            'pesananTerlambat',
            'pesananMendekatiTenggat',
            'jumlahPembayaranPending',
            'pesananTerbaru',
            'penjualanBulanan',
            'totalPenjualanTahun',
            'tahunGrafik',
            'daftarTahun'
        ));
    }
}