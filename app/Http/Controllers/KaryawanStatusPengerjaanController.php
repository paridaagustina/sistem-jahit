<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\StatusPengerjaan;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class KaryawanStatusPengerjaanController extends Controller
{
    /**
     * Daftar status pengerjaan pesanan.
     */
    private function daftarStatus(): array
    {
        return [
            'Menunggu Produksi',
            'Sedang Dipotong',
            'Sedang Menjahit',
            'Finishing',
            'Quality Check',
            'Siap Diambil',
            'Sudah Diambil',
        ];
    }

    /**
     * Status yang dianggap sudah selesai.
     */
    private function statusSelesai(): array
    {
        return [
            'Siap Diambil',
            'Sudah Diambil',
        ];
    }

    /**
     * Menentukan apakah pesanan terlambat.
     */
    private function pesananTerlambat($pesanan): bool
    {
        if (
            empty($pesanan->estimasi_selesai) ||
            in_array($pesanan->status_pengerjaan, $this->statusSelesai())
        ) {
            return false;
        }

        return Carbon::parse($pesanan->estimasi_selesai)
            ->startOfDay()
            ->lt(now()->startOfDay());
    }

    /**
     * Menampilkan daftar status pengerjaan.
     */
    public function index()
    {
        $pesanan = Pesanan::with([
            'user',
            'riwayatStatus.user',
        ])
            ->orderByDesc('tanggal_pesan')
            ->get();

        return view(
            'karyawan.pengerjaan.index',
            compact('pesanan')
        );
    }

    /**
     * Memperbarui status pengerjaan pesanan.
     * Tanggal pengambilan otomatis dicatat ketika
     * status berubah menjadi Sudah Diambil.
     */
    public function update(
        Request $request,
        int $id,
        FonnteService $fonnte
    ) {
        $validated = $request->validate([
            'status_pengerjaan' => [
                'required',
                'string',
                Rule::in($this->daftarStatus()),
            ],

            'estimasi_selesai' => [
                'nullable',
                'date',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $idUser = Auth::id();

        if (!$idUser) {
            return back()->with(
                'error',
                'Silakan login sebagai karyawan terlebih dahulu.'
            );
        }

        $pesanan = Pesanan::with('user')
            ->findOrFail($id);

        $statusLama = $pesanan->status_pengerjaan;
        $estimasiLama = $pesanan->estimasi_selesai;

        $statusBaru = $validated['status_pengerjaan'];

        $estimasiBaru = array_key_exists(
            'estimasi_selesai',
            $validated
        )
            ? $validated['estimasi_selesai']
            : $estimasiLama;

        $statusBerubah = $statusLama !== $statusBaru;
        $estimasiBerubah = $estimasiLama != $estimasiBaru;

        $keterangan = $validated['keterangan'] ?? null;

        // ==========================================
        // SIMPAN STATUS DAN TANGGAL PENGAMBILAN
        // ==========================================

        DB::transaction(function () use (
            $pesanan,
            $statusLama,
            $statusBaru,
            $estimasiBaru,
            $idUser,
            $keterangan,
            $statusBerubah
        ) {
            $pesanan->status_pengerjaan = $statusBaru;
            $pesanan->estimasi_selesai = $estimasiBaru;

            /*
             * Jika status berubah menjadi Sudah Diambil,
             * catat tanggal dan waktu pengambilan.
             *
             * Jika sebelumnya sudah memiliki tanggal
             * pengambilan, tanggal tersebut tidak ditimpa.
             */
            if (
                $statusBaru === 'Sudah Diambil' &&
                empty($pesanan->tanggal_pengambilan)
            ) {
                $pesanan->tanggal_pengambilan = now();
            }

            $pesanan->save();

            // Simpan riwayat perubahan status.
            if ($statusBerubah || !empty($keterangan)) {
                StatusPengerjaan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_user' => $idUser,
                    'status_sebelumnya' => $statusLama,
                    'status' => $statusBaru,
                    'keterangan' => $keterangan,
                    'tanggal_status' => now(),
                ]);
            }
        });

        // ==========================================
        // NOTIFIKASI WHATSAPP
        // ==========================================

        if ($statusBerubah || $estimasiBerubah) {
            $pelanggan = $pesanan->user;

            if ($pelanggan && !empty($pelanggan->no_hp)) {
                $namaPelanggan = $pelanggan->nama
                    ?? 'Pelanggan';

                if ($statusBaru === 'Siap Diambil') {
                    $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                        . "Ada kabar baik dari JAITIN - Toko Jahit Lina! ✨\n\n"
                        . "Pesanan jahit Anda telah selesai dan siap diambil.\n\n"
                        . "Nomor pesanan: #{$pesanan->id_pesanan}\n\n"
                        . "Silakan datang ke Toko Jahit Lina untuk mengambil pesanan Anda. "
                        . "Jika masih ada sisa pembayaran, mohon selesaikan sebelum pengambilan.\n\n"
                        . "Terima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. 💗";

                } elseif ($statusBaru === 'Sudah Diambil') {
                    $tanggalPengambilan = $pesanan->tanggal_pengambilan
                        ? Carbon::parse($pesanan->tanggal_pengambilan)
                            ->format('d-m-Y H:i')
                        : now()->format('d-m-Y H:i');

                    $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                        . "Pesanan jahit Anda di JAITIN - Toko Jahit Lina telah tercatat sudah diambil. ✨\n\n"
                        . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                        . "Status pengerjaan: Sudah Diambil\n"
                        . "Tanggal pengambilan: {$tanggalPengambilan}\n\n"
                        . "Terima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. Semoga puas dengan hasil jahitan kami. 💗";

                } else {
                    $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                        . "Ada pembaruan pesanan jahit Anda di JAITIN - Toko Jahit Lina.\n\n"
                        . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                        . "Status pengerjaan: {$statusBaru}\n";

                    if (!empty($estimasiBaru)) {
                        $pesan .= "Estimasi selesai: "
                            . Carbon::parse($estimasiBaru)
                                ->format('d-m-Y')
                            . "\n";
                    } else {
                        $pesan .= "Estimasi selesai belum ditentukan.\n";
                    }

                    if (!empty($keterangan)) {
                        $pesan .= "Keterangan: {$keterangan}\n";
                    }

                    $pesan .= "\nTerima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. 💗";
                }

                try {
                    $berhasil = $fonnte->send(
                        $pelanggan->no_hp,
                        $pesan
                    );

                    Log::info('NOTIFIKASI WHATSAPP STATUS PENGERJAAN', [
                        'id_pesanan' => $pesanan->id_pesanan,
                        'status' => $statusBaru,
                        'nomor' => $pelanggan->no_hp,
                        'berhasil' => $berhasil,
                    ]);

                } catch (\Throwable $e) {
                    Log::error('GAGAL MENGIRIM WHATSAPP STATUS PENGERJAAN', [
                        'id_pesanan' => $pesanan->id_pesanan,
                        'pesan' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()
            ->route('karyawan.pengerjaan.index')
            ->with(
                'success',
                $statusBaru === 'Sudah Diambil'
                    ? 'Pesanan berhasil ditandai sudah diambil. Tanggal pengambilan otomatis tersimpan.'
                    : 'Status pengerjaan berhasil diperbarui dan riwayat berhasil disimpan.'
            );
    }

    /**
     * Export laporan status pengerjaan ke CSV
     * yang dapat dibuka menggunakan Microsoft Excel.
     *
     * Filter berdasarkan tanggal pesanan.
     */
    public function exportExcel(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => [
                'nullable',
                'date',
            ],

            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ], [
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_akhir.date' => 'Tanggal akhir tidak valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalAkhir = $validated['tanggal_akhir'] ?? null;

        // ==========================================
        // AMBIL DATA PESANAN BERDASARKAN PERIODE
        // ==========================================

        $query = Pesanan::with('user')
            ->orderByDesc('tanggal_pesan');

        if ($tanggalMulai) {
            $query->whereDate(
                'tanggal_pesan',
                '>=',
                $tanggalMulai
            );
        }

        if ($tanggalAkhir) {
            $query->whereDate(
                'tanggal_pesan',
                '<=',
                $tanggalAkhir
            );
        }

        $pesanan = $query->get();

        // ==========================================
        // HITUNG RINGKASAN LAPORAN
        // ==========================================

        $totalPesanan = $pesanan->count();

        $totalSelesai = $pesanan
            ->filter(function ($item) {
                return in_array(
                    $item->status_pengerjaan,
                    $this->statusSelesai()
                );
            })
            ->count();

        $totalTerlambat = $pesanan
            ->filter(function ($item) {
                return $this->pesananTerlambat($item);
            })
            ->count();

        // ==========================================
        // NAMA FILE
        // ==========================================

        $namaFile = 'laporan-status-pengerjaan-'
            . now()->format('Ymd-His')
            . '.csv';

        // ==========================================
        // BUAT FILE CSV UNTUK EXCEL
        // ==========================================

        return response()->streamDownload(function () use (
            $pesanan,
            $totalPesanan,
            $totalSelesai,
            $totalTerlambat,
            $tanggalMulai,
            $tanggalAkhir
        ) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan baik di Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            // ======================================
            // JUDUL LAPORAN
            // ======================================

            fputcsv($handle, [
                'LAPORAN STATUS PENGERJAAN PESANAN JAITIN'
            ], ';');

            fputcsv($handle, [
                'Periode Tanggal Pesanan',
                $tanggalMulai
                    ? Carbon::parse($tanggalMulai)->format('d-m-Y')
                    : 'Semua tanggal',
                'sampai',
                $tanggalAkhir
                    ? Carbon::parse($tanggalAkhir)->format('d-m-Y')
                    : 'Semua tanggal',
            ], ';');

            fputcsv($handle, [], ';');

            // ======================================
            // RINGKASAN
            // ======================================

            fputcsv($handle, [
                'RINGKASAN LAPORAN'
            ], ';');

            fputcsv($handle, [
                'Total Pesanan',
                $totalPesanan,
            ], ';');

            fputcsv($handle, [
                'Pesanan Selesai',
                $totalSelesai,
            ], ';');

            fputcsv($handle, [
                'Pesanan Terlambat',
                $totalTerlambat,
            ], ';');

            fputcsv($handle, [], ';');

            // ======================================
            // HEADER DATA PESANAN
            // ======================================

            fputcsv($handle, [
                'No',
                'ID Pesanan',
                'Nama Pelanggan',
                'Jenis Pakaian',
                'Jumlah',
                'Tanggal Pesan',
                'Status Pengerjaan',
                'Estimasi Selesai',
                'Tanggal Pengambilan',
                'Keterangan Keterlambatan',
            ], ';');

            // ======================================
            // DATA PESANAN
            // ======================================

            foreach ($pesanan as $index => $item) {
                $namaPelanggan = $item->user->nama
                    ?? $item->user->name
                    ?? '-';

                $tanggalPesan = $item->tanggal_pesan
                    ? Carbon::parse($item->tanggal_pesan)->format('d-m-Y')
                    : '-';

                $estimasiSelesai = $item->estimasi_selesai
                    ? Carbon::parse($item->estimasi_selesai)->format('d-m-Y')
                    : '-';

                $tanggalPengambilan = $item->tanggal_pengambilan
                    ? Carbon::parse($item->tanggal_pengambilan)->format('d-m-Y H:i')
                    : '-';

                $terlambat = $this->pesananTerlambat($item);

                $keteranganTerlambat = $terlambat
                    ? 'Terlambat'
                    : (
                        empty($item->estimasi_selesai)
                            ? 'Belum ada estimasi'
                            : 'Tidak terlambat'
                    );

                fputcsv($handle, [
                    $index + 1,
                    $item->id_pesanan,
                    $namaPelanggan,
                    $item->jenis_pakaian ?? '-',
                    $item->jumlah ?? 0,
                    $tanggalPesan,
                    $item->status_pengerjaan ?? '-',
                    $estimasiSelesai,
                    $tanggalPengambilan,
                    $keteranganTerlambat,
                ], ';');
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}