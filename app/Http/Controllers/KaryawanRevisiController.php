<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Revisi;
use App\Models\RiwayatPerubahanRevisi;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KaryawanRevisiController extends Controller
{
    private function daftarStatus(): array
    {
        return [
            'Menunggu',
            'Sedang Dikerjakan',
            'Selesai',
        ];
    }

    private function daftarKonfirmasi(): array
    {
        return [
            'Menunggu',
            'Disetujui',
            'Ditolak',
        ];
    }

    private function catatRiwayat(
        Revisi $revisi,
        string $aksi,
        array $detail = []
    ): void {
        RiwayatPerubahanRevisi::create([
            'id_revisi' => $revisi->id_revisi,
            'id_user' => Auth::id(),
            'aksi' => $aksi,
            'detail_perubahan' => $detail ?: null,
        ]);
    }

    private function simpanFoto($file): string
    {
        return $file->store('revisi', 'public');
    }

    public function index()
    {
        $revisi = Revisi::with([
            'pesanan.user',
            'user',
            'riwayatPerubahan.user',
        ])
            ->orderByDesc('tanggal_revisi')
            ->get();

        return view('karyawan.revisi.index', compact('revisi'));
    }

    public function create()
    {
        $pesanan = Pesanan::with('user')
            ->orderByDesc('tanggal_pesan')
            ->get();

        return view('karyawan.revisi.create', compact('pesanan'));
    }

    public function store(Request $request, FonnteService $fonnte)
    {
        $validated = $request->validate([
            'id_pesanan' => [
                'required',
                'exists:pesanan,id_pesanan',
            ],
            'keterangan' => [
                'required',
                'string',
            ],
            'alasan_revisi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'status_revisi' => [
                'nullable',
                'string',
                Rule::in($this->daftarStatus()),
            ],
            'tanggal_revisi' => [
                'required',
                'date',
            ],
            'batas_waktu_revisi' => [
                'required',
                'date',
                'after_or_equal:tanggal_revisi',
            ],
            'biaya_revisi' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'foto_sebelum' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'foto_sesudah' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $pesanan = Pesanan::with('user')
            ->findOrFail($validated['id_pesanan']);

        $fotoSebelum = null;
        $fotoSesudah = null;

        try {
            if ($request->hasFile('foto_sebelum')) {
                $fotoSebelum = $this->simpanFoto(
                    $request->file('foto_sebelum')
                );
            }

            if ($request->hasFile('foto_sesudah')) {
                $fotoSesudah = $this->simpanFoto(
                    $request->file('foto_sesudah')
                );
            }

            $revisi = DB::transaction(function () use (
                $validated,
                $pesanan,
                $fotoSebelum,
                $fotoSesudah
            ) {
                $revisi = Revisi::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_user' => $pesanan->id_user,
                    'keterangan' => $validated['keterangan'],
                    'alasan_revisi' => $validated['alasan_revisi'] ?? null,
                    'tanggal_revisi' => $validated['tanggal_revisi'],
                    'batas_waktu_revisi' => $validated['batas_waktu_revisi'],
                    'biaya_revisi' => $validated['biaya_revisi'] ?? 0,
                    'status_revisi' => $validated['status_revisi'] ?? 'Menunggu',
                    'foto_sebelum' => $fotoSebelum,
                    'foto_sesudah' => $fotoSesudah,
                    'konfirmasi_pelanggan' => 'Menunggu',
                ]);

                $this->catatRiwayat(
                    $revisi,
                    'Revisi ditambahkan',
                    [
                        'status_revisi' => $revisi->status_revisi,
                        'keterangan' => $revisi->keterangan,
                        'alasan_revisi' => $revisi->alasan_revisi,
                        'batas_waktu_revisi' => $revisi->batas_waktu_revisi,
                        'biaya_revisi' => $revisi->biaya_revisi,
                    ]
                );

                return $revisi;
            });
        } catch (\Throwable $e) {
            if ($fotoSebelum) {
                Storage::disk('public')->delete($fotoSebelum);
            }

            if ($fotoSesudah) {
                Storage::disk('public')->delete($fotoSesudah);
            }

            throw $e;
        }

        // Notifikasi WhatsApp revisi biasa.
        $this->kirimNotifikasiRevisi(
            $fonnte,
            $pesanan,
            $revisi,
            'ditambahkan'
        );

        // Notifikasi khusus jika revisi selesai dan kedua foto tersedia.
        $this->kirimNotifikasiFotoSelesai(
            $fonnte,
            $pesanan,
            $revisi
        );

        return redirect()
            ->route('karyawan.revisi.index')
            ->with('success', 'Data revisi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $revisi = Revisi::with([
            'pesanan.user',
            'riwayatPerubahan.user',
        ])->findOrFail($id);

        $pesanan = Pesanan::with('user')
            ->orderByDesc('tanggal_pesan')
            ->get();

        return view('karyawan.revisi.edit', compact(
            'revisi',
            'pesanan'
        ));
    }

    public function update(
        Request $request,
        int $id,
        FonnteService $fonnte
    ) {
        $validated = $request->validate([
            'id_pesanan' => [
                'required',
                'exists:pesanan,id_pesanan',
            ],
            'keterangan' => [
                'required',
                'string',
            ],
            'alasan_revisi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'status_revisi' => [
                'required',
                'string',
                Rule::in($this->daftarStatus()),
            ],
            'tanggal_revisi' => [
                'required',
                'date',
            ],
            'batas_waktu_revisi' => [
                'required',
                'date',
                'after_or_equal:tanggal_revisi',
            ],
            'biaya_revisi' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'foto_sebelum' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'foto_sesudah' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $revisi = Revisi::findOrFail($id);

        $pesanan = Pesanan::with('user')
            ->findOrFail($validated['id_pesanan']);

        $dataLama = [
            'id_pesanan' => $revisi->id_pesanan,
            'keterangan' => $revisi->keterangan,
            'alasan_revisi' => $revisi->alasan_revisi,
            'status_revisi' => $revisi->status_revisi,
            'tanggal_revisi' => $revisi->tanggal_revisi,
            'batas_waktu_revisi' => $revisi->batas_waktu_revisi,
            'biaya_revisi' => $revisi->biaya_revisi,
            'foto_sebelum' => $revisi->foto_sebelum,
            'foto_sesudah' => $revisi->foto_sesudah,
        ];

        $fotoLamaSebelum = $revisi->foto_sebelum;
        $fotoLamaSesudah = $revisi->foto_sesudah;

        $fotoBaruSebelum = null;
        $fotoBaruSesudah = null;

        try {
            if ($request->hasFile('foto_sebelum')) {
                $fotoBaruSebelum = $this->simpanFoto(
                    $request->file('foto_sebelum')
                );
            }

            if ($request->hasFile('foto_sesudah')) {
                $fotoBaruSesudah = $this->simpanFoto(
                    $request->file('foto_sesudah')
                );
            }

            DB::transaction(function () use (
                $revisi,
                $pesanan,
                $validated,
                $fotoBaruSebelum,
                $fotoBaruSesudah,
                $dataLama
            ) {
                $revisi->update([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_user' => $pesanan->id_user,
                    'keterangan' => $validated['keterangan'],
                    'alasan_revisi' => $validated['alasan_revisi'] ?? null,
                    'tanggal_revisi' => $validated['tanggal_revisi'],
                    'batas_waktu_revisi' => $validated['batas_waktu_revisi'],
                    'biaya_revisi' => $validated['biaya_revisi'] ?? 0,
                    'status_revisi' => $validated['status_revisi'],
                    'foto_sebelum' => $fotoBaruSebelum
                        ?? $revisi->foto_sebelum,
                    'foto_sesudah' => $fotoBaruSesudah
                        ?? $revisi->foto_sesudah,
                ]);

                $revisi->refresh();

                $dataBaru = [
                    'id_pesanan' => $revisi->id_pesanan,
                    'keterangan' => $revisi->keterangan,
                    'alasan_revisi' => $revisi->alasan_revisi,
                    'status_revisi' => $revisi->status_revisi,
                    'tanggal_revisi' => $revisi->tanggal_revisi,
                    'batas_waktu_revisi' => $revisi->batas_waktu_revisi,
                    'biaya_revisi' => $revisi->biaya_revisi,
                    'foto_sebelum' => $revisi->foto_sebelum,
                    'foto_sesudah' => $revisi->foto_sesudah,
                ];

                $perubahan = [];

                foreach ($dataBaru as $kolom => $nilaiBaru) {
                    if (
                        (string) ($dataLama[$kolom] ?? '') !==
                        (string) ($nilaiBaru ?? '')
                    ) {
                        $perubahan[$kolom] = [
                            'sebelum' => $dataLama[$kolom],
                            'sesudah' => $nilaiBaru,
                        ];
                    }
                }

                if (!empty($perubahan)) {
                    $this->catatRiwayat(
                        $revisi,
                        'Data revisi diperbarui',
                        $perubahan
                    );
                }
            });
        } catch (\Throwable $e) {
            if ($fotoBaruSebelum) {
                Storage::disk('public')->delete($fotoBaruSebelum);
            }

            if ($fotoBaruSesudah) {
                Storage::disk('public')->delete($fotoBaruSesudah);
            }

            throw $e;
        }

        if ($fotoBaruSebelum && $fotoLamaSebelum) {
            Storage::disk('public')->delete($fotoLamaSebelum);
        }

        if ($fotoBaruSesudah && $fotoLamaSesudah) {
            Storage::disk('public')->delete($fotoLamaSesudah);
        }

        $revisi->refresh();

        // Notifikasi WhatsApp revisi biasa.
        $this->kirimNotifikasiRevisi(
            $fonnte,
            $pesanan,
            $revisi,
            'diperbarui'
        );

        // Periksa kembali status dan foto setelah data diperbarui.
        $this->kirimNotifikasiFotoSelesai(
            $fonnte,
            $pesanan,
            $revisi
        );

        return redirect()
            ->route('karyawan.revisi.index')
            ->with('success', 'Data revisi berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $revisi = Revisi::findOrFail($id);

        $fotoSebelum = $revisi->foto_sebelum;
        $fotoSesudah = $revisi->foto_sesudah;

        $revisi->delete();

        if ($fotoSebelum) {
            Storage::disk('public')->delete($fotoSebelum);
        }

        if ($fotoSesudah) {
            Storage::disk('public')->delete($fotoSesudah);
        }

        return redirect()
            ->route('karyawan.revisi.index')
            ->with('success', 'Data revisi berhasil dihapus.');
    }

    /**
     * Notifikasi WhatsApp revisi biasa.
     */
    private function kirimNotifikasiRevisi(
        FonnteService $fonnte,
        Pesanan $pesanan,
        Revisi $revisi,
        string $aksi
    ): void {
        $pelanggan = $pesanan->user;

        if (!$pelanggan || empty($pelanggan->no_hp)) {
            return;
        }

        $namaPelanggan = $pelanggan->nama ?? 'Pelanggan';

        $biaya = (float) ($revisi->biaya_revisi ?? 0);

        $pesan = "Halo, {$namaPelanggan}!\n\n"
            . "Informasi revisi jahitan Anda telah {$aksi}.\n\n"
            . "Nomor Pesanan: #{$pesanan->id_pesanan}\n"
            . "Keterangan Revisi: {$revisi->keterangan}\n"
            . "Alasan Revisi: "
            . ($revisi->alasan_revisi ?? '-') . "\n"
            . "Status Revisi: {$revisi->status_revisi}\n"
            . "Tanggal Revisi: {$revisi->tanggal_revisi}\n"
            . "Batas Waktu: {$revisi->batas_waktu_revisi}\n"
            . "Biaya Revisi: Rp"
            . number_format($biaya, 0, ',', '.') . "\n\n"
            . "Silakan hubungi Toko Jahit Lina jika ada pertanyaan.\n"
            . "Terima kasih telah mempercayakan jahitan Anda kepada JAITIN.";

        try {
            $berhasil = $fonnte->send(
                $pelanggan->no_hp,
                $pesan
            );

            Log::info('NOTIFIKASI WHATSAPP REVISI', [
                'id_revisi' => $revisi->id_revisi,
                'id_pesanan' => $pesanan->id_pesanan,
                'aksi' => $aksi,
                'nomor' => $pelanggan->no_hp,
                'berhasil' => $berhasil,
            ]);
        } catch (\Throwable $e) {
            Log::error('GAGAL MENGIRIM WHATSAPP REVISI', [
                'id_revisi' => $revisi->id_revisi,
                'pesan' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Notifikasi khusus saat revisi selesai dan kedua foto tersedia.
     * Hanya dikirim satu kali untuk setiap data revisi.
     */
    private function kirimNotifikasiFotoSelesai(
        FonnteService $fonnte,
        Pesanan $pesanan,
        Revisi $revisi
    ): void {
        // Status revisi harus Selesai.
        if ($revisi->status_revisi !== 'Selesai') {
            return;
        }

        // Foto sebelum dan sesudah wajib tersedia.
        if (
            empty($revisi->foto_sebelum) ||
            empty($revisi->foto_sesudah)
        ) {
            return;
        }

        // Jangan kirim ulang jika sudah pernah berhasil dikirim.
        if ($revisi->notifikasi_foto_terkirim_at) {
            return;
        }

        $pelanggan = $pesanan->user;

        if (!$pelanggan || empty($pelanggan->no_hp)) {
            Log::warning('NOTIFIKASI FOTO SELESAI TIDAK DIKIRIM', [
                'id_revisi' => $revisi->id_revisi,
                'alasan' => 'Nomor WhatsApp pelanggan tidak tersedia.',
            ]);

            return;
        }

        try {
            $urlRevisi = route('pelanggan.revisi.index');

            $namaPelanggan = $pelanggan->nama ?? 'Pelanggan';

            $pesan = "Halo, {$namaPelanggan}!\n\n"
                . "Kabar baik! Revisi jahitan Anda telah SELESAI. 🎉\n\n"
                . "Dokumentasi foto sebelum dan sesudah revisi "
                . "sudah tersedia.\n\n"
                . "Nomor Pesanan: #{$pesanan->id_pesanan}\n"
                . "Keterangan Revisi: {$revisi->keterangan}\n"
                . "Status: Selesai\n\n"
                . "Lihat hasil revisi Anda melalui tautan berikut:\n"
                . $urlRevisi . "\n\n"
                . "Silakan login menggunakan akun pelanggan JAITIN "
                . "untuk melihat dokumentasi foto revisi.\n\n"
                . "Terima kasih telah mempercayakan jahitan Anda "
                . "kepada JAITIN.";

            $berhasil = $fonnte->send(
                $pelanggan->no_hp,
                $pesan
            );

            Log::info('NOTIFIKASI WHATSAPP FOTO REVISI SELESAI', [
                'id_revisi' => $revisi->id_revisi,
                'id_pesanan' => $pesanan->id_pesanan,
                'nomor' => $pelanggan->no_hp,
                'berhasil' => $berhasil,
            ]);

            // Tandai terkirim hanya jika Fonnte mengembalikan true.
            if ($berhasil === true) {
                $revisi->notifikasi_foto_terkirim_at = now();
                $revisi->save();
            }
        } catch (\Throwable $e) {
            Log::error(
                'GAGAL MENGIRIM NOTIFIKASI WHATSAPP FOTO REVISI SELESAI',
                [
                    'id_revisi' => $revisi->id_revisi,
                    'pesan' => $e->getMessage(),
                ]
            );
        }
    }
}