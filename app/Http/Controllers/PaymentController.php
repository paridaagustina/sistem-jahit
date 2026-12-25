<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;
use DomainException;

class PaymentController extends Controller
{
    /**
     * Membuat transaksi pembayaran DP atau pelunasan.
     */
    public function pay($id)
    {
        $user = Auth::user();

        $pesanan = Pesanan::where('id_pesanan', $id)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            return redirect()
                ->route('pelanggan.pembayaran.index')
                ->with('error', 'Konfigurasi pembayaran Midtrans belum tersedia.');
        }

        $transaksiId = 'JTN-' .
            $pesanan->id_pesanan . '-' .
            strtoupper(bin2hex(random_bytes(6)));

        try {
            /*
             * Buat transaksi Pending setelah memeriksa
             * kondisi pesanan dan pembayaran terbaru.
             */
            $hasilPembayaran = DB::transaction(function () use (
                $pesanan,
                $transaksiId
            ) {
                $pesananTerkunci = Pesanan::where(
                    'id_pesanan',
                    $pesanan->id_pesanan
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Gunakan harga terbaru dari pesanan yang terkunci.
                $totalHarga = (int) round(
                    (float) $pesananTerkunci->total_harga
                );

                if ($totalHarga <= 0) {
                    throw new DomainException(
                        'Total harga pesanan belum ditentukan admin.'
                    );
                }

                // Hitung seluruh pembayaran yang sudah berhasil.
                $totalTerbayar = (int) round(
                    (float) Pembayaran::where(
                        'id_pesanan',
                        $pesananTerkunci->id_pesanan
                    )
                        ->where('status_pembayaran', 'Berhasil')
                        ->sum('jumlah')
                );

                if ($totalTerbayar > $totalHarga) {
                    throw new DomainException(
                        'Total pembayaran melebihi harga pesanan. Silakan hubungi admin untuk pemeriksaan.'
                    );
                }

                $sisaPembayaran = $totalHarga - $totalTerbayar;

                if ($sisaPembayaran <= 0) {
                    throw new DomainException(
                        'Pesanan ini sudah lunas. Tidak ada tagihan yang perlu dibayar.'
                    );
                }

                /*
                 * Cegah transaksi pembayaran ganda
                 * selama masih ada transaksi Pending.
                 */
                $transaksiPending = Pembayaran::where(
                    'id_pesanan',
                    $pesananTerkunci->id_pesanan
                )
                    ->where('status_pembayaran', 'Pending')
                    ->exists();

                if ($transaksiPending) {
                    throw new DomainException(
                        'Masih terdapat transaksi pembayaran yang menunggu konfirmasi. Silakan selesaikan atau tunggu status transaksi sebelumnya.'
                    );
                }

                $statusProduksi = [
                    'Sedang Dipotong',
                    'Sedang Menjahit',
                    'Finishing',
                    'Quality Check',
                    'Siap Diambil',
                ];

                /*
                 * PEMBAYARAN DP
                 *
                 * DP dibayar ketika pesanan sudah mulai
                 * dikerjakan oleh karyawan.
                 */
                if ($totalTerbayar <= 0) {

                    if (!in_array(
                        $pesananTerkunci->status_pengerjaan,
                        $statusProduksi,
                        true
                    )) {
                        throw new DomainException(
                            'Pembayaran DP dapat dilakukan setelah pesanan mulai dikerjakan.'
                        );
                    }

                    $jumlahDP = (int) round(
                        (float) $pesananTerkunci->besaran_dp
                    );

                    if ($jumlahDP <= 0) {
                        throw new DomainException(
                            'Nominal DP belum ditentukan oleh admin.'
                        );
                    }

                    if ($jumlahDP > $totalHarga) {
                        throw new DomainException(
                            'Nominal DP melebihi total harga pesanan. Silakan hubungi admin.'
                        );
                    }

                    $jumlahBayar = min(
                        $jumlahDP,
                        $sisaPembayaran
                    );

                    $jenisPembayaran = 'DP';

                } else {

                    /*
                     * PEMBAYARAN PELUNASAN
                     *
                     * Pelunasan hanya dapat dilakukan
                     * setelah pakaian siap diambil.
                     */
                    if (
                        $pesananTerkunci->status_pengerjaan !== 'Siap Diambil'
                    ) {
                        throw new DomainException(
                            'Pelunasan dapat dilakukan setelah pesanan selesai dan siap diambil.'
                        );
                    }

                    $jumlahBayar = $sisaPembayaran;
                    $jenisPembayaran = 'Pelunasan';
                }

                if ($jumlahBayar <= 0) {
                    throw new DomainException(
                        'Nominal pembayaran tidak valid.'
                    );
                }

                // Simpan transaksi pembayaran dengan status Pending.
                $pembayaran = Pembayaran::create([
                    'id_pesanan' => $pesananTerkunci->id_pesanan,
                    'transaksi_id' => $transaksiId,
                    'jumlah' => $jumlahBayar,
                    'jenis_pembayaran' => $jenisPembayaran,
                    'tanggal_pembayaran' => now(),
                    'metode_pembayaran' => 'Midtrans',
                    'status_pembayaran' => 'Pending',
                ]);

                return [
                    'pesanan' => $pesananTerkunci,
                    'pembayaran' => $pembayaran,
                    'jumlah_bayar' => $jumlahBayar,
                    'jenis_pembayaran' => $jenisPembayaran,
                ];
            });

            $pesanan = $hasilPembayaran['pesanan'];
            $jumlahBayar = $hasilPembayaran['jumlah_bayar'];
            $jenisPembayaran = $hasilPembayaran['jenis_pembayaran'];

            /*
             * Konfigurasi Midtrans.
             */
            Config::$serverKey = $serverKey;
            Config::$isProduction = (bool) config(
                'services.midtrans.is_production',
                false
            );
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $namaPelanggan = $user->nama
                ?? $user->name
                ?? 'Pelanggan';

            $emailPelanggan = $user->email
                ?? 'customer@example.com';

            $nomorTelepon = $user->no_hp ?? '';

            $params = [
                'transaction_details' => [
                    'order_id' => $transaksiId,
                    'gross_amount' => $jumlahBayar,
                ],

                'item_details' => [
                    [
                        'id' => (string) $pesanan->id_pesanan,
                        'price' => $jumlahBayar,
                        'quantity' => 1,
                        'name' => $jenisPembayaran .
                            ' Pesanan JAITIN #' .
                            $pesanan->id_pesanan,
                    ],
                ],

                'customer_details' => [
                    'first_name' => $namaPelanggan,
                    'email' => $emailPelanggan,
                    'phone' => $nomorTelepon,
                ],

                'callbacks' => [
                    'finish' => route('pelanggan.pembayaran.index'),
                ],
            ];

            /*
             * Meminta Snap Token dari Midtrans.
             */
            $snapToken = Snap::getSnapToken($params);

            return view('pelanggan.pembayaran.bayar', [
                'pesanan' => $pesanan,
                'snapToken' => $snapToken,
                'jumlahBayar' => $jumlahBayar,
                'jenisPembayaran' => $jenisPembayaran,
            ]);

        } catch (DomainException $e) {

            return redirect()
                ->route('pelanggan.pembayaran.index')
                ->with('error', $e->getMessage());

        } catch (Throwable $e) {

            /*
             * Jika pembuatan Snap Token gagal, tandai transaksi
             * yang masih Pending sebagai Gagal agar tidak
             * terus mengunci pesanan.
             */
            Pembayaran::where('transaksi_id', $transaksiId)
                ->where('status_pembayaran', 'Pending')
                ->update([
                    'status_pembayaran' => 'Gagal',
                ]);

            report($e);

            return redirect()
                ->route('pelanggan.pembayaran.index')
                ->with(
                    'error',
                    'Terjadi kesalahan saat membuat transaksi pembayaran. Silakan coba kembali.'
                );
        }
    }
}