<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransWebhookController extends Controller
{
    /**
     * Menerima dan memproses notifikasi pembayaran dari Midtrans.
     */
    public function handle(Request $request)
    {
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        Log::info('Midtrans webhook diterima.', [
            'order_id' => $orderId,
            'transaction_status' => $request->input('transaction_status'),
        ]);

        if (
            empty($orderId) ||
            empty($statusCode) ||
            $grossAmount === null ||
            empty($signatureKey)
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            Log::error('Server Key Midtrans belum dikonfigurasi.');

            return response()->json([
                'message' => 'Konfigurasi pembayaran tidak tersedia.',
            ], 500);
        }

        /*
         * Validasi signature dari Midtrans.
         */
        $expectedSignature = hash(
            'sha512',
            $orderId .
            $statusCode .
            $grossAmount .
            $serverKey
        );

        if (!hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Signature Midtrans tidak valid.', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        /*
         * Menentukan status pembayaran berdasarkan
         * notifikasi yang dikirimkan oleh Midtrans.
         */
        $statusPembayaran = null;

        if ($transactionStatus === 'settlement') {

            $statusPembayaran = 'Berhasil';

        } elseif ($transactionStatus === 'capture') {

            if ($fraudStatus === 'accept') {
                $statusPembayaran = 'Berhasil';

            } elseif ($fraudStatus === 'challenge') {
                $statusPembayaran = 'Pending';

            } elseif ($fraudStatus === 'deny') {
                $statusPembayaran = 'Gagal';
            }

        } elseif ($transactionStatus === 'pending') {

            $statusPembayaran = 'Pending';

        } elseif (in_array($transactionStatus, [
            'deny',
            'cancel',
            'expire',
            'failure',
        ], true)) {

            $statusPembayaran = 'Gagal';

        } elseif ($transactionStatus === 'refund') {

            $statusPembayaran = 'Refund';

        } elseif ($transactionStatus === 'partial_refund') {

            /*
             * Refund sebagian belum dapat dihitung otomatis
             * karena tabel pembayaran belum memiliki kolom
             * khusus untuk nominal pengembalian dana.
             */
            Log::warning(
                'Notifikasi partial refund diterima dan perlu pemeriksaan admin.',
                [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ]
            );

            return response()->json([
                'message' => 'Partial refund diterima dan menunggu pemeriksaan admin.',
            ]);
        }

        /*
         * Status yang belum dikenali tidak mengubah transaksi.
         */
        if ($statusPembayaran === null) {
            Log::info('Status transaksi Midtrans tidak mengubah pembayaran.', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
            ]);

            return response()->json([
                'message' => 'Notifikasi diterima.',
            ]);
        }

        try {
            $hasil = DB::transaction(function () use (
                $orderId,
                $grossAmount,
                $statusPembayaran
            ) {

                /*
                 * Kunci transaksi pembayaran agar notifikasi
                 * yang datang bersamaan tidak memproses
                 * transaksi yang sama secara bersamaan.
                 */
                $pembayaran = Pembayaran::where(
                    'transaksi_id',
                    $orderId
                )
                    ->lockForUpdate()
                    ->first();

                if (!$pembayaran) {
                    Log::warning(
                        'Transaksi pembayaran tidak ditemukan.',
                        [
                            'order_id' => $orderId,
                        ]
                    );

                    return [
                        'found' => false,
                        'invalid_amount' => false,
                        'newly_successful' => false,
                    ];
                }

                /*
                 * Cocokkan nominal transaksi Midtrans
                 * dengan nominal yang tersimpan di database.
                 */
                $nominalDatabase = number_format(
                    (float) $pembayaran->jumlah,
                    2,
                    '.',
                    ''
                );

                $nominalMidtrans = number_format(
                    (float) $grossAmount,
                    2,
                    '.',
                    ''
                );

                if ($nominalDatabase !== $nominalMidtrans) {
                    Log::warning(
                        'Nominal webhook berbeda dengan database.',
                        [
                            'order_id' => $orderId,
                            'nominal_database' => $nominalDatabase,
                            'nominal_midtrans' => $nominalMidtrans,
                        ]
                    );

                    return [
                        'found' => true,
                        'invalid_amount' => true,
                        'newly_successful' => false,
                    ];
                }

                $statusSebelumnya = $pembayaran->status_pembayaran;

                /*
                 * Menentukan status terbaru tanpa membiarkan
                 * notifikasi lama mengubah status secara keliru.
                 */
                $statusBaru = $statusSebelumnya;

                if ($statusPembayaran === 'Berhasil') {

                    /*
                     * Pembayaran yang sudah Refund tidak boleh
                     * berubah kembali menjadi Berhasil.
                     */
                    if ($statusSebelumnya !== 'Refund') {
                        $statusBaru = 'Berhasil';
                    }

                } elseif ($statusPembayaran === 'Refund') {

                    $statusBaru = 'Refund';

                } elseif ($statusPembayaran === 'Gagal') {

                    /*
                     * Status Gagal hanya boleh diterapkan
                     * jika transaksi masih Pending atau Gagal.
                     */
                    if (in_array($statusSebelumnya, [
                        'Pending',
                        'Gagal',
                    ], true)) {
                        $statusBaru = 'Gagal';
                    }

                } elseif ($statusPembayaran === 'Pending') {

                    /*
                     * Notifikasi Pending tidak boleh
                     * menurunkan status Berhasil atau Gagal.
                     */
                    if ($statusSebelumnya === 'Pending') {
                        $statusBaru = 'Pending';
                    }
                }

                $sebelumnyaBerhasil =
                    $statusSebelumnya === 'Berhasil';

                $pembayaran->status_pembayaran = $statusBaru;

                /*
                 * Simpan tanggal pembayaran ketika transaksi
                 * pertama kali berubah menjadi Berhasil.
                 */
                if (
                    $statusBaru === 'Berhasil' &&
                    !$sebelumnyaBerhasil
                ) {
                    $pembayaran->tanggal_pembayaran = now();
                }

                $pembayaran->save();

                /*
                 * Kunci pesanan dan hitung ulang total
                 * seluruh pembayaran yang benar-benar berhasil.
                 */
                $pesanan = Pesanan::where(
                    'id_pesanan',
                    $pembayaran->id_pesanan
                )
                    ->lockForUpdate()
                    ->first();

                if ($pesanan) {

                    $totalTerbayar = (float) Pembayaran::where(
                        'id_pesanan',
                        $pesanan->id_pesanan
                    )
                        ->where('status_pembayaran', 'Berhasil')
                        ->sum('jumlah');

                    $totalHarga = (float) $pesanan->total_harga;

                    if ($totalHarga > 0) {

                        if ($totalTerbayar >= $totalHarga) {

                            $pesanan->status_pembayaran = 'Lunas';

                            if ($totalTerbayar > $totalHarga) {
                                Log::warning(
                                    'Pembayaran pesanan melebihi total harga.',
                                    [
                                        'id_pesanan' => $pesanan->id_pesanan,
                                        'total_harga' => $totalHarga,
                                        'total_terbayar' => $totalTerbayar,
                                    ]
                                );
                            }

                        } elseif ($totalTerbayar > 0) {

                            $pesanan->status_pembayaran = 'DP Dibayar';

                        } else {

                            $pesanan->status_pembayaran = 'Belum Dibayar';
                        }

                        $pesanan->save();
                    }
                }

                return [
                    'found' => true,
                    'invalid_amount' => false,
                    'newly_successful' =>
                        $statusBaru === 'Berhasil' &&
                        !$sebelumnyaBerhasil,
                ];
            });

            if (!$hasil['found']) {
                return response()->json([
                    'message' => 'Transaksi tidak ditemukan.',
                ], 404);
            }

            if ($hasil['invalid_amount']) {
                return response()->json([
                    'message' => 'Nominal pembayaran tidak sesuai.',
                ], 422);
            }

            /*
             * WhatsApp dikirim ketika pembayaran pertama kali
             * berubah menjadi Berhasil.
             */
            if ($hasil['newly_successful']) {
                $this->kirimWhatsApp($orderId);
            }

            return response()->json([
                'message' => 'Notifikasi berhasil diproses.',
            ]);

        } catch (Throwable $e) {

            Log::error('Gagal memproses webhook Midtrans.', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses pembayaran.',
            ], 500);
        }
    }

    /**
     * Mengirim WhatsApp setelah pembayaran berhasil.
     */
    private function kirimWhatsApp(string $transaksiId): bool
    {
        try {
            $pembayaran = Pembayaran::with('pesanan.user')
                ->where('transaksi_id', $transaksiId)
                ->where('status_pembayaran', 'Berhasil')
                ->first();

            if (!$pembayaran || !$pembayaran->pesanan) {
                return false;
            }

            $pesanan = $pembayaran->pesanan;
            $pelanggan = $pesanan->user;

            if (!$pelanggan || empty($pelanggan->no_hp)) {
                Log::warning(
                    'Nomor WhatsApp pelanggan tidak tersedia.',
                    [
                        'id_pesanan' => $pesanan->id_pesanan,
                    ]
                );

                return false;
            }

            $nomor = $this->formatNomorWhatsApp(
                $pelanggan->no_hp
            );

            if (!$nomor) {
                Log::warning('Format nomor WhatsApp tidak valid.', [
                    'id_pesanan' => $pesanan->id_pesanan,
                ]);

                return false;
            }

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

            $nama = $pelanggan->nama
                ?? $pelanggan->name
                ?? 'Pelanggan';

            $jumlah = number_format(
                (float) $pembayaran->jumlah,
                0,
                ',',
                '.'
            );

            $sisa = number_format(
                $sisaPembayaran,
                0,
                ',',
                '.'
            );

            $total = number_format(
                $totalHarga,
                0,
                ',',
                '.'
            );

            /*
             * Jika seluruh tagihan sudah terpenuhi.
             */
            if ($sisaPembayaran <= 0 && $totalHarga > 0) {

                $pesan = "Halo {$nama}, pembayaran pesanan JAITIN "
                    . "#{$pesanan->id_pesanan} sebesar Rp{$jumlah} "
                    . "telah berhasil diterima.\n\n"
                    . "Total pembayaran sebesar Rp{$total} "
                    . "telah terpenuhi. Status pembayaran pesanan "
                    . "Anda sekarang LUNAS.\n\n"
                    . "Silakan melakukan pengambilan pesanan. "
                    . "Terima kasih telah menggunakan jasa JAITIN.";

            } elseif ($pembayaran->jenis_pembayaran === 'DP') {

                /*
                 * Jika pembayaran yang berhasil adalah DP.
                 */
                $pesan = "Halo {$nama}, pembayaran DP pesanan "
                    . "JAITIN #{$pesanan->id_pesanan} sebesar Rp{$jumlah} "
                    . "telah berhasil diterima.\n\n"
                    . "Sisa pembayaran pesanan Anda adalah Rp{$sisa}. "
                    . "Pelunasan dilakukan setelah pakaian selesai "
                    . "dan siap diambil.\n\n"
                    . "Terima kasih telah menggunakan jasa JAITIN.";

            } else {

                /*
                 * Jika pembayaran yang berhasil adalah pelunasan.
                 */
                $pesan = "Halo {$nama}, pembayaran pelunasan pesanan "
                    . "JAITIN #{$pesanan->id_pesanan} sebesar Rp{$jumlah} "
                    . "telah berhasil diterima.\n\n"
                    . "Sisa tagihan Anda saat ini Rp{$sisa}. "
                    . "Silakan selesaikan pembayaran sebelum pengambilan.";
            }

            return $this->kirimPesanFonnte($nomor, $pesan);

        } catch (Throwable $e) {

            Log::error('Gagal mengirim WhatsApp pembayaran.', [
                'transaksi_id' => $transaksiId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Mengirim ulang notifikasi pembayaran untuk pesanan.
     * Route ini harus dibatasi untuk admin.
     */
    public function kirimUlangWhatsApp($orderId)
    {
        $pembayaran = Pembayaran::with('pesanan')
            ->where('id_pesanan', $orderId)
            ->where('status_pembayaran', 'Berhasil')
            ->latest('tanggal_pembayaran')
            ->first();

        if (!$pembayaran) {
            return back()->with(
                'error',
                'Tidak ditemukan pembayaran berhasil untuk pesanan tersebut.'
            );
        }

        $berhasil = $this->kirimWhatsApp(
            $pembayaran->transaksi_id
        );

        if (!$berhasil) {
            return back()->with(
                'error',
                'WhatsApp belum berhasil dikirim. Periksa nomor pelanggan, token Fonnte, dan koneksi internet.'
            );
        }

        return back()->with(
            'success',
            'Notifikasi WhatsApp berhasil dikirim ulang.'
        );
    }

    /**
     * Normalisasi nomor WhatsApp Indonesia.
     */
    private function formatNomorWhatsApp(string $nomor): ?string
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (!$nomor) {
            return null;
        }

        if (str_starts_with($nomor, '0')) {

            $nomor = '62' . substr($nomor, 1);

        } elseif (str_starts_with($nomor, '8')) {

            $nomor = '62' . $nomor;
        }

        return $nomor;
    }

    /**
     * Mengirim pesan melalui Fonnte.
     */
    private function kirimPesanFonnte(
        string $nomor,
        string $pesan
    ): bool {
        $token = config('services.fonnte.token');

        if (!$token) {
            Log::warning('Token Fonnte belum dikonfigurasi.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->asForm()
                ->timeout(30)
                ->post(
                    'https://api.fonnte.com/send',
                    [
                        'target' => $nomor,
                        'message' => $pesan,
                    ]
                );

            if (!$response->successful()) {

                Log::error('Fonnte gagal mengirim pesan.', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return false;
            }

            $hasil = $response->json();

            if (
                is_array($hasil) &&
                array_key_exists('status', $hasil) &&
                $hasil['status'] !== true
            ) {
                Log::error('Fonnte menolak pengiriman pesan.', [
                    'response' => $hasil,
                ]);

                return false;
            }

            Log::info('Notifikasi WhatsApp pembayaran berhasil diproses.', [
                'nomor' => $nomor,
                'response' => $hasil,
            ]);

            return true;

        } catch (Throwable $e) {

            Log::error('Terjadi kesalahan saat menghubungi Fonnte.', [
                'nomor' => $nomor,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}