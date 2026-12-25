<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ReferensiModel;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pesanan = Pesanan::with(['user', 'karyawan'])
            ->orderByDesc('tanggal_pesan')
            ->get();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.pesanan.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, FonnteService $fonnte)
    {
        $validated = $request->validate([
            'id_user' => [
                'required',
                'integer',
                'exists:users,id_user',
            ],
            'id_karyawan' => [
                'nullable',
                'integer',
                'exists:users,id_user',
            ],
            'jenis_pakaian' => [
                'required',
                'string',
                'max:100',
            ],
            'model_pakaian' => [
                'nullable',
                'string',
                'max:255',
            ],
            'referensi_model' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ukuran' => [
                'nullable',
                'string',
            ],
            'catatan' => [
                'nullable',
                'string',
            ],
            'jumlah' => [
                'required',
                'integer',
                'min:1',
            ],
            'tanggal_harapan' => [
                'nullable',
                'date',
            ],
            'estimasi_selesai' => [
                'nullable',
                'date',
            ],
            'status' => [
                'required',
                'string',
                'max:50',
            ],
            'total_harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'besaran_dp' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:total_harga',
            ],
            'status_pembayaran' => [
                'required',
                'string',
                'max:255',
            ],
            'status_pengerjaan' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'besaran_dp.lte' => 'Besaran DP tidak boleh melebihi total harga pesanan.',
        ]);

        $validated['besaran_dp'] = $validated['besaran_dp'] ?? 0;
        $validated['tanggal_pesan'] = now();

        $pesanan = Pesanan::create($validated);
        $pesanan->load('user');

        if ($pesanan->user && $pesanan->user->no_hp) {
            $pesan = "Halo, Kak! 👋\n\n"
                . "Terima kasih telah mempercayakan kebutuhan jahit Kakak kepada JAITIN - Toko Jahit Lina.\n\n"
                . "Pesanan Kakak berhasil kami terima dengan detail berikut:\n\n"
                . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                . "Jenis pakaian: {$pesanan->jenis_pakaian}\n"
                . "Jumlah: {$pesanan->jumlah}\n"
                . "Status pengerjaan: {$pesanan->status_pengerjaan}\n\n"
                . "Tim kami akan memberikan informasi harga dan pembayaran sesuai proses pengerjaan pesanan.\n\n"
                . "Terima kasih telah memilih JAITIN. 💗";

            $fonnte->send($pesanan->user->no_hp, $pesan);
        }

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT HARGA PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $pesanan = Pesanan::with(['user', 'karyawan'])
            ->findOrFail($id);

        return view('admin.pesanan.edit', compact('pesanan'));
    }

    /*
    |--------------------------------------------------------------------------
    | PERBARUI TOTAL HARGA DAN DP PESANAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'total_harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'besaran_dp' => [
                'required',
                'numeric',
                'min:0',
                'lte:total_harga',
            ],
        ], [
            'total_harga.required' => 'Total harga wajib diisi.',
            'total_harga.numeric' => 'Total harga harus berupa angka.',
            'total_harga.min' => 'Total harga tidak boleh kurang dari nol.',

            'besaran_dp.required' => 'Besaran DP wajib diisi.',
            'besaran_dp.numeric' => 'Besaran DP harus berupa angka.',
            'besaran_dp.min' => 'Besaran DP tidak boleh kurang dari nol.',
            'besaran_dp.lte' => 'Besaran DP tidak boleh melebihi total harga pesanan.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | CEK TOTAL PEMBAYARAN YANG SUDAH BERHASIL
        |--------------------------------------------------------------------------
        |
        | Jika harga diperbarui, pastikan tidak lebih kecil daripada
        | pembayaran yang sudah berhasil diterima.
        |
        */

        $totalTerbayar = $pesanan->totalPembayaranBerhasil();

        if ((float) $validated['total_harga'] < (float) $totalTerbayar) {
            throw ValidationException::withMessages([
                'total_harga' => 'Total harga tidak boleh lebih kecil daripada jumlah pembayaran yang sudah berhasil diterima.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN TOTAL HARGA DAN DP
        |--------------------------------------------------------------------------
        */

        $pesanan->total_harga = $validated['total_harga'];
        $pesanan->besaran_dp = $validated['besaran_dp'];

        /*
        |--------------------------------------------------------------------------
        | PERBARUI STATUS PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        if ((float) $totalTerbayar >= (float) $validated['total_harga']
            && (float) $validated['total_harga'] > 0) {
            $pesanan->status_pembayaran = 'Lunas';
        } elseif ((float) $totalTerbayar > 0) {
            $pesanan->status_pembayaran = 'DP Dibayar';
        } else {
            $pesanan->status_pembayaran = 'Belum Dibayar';
        }

        $pesanan->save();

        return redirect()
            ->route('admin.pesanan.index')
            ->with(
                'success',
                'Total harga dan besaran DP pesanan berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->delete();

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM PESAN JASA JAHIT PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function createPelanggan()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'pelanggan') {
            abort(403, 'Halaman ini hanya dapat diakses pelanggan.');
        }

        $referensiModel = ReferensiModel::query()
            ->where('aktif', true)
            ->orderBy('kategori')
            ->orderBy('jenis_model')
            ->orderBy('nama_model')
            ->get();

        return view('pelanggan.pesanan.create', [
            'referensiModel' => $referensiModel,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PESANAN PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function storePelanggan(
        Request $request,
        FonnteService $fonnte
    ) {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'pelanggan') {
            abort(403, 'Hanya pelanggan yang dapat membuat pesanan.');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA PESANAN
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'jenis_pakaian' => [
                'required',
                'string',
                'max:100',
            ],
            'model_pakaian' => [
                'nullable',
                'string',
                'max:255',
            ],
            'model_katalog_id' => [
                'nullable',
                'integer',
                'exists:referensi_models,id',
            ],

            'ukuran' => [
                'required',
                'array',
            ],
            'ukuran.lingkar_dada' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ukuran.lingkar_pinggang' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ukuran.lingkar_pinggul' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ukuran.lebar_bahu' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ukuran.panjang_baju' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ukuran.panjang_lengan' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'ukuran.panjang_rok_celana' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'catatan' => [
                'nullable',
                'string',
            ],
            'jumlah' => [
                'required',
                'integer',
                'min:1',
            ],
            'tanggal_harapan' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
        ], [
            'ukuran.required' => 'Detail ukuran wajib diisi.',
            'ukuran.array' => 'Format ukuran tidak valid.',
            'ukuran.*.numeric' => 'Ukuran harus berupa angka.',
            'ukuran.*.min' => 'Ukuran tidak boleh kurang dari nol.',
            'tanggal_harapan.after_or_equal' => 'Tanggal yang diharapkan tidak boleh sebelum hari ini.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL MODEL KATALOG
        |--------------------------------------------------------------------------
        */

        $modelTerpilih = null;

        if (!empty($validated['model_katalog_id'])) {
            $modelTerpilih = ReferensiModel::query()
                ->where('id', $validated['model_katalog_id'])
                ->where('aktif', true)
                ->first();

            if (!$modelTerpilih) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'model_katalog_id' =>
                            'Model tidak tersedia atau sudah tidak aktif. Silakan pilih model lain.',
                    ]);
            }

            $validated['referensi_model'] = $modelTerpilih->nama_model;
            $validated['model_pakaian'] = $modelTerpilih->nama_model;

            $kategori = strtolower(trim($modelTerpilih->kategori));

            if ($kategori === 'kebaya') {
                $validated['jenis_pakaian'] = 'Kebaya';
            } elseif ($kategori === 'dress') {
                $validated['jenis_pakaian'] = 'Dress';
            } elseif (in_array($kategori, [
                'perbaikan',
                'perbaikan pakaian',
                'permak',
            ], true)) {
                $validated['jenis_pakaian'] = 'Perbaikan Pakaian';
            } elseif ($kategori === 'pakaian') {
                $validated['jenis_pakaian'] = 'Pakaian';
            }
        } else {
            $validated['referensi_model'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | SUSUN DETAIL UKURAN
        |--------------------------------------------------------------------------
        */

        $labelUkuran = [
            'lingkar_dada' => 'Lingkar Dada',
            'lingkar_pinggang' => 'Lingkar Pinggang',
            'lingkar_pinggul' => 'Lingkar Pinggul',
            'lebar_bahu' => 'Lebar Bahu',
            'panjang_baju' => 'Panjang Baju',
            'panjang_lengan' => 'Panjang Lengan',
            'panjang_rok_celana' => 'Panjang Rok/Celana',
        ];

        $detailUkuran = [];

        foreach ($labelUkuran as $key => $label) {
            $nilai = $validated['ukuran'][$key] ?? null;

            if ($nilai !== null && $nilai !== '') {
                $detailUkuran[] = $label . ': ' . $nilai . ' cm';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN MINIMAL SATU UKURAN DIISI
        |--------------------------------------------------------------------------
        */

        if (empty($detailUkuran)) {
            return back()
                ->withInput()
                ->withErrors([
                    'ukuran' => 'Minimal satu detail ukuran harus diisi.',
                ]);
        }

        $validated['ukuran'] = implode("\n", $detailUkuran);

        /*
        |--------------------------------------------------------------------------
        | DATA OTOMATIS PESANAN
        |--------------------------------------------------------------------------
        */

        unset($validated['model_katalog_id']);

        $validated['id_user'] = Auth::user()->id_user;
        $validated['id_karyawan'] = null;
        $validated['tanggal_pesan'] = now();
        $validated['estimasi_selesai'] = null;

        // Harga dan DP ditentukan oleh admin.
        $validated['total_harga'] = 0;
        $validated['besaran_dp'] = 0;

        // Pelanggan belum melakukan pembayaran saat membuat pesanan.
        $validated['status'] = 'Menunggu Diproses';
        $validated['status_pembayaran'] = 'Belum Dibayar';
        $validated['status_pengerjaan'] = 'Menunggu Produksi';

        /*
        |--------------------------------------------------------------------------
        | SIMPAN PESANAN
        |--------------------------------------------------------------------------
        */

        $pesanan = Pesanan::create($validated);
        $pesanan->load('user');

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI WHATSAPP
        |--------------------------------------------------------------------------
        */

        if ($pesanan->user && $pesanan->user->no_hp) {
            $nama = $pesanan->user->name
                ?? $pesanan->user->nama
                ?? 'Pelanggan';

            $pesan = "Halo {$nama},\n\n"
                . "Pesanan jahit kamu berhasil dikirim ke JAITIN.\n\n"
                . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
                . "Jenis pakaian: {$pesanan->jenis_pakaian}\n"
                . "Model pakaian: " . ($pesanan->model_pakaian ?: '-') . "\n"
                . "Jumlah: {$pesanan->jumlah}\n"
                . "Status: Menunggu Produksi\n\n"
                . "Admin akan mengonfirmasi pesanan dan harga kamu. "
                . "Informasi pembayaran DP akan diberikan ketika pesanan mulai dikerjakan.\n\n"
                . "Terima kasih telah menggunakan JAITIN.";

            $fonnte->send($pesanan->user->no_hp, $pesan);
        }

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Pesanan berhasil dikirim. Silakan menunggu konfirmasi dari admin.'
            );
    }
}