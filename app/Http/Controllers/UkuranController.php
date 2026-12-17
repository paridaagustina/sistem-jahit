<?php

namespace App\Http\Controllers;

use App\Models\Ukuran;
use App\Models\UkuranRiwayat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class UkuranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KOLOM UKURAN
    |--------------------------------------------------------------------------
    */

    private function kolomUkuran(): array
    {
        return [
            'panjang_baju',
            'lebar_bahu',
            'lingkar_dada',
            'lingkar_pinggang',
            'lingkar_lengan',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MENGAMBIL DATA UKURAN
    |--------------------------------------------------------------------------
    */

    private function dataUkuran(array $data): array
    {
        $hasil = [];

        foreach ($this->kolomUkuran() as $kolom) {
            $hasil[$kolom] = $data[$kolom] ?? null;
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN RIWAYAT PERUBAHAN
    |--------------------------------------------------------------------------
    */

    private function simpanRiwayat(
        Ukuran $ukuran,
        string $aksi,
        ?array $sebelum,
        ?array $sesudah
    ): void {
        UkuranRiwayat::create([
            'id_ukuran' => $ukuran->id_ukuran,
            'id_user' => Auth::user()->id_user,
            'aksi' => $aksi,
            'data_sebelum' => $sebelum,
            'data_sesudah' => $sesudah,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MEMERIKSA KELENGKAPAN UKURAN
    |--------------------------------------------------------------------------
    */

    private function tidakAdaUkuran(array $data): bool
    {
        foreach ($this->kolomUkuran() as $kolom) {
            if (
                isset($data[$kolom]) &&
                $data[$kolom] !== '' &&
                (float) $data[$kolom] > 0
            ) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA UKURAN KARYAWAN
    |--------------------------------------------------------------------------
    */

    private function validasiUkuran(Request $request): array
    {
        return $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'panjang_baju' => 'nullable|numeric|gt:0|max:500',
            'lebar_bahu' => 'nullable|numeric|gt:0|max:200',
            'lingkar_dada' => 'nullable|numeric|gt:0|max:300',
            'lingkar_pinggang' => 'nullable|numeric|gt:0|max:300',
            'lingkar_lengan' => 'nullable|numeric|gt:0|max:200',
            'tanggal' => 'required|date',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DATA UKURAN KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('nama')
            ->get();

        $ukuran = Ukuran::with([
            'user',
            'riwayat',
        ])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view(
            'karyawan.ukuran.index',
            compact('pelanggan', 'ukuran')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH UKURAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('nama')
            ->get();

        return view(
            'karyawan.ukuran.create',
            compact('pelanggan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN UKURAN BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $this->validasiUkuran($request);

        if ($this->tidakAdaUkuran($validated)) {
            return back()
                ->withInput()
                ->withErrors([
                    'panjang_baju' => 'Isi minimal satu ukuran tubuh.',
                ]);
        }

        $validated['tanggal_diperbarui'] = now();

        $ukuran = Ukuran::create($validated);

        $this->simpanRiwayat(
            $ukuran,
            'Ditambahkan',
            null,
            $this->dataUkuran($validated)
        );

        return redirect()
            ->route('karyawan.ukuran.index')
            ->with('success', 'Data ukuran berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT UKURAN
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $ukuran = Ukuran::with('user')
            ->where('id_ukuran', $id)
            ->firstOrFail();

        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('nama')
            ->get();

        return view(
            'karyawan.ukuran.edit',
            compact('ukuran', 'pelanggan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE UKURAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $ukuran = Ukuran::where('id_ukuran', $id)
            ->firstOrFail();

        $validated = $this->validasiUkuran($request);

        if ($this->tidakAdaUkuran($validated)) {
            return back()
                ->withInput()
                ->withErrors([
                    'panjang_baju' => 'Isi minimal satu ukuran tubuh.',
                ]);
        }

        // Simpan data lama sebelum diperbarui.
        $sebelum = $this->dataUkuran($ukuran->toArray());

        // Ambil data ukuran terbaru dari form.
        $sesudah = $this->dataUkuran($validated);

        $tanggalLama = $ukuran->tanggal
            ? $ukuran->tanggal->format('Y-m-d')
            : null;

        $berubah =
            $ukuran->id_user != $validated['id_user'] ||
            $sebelum != $sesudah ||
            $tanggalLama != $validated['tanggal'];

        $validated['tanggal_diperbarui'] = now();

        $ukuran->update($validated);

        // Catat riwayat jika terdapat perubahan.
        if ($berubah) {
            $this->simpanRiwayat(
                $ukuran,
                'Diperbarui',
                $sebelum,
                $sesudah
            );
        }

        return redirect()
            ->route('karyawan.ukuran.index')
            ->with('success', 'Data ukuran berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL UKURAN PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $ukuran = Ukuran::with([
            'user',
            'riwayat.user',
        ])
            ->where('id_ukuran', $id)
            ->firstOrFail();

        return view(
            'karyawan.ukuran.show',
            compact('ukuran')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PERUBAHAN UKURAN
    |--------------------------------------------------------------------------
    */

    public function riwayat($id)
    {
        $ukuran = Ukuran::with('user')
            ->where('id_ukuran', $id)
            ->firstOrFail();

        $riwayat = $ukuran->riwayat()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view(
            'karyawan.ukuran.riwayat',
            compact('ukuran', 'riwayat')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function exportExcel()
    {
        $ukuran = Ukuran::with([
            'user',
            'riwayat',
        ])
            ->orderBy('tanggal', 'desc')
            ->get();

        $namaFile = 'data-ukuran-pelanggan-'
            . now()->format('Ymd-His')
            . '.csv';

        return response()->streamDownload(function () use ($ukuran) {

            $output = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'No',
                'Nama Pelanggan',
                'Panjang Baju (cm)',
                'Lebar Bahu (cm)',
                'Lingkar Dada (cm)',
                'Lingkar Pinggang (cm)',
                'Lingkar Lengan (cm)',
                'Tanggal Pengukuran',
                'Terakhir Diperbarui',
                'Status',
            ], ';');

            foreach ($ukuran as $index => $item) {

                $lengkap = collect($this->kolomUkuran())
                    ->every(function ($kolom) use ($item) {
                        return $item->{$kolom} !== null
                            && $item->{$kolom} !== '';
                    });

                fputcsv($output, [
                    $index + 1,
                    $item->user->nama ?? '-',
                    $item->panjang_baju,
                    $item->lebar_bahu,
                    $item->lingkar_dada,
                    $item->lingkar_pinggang,
                    $item->lingkar_lengan,
                    $item->tanggal?->format('d/m/Y') ?? '-',
                    $item->tanggal_diperbarui?->format('d/m/Y H:i') ?? '-',
                    $lengkap ? 'Lengkap' : 'Belum Lengkap',
                ], ';');
            }

            fclose($output);

        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function exportPdf()
    {
        $ukuran = Ukuran::with([
            'user',
            'riwayat',
        ])
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'karyawan.ukuran.pdf',
            compact('ukuran')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-ukuran-pelanggan-'
            . now()->format('Ymd-His')
            . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UKURAN SAYA - PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function indexPelanggan()
    {
        $this->pastikanPelanggan();

        $ukuran = Ukuran::where(
            'id_user',
            Auth::user()->id_user
        )
            ->orderBy('tanggal', 'desc')
            ->get();

        return view(
            'pelanggan.ukuran.index',
            compact('ukuran')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN UKURAN OLEH PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function storePelanggan(Request $request)
    {
        $this->pastikanPelanggan();

        $validated = $request->validate([
            'panjang_baju' => 'nullable|numeric|gt:0|max:500',
            'lebar_bahu' => 'nullable|numeric|gt:0|max:200',
            'lingkar_dada' => 'nullable|numeric|gt:0|max:300',
            'lingkar_pinggang' => 'nullable|numeric|gt:0|max:300',
            'lingkar_lengan' => 'nullable|numeric|gt:0|max:200',
            'tanggal' => 'required|date',
        ]);

        if ($this->tidakAdaUkuran($validated)) {
            return back()
                ->withInput()
                ->withErrors([
                    'panjang_baju' => 'Isi minimal satu ukuran tubuh.',
                ]);
        }

        $validated['id_user'] = Auth::user()->id_user;
        $validated['tanggal_diperbarui'] = now();

        $ukuran = Ukuran::create($validated);

        $this->simpanRiwayat(
            $ukuran,
            'Ditambahkan oleh pelanggan',
            null,
            $this->dataUkuran($validated)
        );

        return redirect()
            ->route('pelanggan.ukuran.index')
            ->with('success', 'Ukuran berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE UKURAN OLEH PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function updatePelanggan(Request $request, $id)
    {
        $this->pastikanPelanggan();

        $ukuran = Ukuran::where('id_ukuran', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        $validated = $request->validate([
            'panjang_baju' => 'nullable|numeric|gt:0|max:500',
            'lebar_bahu' => 'nullable|numeric|gt:0|max:200',
            'lingkar_dada' => 'nullable|numeric|gt:0|max:300',
            'lingkar_pinggang' => 'nullable|numeric|gt:0|max:300',
            'lingkar_lengan' => 'nullable|numeric|gt:0|max:200',
            'tanggal' => 'required|date',
        ]);

        if ($this->tidakAdaUkuran($validated)) {
            return back()
                ->withInput()
                ->withErrors([
                    'panjang_baju' => 'Isi minimal satu ukuran tubuh.',
                ]);
        }

        $sebelum = $this->dataUkuran($ukuran->toArray());
        $sesudah = $this->dataUkuran($validated);

        $tanggalLama = $ukuran->tanggal
            ? $ukuran->tanggal->format('Y-m-d')
            : null;

        $berubah =
            $sebelum != $sesudah ||
            $tanggalLama != $validated['tanggal'];

        $validated['tanggal_diperbarui'] = now();

        $ukuran->update($validated);

        if ($berubah) {
            $this->simpanRiwayat(
                $ukuran,
                'Diperbarui oleh pelanggan',
                $sebelum,
                $sesudah
            );
        }

        return redirect()
            ->route('pelanggan.ukuran.index')
            ->with('success', 'Ukuran berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS UKURAN OLEH PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function destroyPelanggan($id)
    {
        $this->pastikanPelanggan();

        $ukuran = Ukuran::where('id_ukuran', $id)
            ->where('id_user', Auth::user()->id_user)
            ->firstOrFail();

        $ukuran->delete();

        return redirect()
            ->route('pelanggan.ukuran.index')
            ->with('success', 'Ukuran berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | MEMASTIKAN AKSES PELANGGAN
    |--------------------------------------------------------------------------
    */

    private function pastikanPelanggan(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pelanggan',
            403,
            'Kamu tidak memiliki akses ke halaman ini.'
        );
    }
}