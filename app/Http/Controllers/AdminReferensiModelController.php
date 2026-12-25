<?php

namespace App\Http\Controllers;

use App\Models\ReferensiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminReferensiModelController extends Controller
{
    /**
     * Daftar jenis model untuk kategori Kebaya dan Dress.
     */
    private function daftarJenisModel(): array
    {
        return [
            'kebaya' => [
                'kebaya-klasik' => [
                    'nama' => 'Kebaya Klasik',
                    'alias' => ['Kebaya Klasik'],
                ],
                'kebaya-modern' => [
                    'nama' => 'Kebaya Modern',
                    'alias' => ['Kebaya Modern'],
                ],
                'kebaya-minimalis' => [
                    'nama' => 'Kebaya Minimalis',
                    'alias' => ['Kebaya Minimalis'],
                ],
            ],

            'dress' => [
                'dress-pesta' => [
                    'nama' => 'Dress Pesta',
                    'alias' => ['Dress Pesta'],
                ],
                'dress-formal' => [
                    'nama' => 'Dress Formal',
                    'alias' => ['Dress Formal'],
                ],
                'dress-casual' => [
                    'nama' => 'Dress Casual',
                    'alias' => ['Dress Casual'],
                ],
            ],
        ];
    }

    /**
     * Daftar seluruh kategori.
     */
    private function daftarKategori(): array
    {
        return [
            'kebaya',
            'dress',
            'perbaikan',
        ];
    }

    /**
     * Menampilkan halaman utama Referensi Model.
     */
    public function index()
    {
        $referensiModels = ReferensiModel::latest()->get();

        $jenisModel = [];

        foreach ($this->daftarJenisModel() as $kategori => $jenis) {
            foreach ($jenis as $slug => $dataJenis) {
                $jenisModel[$kategori][$slug] = $dataJenis['nama'];
            }
        }

        return view('admin.referensi-model.index', compact(
            'referensiModels',
            'jenisModel'
        ));
    }

    /**
     * Menampilkan referensi berdasarkan kategori.
     *
     * Untuk Perbaikan Pakaian, seluruh referensi aktif
     * langsung ditampilkan tanpa memilih jenis model.
     */
    public function kategori(string $kategori)
    {
        abort_unless(
            in_array($kategori, $this->daftarKategori(), true),
            404
        );

        $referensiModels = ReferensiModel::where('kategori', $kategori)
            ->where('aktif', true)
            ->latest()
            ->get();

        return view('admin.referensi-model.kategori', compact(
            'kategori',
            'referensiModels'
        ));
    }

    /**
     * Menampilkan galeri berdasarkan jenis model.
     * Hanya berlaku untuk Kebaya dan Dress.
     */
    public function jenis(string $kategori, string $jenis)
    {
        $daftarJenis = $this->daftarJenisModel();

        abort_unless(
            isset($daftarJenis[$kategori][$jenis]),
            404
        );

        $dataJenis = $daftarJenis[$kategori][$jenis];

        $namaJenis = $dataJenis['nama'];
        $aliasJenis = $dataJenis['alias'];

        $referensiModels = ReferensiModel::where('kategori', $kategori)
            ->whereIn('jenis_model', $aliasJenis)
            ->where('aktif', true)
            ->latest()
            ->get();

        return view('admin.referensi-model.jenis', compact(
            'kategori',
            'jenis',
            'namaJenis',
            'referensiModels'
        ));
    }

    /**
     * Aturan validasi penyimpanan dan pembaruan.
     */
    private function aturanValidasi(Request $request, bool $fotoWajib): array
    {
        $kategori = $request->input('kategori');

        return [
            'nama_model' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori' => [
                'required',
                Rule::in($this->daftarKategori()),
            ],

            'jenis_model' => [
                $kategori === 'perbaikan' ? 'nullable' : 'required',
                'string',
                'max:100',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'foto' => [
                $fotoWajib ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'aktif' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    /**
     * Memeriksa kesesuaian jenis model dengan kategori.
     */
    private function validasiJenisModel(
        string $kategori,
        ?string $jenisModel
    ): void {
        // Perbaikan Pakaian tidak menggunakan pilihan jenis model.
        if ($kategori === 'perbaikan') {
            return;
        }

        $daftarJenis = $this->daftarJenisModel();

        $jenisDiizinkan = [];

        foreach ($daftarJenis[$kategori] ?? [] as $dataJenis) {
            $jenisDiizinkan = array_merge(
                $jenisDiizinkan,
                $dataJenis['alias']
            );
        }

        if (! in_array($jenisModel, $jenisDiizinkan, true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jenis_model' => 'Jenis model tidak sesuai dengan kategori yang dipilih.',
            ]);
        }
    }

    /**
     * Menyimpan referensi model baru beserta foto.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->aturanValidasi($request, true)
        );

        // Isi otomatis jenis_model untuk Perbaikan Pakaian.
        if ($validated['kategori'] === 'perbaikan') {
            $validated['jenis_model'] = 'Perbaikan Pakaian';
        }

        $this->validasiJenisModel(
            $validated['kategori'],
            $validated['jenis_model'] ?? null
        );

        $fotoBaru = $request->file('foto')
            ->store('referensi-model', 'public');

        $validated['foto'] = $fotoBaru;
        $validated['aktif'] = $request->boolean('aktif');

        try {
            ReferensiModel::create($validated);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($fotoBaru);

            throw $e;
        }

        return redirect()
            ->route('admin.referensi-model.index')
            ->with('success', 'Referensi model berhasil ditambahkan.');
    }

    /**
     * Memperbarui referensi model.
     */
    public function update(
        Request $request,
        ReferensiModel $referensiModel
    ) {
        $validated = $request->validate(
            $this->aturanValidasi($request, false)
        );

        // Isi otomatis jenis_model untuk Perbaikan Pakaian.
        if ($validated['kategori'] === 'perbaikan') {
            $validated['jenis_model'] = 'Perbaikan Pakaian';
        }

        $this->validasiJenisModel(
            $validated['kategori'],
            $validated['jenis_model'] ?? null
        );

        $fotoLama = $referensiModel->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('referensi-model', 'public');

            $validated['foto'] = $fotoBaru;
        }

        $validated['aktif'] = $request->boolean('aktif');

        try {
            $referensiModel->update($validated);
        } catch (\Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }

        // Hapus foto lama setelah pembaruan berhasil.
        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.referensi-model.index')
            ->with('success', 'Referensi model berhasil diperbarui.');
    }

    /**
     * Menghapus referensi model beserta fotonya.
     */
    public function destroy(ReferensiModel $referensiModel)
    {
        $foto = $referensiModel->foto;

        $referensiModel->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.referensi-model.index')
            ->with('success', 'Referensi model berhasil dihapus.');
    }
}