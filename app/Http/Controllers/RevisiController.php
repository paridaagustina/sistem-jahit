<?php

namespace App\Http\Controllers;

use App\Models\Revisi;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevisiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | REVISI PESANAN
    |--------------------------------------------------------------------------
    */

    // =========================
    // TAMPIL RIWAYAT REVISI ADMIN
    // =========================
    public function index($id)
    {
        $pesanan = Pesanan::with([
            'user',
            'revisi.user'
        ])->findOrFail($id);

        $revisi = Revisi::with('pesanan')
            ->where('id_pesanan', $pesanan->id_pesanan)
            ->orderBy('tanggal_revisi', 'desc')
            ->get();

        return view(
            'admin.revisi.index',
            compact('pesanan', 'revisi')
        );
    }

    // =========================
    // RIWAYAT REVISI PELANGGAN
    // =========================
    public function riwayatPelanggan()
    {
        $idUser = Auth::user()->id_user;

        $revisi = Revisi::with([
            'pesanan'
        ])
        ->whereHas('pesanan', function ($query) use ($idUser) {
            $query->where('id_user', $idUser);
        })
        ->orderBy('tanggal_revisi', 'desc')
        ->get();

        return view(
            'pelanggan.revisi.index',
            compact('revisi')
        );
    }

    // =========================
    // FORM TAMBAH REVISI
    // =========================
    public function create($id)
    {
        $pesanan = Pesanan::with('user')
            ->findOrFail($id);

        return view(
            'admin.revisi.create',
            compact('pesanan')
        );
    }

    // =========================
    // SIMPAN REVISI
    // =========================
    public function store(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'keterangan' => [
                'required',
                'string',
            ],

            'tanggal_revisi' => [
                'required',
                'date',
            ],

            'biaya_revisi' => [
                'required',
                'numeric',
                'min:0',
            ],

            'batas_waktu_revisi' => [
                'nullable',
                'date',
            ],
        ]);

        $validated['id_pesanan'] = $pesanan->id_pesanan;
        $validated['id_user'] = Auth::user()->id_user;

        Revisi::create($validated);

        return redirect()
            ->route(
                'admin.revisi.index',
                $pesanan->id_pesanan
            )
            ->with(
                'success',
                'Data revisi berhasil ditambahkan.'
            );
    }

    // =========================
    // FORM EDIT REVISI
    // =========================
    public function edit($id)
    {
        $revisi = Revisi::with([
            'pesanan',
            'user'
        ])->findOrFail($id);

        return view(
            'admin.revisi.edit',
            compact('revisi')
        );
    }

    // =========================
    // UPDATE REVISI
    // =========================
    public function update(Request $request, $id)
    {
        $revisi = Revisi::findOrFail($id);

        $validated = $request->validate([
            'keterangan' => [
                'required',
                'string',
            ],

            'tanggal_revisi' => [
                'required',
                'date',
            ],

            'biaya_revisi' => [
                'required',
                'numeric',
                'min:0',
            ],

            'batas_waktu_revisi' => [
                'nullable',
                'date',
            ],
        ]);

        $revisi->update($validated);

        return redirect()
            ->route(
                'admin.revisi.index',
                $revisi->id_pesanan
            )
            ->with(
                'success',
                'Data revisi berhasil diperbarui.'
            );
    }

    // =========================
    // HAPUS REVISI
    // =========================
    public function destroy($id)
    {
        $revisi = Revisi::findOrFail($id);

        $idPesanan = $revisi->id_pesanan;

        $revisi->delete();

        return redirect()
            ->route(
                'admin.revisi.index',
                $idPesanan
            )
            ->with(
                'success',
                'Data revisi berhasil dihapus.'
            );
    }
}