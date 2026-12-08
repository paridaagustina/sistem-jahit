<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ReferensiModel;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        ]);

        $validated['tanggal_pesan'] = now();

        $pesanan = Pesanan::create($validated);
        $pesanan->load('user');

        // Notifikasi pesanan baru kepada pelanggan.
        if ($pesanan->user && $pesanan->user->no_hp) {
            $nama = $pesanan->user->name
                ?? $pesanan->user->nama
                ?? 'Pelanggan';

            $pesan = "Halo, Kak! 👋\n\n"
    . "Terima kasih telah mempercayakan kebutuhan jahit Kakak kepada JAITIN - Toko Jahit Lina.\n\n"
    . "Pesanan Kakak berhasil kami terima dengan detail berikut:\n\n"
    . "Nomor pesanan: #{$pesanan->id_pesanan}\n"
    . "Jenis pakaian: {$pesanan->jenis_pakaian}\n"
    . "Jumlah: {$pesanan->jumlah}\n"
    . "Status pengerjaan: {$pesanan->status_pengerjaan}\n\n"
    . "Tim kami akan melakukan konfirmasi terkait harga dan proses pengerjaan pesanan Kakak.\n\n"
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
    | PERBARUI HARGA PESANAN ADMIN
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
        ], [
            'total_harga.required' => 'Total harga wajib diisi.',
            'total_harga.numeric' => 'Total harga harus berupa angka.',
            'total_harga.min' => 'Total harga tidak boleh kurang dari nol.',
        ]);

        $pesanan->total_harga = $validated['total_harga'];
        $pesanan->save();

        return redirect()
            ->route('admin.pesanan.index')
            ->with(
                'success',
                'Total harga pesanan berhasil diperbarui.'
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
            'required',
            'date',
            'after_or_equal:today',
        ],
    ]);

    // Ambil model yang dipilih dari katalog admin.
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

        // Simpan nama model katalog sebagai referensi pesanan.
        $validated['referensi_model'] = $modelTerpilih->nama_model;
        $validated['model_pakaian'] = $modelTerpilih->nama_model;

        // Sesuaikan jenis pakaian dengan kategori katalog.
        $kategori = strtolower(trim($modelTerpilih->kategori));

        if ($kategori === 'kebaya') {
            $validated['jenis_pakaian'] = 'Kebaya';
        } elseif ($kategori === 'dress') {
            $validated['jenis_pakaian'] = 'Dress';
        } elseif (in_array($kategori, [
            'perbaikan',
            'perbaikan pakaian',
            'permak',
        ])) {
            $validated['jenis_pakaian'] = 'Perbaikan Pakaian';
        }
    } else {
        $validated['referensi_model'] = null;
    }

    // Field ini hanya digunakan untuk memilih katalog,
    // bukan kolom pada tabel pesanan.
    unset($validated['model_katalog_id']);

    // Data otomatis pesanan pelanggan.
    $validated['id_user'] = Auth::user()->id_user;
    $validated['id_karyawan'] = null;
    $validated['tanggal_pesan'] = now();
    $validated['estimasi_selesai'] = null;
    $validated['total_harga'] = 0;
    $validated['besaran_dp'] = 0;
    $validated['status'] = 'Menunggu Diproses';
    $validated['status_pembayaran'] = 'Belum Dibayar';
    $validated['status_pengerjaan'] = 'Menunggu Produksi';

    $pesanan = Pesanan::create($validated);
    $pesanan->load('user');

    // Kirim notifikasi WhatsApp.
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