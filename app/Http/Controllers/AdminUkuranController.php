<?php

namespace App\Http\Controllers;

use App\Models\Ukuran;
use App\Models\UkuranRiwayat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminUkuranController extends Controller
{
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

    private function dataUkuran(Ukuran $ukuran): array
    {
        $data = [];

        foreach ($this->kolomUkuran() as $kolom) {
            $data[$kolom] = $ukuran->{$kolom};
        }

        return $data;
    }

    private function simpanRiwayat(
        Ukuran $ukuran,
        string $aksi,
        ?array $sebelum,
        ?array $sesudah
    ): void {
        UkuranRiwayat::create([
            'id_ukuran' => $ukuran->id_ukuran,
            'id_user' => Auth::user()?->id_user,
            'aksi' => $aksi,
            'data_sebelum' => $sebelum,
            'data_sesudah' => $sesudah,
        ]);
    }

    /**
     * Menampilkan seluruh data ukuran pelanggan.
     */
    public function index()
    {
        $ukuran = Ukuran::with('user')
            ->orderBy('tanggal', 'desc')
            ->get();

        $kolomUkuran = $this->kolomUkuran();

        $jumlahUkuranLengkap = $ukuran->filter(
            function ($item) use ($kolomUkuran) {
                foreach ($kolomUkuran as $kolom) {
                    if (
                        $item->{$kolom} === null ||
                        $item->{$kolom} === ''
                    ) {
                        return false;
                    }
                }

                return true;
            }
        )->count();

        $jumlahUkuranBelumLengkap =
            $ukuran->count() - $jumlahUkuranLengkap;

        // Ukuran dianggap perlu diperbarui jika sudah berusia 1 tahun.
        $batasPembaruan = now()->subYear()->startOfDay();

        $jumlahPerluDiperbarui = $ukuran->filter(
            fn ($item) => !$item->tanggal ||
                $item->tanggal->lt($batasPembaruan)
        )->count();

        return view('admin.ukuran.index', compact(
            'ukuran',
            'jumlahUkuranLengkap',
            'jumlahUkuranBelumLengkap',
            'jumlahPerluDiperbarui'
        ));
    }

    /**
     * Detail ukuran pelanggan.
     */
    public function show($id)
    {
        $ukuran = Ukuran::with([
            'user',
            'riwayat.user',
        ])->where('id_ukuran', $id)->firstOrFail();

        return view('admin.ukuran.show', compact('ukuran'));
    }

    /**
     * Menampilkan formulir tambah ukuran.
     */
    public function create()
    {
        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('nama', 'asc')
            ->get();

        return view('admin.ukuran.create', compact('pelanggan'));
    }

    /**
     * Menyimpan data ukuran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'panjang_baju' => 'nullable|numeric|min:0',
            'lebar_bahu' => 'nullable|numeric|min:0',
            'lingkar_dada' => 'nullable|numeric|min:0',
            'lingkar_pinggang' => 'nullable|numeric|min:0',
            'lingkar_lengan' => 'nullable|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $ukuran = Ukuran::create($validated);

        $this->simpanRiwayat(
            $ukuran,
            'Ditambahkan',
            null,
            $this->dataUkuran($ukuran)
        );

        return redirect()
            ->route('admin.ukuran.index')
            ->with('success', 'Data ukuran berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit ukuran.
     */
    public function edit($id)
    {
        $ukuran = Ukuran::with('user')
            ->where('id_ukuran', $id)
            ->firstOrFail();

        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('nama', 'asc')
            ->get();

        return view(
            'admin.ukuran.edit',
            compact('ukuran', 'pelanggan')
        );
    }

    /**
     * Memperbarui data dan mencatat riwayat perubahan.
     */
    public function update(Request $request, $id)
    {
        $ukuran = Ukuran::where('id_ukuran', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'panjang_baju' => 'nullable|numeric|min:0',
            'lebar_bahu' => 'nullable|numeric|min:0',
            'lingkar_dada' => 'nullable|numeric|min:0',
            'lingkar_pinggang' => 'nullable|numeric|min:0',
            'lingkar_lengan' => 'nullable|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $sebelum = $this->dataUkuran($ukuran);

        $ukuran->update($validated);

        $sesudah = $this->dataUkuran($ukuran);

        if ($sebelum != $sesudah) {
            $this->simpanRiwayat(
                $ukuran,
                'Diperbarui',
                $sebelum,
                $sesudah
            );
        }

        return redirect()
            ->route('admin.ukuran.index')
            ->with('success', 'Data ukuran berhasil diperbarui.');
    }

    /**
     * Menghapus data ukuran.
     */
    public function destroy($id)
    {
        $ukuran = Ukuran::where('id_ukuran', $id)
            ->firstOrFail();

        $ukuran->delete();

        return redirect()
            ->route('admin.ukuran.index')
            ->with('success', 'Data ukuran berhasil dihapus.');
    }

    /**
     * Export data ukuran ke CSV yang dapat dibuka di Excel.
     */
    public function exportExcel()
    {
        $ukuran = Ukuran::with('user')
            ->orderBy('tanggal', 'desc')
            ->get();

        $namaFile = 'Data-Ukuran-JAITIN-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($ukuran) {
            $output = fopen('php://output', 'w');

            // BOM UTF-8 agar teks terbaca dengan baik di Excel.
            fwrite($output, "\xEF\xBB\xBF");

            // Menggunakan koma sebagai pemisah kolom.
            fputcsv($output, [
                'No',
                'Nama Pelanggan',
                'Panjang Baju (cm)',
                'Lebar Bahu (cm)',
                'Lingkar Dada (cm)',
                'Lingkar Pinggang (cm)',
                'Lingkar Lengan (cm)',
                'Tanggal Catatan',
            ]);

            foreach ($ukuran as $index => $item) {
                fputcsv($output, [
                    $index + 1,
                    $item->user->nama ?? $item->user->name ?? '-',
                    $item->panjang_baju ?? '-',
                    $item->lebar_bahu ?? '-',
                    $item->lingkar_dada ?? '-',
                    $item->lingkar_pinggang ?? '-',
                    $item->lingkar_lengan ?? '-',
                    $item->tanggal
                        ? $item->tanggal->format('d-m-Y')
                        : '-',
                ]);
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export data ukuran ke PDF.
     */
    public function exportPdf()
    {
        $ukuran = Ukuran::with('user')
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'admin.ukuran.pdf',
            compact('ukuran')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Data-Ukuran-JAITIN-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}