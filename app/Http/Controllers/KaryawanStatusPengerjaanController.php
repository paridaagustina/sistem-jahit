<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\StatusPengerjaan;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use DomainException;
use Throwable;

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
            in_array(
                $pesanan->status_pengerjaan,
                $this->statusSelesai(),
                true
            )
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
     *
     * Ketentuan:
     * 1. DP dibayar ketika pesanan mulai dikerjakan.
     * 2. Pelunasan dilakukan setelah pesanan siap diambil.
     * 3. Pesanan harus berstatus Siap Diambil sebelum diambil.
     * 4. Pesanan hanya dapat diambil jika sudah lunas.
     * 5. Tanggal pengambilan dicatat otomatis.
     * 6. WhatsApp dikirim ketika pesanan siap diambil.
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

        $statusBaru = $validated['status_pengerjaan'];

        $estimasiDikirim = array_key_exists(
            'estimasi_selesai',
            $validated
        );

        $estimasiInput = $validated['estimasi_selesai'] ?? null;
        $keterangan = $validated['keterangan'] ?? null;

        try {
            $hasil = DB::transaction(function () use (
                $id,
                $idUser,
                $statusBaru,
                $estimasiDikirim,
                $estimasiInput,
                $keterangan
            ) {
                $pesanan = Pesanan::where(
                    'id_pesanan',
                    $id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $statusLama = $pesanan->status_pengerjaan;
                $estimasiLama = $pesanan->estimasi_selesai;

                /*
                 * Jika estimasi tidak dikirim,
                 * gunakan estimasi yang sudah tersimpan.
                 */
                $estimasiBaru = $estimasiDikirim
                    ? $estimasiInput
                    : $estimasiLama;

                $statusBerubah = $statusLama !== $statusBaru;

                $estimasiBerubah =
                    $estimasiLama != $estimasiBaru;

                /*
                 * Pesanan yang sudah diambil tidak boleh
                 * dikembalikan ke status sebelumnya.
                 */
                if (
                    $statusLama === 'Sudah Diambil' &&
                    $statusBaru !== 'Sudah Diambil'
                ) {
                    throw new DomainException(
                        'Pesanan sudah tercatat diambil dan tidak dapat dikembalikan ke status sebelumnya.'
                    );
                }

                /*
                 * Pengambilan harus melalui status Siap Diambil.
                 */
                if (
                    $statusBaru === 'Sudah Diambil' &&
                    $statusLama !== 'Siap Diambil' &&
                    $statusLama !== 'Sudah Diambil'
                ) {
                    throw new DomainException(
                        'Pesanan harus berstatus Siap Diambil sebelum dapat ditandai Sudah Diambil.'
                    );
                }

                /*
                 * VALIDASI PEMBAYARAN SEBELUM PENGAMBILAN
                 */
                if ($statusBaru === 'Sudah Diambil') {

                    $totalHarga = (int) round(
                        (float) $pesanan->total_harga * 100
                    );

                    $totalTerbayar = (int) round(
                        (float) Pembayaran::where(
                            'id_pesanan',
                            $pesanan->id_pesanan
                        )
                            ->where('status_pembayaran', 'Berhasil')
                            ->sum('jumlah') * 100
                    );

                    if ($totalHarga <= 0) {
                        throw new DomainException(
                            'Pesanan belum memiliki total harga. Pengambilan belum dapat diproses.'
                        );
                    }

                    if ($totalTerbayar > $totalHarga) {
                        throw new DomainException(
                            'Total pembayaran melebihi harga pesanan. Silakan hubungi admin untuk pemeriksaan.'
                        );
                    }

                    if ($totalTerbayar < $totalHarga) {

                        $sisaPembayaran = (
                            $totalHarga - $totalTerbayar
                        ) / 100;

                        throw new DomainException(
                            'Pesanan belum dapat diambil karena belum lunas. Sisa pembayaran Rp'
                            . number_format(
                                $sisaPembayaran,
                                0,
                                ',',
                                '.'
                            )
                            . '.'
                        );
                    }

                    $pesanan->status_pembayaran = 'Lunas';
                }

                /*
                 * Simpan status pengerjaan dan estimasi.
                 */
                $pesanan->status_pengerjaan = $statusBaru;
                $pesanan->estimasi_selesai = $estimasiBaru;

                /*
                 * Catat tanggal pengambilan otomatis.
                 */
                if (
                    $statusBaru === 'Sudah Diambil' &&
                    empty($pesanan->tanggal_pengambilan)
                ) {
                    $pesanan->tanggal_pengambilan = now();
                }

                $pesanan->save();

                /*
                 * Simpan riwayat perubahan status.
                 */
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

                return [
                    'status_lama' => $statusLama,
                    'status_baru' => $statusBaru,
                    'status_berubah' => $statusBerubah,
                    'estimasi_berubah' => $estimasiBerubah,
                    'estimasi_selesai' => $estimasiBaru,
                    'tanggal_pengambilan' => $pesanan->tanggal_pengambilan,
                ];
            });

        } catch (DomainException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );

        } catch (Throwable $e) {

            Log::error('Gagal memperbarui status pengerjaan.', [
                'id_pesanan' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Terjadi kesalahan saat memperbarui status pengerjaan.'
            );
        }

        /*
         * Ambil data terbaru untuk notifikasi WhatsApp.
         */
        $pesanan = Pesanan::with('user')
            ->findOrFail($id);

        $statusBaru = $hasil['status_baru'];
        $estimasiBaru = $hasil['estimasi_selesai'];

        $statusBerubah = $hasil['status_berubah'];
        $estimasiBerubah = $hasil['estimasi_berubah'];

        /*
         * Notifikasi Siap Diambil dan Sudah Diambil
         * hanya dikirim ketika status benar-benar berubah.
         *
         * Perubahan estimasi tidak mengirim ulang
         * notifikasi Siap Diambil atau Sudah Diambil.
         */
        $perluKirimNotifikasi = $statusBerubah;

        /*
         * Untuk status pengerjaan lainnya,
         * perubahan estimasi juga dapat memicu notifikasi.
         */
        if (
            !$perluKirimNotifikasi &&
            $estimasiBerubah &&
            !in_array($statusBaru, [
                'Siap Diambil',
                'Sudah Diambil',
            ], true)
        ) {
            $perluKirimNotifikasi = true;
        }

        // ==========================================
        // NOTIFIKASI WHATSAPP
        // ==========================================

        if ($perluKirimNotifikasi) {

            $pelanggan = $pesanan->user;

            if ($pelanggan && !empty($pelanggan->no_hp)) {

                $namaPelanggan = $pelanggan->nama
                    ?? $pelanggan->name
                    ?? 'Pelanggan';

                $pesan = '';

                /*
                 * PESANAN SIAP DIAMBIL
                 */
                if ($statusBaru === 'Siap Diambil') {

                    $totalHarga = (float) $pesanan->total_harga;

                    $totalTerbayar = (float) Pembayaran::where(
                        'id_pesanan',
                        $pesanan->id_pesanan
                    )
                        ->where('status_pembayaran', 'Berhasil')
                        ->sum('jumlah');

                    $sisaPembayaran = max(
                        0,
                        $totalHarga - $totalTerbayar
                    );

                    $sisa = number_format(
                        $sisaPembayaran,
                        0,
                        ',',
                        '.'
                    );

                    if ($totalHarga <= 0) {

                        $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                            . "Ada kabar baik dari JAITIN - Toko Jahit Lina! ✨\n\n"
                            . "Pesanan jahit Anda telah selesai dikerjakan dan siap diambil.\n\n"
                            . "Nomor pesanan: #{$pesanan->id_pesanan}\n\n"
                            . "Silakan hubungi admin JAITIN untuk konfirmasi total pembayaran sebelum melakukan pengambilan.\n\n"
                            . "Terima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. 💗";

                    } elseif ($sisaPembayaran > 0) {

                        $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                            . "Ada kabar baik dari JAITIN - Toko Jahit Lina! ✨\n\n"
                            . "Pesanan jahit Anda telah selesai dikerjakan dan siap diambil.\n\n"
                            . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                            . "Total harga: Rp"
                            . number_format($totalHarga, 0, ',', '.')
                            . "\n"
                            . "Total pembayaran berhasil: Rp"
                            . number_format($totalTerbayar, 0, ',', '.')
                            . "\n"
                            . "Sisa pelunasan: Rp{$sisa}\n\n"
                            . "Mohon selesaikan pembayaran sebesar Rp{$sisa} sebelum melakukan pengambilan pesanan.\n\n"
                            . "Terima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. 💗";

                    } else {

                        $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                            . "Ada kabar baik dari JAITIN - Toko Jahit Lina! ✨\n\n"
                            . "Pesanan jahit Anda telah selesai dikerjakan dan siap diambil.\n\n"
                            . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                            . "Total harga: Rp"
                            . number_format($totalHarga, 0, ',', '.')
                            . "\n"
                            . "Status pembayaran: LUNAS\n\n"
                            . "Silakan datang ke Toko Jahit Lina untuk mengambil pesanan Anda.\n\n"
                            . "Terima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. 💗";
                    }

                /*
                 * PESANAN SUDAH DIAMBIL
                 */
                } elseif ($statusBaru === 'Sudah Diambil') {

                    $tanggalPengambilan = $pesanan->tanggal_pengambilan
                        ? Carbon::parse($pesanan->tanggal_pengambilan)
                            ->format('d-m-Y H:i')
                        : now()->format('d-m-Y H:i');

                    $pesan = "Halo, {$namaPelanggan}! 👋\n\n"
                        . "Pesanan jahit Anda di JAITIN - Toko Jahit Lina telah tercatat sudah diambil. ✨\n\n"
                        . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                        . "Status pengerjaan: Sudah Diambil\n"
                        . "Status pembayaran: Lunas\n"
                        . "Tanggal pengambilan: {$tanggalPengambilan}\n\n"
                        . "Terima kasih telah mempercayakan kebutuhan jahit Anda kepada JAITIN. Semoga puas dengan hasil jahitan kami. 💗";

                /*
                 * PEMBARUAN STATUS PENGERJAAN LAINNYA
                 */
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

                /*
                 * Kirim WhatsApp melalui FonnteService.
                 */
                try {

                    $berhasil = $fonnte->send(
                        $pelanggan->no_hp,
                        $pesan
                    );

                    Log::info(
                        'NOTIFIKASI WHATSAPP STATUS PENGERJAAN',
                        [
                            'id_pesanan' => $pesanan->id_pesanan,
                            'status' => $statusBaru,
                            'nomor' => $pelanggan->no_hp,
                            'berhasil' => $berhasil,
                        ]
                    );

                    if (!$berhasil) {
                        Log::warning(
                            'Notifikasi WhatsApp tidak berhasil dikirim.',
                            [
                                'id_pesanan' => $pesanan->id_pesanan,
                                'status' => $statusBaru,
                            ]
                        );
                    }

                } catch (Throwable $e) {

                    Log::error(
                        'GAGAL MENGIRIM WHATSAPP STATUS PENGERJAAN',
                        [
                            'id_pesanan' => $pesanan->id_pesanan,
                            'pesan' => $e->getMessage(),
                        ]
                    );
                }

            } else {

                Log::warning(
                    'WhatsApp tidak dikirim karena data pelanggan atau nomor HP tidak tersedia.',
                    [
                        'id_pesanan' => $pesanan->id_pesanan,
                    ]
                );
            }
        }

        return redirect()
            ->route('karyawan.pengerjaan.index')
            ->with(
                'success',
                $statusBaru === 'Sudah Diambil'
                    ? 'Pesanan berhasil ditandai sudah diambil. Pembayaran telah lunas dan tanggal pengambilan otomatis tersimpan.'
                    : (
                        $statusBaru === 'Siap Diambil'
                            ? 'Pesanan berhasil ditandai siap diambil. Notifikasi WhatsApp telah diproses.'
                            : 'Status pengerjaan berhasil diperbarui dan riwayat berhasil disimpan.'
                    )
            );
    }
}