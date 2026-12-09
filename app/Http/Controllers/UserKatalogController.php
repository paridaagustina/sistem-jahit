<?php

namespace App\Http\Controllers;

use App\Models\ReferensiModel;
use Illuminate\Http\Request;

class UserKatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = [
            'kebaya' => 'Kebaya',
            'dress' => 'Dress',
            'perbaikan' => 'Perbaikan',
        ];

        // Mengambil seluruh referensi yang aktif
        $referensiAktif = ReferensiModel::where('aktif', true);

        // Filter kategori
        if ($request->filled('kategori')) {
            $referensiAktif->where(
                'kategori',
                $request->kategori
            );
        }

        // Filter jenis model
        if ($request->filled('jenis')) {
            $referensiAktif->where(
                'jenis_model',
                $request->jenis
            );
        }

        // Filter pencarian nama model
        if ($request->filled('search')) {
            $referensiAktif->where(
                'nama_model',
                'like',
                '%' . $request->search . '%'
            );
        }

        $referensiModels = $referensiAktif
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Mengambil kategori yang tersedia
        $kategoriTersedia = ReferensiModel::where('aktif', true)
            ->select('kategori')
            ->distinct()
            ->pluck('kategori');

        // Mengambil jenis model sesuai kategori yang dipilih
        $jenisModel = ReferensiModel::where('aktif', true)
            ->when(
                $request->filled('kategori'),
                function ($query) use ($request) {
                    $query->where('kategori', $request->kategori);
                }
            )
            ->select('jenis_model')
            ->distinct()
            ->orderBy('jenis_model')
            ->pluck('jenis_model');

        $totalModel = ReferensiModel::where('aktif', true)->count();

        return view('user.katalog', compact(
            'referensiModels',
            'kategoriList',
            'kategoriTersedia',
            'jenisModel',
            'totalModel'
        ));
    }
}
